<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('group.addgroup') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">Add a new {{ __('Group') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    <div class="py-4">
        <div class="max-w-full mx-auto sm:px-4 lg:px-4">
            <div class="p-4 sm:p-4 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    {{-- <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('groups.index')">{{ __('Back') }}</flux:button>
                        </div>
                    </div> --}}

                    <div class="flow-root">
                        <div class="mt-2 overflow-x-auto">
                            <div class="max-w-xl py-2 align-middle">
                                <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                    @csrf
                                    @include('livewire.group.form')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
