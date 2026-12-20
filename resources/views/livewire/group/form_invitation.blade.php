<div class="space-y-6">

    <div  class="flex items-center gap-4">

            <flux:input type="email" wire:model="email" autocomplete="form.group_name" placeholder="demo@example.com"/>
            <flux:button variant="primary" type="submit">{{ __('group.invitemember') }}</flux:button>
    </div>

    <div>
        @if (session()->has('invitaion_message'))
            <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                <span class="font-medium"> {{ session('invitaion_message') }}</span>
            </div>
        @endif
    </div>

</div>
