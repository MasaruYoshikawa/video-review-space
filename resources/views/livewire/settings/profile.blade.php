<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('プロファイル')" :subheading="__('')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">

            <flux:input wire:model="name" :label="__('名前')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input :value="$email" :label="__('メールアドレス')" type="email" autocomplete="email" disabled readonly />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <flux:input wire:model="part" :label="__('担当（役割）')" type="text" autocomplete="part" />
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('保存') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('保存しました') }}
                </x-action-message>
            </div>
        </form>

        @if (filled(auth()->user()?->password))
            <livewire:settings.delete-user-form />
        @endif
    </x-settings.layout>
</section>
