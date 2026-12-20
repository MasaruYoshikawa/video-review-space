<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('demo.title') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">A list of all the {{ __('Demos') }}</flux:subheading> --}}
        {{-- <flux:separator variant="subtle" /> --}}
    </div>

    <div class="py-4">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"> --}}
                <div class="w-full">
                    {{-- <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('demos.create', 0)">{{ __('Add New') }}</flux:button>
                        </div>
                    </div> --}}

                    <div class="flow-root">
                        <div class="mt-8 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle">
                                <table class="w-full divide-y divide-gray-300">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.songname') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.demoname') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.description') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.composer') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Play</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.download') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.numberofcomment') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.updatedate') }}</th>

                                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($demos as $demo)
                                        <tr class="even:bg-gray-50" wire:key="{{ $demo->id }}">
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->song?->song_name }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <a wire:navigate href="{{ route('demos.edit', $demo->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $demo->demo_name }}</a>
                                                @if($demo->is_pinned)
                                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                                        {{ __('song.pinned') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->description }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->user?->name }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                @if($demo->isAudioOnly())
                                                    <audio
                                                        controls
                                                        preload="none"
                                                        class="h-9 w-56 max-w-full"
                                                        src="{{ route('demos.play', $demo->id) }}"
                                                    ></audio>
                                                @else
                                                    <video
                                                        controls
                                                        playsinline
                                                        preload="none"
                                                        class="w-44 aspect-video rounded bg-black"
                                                        src="{{ route('demos.play', $demo->id) }}"
                                                        @if($demo->thumbnail_path)
                                                            poster="{{ route('demos.thumbnail', $demo->id) }}"
                                                        @endif
                                                    ></video>
                                                @endif
                                            </td>

                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <button
                                                        class="text-blue-600 font-bold hover:text-red-900"
                                                        type="button"
                                                        wire:click="downloadDemo({{ $demo }})"
                                                    >
                                                        {{ __('Download') }}
                                                </button>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->comment_count($demo->id) }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->updated_at->diffForHumans() }}</td>

                                            @if($demo->user_id === Auth::Id())
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                                    <button
                                                        class="text-red-600 font-bold hover:text-red-900"
                                                        type="button"
                                                        wire:click="delete({{ $demo->id }})"
                                                        wire:confirm="{{ __('demo.deleteconfirm') }}"
                                                    >
                                                        {{ __('demo.delete') }}
                                                    </button>
                                                </td>
                                            @endif

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                <div class="mt-4 px-4">
                                    {!! $demos->withQueryString()->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            {{-- </div> --}}
        </div>
    </div>
</section>
