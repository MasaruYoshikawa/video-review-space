<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ $group->group_name }} </flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="py-3">
        <div class="max-w-full mx-auto sm:px-6 lg:px-6 space-y-2">

            <div class="p-2 sm:p-4 bg-white shadow sm:rounded-lg">
                <div class="w-full">

                    <div class="flow-root">
                        <dl class="divide-y divide-gray-200">

                            <div class="flex items-center gap-4">

                                <form method="POST" wire:submit="sendmail" role="form" enctype="multipart/form-data">
                                    {{ method_field('PATCH') }}
                                    @csrf
                                    @include('livewire.group.form_sendmail')
                                </form>

                            </div>

                        </dl>
                    </div>


                </div>
            </div>


        </div>
    </div>



    <div class="flow-root">
        <div class="mt-8 overflow-x-auto">
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.member') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.emailaddress') }}</th>
                        {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th> --}}
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($users as $user)
                        <tr class="even:bg-gray-50" wire:key="{{ $user->id }}">
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $user->email }}</td>

                            {{-- <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                <a wire:navigate href="{{ route('songs.show', $song->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ __('Show') }}</a>
                                <a wire:navigate href="{{ route('songs.edit', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ __('Edit') }}</a>
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="delete({{ $song->id }})"
                                    wire:confirm="Are you sure you want to delete?"
                                >
                                    {{ __('Delete') }}
                                </button>
                            </td> --}}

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

    <flux:button variant="filled" :href="route('groups.index')">{{ __('戻る') }}</flux:button>

</section>
