


<div class="max-w-xl py-2 align-middle ">

    {{-- <dt class="text-sm font-medium leading-6 text-gray-900">
        <flux:textarea wire:model="form.mailbody" type="text"  autocomplete="form.mailbody" placeholder="メール本文"  rows="5" cols="33"/>
    </dt> --}}
    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-5 sm:mt-0  space-y-4">
        <flux:textarea wire:model="form.mailbody" type="text"   autocomplete="form.mailbody" placeholder="{{ __('group.mailbody') }}"  rows="4" cols="50"/>
        @error('form.mailbody')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
        <flux:button variant="primary" type="submit">{{ __('group.sendemail') }}</flux:button>
    </dd>

    @if (session()->has('message'))
        <div class="p-4 mt-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
            <span class="font-medium">{{ session('message') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 mt-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif


</div>

