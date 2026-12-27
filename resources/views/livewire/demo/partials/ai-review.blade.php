@php
    $latestAiReview = $this->latestAiReview();
    $canRunAi = $this->canRunAiReview($cut);
    $aiConfigured = $this->aiReviewConfigured();
    $isPollingAi = $latestAiReview?->isInProgress() ?? false;
@endphp

@if($canRunAi || ($latestAiReview && $latestAiReview->status === 'completed'))
    <div
        class="mt-6 rounded-xl border border-indigo-200 bg-white p-5 shadow-xs dark:border-indigo-900/60 dark:bg-zinc-900"
        @if($isPollingAi) wire:poll.4s @endif
    >
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        {{ __('demo.ai_review_title') }}
                    </h2>
                    <span class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 dark:bg-indigo-900/50 dark:text-indigo-200">
                        Beta · Gemini AI
                    </span>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-zinc-400">
                    {{ __('demo.ai_review_subtitle') }}
                </p>
            </div>

            @if($canRunAi && $aiConfigured)
                <div class="flex flex-wrap items-center gap-2">
                    <select
                        wire:model="aiReviewFocus"
                        aria-label="{{ __('demo.ai_focus_label') }}"
                        @disabled($isPollingAi)
                        class="rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-xs text-gray-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"
                    >
                        <option value="general">{{ __('demo.ai_focus_general') }}</option>
                        <option value="hook_pacing">{{ __('demo.ai_focus_hook_pacing') }}</option>
                        <option value="audio_visual">{{ __('demo.ai_focus_audio_visual') }}</option>
                    </select>

                    <flux:button
                        type="button"
                        variant="primary"
                        size="sm"
                        wire:click="requestAiReview"
                        wire:loading.attr="disabled"
                        :disabled="$isPollingAi"
                    >
                        {{ $isPollingAi ? __('demo.ai_running') : ($latestAiReview ? __('demo.ai_rerun_button') : __('demo.ai_run_button')) }}
                    </flux:button>
                </div>
            @endif
        </div>

        @if($canRunAi && $aiConfigured)
            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500 dark:text-zinc-400">
                <span>{{ __('demo.ai_privacy_notice') }}</span>
                <span class="font-medium text-gray-600 dark:text-zinc-300">
                    {{ __('demo.ai_remaining_quota', ['remaining' => $this->remainingAiReviewsToday(), 'limit' => $this->aiReviewDailyLimit()]) }}
                </span>
            </div>
        @endif

        @if($aiReviewError)
            <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300" role="alert">
                {{ $aiReviewError }}
            </div>
        @endif

        @if($isPollingAi)
            <div class="mt-4 flex items-center gap-3 rounded-lg border border-indigo-100 bg-indigo-50 p-4 text-sm text-indigo-800 dark:border-indigo-900/40 dark:bg-indigo-950/40 dark:text-indigo-200">
                <svg class="size-5 animate-spin text-indigo-600 dark:text-indigo-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>{{ __('demo.ai_analyzing_notice') }}</span>
            </div>
        @elseif($latestAiReview && $latestAiReview->status === 'failed')
            <div class="mt-4 rounded-lg bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300" role="alert">
                {{ $latestAiReview->error_message ?: __('demo.ai_failed_generic') }}
            </div>
        @elseif($latestAiReview && $latestAiReview->status === 'completed')
            <div class="mt-4 space-y-5 border-t border-gray-200 pt-4 dark:border-zinc-700">
                <div class="flex flex-wrap items-start gap-4">
                    @if($latestAiReview->overall_score !== null)
                        <div class="flex flex-col items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2.5 text-center dark:border-indigo-800 dark:bg-indigo-950/50">
                            <span class="text-xs font-medium text-indigo-700 dark:text-indigo-300">{{ __('demo.ai_score_label') }}</span>
                            <span class="text-2xl font-extrabold text-indigo-900 dark:text-white">
                                {{ $latestAiReview->overall_score }}<span class="text-xs font-normal text-indigo-600 dark:text-indigo-300"> / 100</span>
                            </span>
                        </div>
                    @endif

                    <div class="min-w-0 flex-1 space-y-2">
                        <p class="text-sm leading-relaxed text-gray-800 dark:text-zinc-200">
                            {{ $latestAiReview->summary }}
                        </p>
                        @if($latestAiReview->completed_at)
                            <p class="text-xs text-gray-400 dark:text-zinc-500">
                                {{ $latestAiReview->completed_at->diffForHumans() }} · {{ $latestAiReview->model }}
                            </p>
                        @endif
                    </div>
                </div>

                @if(! empty($latestAiReview->strengths))
                    <div class="rounded-lg bg-emerald-50 p-4 dark:bg-emerald-950/30">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">
                            {{ __('demo.ai_strengths_title') }}
                        </h3>
                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-emerald-900 dark:text-emerald-100">
                            @foreach($latestAiReview->strengths as $strength)
                                <li>{{ $strength }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(! empty($latestAiReview->suggestions))
                    <div class="space-y-2.5">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-gray-600 dark:text-zinc-300">
                            {{ __('demo.ai_suggestions_title') }}
                        </h3>
                        <div class="space-y-2.5">
                            @foreach($latestAiReview->suggestions as $idx => $item)
                                @php
                                    $ts = (int) ($item['timestamp_seconds'] ?? 0);
                                    $tsLabel = \App\Models\DemoAiReview::formatSeconds($ts) ?? '00:00';
                                    $priority = $item['priority'] ?? 'medium';
                                    $priorityClass = match ($priority) {
                                        'high' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                                        'low' => 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300',
                                        default => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                                    };
                                    $priorityText = __('demo.ai_priority_' . $priority);
                                @endphp
                                <div wire:key="ai-sug-{{ $latestAiReview->id }}-{{ $idx }}" class="rounded-lg border border-gray-200 bg-gray-50 p-3.5 dark:border-zinc-700 dark:bg-zinc-800/60">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <button
                                                type="button"
                                                x-on:click="seekTo({{ $ts }})"
                                                class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-200 dark:bg-indigo-900/60 dark:text-indigo-200"
                                            >
                                                &#9654; {{ $tsLabel }}
                                            </button>
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $priorityClass }}">
                                                {{ $priorityText }}
                                            </span>
                                            @if(! empty($item['category']))
                                                <span class="rounded bg-white px-2 py-0.5 text-xs font-medium text-gray-600 ring-1 ring-gray-200 dark:bg-zinc-900 dark:text-zinc-300 dark:ring-zinc-700">
                                                    {{ $item['category'] }}
                                                </span>
                                            @endif
                                            <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $item['title'] ?? '' }}
                                            </span>
                                        </div>

                                        <button
                                            type="button"
                                            wire:click="quoteAiSuggestion({{ $ts }}, {{ \Illuminate\Support\Js::from($item['title'] ?? '') }}, {{ \Illuminate\Support\Js::from($item['detail'] ?? '') }})"
                                            class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                                        >
                                            {{ __('demo.ai_quote_to_comment') }}
                                        </button>
                                    </div>
                                    @if(! empty($item['detail']))
                                        <p class="mt-2 text-sm leading-relaxed text-gray-700 dark:text-zinc-300">
                                            {{ $item['detail'] }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endif
