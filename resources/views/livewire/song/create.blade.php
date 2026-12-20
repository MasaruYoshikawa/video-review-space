<section class="w-full">
    <div class="relative mb-2 w-full">
        <flux:heading size="xl" level="1">{{ __('song.title') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">Add a new {{ __('Song') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    <div class="py-4">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-2 sm:p-4 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    <div class="flow-root">
                        <div class="max-w-xl py-2 align-middle">
                            <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                @csrf
                                @include('livewire.song.form')
                            </form>

                    {{-- <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('songs.index')">{{ __('Back') }}</flux:button>
                        </div>
                    </div> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
