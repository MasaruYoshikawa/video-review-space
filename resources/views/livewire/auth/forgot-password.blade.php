 <div class="flex flex-col gap-6">
    <x-auth-header :title="__('auth.ifforgotpassword')" :description="__('')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('auth.inputEmailAddress')"
            type="email"
            required
            autofocus
            placeholder="email@example.com"
        />

        <flux:button variant="primary" type="submit" class="w-full">{{ __('auth.sendlinkforpasswordreset') }}</flux:button>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
        {{ __('auth.orbacktologin') }}
        <flux:link :href="route('login')" wire:navigate>{{ __('auth.loginButton') }}</flux:link>
    </div>
</div>
