<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <flux:heading>{{ __('アカウント削除') }}</flux:heading>
        <flux:subheading>{{ __('アカウントとそれに紐づいた全てのデータが削除されます。') }}</flux:subheading>
    </div>

    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
            {{ __('アカウントを削除') }}
        </flux:button>
    </flux:modal.trigger>

    <flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
        <form wire:submit="deleteUser" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('本当にアカウントを削除してもよろしいですか?') }}</flux:heading>

                <flux:subheading>
                    {{ __('アカウントを削除すると、作成した楽曲、デモ、グループは全て完全に削除されます。それでもよろしければ、確認のためにパスワードを入力してください。') }}
                </flux:subheading>
            </div>

            <flux:input wire:model="password" :label="__('Password')" type="password" />

            <div class="flex justify-end space-x-2 rtl:space-x-reverse">
                <flux:modal.close>
                    <flux:button variant="filled">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>

                <flux:button variant="danger" type="submit">{{ __('アカウントを削除') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
