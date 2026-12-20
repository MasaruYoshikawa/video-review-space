<section class="w-full">
    <div class="flex flex-1 w-full grid-cols-2 gap-4 rounded-xl">

        @if(isset($InformationFromAdmin))
            <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">

                @if($InformationFromAdmin)
                    <div class="flex gap-4">
                        <svg class="mb-3 text-gray-500 w-7 h-7 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M18 5h-.7c.229-.467.349-.98.351-1.5a3.5 3.5 0 0 0-3.5-3.5c-1.717 0-3.215 1.2-4.331 2.481C8.4.842 6.949 0 5.5 0A3.5 3.5 0 0 0 2 3.5c.003.52.123 1.033.351 1.5H2a2 2 0 0 0-2 2v3a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V7a2 2 0 0 0-2-2ZM8.058 5H5.5a1.5 1.5 0 0 1 0-3c.9 0 2 .754 3.092 2.122-.219.337-.392.635-.534.878Zm6.1 0h-3.742c.933-1.368 2.371-3 3.739-3a1.5 1.5 0 0 1 0 3h.003ZM11 13H9v7h2v-7Zm-4 0H2v5a2 2 0 0 0 2 2h3v-7Zm6 0v7h3a2 2 0 0 0 2-2v-5h-5Z"/>
                        </svg>
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ __('dashboard.news') }}
                        </h5>
                    </div>
                    @foreach ($InformationFromAdmin as $info)
                        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{$info}}</p>
                    @endforeach
                @endif

            </div>
        @endif


        @if($LatestDemo->count() > 0)
            <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">

                <div class="flex gap-4">
                    <svg width="30px" height="30px" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M19.5 13.134C20.1667 13.5189 20.1667 14.4811 19.5 14.866L12 19.1962C11.3333 19.5811 10.5 19.0999 10.5 18.3301V9.66987C10.5 8.90007 11.3333 8.41895 12 8.80385L19.5 13.134ZM12.5 11.4019L17 14L12.5 16.5981V11.4019Z" fill="#000000" fill-rule="evenodd"/><path clip-rule="evenodd" d="M14 1C6.8203 1 1 6.8203 1 14C1 21.1797 6.8203 27 14 27C21.1797 27 27 21.1797 27 14C27 6.8203 21.1797 1 14 1ZM3 14C3 7.92487 7.92487 3 14 3C20.0751 3 25 7.92487 25 14C25 20.0751 20.0751 25 14 25C7.92487 25 3 20.0751 3 14Z" fill="#000000" fill-rule="evenodd"/></svg>
                    <h5 class="mb-2 text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">
                        {{ __('dashboard.latestDemo') }}
                    </h5>
                </div>

                @foreach ($LatestDemo as $demo)
                    <div class="mb-4 last:mb-0">
                        <p class="text-sm font-normal text-gray-700 dark:text-gray-300">
                            {{ $demo->song?->song_name }}:
                            <a wire:navigate href="{{ route('demos.show', $demo->id) }}" class="font-bold text-indigo-600 hover:underline dark:text-indigo-400">
                                {{ $demo->demo_name }}
                            </a>
                        </p>
                        @if($demo->isAudioOnly())
                            <audio
                                controls
                                preload="none"
                                class="mt-1 h-9 w-full"
                                src="{{ route('demos.play', $demo->id) }}"
                            ></audio>
                        @else
                            <video
                                controls
                                playsinline
                                preload="none"
                                class="mt-1 w-full aspect-video rounded bg-black"
                                src="{{ route('demos.play', $demo->id) }}"
                                @if($demo->thumbnail_path)
                                    poster="{{ route('demos.thumbnail', $demo->id) }}"
                                @endif
                            ></video>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($InvitingGroups->count() > 0)
            <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                <div class="flex gap-4">
                    <svg width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.15" d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" fill="#000000"/>
                        <path d="M19 15C21.2091 15 23 16.7909 23 19V21H21M16 10.874C17.7252 10.4299 19 8.86384 19 7C19 5.13617 17.7252 3.57007 16 3.12602M13 7C13 9.20914 11.2091 11 9 11C6.79086 11 5 9.20914 5 7C5 4.79086 6.79086 3 9 3C11.2091 3 13 4.79086 13 7ZM5 15H13C15.2091 15 17 16.7909 17 19V21H1V19C1 16.7909 2.79086 15 5 15Z" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                        {{ __('dashboard.youareinvited') }}
                    </h5>
                </div>

                @foreach ($InvitingGroups as $InvitingGroup)
                    <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{$InvitingGroup->group_name}}
                        <button
                            class="text-red-600 font-bold hover:text-red-900"
                            type="button"
                            wire:click="joinGroup({{ $InvitingGroup->id }})"
                            wire:confirm="{{ __('dashboard.joiningconfirm') }}"
                        >
                            {{ __('dashboard.join') }}
                        </button>
                    </p>
                @endforeach

            </div>
        @endif


    </div>
            @include('cookie-consent::index')

</section>
