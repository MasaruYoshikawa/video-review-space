<div class="space-y-4">

    <div class="flex items-center gap-4">
        <flux:input type="email" wire:model="email" autocomplete="email" placeholder="demo@example.com"/>
        <flux:button variant="primary" type="submit">{{ __('group.invitemember') }}</flux:button>
    </div>

    <p class="text-xs text-gray-500">{!! nl2br(e(__('group.invite_hint'))) !!}</p>

    @error('email')
        <div class="text-sm text-red-600">{{ $message }}</div>
    @enderror

    <div>
        @if (session()->has('invitaion_message'))
            <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                <span class="font-medium"> {{ session('invitaion_message') }}</span>
            </div>
        @endif
    </div>

</div>
