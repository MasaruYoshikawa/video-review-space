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
     * Validate quota, file size, and extension against the user's plan.
     * Returns an error message string when rejected, or null when valid.
     */
    public function validateUpload(User $user, int $sizeBytes, string $extension): ?string
    {
        if (Demo::where('user_id', '=', $user->id)->count() >= $user->maxDemos) {
            return '現在のプランではデモは最大' . $user->maxDemos . '個までしか保存できません。それ以上保存する場合は、通常プランに切り替えてください。';
        }

        if ($sizeBytes <= 0) {
            return 'ファイルサイズが0バイトです。ファイルを確認して下さい。';
        }

        if (($sizeBytes / 1024 / 1024) > $user->maxFileSize) {
            return '現在のプランで保存できるファイルの最大サイズは' . $user->maxFileSize . 'MBです。それ以上大きいファイルを保存する場合は、通常プランに切り替えてください。';
        }

        $ext = strtolower(trim($extension));
        $allowed = $this->allowedExtensionsFor($user);

        if (! in_array($ext, $allowed, true)) {
            return '現在のプランではファイル拡張子' . $ext . 'は保存出来ません。許可されている拡張子: ' . implode(', ', $allowed);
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
