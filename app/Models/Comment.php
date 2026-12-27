<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'comment',
        'timestamp_seconds',
        'annotation_json',
        'resolved_at',
        'resolved_by_user_id',
        'demo_id',
        'user_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'timestamp_seconds' => 'integer',
            'annotation_json' => 'array',
            'resolved_at' => 'datetime',
        ];
    }

    public function hasAnnotation(): bool
    {
        return is_array($this->annotation_json)
            && ! empty($this->annotation_json['shapes']);
    }

    public function isResolved(): bool
    {
        return $this->resolved_at !== null;
    }

    /**
     * Format the optional playback timestamp as mm:ss (or h:mm:ss).
     */
    public function formattedTimestamp(): ?string
    {
        if ($this->timestamp_seconds === null) {
            return null;
        }

        $total = $this->timestamp_seconds;
        $hours = intdiv($total, 3600);
        $minutes = intdiv($total % 3600, 60);
        $seconds = $total % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id', 'id');
    }

}
