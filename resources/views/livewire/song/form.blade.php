    <div class="space-y-6">

        <div>
            <label for="song_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.songname')}}</label>
            <flux:input wire:model="form.song_name" type="text"  autocomplete="form.song_name" placeholder="{{ __('song.songname') }}"/>
        </div>

        <div class='w-44'>
            <label for="ecd" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.ecd')}}</label>
            <x-locale-date-input id="ecd" name="ecd" wire-model="form.ecd" :label="__('song.ecd')" />
        </div>

        <div>
            @if (isset($song))
                <flux:button variant="primary" type="submit">{{ __('song.changesongname') }}</flux:button>
            @else
                <flux:button variant="primary" type="submit">{{ __('song.add') }}</flux:button>
            @endif
        </div>
    </div>
