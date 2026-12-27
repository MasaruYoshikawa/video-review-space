<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemoAiReview extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'demo_id',
        'requested_by_user_id',
        'status',
        'focus',
        'locale',
        'model',
        'overall_score',
        'summary',
        'strengths',
        'suggestions',
        'error_message',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'overall_score' => 'integer',
            'strengths' => 'array',
            'suggestions' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function demo(): BelongsTo
    {
        return $this->belongsTo(Demo::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    public function isInProgress(): bool
    {
        return in_array($this->status, ['pending', 'processing'], true);
    }

    public static function formatSeconds(?int $seconds): ?string
    {
        if ($seconds === null || $seconds < 0) {
            return null;
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return $hours > 0
            ? sprintf('%d:%02d:%02d', $hours, $minutes, $secs)
            : sprintf('%02d:%02d', $minutes, $secs);
    }
}
