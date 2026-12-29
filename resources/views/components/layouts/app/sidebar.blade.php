<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['robots' => 'noindex, nofollow'])
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 me-5 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('sidebar.artistMenu')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('sidebar.dashboard') }}</flux:navlist.item>
                    <flux:navlist.item icon="melody-sidebar" :href="route('songs.index')" :current="request()->routeIs('songs.index')" wire:navigate>{{ __('sidebar.song') }}</flux:navlist.item>
                    <flux:navlist.item icon="demo-sidebar" :href="route('demos.index')" :current="request()->routeIs('demos.index')" wire:navigate>{{ __('sidebar.demo') }}</flux:navlist.item>
                    <flux:navlist.item icon="group-sidebar" :href="route('groups.index')" :current="request()->routeIs('groups.index')" wire:navigate>{{ __('sidebar.group') }}</flux:navlist.item>
                    <flux:navlist.item icon="schedule-sidebar" :href="route('schedule.index')" :current="request()->routeIs('schedule.index')" wire:navigate>{{ __('sidebar.schedule') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>


            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('sidebar.listnerMenu')" class="grid">
                    <flux:navlist.item icon="melody-sidebar" :href="route('songs.listener.index')" :current="request()->routeIs('songs.listener.index')" wire:navigate>{{ __('sidebar.song') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <flux:navlist variant="outline">
                @if(Auth::user()->email === config('app.admin_email'))
                    <flux:navlist.item icon="folder-git-2" :href="route('admin')" :current="request()->routeIs('admin')" wire:navigate>{{ __('sidebar.admin') }}</flux:navlist.item>
                @endif
                <flux:navlist.item icon="folder-git-2" :href="route('inquiry.index')" :current="request()->routeIs('inquiry.index')" wire:navigate>{{ __('sidebar.inquiry') }}</flux:navlist.item>
                <flux:navlist.item icon="book-open-text" :href="route('instruction')" target="_blank">
                    {{ __('sidebar.instruction') }}
                </flux:navlist.item>
            </flux:navlist>

            <div class="flex items-center gap-1 px-2 pt-1">
                <a href="{{ route('changeToJA', ['back' => 1]) }}" class="flex-1 text-center rounded-md px-2 py-1 text-xs font-medium border transition {{ app()->getLocale() === 'ja' ? 'bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900 dark:border-white' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-100 dark:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700' }}" rel="nofollow">日本語</a>
                <a href="{{ route('changeToEN', ['back' => 1]) }}" class="flex-1 text-center rounded-md px-2 py-1 text-xs font-medium border transition {{ app()->getLocale() === 'en' ? 'bg-zinc-900 text-white border-zinc-900 dark:bg-white dark:text-zinc-900 dark:border-white' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-100 dark:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700' }}" rel="nofollow">English</a>
            </div>

            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex w-8 h-8 overflow-hidden rounded-lg shrink-0">
                                    <span
                                        class="flex items-center justify-center w-full h-full text-black rounded-lg bg-neutral-200 dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-sm leading-tight text-start">
                                    <span class="font-semibold truncate">{{ auth()->user()->name }}</span>
                                    <span class="text-xs truncate">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('設定') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('sidebar.logout') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <flux:footer class="bg-white rounded-lg shadow-sm m-2 dark:bg-gray-800">
            <div class="w-full mx-auto max-w-screen-l p-2 md:flex md:items-center md:justify-between">
            <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2025 Shiro Brave
                {{-- <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a> --}}
                All Rights Reserved.
            </span>
            <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 sm:mt-0">
                {{-- <li>
                    <a href="#" class="hover:underline me-4 md:me-6">About</a>
                </li>
                <li>
                    <a href="#" class="hover:underline me-4 md:me-6">Privacy Policy</a>
                </li> --}}
                <li>
                    <a href="{{route('tns.show')}}" class="hover:underline me-4 md:me-6" target="_blank">
                        {{ __('sidebar.tns') }}
                    </a>
                </li>
                {{-- <li>
                    <a href="{{route('inquiry.index')}}"  class="hover:underline">お問合わせ</a>
                </li> --}}
            </ul>
            </div>
        </flux:footer>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex w-8 h-8 overflow-hidden rounded-lg shrink-0">
                                    <span
                                        class="flex items-center justify-center w-full h-full text-black rounded-lg bg-neutral-200 dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-sm leading-tight text-start">
                                    <span class="font-semibold truncate">{{ auth()->user()->name }}</span>
                                    <span class="text-xs truncate">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('sidebar.setting') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('sidebar.logout') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
