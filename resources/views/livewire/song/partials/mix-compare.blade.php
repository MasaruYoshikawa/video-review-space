@if($demos->count() >= 2)
    @php
        $compareTracks = $demos->map(fn ($d) => [
            'id' => (string) $d->id,
            'name' => $d->demo_name . ($d->is_pinned ? ' ★' : ''),
            'url' => route('demos.play', $d->id),
            'poster' => $d->thumbnail_path ? route('demos.thumbnail', $d->id) : '',
            'is_audio' => $d->isAudioOnly(),
        ])->values();
    @endphp

    <div
        wire:key="mix-compare-{{ $demos->pluck('id')->implode('-') }}"
        x-data="{
            tracks: @js($compareTracks),
            trackA: '{{ $compareTracks[0]['id'] }}',
            trackB: '{{ $compareTracks[1]['id'] }}',
            active: 'A',
            viewMode: 'side-by-side',
            syncPosition: true,
            bothPlaying: false,
            trackFor(id) {
                return this.tracks.find((t) => t.id === String(id)) || this.tracks[0];
            },
            urlFor(id) {
                return this.trackFor(id)?.url || '';
            },
            posterFor(id) {
                return this.trackFor(id)?.poster || '';
            },
            togglePlayBoth() {
                const a = this.$refs.playerA;
                const b = this.$refs.playerB;
                if (!a || !b) return;

                if (!a.paused || !b.paused) {
                    a.pause();
                    b.pause();
                    this.bothPlaying = false;
                    return;
                }

                if (this.syncPosition) {
                    const targetTime = a.currentTime || 0;
                    if (!Number.isNaN(targetTime)) {
                        b.currentTime = targetTime;
                    }
                }

                a.play().catch(() => {});
                b.play().catch(() => {});
                this.bothPlaying = true;
            },
            syncBToA() {
                const a = this.$refs.playerA;
                const b = this.$refs.playerB;
                if (!a || !b) return;
                b.currentTime = a.currentTime || 0;
            },
            switchAB() {
                const a = this.$refs.playerA;
                const b = this.$refs.playerB;
                if (!a || !b) return;

                let from = this.active === 'A' ? a : b;
                let to = this.active === 'A' ? b : a;
                let next = this.active === 'A' ? 'B' : 'A';

                if (!b.paused && a.paused) {
                    from = b;
                    to = a;
                    next = 'A';
                } else if (!a.paused && b.paused) {
                    from = a;
                    to = b;
                    next = 'B';
                }

                const time = from.currentTime || 0;
                from.pause();
                this.active = next;
                this.bothPlaying = false;

                const startTarget = () => {
                    if (this.syncPosition && !Number.isNaN(time)) {
                        to.currentTime = time;
                    }
                    to.play().catch(() => {});
                };

                if (to.readyState >= 1) {
                    startTarget();
                } else {
                    to.addEventListener('loadedmetadata', startTarget, { once: true });
                    to.load();
                }
            }
        }"
        class="mt-6 rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-900"
    >
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">{{ __('song.compare_title') }}</h3>

            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex rounded-md border border-zinc-300 bg-white p-0.5 text-xs dark:border-zinc-600 dark:bg-zinc-800">
                    <button
                        type="button"
                        x-on:click="viewMode = 'side-by-side'"
                        :class="viewMode === 'side-by-side' ? 'bg-blue-600 text-white' : 'text-zinc-700 dark:text-zinc-300'"
                        class="rounded px-2.5 py-1 font-medium"
                    >
                        {{ __('song.compare_side_by_side') }}
                    </button>
                    <button
                        type="button"
                        x-on:click="viewMode = 'toggle'"
                        :class="viewMode === 'toggle' ? 'bg-blue-600 text-white' : 'text-zinc-700 dark:text-zinc-300'"
                        class="rounded px-2.5 py-1 font-medium"
                    >
                        {{ __('song.compare_toggle_mode') }}
                    </button>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" x-model="syncPosition" class="rounded border-zinc-300 text-blue-600 focus:ring-blue-500" />
                    <span>{{ __('song.sync_position') }}</span>
                </label>

                <template x-if="viewMode === 'side-by-side'">
                    <div class="flex items-center gap-2">
                        <flux:button type="button" variant="outline" size="sm" x-on:click="syncBToA()">
                            {{ __('song.sync_b_to_a') }}
                        </flux:button>
                        <flux:button type="button" variant="primary" size="sm" x-on:click="togglePlayBoth()">
                            <span x-text="bothPlaying ? '{{ __('song.pause_both') }}' : '{{ __('song.play_both') }}'"></span>
                        </flux:button>
                    </div>
                </template>

                <flux:button type="button" variant="primary" size="sm" x-on:click="switchAB()">
                    {{ __('song.switch_ab') }}
                </flux:button>
            </div>
        </div>

        <div class="grid gap-4" :class="viewMode === 'side-by-side' ? 'md:grid-cols-2' : 'grid-cols-1'">
            <div
                x-show="viewMode === 'side-by-side' || active === 'A'"
                class="rounded-md border bg-white p-3 dark:bg-zinc-800"
                :class="active === 'A' ? 'border-blue-500 ring-1 ring-blue-500' : 'border-zinc-200 dark:border-zinc-700'"
            >
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase text-blue-700 dark:text-blue-400">{{ __('song.track_a') }}</span>
                    <select
                        x-model="trackA"
                        x-on:change="$refs.playerA.pause(); $nextTick(() => $refs.playerA.load())"
                        class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                    >
                        <template x-for="t in tracks" :key="'a-' + t.id">
                            <option :value="t.id" x-text="t.name" :selected="t.id === trackA"></option>
                        </template>
                    </select>
                </div>
                <video
                    x-ref="playerA"
                    controls
                    playsinline
                    preload="metadata"
                    class="w-full aspect-video rounded bg-black"
                    :src="urlFor(trackA)"
                    :poster="posterFor(trackA)"
                    x-on:play="active = 'A'; if (viewMode === 'toggle') { $refs.playerB.pause(); }"
                ></video>
            </div>

            <div
                x-show="viewMode === 'side-by-side' || active === 'B'"
                class="rounded-md border bg-white p-3 dark:bg-zinc-800"
                :class="active === 'B' ? 'border-indigo-500 ring-1 ring-indigo-500' : 'border-zinc-200 dark:border-zinc-700'"
            >
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase text-indigo-700 dark:text-indigo-400">{{ __('song.track_b') }}</span>
                    <select
                        x-model="trackB"
                        x-on:change="$refs.playerB.pause(); $nextTick(() => $refs.playerB.load())"
                        class="rounded border border-zinc-300 bg-white px-2 py-1 text-xs text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                    >
                        <template x-for="t in tracks" :key="'b-' + t.id">
                            <option :value="t.id" x-text="t.name" :selected="t.id === trackB"></option>
                        </template>
                    </select>
                </div>
                <video
                    x-ref="playerB"
                    controls
                    playsinline
                    preload="metadata"
                    class="w-full aspect-video rounded bg-black"
                    :src="urlFor(trackB)"
                    :poster="posterFor(trackB)"
                    x-on:play="active = 'B'; if (viewMode === 'toggle') { $refs.playerA.pause(); }"
                ></video>
            </div>
        </div>
    </div>
@endif
