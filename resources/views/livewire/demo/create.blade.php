<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('demo.adddemo') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">Add a new {{ __('Demo') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    <div class="py-2">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full">

                    {{-- <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('songs.edit', $songid)">{{ __('Back') }}</flux:button>
                        </div>
                    </div> --}}

                    <div class="flow-root">
                        {{-- <div class="mt-8 overflow-x-auto"> --}}
                            <div class="max-w-xl py-4 align-middle">
                                @if(! empty($usesDirectCloudUpload))
                                    <form role="form">
                                        @include('livewire.demo.form')
                                    </form>
                                @else
                                    <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                        @csrf
                                        @include('livewire.demo.form')
                                    </form>
                                @endif
                            </div>
                        {{-- </div> --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
