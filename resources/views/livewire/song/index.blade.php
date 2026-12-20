<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('song.title') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">A list of all the {{ __('Songs') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    <div class="py-6">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"> --}}
                <div class="w-full">

                    @if(!$listner)
                        <div class="sm:flex sm:items-center">
                            <div class="sm:flex-auto"></div>
                            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                                <flux:button variant="primary"  :href="route('songs.create')">{{ __('song.addsong') }}</flux:button>
                            </div>
                        </div>
                    @endif

                    <div class="flow-root">
                        <div class="mt-8 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle">
                                <table class="w-full divide-y divide-gray-300">
                                    <thead>
                                    <tr>
    									<th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.songname') }}</th>
    									<th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.composer') }}</th>

                                        @if(!$listner)
                                            <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.ecd') }}</th>
                                            <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.joininggroup') }}</th>
                                            <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                                        @endif

                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($songs as $song)
                                        <tr class="even:bg-gray-50" wire:key="{{ $song->id }}">
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">

                                                @if(!$listner)
                                                    <a wire:navigate href="{{ route('songs.edit', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $song->song_name }}</a>
                                                @else
                                                    <a wire:navigate href="{{ route('songs.listener.show', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $song->song_name }}</a>
                                                @endif

                                            </td>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ $song->user?->name }}</td>

                                            @if(!$listner)
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ $song->formattedEcd() }}</td>
                                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ Str::limit($song->groups->implode('group_name', ', '), 20, '...') }}</td>
                                                @if($song->user_id === Auth::Id())
                                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                                        {{-- <a wire:navigate href="{{ route('songs.edit', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $song->song_name }}</a> --}}
                                                        <button
                                                            class="text-red-600 font-bold hover:text-red-900"
                                                            type="button"
                                                            wire:click="delete({{ $song->id }})"
                                                            wire:confirm="{{ __('song.deletesongconfirm') }}"
                                                        >
                                                            {{ __('song.delete') }}
                                                        </button>
                                                    </td>
                                                @endif
                                            @endif

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                <div class="mt-4 px-4">
                                    {!! $songs->withQueryString()->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            {{-- </div> --}}
        </div>
    </div>
</section>
