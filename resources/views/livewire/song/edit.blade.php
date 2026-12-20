<section class="w-full">

    <div class="relative mb-2 w-full">
        <flux:heading size="xl" level="1">{{ __('song.title') }} : {{ $form->song_name }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    @if($songOwner)
        <div class="py-2">
            <div class="max-w-full mx-auto sm:px-2 lg:px-4 space-y-6">
                <div class="p-4 bg-white shadow sm:rounded-lg">
                    <div class="w-full">
                        <div class="flow-root">
                            <div class="max-w-xl align-middle">
                                <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                    {{ method_field('PATCH') }}
                                    @csrf

                                    <div class="space-y-6">
                                        <div class='space-x-2 flex items-center relative mt-6'>
                                            <label for="song_name" class="w-30 block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.songname')}}</label>
                                            <flux:input wire:model="form.song_name" type="text"  autocomplete="form.song_name" placeholder="{{ __('song.songname') }}"
                                            />
                                        </div>
                                        <div class="space-x-2 flex items-center relative mt-6">
                                            <label for="ecd" class="w-30 block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.ecd')}}</label>
                                            <div class="w-44">
                                                <x-locale-date-input id="ecd" name="ecd" wire-model="form.ecd" :label="__('song.ecd')" />
                                            </div>
                                        </div>
                                        <div>
                                            <flux:button variant="primary" type="submit">{{ __('song.changesongname') }}</flux:button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <form method="POST" wire:submit="addGroup" role="form" enctype="multipart/form-data">
                {{ method_field('PATCH') }}
                @csrf
                <div class="flex justify-center items-center gap-4 w-150">
                    @if (isset($selectGroups))
                        {{-- <label for="cars">参加グループ選択:</label> --}}
                        <select required wire:model="selectedGroupID" name="selectedGroupID" id="selectedGroupID"
                        class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value=""></option>
                            @foreach ($selectGroups as $selectGroup)
                            <option value="{{ $selectGroup->id }}">{{$selectGroup->group_name}}</option>
                            @endforeach
                        </select>
                        <flux:button variant="primary" type="submit">{{ __('song.addgroup') }}</flux:button>
                    @endif

                </div>
            </form>

            </div>
        </div>
    @endif


    @if($songOwner)
        <div class="flow-root">
            <div class="mt-4 overflow-x-auto">
                <div class="inline-block min-w-full py-2 align-middle">
                    <table class="w-full divide-y divide-gray-300">
                        <thead>
                        <tr>
                            <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <div class="flex items-center gap-4">
                                {{ __('song.joininggroup') }}
                                </div>
                            </th>
                            <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <div class="flex items-center gap-4">
                                {{ __('group.grouptype') }}
                                </div>
                            </th>
                            <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <div class="flex items-center gap-4">
                                </div>
                            </th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">

                        @foreach ($groups as $group)
                            <tr class="even:bg-gray-50" wire:key="{{ $group->id }}">
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    <a wire:navigate href="{{ route('groups.show', $group->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ $group->group_name }}</a>
                                </td>

                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $group->group_types?->type_name }}
                                </td>

                                @if($songOwner)
                                    <td>
                                        <button
                                            class="text-red-600 font-bold hover:text-red-900"
                                            type="button"
                                            wire:click="remove_group({{ $group->id }})"
                                            wire:confirm="{{ __('song.removegroup') }}"
                                        >
                                        {{ __('song.remove') }}
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach

                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="flow-root">
        <div class="mt-4 overflow-x-auto">
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <div class="flex items-center gap-4">
                                {{ __('song.demoname') }}
                            </div>

                        </th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.description') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.composer') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Play</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.download') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('song.updatedate') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>

                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($demos as $demo)
                        <tr class="even:bg-gray-50" wire:key="{{ $demo->id }}">

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <a wire:navigate href="{{ route('demos.edit', $demo->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ $demo->demo_name }}</a>
                                @if($demo->is_pinned)
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">
                                        {{ __('song.pinned') }}
                                    </span>
                                @endif
                                @if($demo->formattedResolution() || $demo->formattedDuration())
                                    <div class="mt-1 flex flex-wrap gap-1 text-xs text-gray-400">
                                        @if($demo->formattedResolution())
                                            <span>{{ $demo->formattedResolution() }}</span>
                                        @endif
                                        @if($demo->formattedDuration())
                                            <span>{{ $demo->formattedDuration() }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->description }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->user?->name }}</td>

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

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <button
                                        class="text-blue-600 font-bold hover:text-red-900"
                                        type="button"
                                        wire:click="downloadDemo({{ $demo }})"
                                    >
                                        {{ __('Download') }}
                                </button>
                            </td>

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->updated_at->diffForHumans() }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm space-x-3">
                                <button
                                    class="text-amber-600 font-bold hover:text-amber-900"
                                    type="button"
                                    wire:click="togglePin({{ $demo->id }})"
                                >
                                    {{ $demo->is_pinned ? __('song.unpin') : __('song.pin') }}
                                </button>
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="delete({{ $demo->id }})"
                                    wire:confirm="{{ __('song.deletedemoconfirm') }}"
                                >
                                {{ __('song.remove') }}
                                </button>
                            </td>

                        </tr>
                    @endforeach

                </tbody>
                </table>

            </div>
        </div>
    </div>

    @include('livewire.song.partials.mix-compare', ['demos' => $demos])

    @if (! empty($maxDemosReached))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
            <span class="font-medium">現在のプランではデモは最大{{ Auth::user()->maxDemos }}個までしか保存できません。それ以上保存する場合は、通常プランに切り替えてください。</span>
        </div>
    @endif

    @if (session()->has('message'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
        <span class="font-medium"> {{ session('message') }}</span>
        </div>
    @endif

    <a href="{{route('demos.create', $song->id)}}" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75
        disabled:cursor-default disabled:pointer-events-none h-10 text-sm rounded-lg px-4 inline-flex
        text-white bg-blue-700 hover:bg-blue-800 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-80   [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]>&amp;:last-child,_[data-flux-button-group]_:last-child>&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-zinc-200/80 dark:[[data-flux-button-group]_&amp;]:border-zinc-900/50" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
            {{ __('song.adddemo') }}
    </a>

    <flux:button variant="filled"  :href="route('songs.index')">{{ __('song.back') }}</flux:button>

</section>
