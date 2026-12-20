<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('group.title') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">A list of all the {{ __('Groups') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-2 lg:px-4 space-y-6">
            {{-- <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"> --}}
                <div class="w-full">
                    <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('groups.create')">{{ __('group.addgroup') }}</flux:button>
                        </div>
                    </div>

                    <div class="flow-root">
                        <div class="mt-4 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle">
                                <table class="w-full divide-y divide-gray-300">
                                    <thead>
                                    <tr>
                                        {{-- <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">No</th> --}}
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.groupname') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.description') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.ownername') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.grouptype') }}</th>
                                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('group.numberofmembers') }}</th>
                                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($groups as $group)
                                        <tr class="even:bg-gray-50" wire:key="{{ $group->id }}">
                                            {{-- <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ ++$i }}</td> --}}
                                            {{-- <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $group->id }}</td> --}}
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                                <a wire:navigate href="{{ route('groups.edit', $group->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">
                                                    {{ $group->group_name }}
                                                </a>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $group->description }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $group->owner_user?->name }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $group->group_types?->type_name }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $group->users->count() }}</td>
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                                <a wire:navigate href="{{ route('groups.show', $group->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ __('group.sendemail') }}</a>
                                                <button
                                                    class="text-red-600 font-bold hover:text-red-900"
                                                    type="button"
                                                    wire:click="delete({{ $group->id }})"
                                                    wire:confirm="{{ __('group.deleteconfirm') }}"
                                                >
                                                    {{ __('group.delete') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                <div class="mt-4 px-4">
                                    {!! $groups->withQueryString()->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            {{-- </div> --}}
        </div>
    </div>
</section>
