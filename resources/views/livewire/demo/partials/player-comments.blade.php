<section
    class="w-full"
    x-data="{
        playbackRate: 1,
        captureTime() {
            const media = this.$refs.mediaPlayer;
            if (!media) return;
            this.$wire.set('timestampSeconds', Math.floor(media.currentTime || 0));
        },
        seekTo(seconds) {
            const media = this.$refs.mediaPlayer;
            if (!media) return;
            const doSeek = () => {
                media.currentTime = seconds;
                media.play().catch(() => {});
            };
            if (media.readyState >= 1) {
                doSeek();
            } else {
                media.addEventListener('loadedmetadata', doSeek, { once: true });
                media.load();
            }
        },
        stepBy(delta) {
            const media = this.$refs.mediaPlayer;
            if (!media) return;
            const next = Math.max(0, (media.currentTime || 0) + delta);
            media.currentTime = Number.isFinite(media.duration) ? Math.min(media.duration, next) : next;
        },
        setRate(rate) {
            this.playbackRate = rate;
            if (this.$refs.mediaPlayer) {
                this.$refs.mediaPlayer.playbackRate = rate;
            }
        },
        handleShortcut(event) {
            const tag = event.target?.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || event.target?.isContentEditable) {
                return;
            }
            const media = this.$refs.mediaPlayer;
            if (!media) return;

            if (event.key === 'j' || event.key === 'J') {
                event.preventDefault();
                this.stepBy(-5);
            } else if (event.key === 'l' || event.key === 'L') {
                event.preventDefault();
                this.stepBy(5);
            } else if (event.key === 'k' || event.key === 'K') {
                event.preventDefault();
                media.paused ? media.play().catch(() => {}) : media.pause();
            } else if (event.key === ',' && media.paused) {
                event.preventDefault();
                this.stepBy(-1 / 30);
            } else if (event.key === '.' && media.paused) {
                event.preventDefault();
                this.stepBy(1 / 30);
            }
        }
    }"
    x-on:keydown.window="handleShortcut($event)"
>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('demo.title') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    @php
        $cut = $form->demoModel;
        $isAudio = $cut?->isAudioOnly() ?? false;
    @endphp

    <div class="w-full">
        <div class="flow-root">
            <div class="overflow-x-auto">
                <div class="max-w-4xl align-middle">
                    <div class="space-y-4">
                        <div class="space-y-1">
                            <p class="block text-sm font-medium text-gray-900 dark:text-white">
                                {{ __('demo.songname') }} : {{ $form->song_name }}
                            </p>
                            <p class="flex flex-wrap items-center gap-2 text-sm font-medium text-gray-900 dark:text-white">
                                <span>{{ __('demo.demoname') }} : {{ $form->demo_name }}</span>
                                @if($cut?->is_pinned)
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                                        {{ __('song.pinned') }}
                                    </span>
                                @endif
                                @if($cut?->formattedResolution())
                                    <span class="inline-flex items-center rounded-full bg-zinc-200 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-700 dark:text-zinc-200">
                                        {{ $cut->formattedResolution() }}
                                    </span>
                                @endif
                                @if($cut?->formattedDuration())
                                    <span class="inline-flex items-center rounded-full bg-zinc-200 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-700 dark:text-zinc-200">
                                        {{ $cut->formattedDuration() }}
                                    </span>
                                @endif
                                @if($cut?->formattedFileSize())
                                    <span class="inline-flex items-center rounded-full bg-zinc-200 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-700 dark:text-zinc-200">
                                        {{ $cut->formattedFileSize() }}
                                    </span>
                                @endif
                                @if(in_array($cut?->transcode_status, ['pending', 'processing'], true))
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                        {{ __('demo.processing_preview') }}
                                    </span>
                                @endif
                            </p>
                            @if($form->description)
                                <p class="block text-sm text-gray-700 dark:text-gray-300">
                                    {{ __('demo.description') }} : {{ $form->description }}
                                </p>
                            @endif
                        </div>

                        @if(! empty($allowCutEdit))
                            <form wire:submit="updateCut" class="rounded-lg border border-zinc-200 bg-white p-4 shadow-xs dark:border-zinc-700 dark:bg-zinc-800/60">
                                <div class="grid gap-3 sm:grid-cols-12 sm:items-end">
                                    <div class="sm:col-span-5">
                                        <flux:input wire:model="form.demo_name" :label="__('demo.demoname')" type="text" required />
                                    </div>
                                    <div class="sm:col-span-5">
                                        <flux:input wire:model="form.description" :label="__('demo.description')" type="text" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <flux:button variant="primary" type="submit" class="w-full">{{ __('demo.save') }}</flux:button>
                                    </div>
                                </div>
                                @error('form.demo_name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @error('form.description')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @if(session('cut_updated'))
                                    <p class="mt-2 text-sm font-medium text-emerald-600 dark:text-emerald-400">{{ session('cut_updated') }}</p>
                                @endif
                            </form>
                        @endif

                        <div wire:ignore class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900">
                            @if($isAudio)
                                <audio
                                    x-ref="mediaPlayer"
                                    id="demo-video-player"
                                    controls
                                    preload="metadata"
                                    class="w-full"
                                    src="{{ route('demos.play', $form->demo_id) }}"
                                ></audio>
                            @else
                                <video
                                    x-ref="mediaPlayer"
                                    id="demo-video-player"
                                    controls
                                    playsinline
                                    preload="metadata"
                                    class="w-full max-h-[70vh] rounded bg-black"
                                    src="{{ route('demos.play', $form->demo_id) }}"
                                    @if($cut?->thumbnail_path)
                                        poster="{{ route('demos.thumbnail', $form->demo_id) }}"
                                    @endif
                                ></video>
                            @endif

                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" x-on:click="stepBy(-5)" class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200">
                                        -5s
                                    </button>
                                    <button type="button" x-on:click="stepBy(-1 / 30)" class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200">
                                        -1f
                                    </button>
                                    <button type="button" x-on:click="stepBy(1 / 30)" class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200">
                                        +1f
                                    </button>
                                    <button type="button" x-on:click="stepBy(5)" class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200">
                                        +5s
                                    </button>

                                    <span class="mx-1 text-xs text-zinc-400">|</span>

                                    <template x-for="rate in [0.75, 1, 1.25, 1.5, 2]" :key="rate">
                                        <button
                                            type="button"
                                            x-on:click="setRate(rate)"
                                            :class="playbackRate === rate ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-zinc-700 border-zinc-300 hover:bg-zinc-100 dark:bg-zinc-800 dark:text-zinc-200 dark:border-zinc-600'"
                                            class="rounded border px-2 py-1 text-xs font-medium"
                                            x-text="rate + 'x'"
                                        ></button>
                                    </template>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="hidden text-xs text-zinc-500 sm:inline">{{ __('demo.shortcuts_hint') }}</span>
                                    <a
                                        href="{{ route('demos.play', $form->demo_id) }}"
                                        class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                                        target="_blank"
                                    >
                                        {{ __('demo.open_audio') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('livewire.demo.partials.ai-review')

                    <form method="POST" wire:submit="addComment" role="form" enctype="multipart/form-data">
                        {{ method_field('PATCH') }}
                        @csrf
                        <div class="max-w-2xl py-6 align-middle">
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-5 sm:mt-0 space-y-4">
                                <flux:textarea wire:model="form.comment" type="text" placeholder="{{ __('demo.comment') }}" rows="4" cols="50" />
                                @error('form.comment')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="flex flex-wrap items-center gap-3">
                                    <flux:button type="button" variant="outline" size="sm" x-on:click="captureTime()">
                                        {{ __('demo.pin_time') }}
                                    </flux:button>

                                    @if($this->formattedTimestampInput() !== null)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                            <span>&#64; {{ $this->formattedTimestampInput() }}</span>
                                            <button
                                                type="button"
                                                wire:click="$set('timestampSeconds', null)"
                                                class="ml-1 text-blue-600 hover:text-blue-900 dark:text-blue-300 dark:hover:text-white"
                                                title="{{ __('demo.clear_time') }}"
                                            >&times;</button>
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <flux:button variant="primary" type="submit">{{ __('demo.addcomment') }}</flux:button>
                                    <flux:button variant="filled" :href="$backUrl">{{ __('demo.back') }}</flux:button>
                                </div>
                            </dd>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @php
        $counts = $this->commentCounts();
        $exportIncludeResolved = $commentFilter === 'unresolved' ? 0 : 1;
    @endphp

    <div class="flow-root">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <button
                    type="button"
                    wire:click="setCommentFilter('all')"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $commentFilter === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300' }}"
                >
                    {{ __('demo.filter_all') }} ({{ $counts['all'] }})
                </button>
                <button
                    type="button"
                    wire:click="setCommentFilter('unresolved')"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $commentFilter === 'unresolved' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 dark:bg-amber-950/40 dark:text-amber-300' }}"
                >
                    {{ __('demo.filter_unresolved') }} ({{ $counts['unresolved'] }})
                </button>
                <button
                    type="button"
                    wire:click="setCommentFilter('resolved')"
                    class="rounded-full px-3 py-1 text-xs font-semibold transition {{ $commentFilter === 'resolved' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300' }}"
                >
                    {{ __('demo.filter_resolved') }} ({{ $counts['resolved'] }})
                </button>
            </div>

            @if($counts['all'] > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('demo.export_markers_label') }}:</span>
                    <a
                        href="{{ route('demos.markers', ['demo' => $form->demo_id, 'format' => 'premiere', 'include_resolved' => $exportIncludeResolved]) }}"
                        class="inline-flex items-center rounded-md border border-zinc-300 bg-white px-2.5 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200"
                        title="{{ __('demo.export_premiere_hint') }}"
                    >
                        Premiere CSV
                    </a>
                    <a
                        href="{{ route('demos.markers', ['demo' => $form->demo_id, 'format' => 'davinci', 'include_resolved' => $exportIncludeResolved]) }}"
                        class="inline-flex items-center rounded-md border border-zinc-300 bg-white px-2.5 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-200"
                        title="{{ __('demo.export_davinci_hint') }}"
                    >
                        DaVinci EDL
                    </a>
                </div>
            @endif
        </div>

        <div class="inline-block min-w-full py-2 align-middle">
            <table class="w-full divide-y divide-gray-300">
                <thead>
                <tr>
                    <th scope="col" class="py-3 pl-3 pr-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        {{ __('demo.status') }}
                    </th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        {{ __('demo.comment') }}
                    </th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.member') }}</th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.updatedate') }}</th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($comments as $comment)
                    @php
                        $isResolved = $comment->isResolved();
                        $canResolve = $this->canResolveComment($comment);
                    @endphp
                    <tr class="even:bg-gray-50 {{ $isResolved ? 'opacity-70' : '' }}" wire:key="comment-{{ $comment->id }}">
                        <td class="whitespace-nowrap py-4 pl-3 pr-2 text-xs">
                            @if($canResolve)
                                <button
                                    type="button"
                                    wire:click="toggleCommentResolved({{ $comment->id }})"
                                    class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold transition {{ $isResolved ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-zinc-100 text-zinc-700 hover:bg-amber-100 hover:text-amber-900' }}"
                                    title="{{ $isResolved ? __('demo.mark_unresolved') : __('demo.mark_resolved') }}"
                                >
                                    <span>{{ $isResolved ? '✓' : '○' }}</span>
                                    <span>{{ $isResolved ? __('demo.status_resolved') : __('demo.status_unresolved') }}</span>
                                </button>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold {{ $isResolved ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                                    <span>{{ $isResolved ? '✓' : '○' }}</span>
                                    <span>{{ $isResolved ? __('demo.status_resolved') : __('demo.status_unresolved') }}</span>
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-normal break-words px-3 py-4 text-sm text-gray-700">
                            @if($comment->formattedTimestamp() !== null)
                                <button
                                    type="button"
                                    x-on:click="seekTo({{ $comment->timestamp_seconds }})"
                                    class="mr-2 inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-200"
                                >
                                    &#9654; {{ $comment->formattedTimestamp() }}
                                </button>
                            @endif
                            <span class="{{ $isResolved ? 'line-through text-gray-400' : '' }}">
                                {!! nl2br(e($comment->comment)) !!}
                            </span>
                            @if($isResolved && $comment->resolvedBy)
                                <span class="mt-1 block text-xs text-emerald-700">
                                    {{ __('demo.resolved_by', ['name' => $comment->resolvedBy->name]) }}
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->user?->name }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            @if($comment->user_id === Auth::Id())
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="commentDelete({{ $comment->id }})"
                                    wire:confirm="{{ __('demo.deletecommentconfirm') }}"
                                >
                                    {{ __('demo.delete') }}
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-400">
                            {{ __('demo.no_comments_match') }}
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
