<?php

namespace App\Livewire\Concerns;

use App\Jobs\GenerateAiVideoReview;
use App\Models\Demo;
use App\Models\DemoAiReview;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

trait HandlesDemoAiReview
{
    public string $aiReviewFocus = 'general';

    public ?string $aiReviewError = null;

    public function canRunAiReview(?Demo $demo = null): bool
    {
        $demo ??= $this->form->demoModel ?? null;
        if (! $demo) {
            return false;
        }

        $userId = Auth::id();
        if (! $userId) {
            return false;
        }

        return $demo->user_id === $userId
            || ($demo->song && $demo->song->isEditableBy($userId));
    }

    public function aiReviewConfigured(): bool
    {
        return trim((string) config('services.gemini.api_key', '')) !== '';
    }

    public function aiReviewDailyLimit(): int
    {
        return max(1, (int) config('services.gemini.daily_limit_per_user', 3));
    }

    public function remainingAiReviewsToday(): int
    {
        $userId = Auth::id();
        if (! $userId) {
            return 0;
        }

        $used = DemoAiReview::query()
            ->where('requested_by_user_id', $userId)
            ->where('created_at', '>=', now()->startOfDay())
            ->where('status', '!=', 'failed')
            ->count();

        return max(0, $this->aiReviewDailyLimit() - $used);
    }

    public function latestAiReview(): ?DemoAiReview
    {
        $demo = $this->form->demoModel ?? null;
        if (! $demo) {
            return null;
        }

        return $demo->latestAiReview()->first();
    }

    public function requestAiReview(): void
    {
        $this->aiReviewError = null;

        $demo = $this->form->demoModel ?? null;
        abort_unless($this->canRunAiReview($demo), 403);

        if (! $this->aiReviewConfigured()) {
            $this->aiReviewError = __('demo.ai_not_configured');

            return;
        }

        $this->validate([
            'aiReviewFocus' => ['required', 'string', 'in:general,hook_pacing,audio_visual'],
        ]);

        $inProgress = DemoAiReview::query()
            ->where('demo_id', $demo->id)
            ->whereIn('status', ['pending', 'processing'])
            ->exists();

        if ($inProgress) {
            $this->aiReviewError = __('demo.ai_already_running');

            return;
        }

        $maxDuration = max(60, (int) config('services.gemini.max_duration_seconds', 900));
        if ($demo->duration_seconds !== null && $demo->duration_seconds > $maxDuration) {
            $this->aiReviewError = __('demo.ai_duration_exceeded', [
                'minutes' => (int) floor($maxDuration / 60),
            ]);

            return;
        }

        if ($this->remainingAiReviewsToday() <= 0) {
            $this->aiReviewError = __('demo.ai_daily_limit_reached', [
                'limit' => $this->aiReviewDailyLimit(),
            ]);

            return;
        }

        $review = DemoAiReview::create([
            'demo_id' => $demo->id,
            'requested_by_user_id' => Auth::id(),
            'status' => 'pending',
            'focus' => $this->aiReviewFocus,
            'locale' => App::isLocale('en') ? 'en' : 'ja',
        ]);

        GenerateAiVideoReview::dispatch($review->id);
    }

    public function quoteAiSuggestion(int $seconds, string $title, string $detail): void
    {
        $this->timestampSeconds = max(0, $seconds);
        $prefix = App::isLocale('en') ? '[AI Suggestion]' : '[AI提案]';
        $this->form->comment = trim("{$prefix} {$title}\n{$detail}");
    }
}
