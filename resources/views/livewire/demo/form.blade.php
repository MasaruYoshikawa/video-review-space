<div class="space-y-6">

    <div class="space-y-6">
        <flux:input readonly wire:model="form.song_name" :label="__('demo.songname')" type="text" autocomplete="form.song_name"/>
        <flux:input wire:model="form.demo_name" :label="__('demo.demoname')" type="text" autocomplete="form.demo_name" placeholder="{{__('demo.demoname')}}"/>
        <flux:input wire:model="form.description" :label="__('demo.description')" type="text" autocomplete="form.description" placeholder="{{__('demo.description')}}"/>
    </div>

    @php
        $maxFileSizeMb = (int) (auth()->user()?->maxFileSize ?? 2048);
        $maxFileSizeLabel = \App\Services\UploadPolicyService::formatLimitLabel($maxFileSizeMb);
        $maxFileSizeBytes = $maxFileSizeMb * 1024 * 1024;
    @endphp

    <div
        x-data="{
            uploading: false,
            progress: 0,
            errorMessage: '',
            selectedFileName: '',
            maxFileBytes: {{ $maxFileSizeBytes }},
            onFileChange(event) {
                const file = event?.target?.files?.[0];
                this.selectedFileName = file ? file.name : '';
                this.errorMessage = '';
            },
            async submitCut() {
                this.errorMessage = '';
                const fileInput = this.$refs.cutFile;
                const file = fileInput?.files?.[0];
                if (!file) {
                    this.errorMessage = '{{ __('demo.select_file_error') }}';
                    return;
                }
                if (file.size <= 0) {
                    this.errorMessage = '{{ __('demo.empty_file_error') }}';
                    return;
                }
                if (file.size > this.maxFileBytes) {
                    this.errorMessage = '{{ __('demo.file_too_large_error', ['size' => $maxFileSizeLabel]) }}';
                    return;
                }
                const demoName = (this.$wire.get('form.demo_name') || '').trim();
                if (!demoName) {
                    this.errorMessage = '{{ __('demo.enter_name_error') }}';
                    return;
                }

                this.uploading = true;
                this.progress = 0;

                try {
                    const csrf = document.querySelector('meta[name=csrf-token]')?.content || '';
                    const presignRes = await fetch('{{ route('demos.presign', $form->song_id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            filename: file.name,
                            size_bytes: file.size,
                            content_type: file.type || 'application/octet-stream',
                        }),
                    });

                    const presign = await presignRes.json();
                    if (!presignRes.ok) {
                        throw new Error(presign.message || 'Upload authorization failed.');
                    }

                    let completedParts = null;
                    let totalChunks = null;

                    if (presign.mode === 'local-chunked') {
                        totalChunks = Math.max(1, Math.ceil(file.size / presign.chunk_size));
                        for (let i = 0; i < totalChunks; i++) {
                            const start = i * presign.chunk_size;
                            const end = Math.min(file.size, start + presign.chunk_size);
                            const formData = new FormData();
                            formData.append('upload_id', presign.upload_id);
                            formData.append('chunk_index', String(i));
                            formData.append('chunk', file.slice(start, end), 'chunk.part');

                            const chunkRes = await fetch(presign.chunk_url, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrf,
                                },
                                body: formData,
                            });
                            if (!chunkRes.ok) {
                                const chunkErr = await chunkRes.json().catch(() => ({}));
                                throw new Error(chunkErr.message || ('Chunk ' + (i + 1) + ' upload failed.'));
                            }
                            this.progress = Math.round(((i + 1) / totalChunks) * 100);
                        }
                    } else if (presign.mode === 'put') {
                        await new Promise((resolve, reject) => {
                            const xhr = new XMLHttpRequest();
                            xhr.open('PUT', presign.url, true);
                            if (presign.headers) {
                                Object.entries(presign.headers).forEach(([k, v]) => {
                                    if (k.toLowerCase() !== 'host') {
                                        xhr.setRequestHeader(k, Array.isArray(v) ? v[0] : v);
                                    }
                                });
                            }
                            xhr.upload.onprogress = (e) => {
                                if (e.lengthComputable) {
                                    this.progress = Math.round((e.loaded / e.total) * 100);
                                }
                            };
                            xhr.onload = () => (xhr.status >= 200 && xhr.status < 300) ? resolve() : reject(new Error('Cloud upload failed (' + xhr.status + ')'));
                            xhr.onerror = () => reject(new Error('Network error during upload.'));
                            xhr.send(file);
                        });
                    } else if (presign.mode === 'multipart') {
                        completedParts = [];
                        const totalParts = presign.parts.length;
                        for (let i = 0; i < totalParts; i++) {
                            const part = presign.parts[i];
                            const start = i * presign.part_size;
                            const end = Math.min(file.size, start + presign.part_size);
                            const blob = file.slice(start, end);

                            const partRes = await fetch(part.url, {
                                method: 'PUT',
                                body: blob,
                            });
                            if (!partRes.ok) {
                                throw new Error('Multipart chunk ' + part.part_number + ' failed.');
                            }
                            const etag = partRes.headers.get('ETag') || '';
                            completedParts.push({ PartNumber: part.part_number, ETag: etag });
                            this.progress = Math.round(((i + 1) / totalParts) * 100);
                        }
                    }

                    const completeRes = await fetch('{{ route('demos.complete', $form->song_id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            demo_name: demoName,
                            description: this.$wire.get('form.description') || '',
                            storage_key: presign.storage_key,
                            storage_disk: presign.disk,
                            mime_type: file.type || null,
                            file_size_bytes: file.size,
                            upload_id: presign.upload_id || null,
                            total_chunks: totalChunks,
                            parts: completedParts,
                        }),
                    });

                    const complete = await completeRes.json();
                    if (!completeRes.ok) {
                        throw new Error(complete.message || 'Failed to finalize upload.');
                    }

                    window.location.href = complete.redirect_url;
                } catch (err) {
                    this.errorMessage = err.message || 'Upload failed.';
                    this.uploading = false;
                }
            }
        }"
        class="space-y-4"
    >
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{ __('demo.file') }}</label>
            <div class="flex items-center gap-3 w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 p-2">
                <input x-ref="cutFile" type="file" accept="video/*,audio/*" class="sr-only" x-on:change="onFileChange($event)" x-bind:disabled="uploading" />
                <button
                    type="button"
                    x-on:click="$refs.cutFile.click()"
                    x-bind:disabled="uploading"
                    class="shrink-0 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-800 shadow-xs hover:bg-gray-100 disabled:opacity-50 dark:border-gray-500 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500 cursor-pointer"
                >
                    {{ __('demo.choose_file') }}
                </button>
                <span
                    class="truncate text-sm text-gray-600 dark:text-gray-300"
                    x-text="selectedFileName || '{{ __('demo.no_file_chosen') }}'"
                ></span>
            </div>
            <p class="mt-1 text-xs text-gray-500">{{ __('demo.supported_formats') }}（{{ __('demo.max_file_size', ['size' => $maxFileSizeLabel]) }}）</p>
        </div>

        <div x-show="uploading" class="space-y-1">
            <div class="flex justify-between text-xs font-medium text-blue-700 dark:text-blue-400">
                <span>{{ __('demo.uploading') }}</span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                <div class="bg-blue-600 h-2 rounded-full transition-all" :style="'width: ' + progress + '%'"></div>
            </div>
        </div>

        <p x-show="errorMessage" x-text="errorMessage" class="text-sm text-red-600"></p>

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="button" x-on:click="submitCut()" x-bind:disabled="uploading">
                {{ __('demo.add') }}
            </flux:button>
            <flux:button variant="filled" :href="route('songs.edit', $form->song_id)">{{ __('demo.back') }}</flux:button>
        </div>
    </div>
</div>
