<?php

namespace App\Jobs;

use App\Models\DemoAiReview;
use App\Services\GeminiVideoReviewService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class GenerateAiVideoReview implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(public int $reviewId) {}

    public function handle(GeminiVideoReviewService $service): void
    {
        $review = DemoAiReview::with('demo')->find($this->reviewId);

        if (! $review || ! $review->demo) {
            return;
        }

        $review->update([
            'status' => 'processing',
            'error_message' => null,
        ]);

        try {
            $result = $service->review($review->demo, $review->focus, $review->locale);

            $review->update([
                'status' => 'completed',
                'model' => $result['model'],
                'overall_score' => $result['overall_score'],
                'summary' => $result['summary'],
                'strengths' => $result['strengths'],
                'suggestions' => $result['suggestions'],
                'error_message' => null,
                'completed_at' => now(),
            ]);
        } catch (\Throwable $th) {
            Log::warning('AI video review job failed.', [
                'review_id' => $review->id,
                'demo_id' => $review->demo_id,
                'error' => $th->getMessage(),
            ]);

            $isRateLimited = str_contains($th->getMessage(), 'RATE_LIMIT') || str_contains($th->getMessage(), 'HTTP 429');
            $friendlyMessage = $review->locale === 'ja'
                ? ($isRateLimited
                    ? '現在Gemini APIの利用制限に達しています。少し時間をおいて再度お試しください。'
                    : 'AIレビューの生成中にエラーが発生しました。時間をおいて再度お試しください。')
                : ($isRateLimited
                    ? 'Gemini API rate limit reached. Please try again in a few moments.'
                    : 'AI review failed while analyzing the video. Please try again later.');

            $review->update([
                'status' => 'failed',
                'error_message' => $friendlyMessage,
            ]);
        }
    }
}
