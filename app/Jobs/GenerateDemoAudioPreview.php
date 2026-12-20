<?php

namespace App\Jobs;

use App\Models\Demo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class GenerateDemoAudioPreview implements ShouldQueue
{
    use Queueable;

    /**
     * Extensions that frequently fail native browser <audio> playback and benefit from MP3 transcoding.
     *
     * @var array<int, string>
     */
    private const TRANSCODE_EXTENSIONS = ['wma', 'aiff', 'aif', 'alac', 'flac'];

    public function __construct(public int $demoId) {}

    /**
     * Generate a browser-playable MP3 preview when ffmpeg is available.
     */
    public function handle(): void
    {
        $demo = Demo::find($this->demoId);

        if (! $demo || ! $demo->file_name || ! Storage::disk('local')->exists($demo->file_name)) {
            return;
        }

        $extension = strtolower(pathinfo($demo->file_name, PATHINFO_EXTENSION));
        if (! in_array($extension, self::TRANSCODE_EXTENSIONS, true)) {
            return;
        }

        $configuredBinary = (string) config('app.ffmpeg_binary', 'ffmpeg');
        $binary = is_file($configuredBinary)
            ? $configuredBinary
            : (new ExecutableFinder)->find($configuredBinary);

        if (! $binary) {
            Log::info('Skipping demo audio preview transcoding: ffmpeg binary not found.', [
                'demo_id' => $demo->id,
            ]);

            return;
        }

        $sourcePath = Storage::disk('local')->path($demo->file_name);
        $previewRelativePath = "demos/{$demo->song_id}/previews/{$demo->id}.mp3";
        $previewFullPath = Storage::disk('local')->path($previewRelativePath);

        $previewDir = dirname($previewFullPath);
        if (! is_dir($previewDir)) {
            mkdir($previewDir, 0755, true);
        }

        $process = new Process([
            $binary,
            '-y',
            '-i',
            $sourcePath,
            '-vn',
            '-c:a',
            'libmp3lame',
            '-b:a',
            '192k',
            $previewFullPath,
        ]);
        $process->setTimeout(180);
        $process->run();

        if (! $process->isSuccessful() || ! is_file($previewFullPath) || filesize($previewFullPath) === 0) {
            if (is_file($previewFullPath)) {
                @unlink($previewFullPath);
            }

            Log::warning('Failed to generate demo audio preview with ffmpeg.', [
                'demo_id' => $demo->id,
                'exit_code' => $process->getExitCode(),
                'error' => $process->getErrorOutput(),
            ]);

            return;
        }

        $demo->update(['preview_file_name' => $previewRelativePath]);
    }
}
