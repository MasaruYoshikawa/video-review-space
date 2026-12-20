
<div class="space-y-6">

    <div class="w-70">
        <flux:input wire:model="form.group_name" type="text"  autocomplete="form.group_name" placeholder="{{ __('group.groupname') }}"/>
    </div>

    <div class="w-100">
        <flux:input wire:model="form.description" type="text"  autocomplete="form.description" placeholder="{{ __('group.description') }}"/>
    </div>

    <div class="w-30">
        <select required wire:model="form.group_type" class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            <option value=""></option>
                @foreach ($group_types as $group_type)
                    <option value="{{ $group_type->id }}">{{$group_type->type_name}}</option>
                @endforeach
        </select>
    </div>

    @if(isset($group))
        <flux:button variant="primary" type="submit">{{ __('group.change') }}</flux:button>
    @else
        <flux:button variant="primary" type="submit">{{ __('group.add') }}</flux:button>
    @endif
</div>
