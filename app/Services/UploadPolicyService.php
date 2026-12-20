<?php

namespace App\Services;

use App\Models\AllowUploadExtension;
use App\Models\Demo;
use App\Models\User;

class UploadPolicyService
{
    /**
     * Default allowed extensions when no plan row is configured.
     *
     * @var array<int, string>
     */
    private const DEFAULT_EXTENSIONS = ['mp4', 'mov', 'webm', 'm4v', 'mp3'];

    /**
     * Video extensions processed by the ffmpeg video preview/thumbnail pipeline.
     *
     * @var array<int, string>
     */
    public const VIDEO_EXTENSIONS = ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v'];

    /**
     * Return normalized allowed file extensions for the given user's plan.
     *
     * @return array<int, string>
     */
    public function allowedExtensionsFor(User $user): array
    {
        $row = AllowUploadExtension::where('id', '=', $user->allowUploadExtension_id)->first();

        if (! $row || empty($row->extensions)) {
            return self::DEFAULT_EXTENSIONS;
        }

        return array_values(array_filter(array_map(
            fn (string $ext) => strtolower(trim($ext)),
            explode(',', $row->extensions)
        )));
    }

    /**
     * Format a megabyte limit into a concise display label (e.g. 2048 -> 2GB).
     */
    public static function formatLimitLabel(int $maxFileSizeMb): string
    {
        if ($maxFileSizeMb >= 1024 && $maxFileSizeMb % 1024 === 0) {
            return ($maxFileSizeMb / 1024) . 'GB（' . $maxFileSizeMb . 'MB）';
        }

        return $maxFileSizeMb . 'MB';
    }

    /**
     * Validate quota, file size, and extension against the user's plan.
     * Returns an error message string when rejected, or null when valid.
     */
    public function validateUpload(User $user, int $sizeBytes, string $extension): ?string
    {
        $maxDemos = (int) ($user->maxDemos ?? 15);
        $maxFileSize = (int) ($user->maxFileSize ?? 2048);

        if (Demo::where('user_id', '=', $user->id)->count() >= $maxDemos) {
            return '保存できるカットは最大' . $maxDemos . '本までです。不要なカットを削除してからアップロードしてください。';
        }

        if ($sizeBytes <= 0) {
            return 'ファイルサイズが0バイトです。ファイルを確認してください。';
        }

        if (($sizeBytes / 1024 / 1024) > $maxFileSize) {
            return 'アップロードできるファイルの最大サイズは' . self::formatLimitLabel($maxFileSize) . 'です。';
        }

        $ext = strtolower(trim($extension));
        $allowed = $this->allowedExtensionsFor($user);

        if (! in_array($ext, $allowed, true)) {
            return 'このファイル形式（' . $ext . '）はアップロードできません。対応形式: ' . implode(', ', $allowed);
        }

        return null;
    }

    /**
     * Determine whether the given extension is a video file.
     */
    public function isVideoExtension(string $extension): bool
    {
        return in_array(strtolower(trim($extension)), self::VIDEO_EXTENSIONS, true);
    }
}
