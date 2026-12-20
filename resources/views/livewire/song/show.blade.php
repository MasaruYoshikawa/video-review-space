<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('song.title') }} : {{ $form->song_name }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    {{-- <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    <div class="sm:flex sm:items-center">
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('songs.index')">{{ __('Back') }}</flux:button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div> --}}

    <div class="flow-root">
        <div class="mt-8 overflow-x-auto">
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.demoname') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.preview') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.updatedate') }}</th>
                        {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th> --}}
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($demos as $demo)
                        <tr class="even:bg-gray-50" wire:key="{{ $demo->id }}">
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <a wire:navigate href="{{ route('demos.listener.show', $demo->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $demo->demo_name }}</a>
                                @if($demo->is_pinned)
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                        {{ __('song.pinned') }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                @if($demo->isAudioOnly())
                                    <audio
                                        controls
                                        preload="none"
                                        class="h-9 w-64 max-w-full"
                                        src="{{ route('demos.play', $demo->id) }}"
                                    ></audio>
                                @else
                                    <video
                                        controls
                                        playsinline
                                        preload="none"
                                        class="w-48 aspect-video rounded bg-black"
                                        src="{{ route('demos.play', $demo->id) }}"
                                        @if($demo->thumbnail_path)
                                            poster="{{ route('demos.thumbnail', $demo->id) }}"
                                        @endif
                                    ></video>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->updated_at->diffForHumans() }}</td>


                        </tr>
                    @endforeach

                </tbody>
                </table>

                @include('livewire.song.partials.mix-compare', ['demos' => $demos])

                <div class="mt-4 sm:flex-none">
                    <flux:button variant="primary"  :href="route('songs.listener.index')">{{ __('song.back') }}</flux:button>
                </div>

            </div>
        </div>

    </div>


</section>
