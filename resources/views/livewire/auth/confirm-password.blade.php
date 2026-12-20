<div class="flex flex-col gap-6">
    <x-auth-header
        :title="__('auth.confirmpassword')"
        :description="__('This is a secure area of the application. Please confirm your password before continuing.')"
    />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="confirmPassword" class="flex flex-col gap-6">
        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('auth.inputPassword')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('auth.newpassword')"
        />

        <flux:button variant="primary" type="submit" class="w-full">{{ __('auth.confirm') }}</flux:button>
    </form>
</div>
