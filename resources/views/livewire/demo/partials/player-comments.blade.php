<section
    class="w-full"
    x-data="{
        playbackRate: 1,
        drawMode: false,
        drawTool: 'arrow',
        drawColor: '#ef4444',
        isDrawing: false,
        draftShapes: [],
        activeShape: null,
        viewingShapes: null,
        canvasBox: { left: 0, top: 0, width: 0, height: 0 },
        init() {
            this.$nextTick(() => {
                const media = this.$refs.mediaPlayer;
                if (!media || media.tagName !== 'VIDEO') return;
                const sync = () => this.syncCanvasSize();
                media.addEventListener('loadedmetadata', sync);
                media.addEventListener('play', () => {
                    if (this.drawMode) this.drawMode = false;
                    if (this.viewingShapes) {
                        this.viewingShapes = null;
                        this.redrawCanvas();
                    }
                });
                window.addEventListener('resize', sync);
                if (typeof ResizeObserver !== 'undefined') {
                    new ResizeObserver(sync).observe(media);
                }
                sync();
            });
        },
        syncCanvasSize() {
            const media = this.$refs.mediaPlayer;
            const canvas = this.$refs.annotationCanvas;
            if (!media || !canvas || media.tagName !== 'VIDEO') return;

            const cw = media.clientWidth || 0;
            const ch = media.clientHeight || 0;
            if (cw <= 0 || ch <= 0) return;

            const vw = media.videoWidth || cw;
            const vh = media.videoHeight || ch;
            const videoRatio = vw / vh;
            const elemRatio = cw / ch;

            let rw = cw, rh = ch, rx = 0, ry = 0;
            if (elemRatio > videoRatio) {
                rh = ch;
                rw = ch * videoRatio;
                rx = (cw - rw) / 2;
            } else {
                rw = cw;
                rh = cw / videoRatio;
                ry = (ch - rh) / 2;
            }

            this.canvasBox = { left: rx, top: ry, width: rw, height: rh };
            const dpr = window.devicePixelRatio || 1;
            canvas.style.left = rx + 'px';
            canvas.style.top = ry + 'px';
            canvas.style.width = rw + 'px';
            canvas.style.height = rh + 'px';
            canvas.width = Math.max(1, Math.round(rw * dpr));
            canvas.height = Math.max(1, Math.round(rh * dpr));
            this.redrawCanvas();
        },
        toggleDrawMode() {
            const media = this.$refs.mediaPlayer;
            if (!media || media.tagName !== 'VIDEO') return;

            this.drawMode = !this.drawMode;
            if (this.drawMode) {
                this.viewingShapes = null;
                media.pause();
                this.$wire.set('timestampSeconds', Math.floor(media.currentTime || 0));
                this.syncCanvasSize();
            }
            this.redrawCanvas();
        },
        normalizedPoint(event) {
            const canvas = this.$refs.annotationCanvas;
            const rect = canvas.getBoundingClientRect();
            const x = Math.max(0, Math.min(1, (event.clientX - rect.left) / (rect.width || 1)));
            const y = Math.max(0, Math.min(1, (event.clientY - rect.top) / (rect.height || 1)));
            return [Number(x.toFixed(4)), Number(y.toFixed(4))];
        },
        onPointerDown(event) {
            if (!this.drawMode) return;
            event.preventDefault();
            const canvas = this.$refs.annotationCanvas;
            if (canvas.setPointerCapture) {
                try { canvas.setPointerCapture(event.pointerId); } catch (_) {}
            }
            const [x, y] = this.normalizedPoint(event);
            this.isDrawing = true;
            if (this.drawTool === 'freehand') {
                this.activeShape = { type: 'freehand', color: this.drawColor, width: 0.0055, points: [[x, y]] };
            } else {
                this.activeShape = { type: this.drawTool, color: this.drawColor, width: 0.0055, x1: x, y1: y, x2: x, y2: y };
            }
            this.redrawCanvas();
        },
        onPointerMove(event) {
            if (!this.isDrawing || !this.activeShape) return;
            event.preventDefault();
            const [x, y] = this.normalizedPoint(event);
            if (this.activeShape.type === 'freehand') {
                const pts = this.activeShape.points;
                const last = pts[pts.length - 1];
                const dist = Math.hypot(x - last[0], y - last[1]);
                if (dist >= 0.004 && pts.length < 380) {
                    pts.push([x, y]);
                }
            } else {
                this.activeShape.x2 = x;
                this.activeShape.y2 = y;
            }
            this.redrawCanvas();
        },
        onPointerUp(event) {
            if (!this.isDrawing || !this.activeShape) return;
            this.isDrawing = false;
            const s = this.activeShape;
            this.activeShape = null;

            const isValid = s.type === 'freehand'
                ? s.points.length >= 2
                : Math.hypot((s.x2 - s.x1), (s.y2 - s.y1)) >= 0.01;

            if (isValid && this.draftShapes.length < 30) {
                this.draftShapes.push(s);
                this.syncPayloadToWire();
            }
            this.redrawCanvas();
        },
        undoShape() {
            if (this.draftShapes.length === 0) return;
            this.draftShapes.pop();
            this.syncPayloadToWire();
            this.redrawCanvas();
        },
        clearDraftAnnotation() {
            this.draftShapes = [];
            this.activeShape = null;
            this.isDrawing = false;
            this.drawMode = false;
            this.syncPayloadToWire();
            this.redrawCanvas();
        },
        clearViewingAnnotation() {
            this.viewingShapes = null;
            this.redrawCanvas();
        },
        syncPayloadToWire() {
            const payload = this.draftShapes.length > 0
                ? JSON.stringify({ shapes: this.draftShapes })
                : null;
            this.$wire.set('annotationPayload', payload);
        },
        showSavedAnnotation(seconds, annotation) {
            const media = this.$refs.mediaPlayer;
            this.drawMode = false;
            this.viewingShapes = (annotation && Array.isArray(annotation.shapes)) ? annotation.shapes : null;

            if (media) {
                media.scrollIntoView({ behavior: 'smooth', block: 'center' });
                const applySeek = () => {
                    if (typeof seconds === 'number' && !Number.isNaN(seconds)) {
                        media.currentTime = seconds;
                    }
                    media.pause();
                    this.syncCanvasSize();
                    this.redrawCanvas();
                };
                if (media.readyState >= 1) {
                    applySeek();
                } else {
                    media.addEventListener('loadedmetadata', applySeek, { once: true });
                    media.load();
                }
            }
        },
        redrawCanvas() {
            const canvas = this.$refs.annotationCanvas;
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const shapesToRender = this.viewingShapes
                ? this.viewingShapes
                : (this.activeShape ? [...this.draftShapes, this.activeShape] : this.draftShapes);

            if (!shapesToRender || shapesToRender.length === 0) return;

            const w = canvas.width;
            const h = canvas.height;

            const drawOne = (shape) => {
                const lw = Math.max(2, (shape.width || 0.0055) * w);
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.strokeStyle = shape.color || '#ef4444';
                ctx.fillStyle = shape.color || '#ef4444';
                ctx.lineWidth = lw;
                ctx.shadowColor = 'rgba(0,0,0,0.65)';
                ctx.shadowBlur = Math.max(2, lw * 0.8);

                if (shape.type === 'freehand' && Array.isArray(shape.points) && shape.points.length >= 2) {
                    ctx.beginPath();
                    ctx.moveTo(shape.points[0][0] * w, shape.points[0][1] * h);
                    for (let i = 1; i < shape.points.length; i++) {
                        ctx.lineTo(shape.points[i][0] * w, shape.points[i][1] * h);
                    }
                    ctx.stroke();
                } else if (shape.type === 'rect') {
                    const x = Math.min(shape.x1, shape.x2) * w;
                    const y = Math.min(shape.y1, shape.y2) * h;
                    const rw = Math.abs(shape.x2 - shape.x1) * w;
                    const rh = Math.abs(shape.y2 - shape.y1) * h;
                    ctx.strokeRect(x, y, rw, rh);
                } else if (shape.type === 'circle') {
                    const cx = ((shape.x1 + shape.x2) / 2) * w;
                    const cy = ((shape.y1 + shape.y2) / 2) * h;
                    const rx = Math.abs(shape.x2 - shape.x1) * w / 2;
                    const ry = Math.abs(shape.y2 - shape.y1) * h / 2;
                    ctx.beginPath();
                    ctx.ellipse(cx, cy, Math.max(1, rx), Math.max(1, ry), 0, 0, Math.PI * 2);
                    ctx.stroke();
                } else if (shape.type === 'arrow') {
                    const x1 = shape.x1 * w, y1 = shape.y1 * h;
                    const x2 = shape.x2 * w, y2 = shape.y2 * h;
                    const angle = Math.atan2(y2 - y1, x2 - x1);
                    const headLen = Math.max(12, lw * 3.8);
                    ctx.beginPath();
                    ctx.moveTo(x1, y1);
                    ctx.lineTo(x2, y2);
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(x2, y2);
                    ctx.lineTo(x2 - headLen * Math.cos(angle - Math.PI / 6), y2 - headLen * Math.sin(angle - Math.PI / 6));
                    ctx.moveTo(x2, y2);
                    ctx.lineTo(x2 - headLen * Math.cos(angle + Math.PI / 6), y2 - headLen * Math.sin(angle + Math.PI / 6));
                    ctx.stroke();
                }
            };

            shapesToRender.forEach(drawOne);
            ctx.shadowBlur = 0;
        },
        captureTime() {
            const media = this.$refs.mediaPlayer;
            if (!media) return;
            this.$wire.set('timestampSeconds', Math.floor(media.currentTime || 0));
        },
        seekTo(seconds) {
            const media = this.$refs.mediaPlayer;
            if (!media) return;
            this.viewingShapes = null;
            this.redrawCanvas();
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
    x-on:clear-video-annotation.window="clearDraftAnnotation()"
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
                                <div class="relative overflow-hidden rounded bg-black">
                                    <video
                                        x-ref="mediaPlayer"
                                        id="demo-video-player"
                                        controls
                                        playsinline
                                        preload="metadata"
                                        class="w-full max-h-[70vh] block rounded bg-black"
                                        src="{{ route('demos.play', $form->demo_id) }}"
                                        @if($cut?->thumbnail_path)
                                            poster="{{ route('demos.thumbnail', $form->demo_id) }}"
                                        @endif
                                    ></video>
                                    <canvas
                                        x-ref="annotationCanvas"
                                        x-on:pointerdown="onPointerDown($event)"
                                        x-on:pointermove="onPointerMove($event)"
                                        x-on:pointerup="onPointerUp($event)"
                                        x-on:pointercancel="onPointerUp($event)"
                                        :class="drawMode ? 'pointer-events-auto cursor-crosshair touch-none' : 'pointer-events-none'"
                                        class="absolute z-10"
                                    ></canvas>
                                    <button
                                        type="button"
                                        x-show="viewingShapes"
                                        x-cloak
                                        x-on:click="clearViewingAnnotation()"
                                        class="absolute right-3 top-3 z-20 rounded-full bg-black/75 px-3 py-1 text-xs font-semibold text-white hover:bg-black"
                                    >
                                        {{ __('demo.annotation_close') }} &times;
                                    </button>
                                </div>
                            @endif

                            @if(! $isAudio)
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-zinc-200 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-800/70">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button
                                            type="button"
                                            x-on:click="toggleDrawMode()"
                                            :class="drawMode ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-zinc-800 border-zinc-300 hover:bg-zinc-100 dark:bg-zinc-800 dark:text-zinc-100 dark:border-zinc-600'"
                                            class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-xs font-semibold transition"
                                        >
                                            <span>&#9998;</span>
                                            <span x-text="drawMode ? '{{ __('demo.annotation_done') }}' : '{{ __('demo.annotation_draw') }}'"></span>
                                        </button>

                                        <template x-if="drawMode || draftShapes.length > 0">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <button type="button" x-on:click="drawTool = 'arrow'; drawMode = true" :class="drawTool === 'arrow' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200'" class="rounded px-2 py-1 text-xs font-medium">&#8599; {{ __('demo.tool_arrow') }}</button>
                                                <button type="button" x-on:click="drawTool = 'rect'; drawMode = true" :class="drawTool === 'rect' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200'" class="rounded px-2 py-1 text-xs font-medium">&#9633; {{ __('demo.tool_rect') }}</button>
                                                <button type="button" x-on:click="drawTool = 'circle'; drawMode = true" :class="drawTool === 'circle' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200'" class="rounded px-2 py-1 text-xs font-medium">&#9711; {{ __('demo.tool_circle') }}</button>
                                                <button type="button" x-on:click="drawTool = 'freehand'; drawMode = true" :class="drawTool === 'freehand' ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200'" class="rounded px-2 py-1 text-xs font-medium">&#9999; {{ __('demo.tool_pen') }}</button>

                                                <span class="mx-1 text-xs text-zinc-300">|</span>

                                                <template x-for="col in ['#ef4444', '#f59e0b', '#22c55e', '#3b82f6', '#ffffff']" :key="col">
                                                    <button
                                                        type="button"
                                                        x-on:click="drawColor = col"
                                                        :style="'background-color:' + col"
                                                        :class="drawColor === col ? 'ring-2 ring-offset-1 ring-zinc-900 dark:ring-white' : 'ring-1 ring-zinc-300'"
                                                        class="h-5 w-5 rounded-full"
                                                    ></button>
                                                </template>

                                                <span class="mx-1 text-xs text-zinc-300">|</span>

                                                <button type="button" x-on:click="undoShape()" :disabled="draftShapes.length === 0" class="rounded border border-zinc-300 px-2 py-1 text-xs text-zinc-700 hover:bg-zinc-100 disabled:opacity-40 dark:border-zinc-600 dark:text-zinc-200">{{ __('demo.annotation_undo') }}</button>
                                                <button type="button" x-on:click="clearDraftAnnotation()" :disabled="draftShapes.length === 0" class="rounded border border-zinc-300 px-2 py-1 text-xs text-red-600 hover:bg-red-50 disabled:opacity-40 dark:border-zinc-600 dark:text-red-400">{{ __('demo.annotation_clear') }}</button>
                                            </div>
                                        </template>
                                    </div>

                                    <span x-show="drawMode" x-cloak class="text-xs text-rose-600 dark:text-rose-400">
                                        {{ __('demo.annotation_hint') }}
                                    </span>
                                </div>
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

                                    <span
                                        x-show="draftShapes.length > 0"
                                        x-cloak
                                        class="inline-flex items-center gap-1.5 rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-800 dark:bg-rose-900/40 dark:text-rose-300"
                                    >
                                        <span>&#9998; {{ __('demo.annotation_attached') }} (<span x-text="draftShapes.length"></span>)</span>
                                        <button
                                            type="button"
                                            x-on:click="clearDraftAnnotation()"
                                            class="ml-1 text-rose-600 hover:text-rose-900 dark:text-rose-300 dark:hover:text-white"
                                            title="{{ __('demo.annotation_clear') }}"
                                        >&times;</button>
                                    </span>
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
                                    @if($comment->hasAnnotation())
                                        x-on:click="showSavedAnnotation({{ $comment->timestamp_seconds }}, {{ \Illuminate\Support\Js::from($comment->annotation_json) }})"
                                    @else
                                        x-on:click="seekTo({{ $comment->timestamp_seconds }})"
                                    @endif
                                    class="mr-1.5 inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-200"
                                >
                                    &#9654; {{ $comment->formattedTimestamp() }}
                                </button>
                            @endif
                            @if($comment->hasAnnotation())
                                <button
                                    type="button"
                                    x-on:click="showSavedAnnotation({{ $comment->timestamp_seconds ?? 0 }}, {{ \Illuminate\Support\Js::from($comment->annotation_json) }})"
                                    class="mr-2 inline-flex items-center gap-1 rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800 hover:bg-rose-200"
                                    title="{{ __('demo.annotation_view') }}"
                                >
                                    &#9998; {{ __('demo.annotation_badge') }}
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
