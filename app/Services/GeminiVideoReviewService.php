<?php

namespace App\Services;

use App\Models\Demo;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class GeminiVideoReviewService
{
    private const BASE_URL = 'https://generativelanguage.googleapis.com';
    private const DOWNSCALE_THRESHOLD_BYTES = 18 * 1024 * 1024; // 18 MB

    /**
     * Analyze a cut using the Gemini Files API + Structured JSON output.
     *
     * @return array{
     *     model: string,
     *     overall_score: int,
     *     summary: string,
     *     strengths: list<string>,
     *     suggestions: list<array{
     *         timestamp_seconds: int,
     *         category: string,
     *         priority: string,
     *         title: string,
     *         detail: string
     *     }>
     * }
     */
    public function review(Demo $demo, string $focus = 'general', string $locale = 'ja'): array
    {
        $apiKey = trim((string) config('services.gemini.api_key', ''));
        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $model = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite')) ?: 'gemini-3.5-flash-lite';
        $tempFiles = [];
        $remoteFileName = null;

        try {
            [$localPath, $mimeType] = $this->prepareMediaFile($demo, $tempFiles);

            $uploaded = $this->uploadToFilesApi($apiKey, $localPath, $mimeType, $demo->demo_name ?: 'video-cut');
            $remoteFileName = $uploaded['name'];
            $fileUri = $uploaded['uri'];

            $this->waitUntilFileActive($apiKey, $remoteFileName);

            $parsed = $this->requestStructuredReview($apiKey, $model, $fileUri, $mimeType, $demo, $focus, $locale);

            return [
                'model' => $model,
                'overall_score' => max(0, min(100, (int) ($parsed['overall_score'] ?? 75))),
                'summary' => trim((string) ($parsed['summary'] ?? '')),
                'strengths' => $this->normalizeStrengths($parsed['strengths'] ?? []),
                'suggestions' => $this->normalizeSuggestions($parsed['suggestions'] ?? [], $demo->duration_seconds),
            ];
        } finally {
            if ($remoteFileName) {
                $this->deleteRemoteFile($apiKey, $remoteFileName);
            }

            foreach ($tempFiles as $tmp) {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    /**
     * Resolve a compact local media file for uploading to Gemini.
     *
     * @param  array<int, string>  $tempFiles
     * @return array{0: string, 1: string}
     */
    private function prepareMediaFile(Demo $demo, array &$tempFiles): array
    {
        $diskName = $demo->diskName();
        $disk = Storage::disk($diskName);
        $path = $demo->playbackPath(false);

        if (! $path || ! $disk->exists($path)) {
            throw new RuntimeException('Video file could not be found in storage.');
        }

        $mimeType = $demo->mimeTypeForPath($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'mp4';

        if ($demo->isCloudDisk()) {
            $stream = $disk->readStream($path);
            if (! is_resource($stream)) {
                throw new RuntimeException('Unable to stream video file from cloud storage.');
            }
            $localPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vrs_ai_src_' . Str::uuid() . ".{$ext}";
            $tempFiles[] = $localPath;
            $out = fopen($localPath, 'wb');
            if (! $out) {
                fclose($stream);
                throw new RuntimeException('Unable to write temporary video file.');
            }
            stream_copy_to_stream($stream, $out);
            fclose($stream);
            fclose($out);
        } else {
            $localPath = $disk->path($path);
        }

        if (! is_file($localPath) || filesize($localPath) === 0) {
            throw new RuntimeException('Prepared media file is empty.');
        }

        // Downscale large videos to a compact 480p copy so Gemini Files upload & processing stay fast
        if (! $demo->isAudioOnly() && filesize($localPath) > self::DOWNSCALE_THRESHOLD_BYTES) {
            $compactPath = $this->downscaleForReview($localPath, $tempFiles);
            if ($compactPath !== null) {
                return [$compactPath, 'video/mp4'];
            }
        }

        return [$localPath, $mimeType];
    }

    /**
     * @param  array<int, string>  $tempFiles
     */
    private function downscaleForReview(string $sourcePath, array &$tempFiles): ?string
    {
        $configured = (string) config('app.ffmpeg_binary', 'ffmpeg');
        $ffmpeg = is_file($configured) ? $configured : (new ExecutableFinder)->find($configured);
        if (! $ffmpeg) {
            return null;
        }

        $outPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vrs_ai_480p_' . Str::uuid() . '.mp4';
        $tempFiles[] = $outPath;

        $process = new Process([
            $ffmpeg,
            '-y',
            '-i', $sourcePath,
            '-vf', "scale='min(854,iw)':'min(480,ih)':force_original_aspect_ratio=decrease:force_divisible_by=2",
            '-r', '15',
            '-c:v', 'libx264',
            '-preset', 'ultrafast',
            '-crf', '30',
            '-pix_fmt', 'yuv420p',
            '-c:a', 'aac',
            '-b:a', '64k',
            '-ac', '1',
            '-movflags', '+faststart',
            $outPath,
        ]);
        $process->setTimeout(240);
        $process->run();

        if ($process->isSuccessful() && is_file($outPath) && filesize($outPath) > 0) {
            return $outPath;
        }

        return null;
    }

    /**
     * @return array{name: string, uri: string}
     */
    private function uploadToFilesApi(string $apiKey, string $localPath, string $mimeType, string $displayName): array
    {
        $numBytes = filesize($localPath);

        $startRes = Http::timeout(30)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'X-Goog-Upload-Protocol' => 'resumable',
                'X-Goog-Upload-Command' => 'start',
                'X-Goog-Upload-Header-Content-Length' => (string) $numBytes,
                'X-Goog-Upload-Header-Content-Type' => $mimeType,
            ])
            ->post(self::BASE_URL . '/upload/v1beta/files', [
                'file' => ['display_name' => Str::limit($displayName, 80, '')],
            ]);

        if (! $startRes->successful()) {
            throw new RuntimeException('Gemini file upload init failed (HTTP ' . $startRes->status() . '): ' . Str::limit($startRes->body(), 240));
        }

        $uploadUrl = $startRes->header('x-goog-upload-url') ?: $startRes->header('X-Goog-Upload-URL');
        if (! $uploadUrl) {
            throw new RuntimeException('Gemini file upload init did not return an upload URL.');
        }

        $handle = fopen($localPath, 'rb');
        if (! is_resource($handle)) {
            throw new RuntimeException('Unable to read prepared video file for upload.');
        }

        try {
            $uploadRes = Http::timeout(180)
                ->withHeaders([
                    'X-Goog-Upload-Offset' => '0',
                    'X-Goog-Upload-Command' => 'upload, finalize',
                ])
                ->withBody($handle, $mimeType)
                ->post($uploadUrl);
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        if (! $uploadRes->successful()) {
            throw new RuntimeException('Gemini file upload failed (HTTP ' . $uploadRes->status() . '): ' . Str::limit($uploadRes->body(), 240));
        }

        $file = $uploadRes->json('file') ?? $uploadRes->json();
        $name = (string) ($file['name'] ?? '');
        $uri = (string) ($file['uri'] ?? '');

        if ($name === '' || $uri === '') {
            throw new RuntimeException('Gemini file upload response missing file name or URI.');
        }

        return ['name' => $name, 'uri' => $uri];
    }

    private function waitUntilFileActive(string $apiKey, string $fileName): void
    {
        $maxAttempts = 45; // up to ~90s

        for ($i = 0; $i < $maxAttempts; $i++) {
            $res = Http::timeout(20)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->get(self::BASE_URL . '/v1beta/' . ltrim($fileName, '/'));

            if (! $res->successful()) {
                throw new RuntimeException('Failed to check Gemini file status (HTTP ' . $res->status() . ').');
            }

            $state = (string) ($res->json('state') ?? 'ACTIVE');
            if ($state === 'ACTIVE') {
                return;
            }

            if ($state === 'FAILED') {
                throw new RuntimeException('Gemini failed to process the uploaded video.');
            }

            sleep(2);
        }

        throw new RuntimeException('Timed out waiting for Gemini to process the uploaded video.');
    }

    /**
     * @return array<string, mixed>
     */
    private function requestStructuredReview(
        string $apiKey,
        string $model,
        string $fileUri,
        string $mimeType,
        Demo $demo,
        string $focus,
        string $locale
    ): array {
        $prompt = $this->buildPrompt($demo, $focus, $locale);

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'file_data' => [
                                'mime_type' => $mimeType,
                                'file_uri' => $fileUri,
                            ],
                        ],
                        [
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.3,
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'overall_score' => [
                            'type' => 'INTEGER',
                            'description' => 'Overall quality score from 0 to 100.',
                        ],
                        'summary' => [
                            'type' => 'STRING',
                            'description' => 'Concise 2-4 sentence overall assessment.',
                        ],
                        'strengths' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'STRING'],
                            'description' => '2 to 4 concrete strengths of the video.',
                        ],
                        'suggestions' => [
                            'type' => 'ARRAY',
                            'items' => [
                                'type' => 'OBJECT',
                                'properties' => [
                                    'timestamp_seconds' => [
                                        'type' => 'INTEGER',
                                        'description' => 'Exact timestamp in seconds where the improvement applies.',
                                    ],
                                    'category' => [
                                        'type' => 'STRING',
                                        'description' => 'Short category label such as フック, テンポ, 音声/BGM, テロップ/視認性, 構成, CTA.',
                                    ],
                                    'priority' => [
                                        'type' => 'STRING',
                                        'enum' => ['high', 'medium', 'low'],
                                    ],
                                    'title' => [
                                        'type' => 'STRING',
                                        'description' => 'Short headline of the improvement point.',
                                    ],
                                    'detail' => [
                                        'type' => 'STRING',
                                        'description' => 'Actionable, specific edit recommendation.',
                                    ],
                                ],
                                'required' => ['timestamp_seconds', 'category', 'priority', 'title', 'detail'],
                            ],
                        ],
                    ],
                    'required' => ['overall_score', 'summary', 'strengths', 'suggestions'],
                ],
            ],
        ];

        $res = Http::timeout(180)
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->post(self::BASE_URL . "/v1beta/models/{$model}:generateContent", $payload);

        if ($res->status() === 429) {
            throw new RuntimeException('RATE_LIMIT: Gemini API rate limit reached.');
        }

        if (! $res->successful()) {
            throw new RuntimeException('Gemini review request failed (HTTP ' . $res->status() . '): ' . Str::limit($res->body(), 240));
        }

        $text = (string) ($res->json('candidates.0.content.parts.0.text') ?? '');
        $decoded = json_decode($text, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Gemini returned an unreadable review payload.');
        }

        return $decoded;
    }

    private function buildPrompt(Demo $demo, string $focus, string $locale): string
    {
        $isJapanese = $locale === 'ja';
        $durationInfo = $demo->duration_seconds ? " (duration: {$demo->duration_seconds}s)" : '';

        $focusInstruction = match ($focus) {
            'hook_pacing' => $isJapanese
                ? '特に「冒頭5秒のつかみ（フック）」「視聴維持率を高めるテンポ・間のカット」「冗長なシーンの短縮」「締めのCTA」を重点的にチェックしてください。'
                : 'Focus especially on the first 5-second hook, pacing/dead-air trims, retention flow, and ending CTA.',
            'audio_visual' => $isJapanese
                ? '特に「ナレーションや声の聞き取りやすさ」「BGMとの音量バランス」「テロップ・UIの文字の読みやすさ（スマホ視聴含む）」「画面の明るさや構図」を重点的にチェックしてください。'
                : 'Focus especially on voice clarity, BGM volume balance, subtitle/UI legibility on mobile screens, and visual framing.',
            default => $isJapanese
                ? '「冒頭フック」「テンポ・構成」「音声・BGMバランス」「テロップ・映像の見やすさ」「最後の誘導（CTA）」を総合的にバランス良くチェックしてください。'
                : 'Evaluate overall hook, pacing/structure, audio & BGM balance, visual/caption clarity, and ending CTA.',
        };

        if ($isJapanese) {
            return <<<PROMPT
あなたは日本のYouTubeクリエイター・動画編集者向けの経験豊富な映像ディレクターです。
添付された動画カット「{$demo->demo_name}」{$durationInfo}を映像・音声の両方から丁寧にレビューし、編集者がすぐ修正に活かせる具体的で建設的なフィードバックを日本語で作成してください。

重点観点:
{$focusInstruction}

出力ルール:
- overall_score は 0〜100 の現実的な評価点（例: 65〜92）にしてください。
- summary は2〜4文で全体の講評をわかりやすく書いてください。
- strengths は具体的に良かった点を2〜4個挙げてください。
- suggestions は具体的で実行可能な改善提案を3〜7個、時系列（timestamp_seconds の昇順）で出力してください。
- timestamp_seconds は必ず動画の長さの範囲内の正確な秒数にしてください。
- category は「フック」「テンポ」「音声/BGM」「テロップ/視認性」「構成」「CTA」などの短い日本語ラベルにしてください。
PROMPT;
        }

        return <<<PROMPT
You are an experienced YouTube video editor and creative director.
Review the attached video cut "{$demo->demo_name}"{$durationInfo} (both visuals and audio) and provide specific, constructive, actionable feedback in English.

Review focus:
{$focusInstruction}

Output rules:
- overall_score: realistic score between 0 and 100.
- summary: concise 2-4 sentence overall assessment.
- strengths: 2 to 4 concrete strengths.
- suggestions: 3 to 7 concrete, actionable improvements sorted chronologically by timestamp_seconds.
- timestamp_seconds must be within the actual video duration.
- category: short label like Hook, Pacing, Audio/BGM, Visuals/Captions, Structure, or CTA.
PROMPT;
    }

    /**
     * @param  mixed  $raw
     * @return list<string>
     */
    private function normalizeStrengths(mixed $raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($item) => is_string($item) ? trim($item) : '',
            $raw
        ), fn (string $s) => $s !== ''));
    }

    /**
     * @param  mixed  $raw
     * @return list<array{timestamp_seconds: int, category: string, priority: string, title: string, detail: string}>
     */
    private function normalizeSuggestions(mixed $raw, ?int $maxDuration): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $items = [];
        foreach ($raw as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $ts = max(0, (int) ($entry['timestamp_seconds'] ?? 0));
            if ($maxDuration !== null && $maxDuration > 0) {
                $ts = min($ts, $maxDuration);
            }
            $priority = strtolower((string) ($entry['priority'] ?? 'medium'));
            if (! in_array($priority, ['high', 'medium', 'low'], true)) {
                $priority = 'medium';
            }
            $title = trim((string) ($entry['title'] ?? ''));
            $detail = trim((string) ($entry['detail'] ?? ''));
            if ($title === '' && $detail === '') {
                continue;
            }
            $items[] = [
                'timestamp_seconds' => $ts,
                'category' => trim((string) ($entry['category'] ?? '')) ?: 'General',
                'priority' => $priority,
                'title' => $title ?: Str::limit($detail, 40),
                'detail' => $detail,
            ];
        }

        usort($items, fn (array $a, array $b) => $a['timestamp_seconds'] <=> $b['timestamp_seconds']);

        return $items;
    }

    private function deleteRemoteFile(string $apiKey, string $fileName): void
    {
        try {
            Http::timeout(15)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->delete(self::BASE_URL . '/v1beta/' . ltrim($fileName, '/'));
        } catch (\Throwable $th) {
            Log::warning('Failed to delete temporary Gemini file.', [
                'file_name' => $fileName,
                'error' => $th->getMessage(),
            ]);
        }
    }
}
