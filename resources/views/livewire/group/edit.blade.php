<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ $group->group_name }} </flux:heading>
        <flux:separator variant="subtle" />
    </div>

    @if($groupOwner)
        <div class="py-1">
            <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="w-full">
                        <div class="flow-root">

                            <div class="max-w-xl py-2 align-middle space-y-2">
                                <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                    {{ method_field('PATCH') }}
                                    @csrf
                                    @include('livewire.group.form')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


    <div class="flow-root">
        <div class="mt-8 overflow-x-auto">

            <div class='w-150'>
                <form method="POST" wire:submit="invitation" role="form" enctype="multipart/form-data">
                    {{ method_field('PATCH') }}
                    @csrf
                    @include('livewire.group.form_invitation')
                </form>
            </div>

            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">

                            <div class="flex items-center gap-8">
                                {{ __('group.member') }}
                            </div>

                        </th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.emailaddress') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.part') }}</th>
                        {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th> --}}
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($users as $user)
                        <tr class="even:bg-gray-50" wire:key="user-{{ $user->id }}">

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->name }} {{ $user->group_user($group->id)?->tentative ? __('group.waitingforjoin') : '' }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->part }}</td>

                            @if($groupOwner)

                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                    {{-- <a wire:navigate href="{{ route('songs.show', $song->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ __('Show') }}</a>
                                    <a wire:navigate href="{{ route('songs.edit', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ __('Edit') }}</a> --}}
                                    <button
                                        class="text-red-600 font-bold hover:text-red-900"
                                        type="button"
                                        wire:click="delete({{ $user->id }})"
                                        wire:confirm="{{ __('group.deletememberconfirm') }}?"
                                    >
                                        {{ __('group.deletemember') }}
                                    </button>
                                </td>

                            @endif

                        </tr>
                    @endforeach

                    @foreach ($pendingInvitations as $invitation)
                        <tr class="even:bg-gray-50" wire:key="invite-{{ $invitation->id }}">
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ __('group.unregistered_invited') }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $invitation->email }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-400">-</td>

                            @if($groupOwner)
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                    <button
                                        class="text-red-600 font-bold hover:text-red-900"
                                        type="button"
                                        wire:click="cancelInvitation({{ $invitation->id }})"
                                        wire:confirm="{{ __('group.cancelinvitationconfirm') }}"
                                    >
                                        {{ __('group.cancelinvitation') }}
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach

                </tbody>
                </table>

                {{-- <div class="mt-4 px-4">
                    {!! $songs->withQueryString()->links() !!}
                </div> --}}

            </div>
        </div>
    </div>

    <div>
        @if (session()->has('message'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
          <span class="font-medium"> {{ session('message') }}</span>
        </div>
        @endif
    </div>

    <flux:button variant="filled" :href="route('groups.index')">{{ __('group.back') }}</flux:button>

</section>
