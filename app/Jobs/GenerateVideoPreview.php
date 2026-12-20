<?php

namespace App\Jobs;

use App\Models\Demo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class GenerateVideoPreview implements ShouldQueue
{
    use Queueable;

    /**
     * Extensions that browsers can generally play natively when encoded with H.264/VP8/VP9.
     *
     * @var array<int, string>
     */
    private const WEB_NATIVE_EXTENSIONS = ['mp4', 'webm', 'm4v'];

    public function __construct(public int $demoId) {}

    /**
     * Probe video metadata, extract a poster thumbnail, and generate a fast-start H.264 MP4 proxy when needed.
     */
    public function handle(): void
    {
        $demo = Demo::find($this->demoId);

        if (! $demo || ! $demo->file_name) {
            return;
        }

        $diskName = $demo->diskName();
        $disk = Storage::disk($diskName);

        if (! $disk->exists($demo->file_name)) {
            return;
        }

        $extension = strtolower(pathinfo($demo->file_name, PATHINFO_EXTENSION));
        $ffmpeg = $this->resolveBinary((string) config('app.ffmpeg_binary', 'ffmpeg'));
        $ffprobe = $this->resolveBinary((string) config('app.ffprobe_binary', 'ffprobe'));

        if (! $ffmpeg) {
            Log::info('Skipping video preview generation: ffmpeg binary not found.', [
                'demo_id' => $demo->id,
            ]);

            $demo->update([
                'transcode_status' => in_array($extension, self::WEB_NATIVE_EXTENSIONS, true) ? 'ready' : 'skipped',
            ]);

            return;
        }

        $demo->update(['transcode_status' => 'processing']);

        $tempFiles = [];

        try {
            $sourceLocalPath = $this->materializeSourcePath($demo, $diskName, $extension, $tempFiles);
            if (! $sourceLocalPath || ! is_file($sourceLocalPath)) {
                $demo->update(['transcode_status' => 'failed']);

                return;
            }

            $meta = $ffprobe ? $this->probeMetadata($ffprobe, $sourceLocalPath) : [];
            $duration = $meta['duration_seconds'] ?? null;
            $width = $meta['width'] ?? null;
            $height = $meta['height'] ?? null;
            $videoCodec = $meta['codec_name'] ?? null;

            $updates = array_filter([
                'duration_seconds' => $duration,
                'width' => $width,
                'height' => $height,
            ], fn ($v) => $v !== null);

            // Generate poster thumbnail
            $thumbRelativePath = "demos/{$demo->song_id}/thumbnails/{$demo->id}.jpg";
            $thumbLocalPath = $this->targetLocalPath($diskName, $thumbRelativePath, 'jpg', $tempFiles);
            $seekSecond = $duration ? min(2, max(0, (int) floor($duration * 0.1))) : 1;

            if ($this->extractThumbnail($ffmpeg, $sourceLocalPath, $thumbLocalPath, $seekSecond)) {
                $this->persistOutput($diskName, $thumbRelativePath, $thumbLocalPath);
                $updates['thumbnail_path'] = $thumbRelativePath;
            }

            // Transcode non-web formats, non-H.264 codecs, or >1080p masters into fast-start 1080p H.264 MP4
            $needsProxy = ! in_array($extension, self::WEB_NATIVE_EXTENSIONS, true)
                || ($videoCodec !== null && strtolower($videoCodec) !== 'h264')
                || ($height !== null && $height > 1080);

            if ($needsProxy) {
                $previewRelativePath = "demos/{$demo->song_id}/previews/{$demo->id}.mp4";
                $previewLocalPath = $this->targetLocalPath($diskName, $previewRelativePath, 'mp4', $tempFiles);

                if ($this->transcodeProxy($ffmpeg, $sourceLocalPath, $previewLocalPath)) {
                    $this->persistOutput($diskName, $previewRelativePath, $previewLocalPath);
                    $updates['preview_file_name'] = $previewRelativePath;
                } else {
                    Log::warning('Failed to transcode video preview with ffmpeg.', ['demo_id' => $demo->id]);
                }
            }

            $updates['transcode_status'] = 'ready';
            $demo->update($updates);
        } catch (\Throwable $th) {
            Log::warning('Video preview job failed.', [
                'demo_id' => $demo->id,
                'error' => $th->getMessage(),
            ]);
            $demo->update(['transcode_status' => 'failed']);
        } finally {
            foreach ($tempFiles as $tmp) {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    private function resolveBinary(string $configured): ?string
    {
        if (is_file($configured)) {
            return $configured;
        }

        return (new ExecutableFinder)->find($configured);
    }

    /**
     * Resolve a local readable file path for ffmpeg/ffprobe, downloading from cloud storage when needed.
     *
     * @param  array<int, string>  $tempFiles
     */
    private function materializeSourcePath(Demo $demo, string $diskName, string $extension, array &$tempFiles): ?string
    {
        $disk = Storage::disk($diskName);

        if (! $demo->isCloudDisk()) {
            return $disk->path($demo->file_name);
        }

        $stream = $disk->readStream($demo->file_name);
        if (! is_resource($stream)) {
            return null;
        }

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vrs_src_' . Str::uuid() . ($extension ? ".{$extension}" : '');
        $tempFiles[] = $tmpPath;
        $out = fopen($tmpPath, 'wb');
        if (! $out) {
            fclose($stream);

            return null;
        }

        stream_copy_to_stream($stream, $out);
        fclose($stream);
        fclose($out);

        return $tmpPath;
    }

    /**
     * @param  array<int, string>  $tempFiles
     */
    private function targetLocalPath(string $diskName, string $relativePath, string $extension, array &$tempFiles): string
    {
        if (! in_array($diskName, ['s3', 'r2'], true)) {
            $fullPath = Storage::disk($diskName)->path($relativePath);
            $dir = dirname($fullPath);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            return $fullPath;
        }

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'vrs_out_' . Str::uuid() . ".{$extension}";
        $tempFiles[] = $tmpPath;

        return $tmpPath;
    }

    private function persistOutput(string $diskName, string $relativePath, string $localPath): void
    {
        if (! in_array($diskName, ['s3', 'r2'], true)) {
            return;
        }

        $stream = fopen($localPath, 'rb');
        if ($stream) {
            Storage::disk($diskName)->put($relativePath, $stream);
            fclose($stream);
        }
    }

    /**
     * @return array{duration_seconds?: int, width?: int, height?: int, codec_name?: string}
     */
    private function probeMetadata(string $ffprobe, string $sourcePath): array
    {
        $process = new Process([
            $ffprobe,
            '-v',
            'error',
            '-print_format',
            'json',
            '-show_format',
            '-show_streams',
            $sourcePath,
        ]);
        $process->setTimeout(60);
        $process->run();

        if (! $process->isSuccessful()) {
            return [];
        }

        $decoded = json_decode($process->getOutput(), true);
        if (! is_array($decoded)) {
            return [];
        }

        $result = [];
        $duration = $decoded['format']['duration'] ?? null;
        if (is_numeric($duration)) {
            $result['duration_seconds'] = max(0, (int) round((float) $duration));
        }

        foreach ($decoded['streams'] ?? [] as $stream) {
            if (($stream['codec_type'] ?? null) === 'video') {
                if (! empty($stream['width'])) {
                    $result['width'] = (int) $stream['width'];
                }
                if (! empty($stream['height'])) {
                    $result['height'] = (int) $stream['height'];
                }
                if (! empty($stream['codec_name'])) {
                    $result['codec_name'] = (string) $stream['codec_name'];
                }
                break;
            }
        }

        return $result;
    }

    private function extractThumbnail(string $ffmpeg, string $sourcePath, string $thumbPath, int $seekSecond): bool
    {
        $process = new Process([
            $ffmpeg,
            '-y',
            '-ss',
            (string) $seekSecond,
            '-i',
            $sourcePath,
            '-frames:v',
            '1',
            '-vf',
            "scale='min(640,iw)':-2",
            '-q:v',
            '3',
            $thumbPath,
        ]);
        $process->setTimeout(60);
        $process->run();

        return $process->isSuccessful() && is_file($thumbPath) && filesize($thumbPath) > 0;
    }

    private function transcodeProxy(string $ffmpeg, string $sourcePath, string $previewPath): bool
    {
        $process = new Process([
            $ffmpeg,
            '-y',
            '-i',
            $sourcePath,
            '-vf',
            "scale='min(1920,iw)':'min(1080,ih)':force_original_aspect_ratio=decrease:force_divisible_by=2",
            '-c:v',
            'libx264',
            '-preset',
            'veryfast',
            '-crf',
            '23',
            '-pix_fmt',
            'yuv420p',
            '-c:a',
            'aac',
            '-b:a',
            '128k',
            '-movflags',
            '+faststart',
            $previewPath,
        ]);
        $process->setTimeout(600);
        $process->run();

        if (! $process->isSuccessful() || ! is_file($previewPath) || filesize($previewPath) === 0) {
            if (is_file($previewPath)) {
                @unlink($previewPath);
            }

            return false;
        }

        return true;
    }
}
