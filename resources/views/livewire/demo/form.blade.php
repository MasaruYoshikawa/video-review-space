<div class="space-y-6">

    <div class="space-y-6">
        <flux:input readonly wire:model="form.song_name" :label="__('demo.songname')" type="text" autocomplete="form.song_name"/>
        <flux:input wire:model="form.demo_name" :label="__('demo.demoname')" type="text" autocomplete="form.demo_name" placeholder="{{__('demo.demoname')}}"/>
        <flux:input wire:model="form.description" :label="__('demo.description')" type="text" autocomplete="form.description" placeholder="{{__('demo.description')}}"/>
    </div>

    @if(! empty($usesDirectCloudUpload))
        <div
            x-data="{
                uploading: false,
                progress: 0,
                errorMessage: '',
                async submitDirect() {
                    this.errorMessage = '';
                    const fileInput = this.$refs.cloudFile;
                    const file = fileInput?.files?.[0];
                    if (!file) {
                        this.errorMessage = '{{ __('demo.select_file_error') }}';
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

                        if (presign.mode === 'put') {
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
                <input x-ref="cloudFile" type="file" accept="video/*,audio/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 p-2" />
                <p class="mt-1 text-xs text-gray-500">{{ __('demo.supported_formats') }}</p>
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
                <flux:button variant="primary" type="button" x-on:click="submitDirect()" x-bind:disabled="uploading">
                    {{ __('demo.add') }}
                </flux:button>
                <flux:button variant="filled" :href="route('songs.edit', $form->song_id)">{{ __('demo.back') }}</flux:button>
            </div>
        </div>
    @else
        <div>
            <flux:input type="file" wire:model="demo_file" accept="video/*,audio/*" label="{{__('demo.file')}}" />
            <p class="mt-1 text-xs text-gray-500">{{ __('demo.supported_formats') }}</p>
            <div wire:loading wire:target="demo_file" class="mt-2 text-sm text-blue-600">{{__('demo.uploading')}}</div>
        </div>

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">{{ __('demo.add') }}</flux:button>
            <flux:button variant="filled" :href="route('songs.edit', $form->song_id)">{{ __('demo.back') }}</flux:button>
        </div>
    @endif
</div>
