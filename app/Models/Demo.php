<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Demo extends Model
{
    use HasFactory, Notifiable;

    protected $perPage = 20;

    private const AUDIO_ONLY_EXTENSIONS = ['mp3', 'm4a', 'aac', 'flac', 'wav', 'ogg', 'aiff', 'aif', 'wma'];

    private const MIME_TYPES = [
        'mp4' => 'video/mp4',
        'm4v' => 'video/x-m4v',
        'mov' => 'video/quicktime',
        'webm' => 'video/webm',
        'mkv' => 'video/x-matroska',
        'avi' => 'video/x-msvideo',
        'mp3' => 'audio/mpeg',
        'm4a' => 'audio/mp4',
        'aac' => 'audio/aac',
        'flac' => 'audio/flac',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'aiff' => 'audio/aiff',
        'aif' => 'audio/aiff',
        'wma' => 'audio/x-ms-wma',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'demo_name',
        'song_id',
        'user_id',
        'file_name',
        'storage_disk',
        'preview_file_name',
        'mime_type',
        'file_size_bytes',
        'duration_seconds',
        'width',
        'height',
        'thumbnail_path',
        'transcode_status',
        'description',
        'is_pinned',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'file_size_bytes' => 'integer',
            'duration_seconds' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    /**
     * Resolve the filesystem disk used for this cut's stored media.
     */
    public function diskName(): string
    {
        return $this->storage_disk ?: 'local';
    }

    /**
     * Determine whether this cut is stored on an S3-compatible cloud disk (e.g. R2 or S3).
     */
    public function isCloudDisk(): bool
    {
        return in_array($this->diskName(), ['s3', 'r2'], true);
    }

    /**
     * Return all stored paths belonging to this cut (original, preview proxy, and thumbnail).
     *
     * @return array<int, string>
     */
    public function storedFilePaths(): array
    {
        return array_values(array_filter([
            $this->file_name,
            $this->preview_file_name,
            $this->thumbnail_path,
        ]));
    }

    /**
     * Resolve the best storage path for browser playback.
     */
    public function playbackPath(bool $preferOriginal = false): ?string
    {
        $disk = Storage::disk($this->diskName());

        if (! $preferOriginal && $this->preview_file_name && $disk->exists($this->preview_file_name)) {
            return $this->preview_file_name;
        }

        return $this->file_name;
    }

    /**
     * Resolve the MIME type for a stored file path.
     */
    public function mimeTypeForPath(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if (isset(self::MIME_TYPES[$ext])) {
            return self::MIME_TYPES[$ext];
        }

        if ($this->mime_type && $path === $this->file_name) {
            return $this->mime_type;
        }

        return Storage::disk($this->diskName())->mimeType($path) ?: 'application/octet-stream';
    }

    /**
     * Determine whether the playable asset is audio-only rather than video.
     */
    public function isAudioOnly(): bool
    {
        if ($this->mime_type && str_starts_with($this->mime_type, 'audio/')) {
            return true;
        }

        $path = $this->preview_file_name ?: $this->file_name;
        if (! $path) {
            return false;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($ext, self::AUDIO_ONLY_EXTENSIONS, true);
    }

    /**
     * Format duration in mm:ss or h:mm:ss when available.
     */
    public function formattedDuration(): ?string
    {
        if ($this->duration_seconds === null) {
            return null;
        }

        $total = $this->duration_seconds;
        $hours = intdiv($total, 3600);
        $minutes = intdiv($total % 3600, 60);
        $seconds = $total % 60;

        return $hours > 0
            ? sprintf('%d:%02d:%02d', $hours, $minutes, $seconds)
            : sprintf('%02d:%02d', $minutes, $seconds);
    }

    /**
     * Format video resolution (e.g. 1920x1080) when available.
     */
    public function formattedResolution(): ?string
    {
        if (! $this->width || ! $this->height) {
            return null;
        }

        return "{$this->width}x{$this->height}";
    }

    /**
     * Format file size for display (MB / GB).
     */
    public function formattedFileSize(): ?string
    {
        if ($this->file_size_bytes === null) {
            return null;
        }

        $bytes = $this->file_size_bytes;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }

        return $bytes . ' B';
    }

    /**
     * Delete all stored files (original, preview, thumbnail) from the cut's storage disk.
     */
    public function deleteStoredFiles(): void
    {
        $paths = $this->storedFilePaths();
        if (! empty($paths)) {
            Storage::disk($this->diskName())->delete($paths);
        }
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function song()
    {
        return $this->belongsTo(\App\Models\Song::class, 'song_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function comment_count($demo_id)
    {
        return Comment::where('demo_id', '=', $demo_id)->count();
    }

    public function aiReviews()
    {
        return $this->hasMany(DemoAiReview::class)->latest();
    }

    public function latestAiReview()
    {
        return $this->hasOne(DemoAiReview::class)->latestOfMany();
    }
}
