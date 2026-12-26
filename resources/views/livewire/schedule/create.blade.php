<section class="w-1/2">

    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{__('schedule.add')}}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div>
        @if (session()->has('schedule_added'))
            <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                <span class="font-medium"> {{ session('schedule_added') }}</span>
            </div>
        @endif
    </div>

    <div class="w-half ">
        <div>
            <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                @csrf
                <input hidden type='text' class='form-control' id='group_id' name='group_id' value='{{ $group_id }}'>
                <div class="space-y-6">

                    <div>
                        <label for='title' class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{ __('schedule.schedule') }}</label>
                        <flux:input type="text" wire:model="title" id="title" name='title' required class='bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500'>
                        </flux:input>
                    </div>

                    {{-- <div>
                        <label for="description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.description')}}</label>
                        <flux:textarea id="description" wire:model="description" name="description" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></textarea>
                        </flux:input>
                    </div> --}}

                    <div class="flex justify-left space-x-4">
                        <div class='w-44 space-y-2'>
                            <label for="start" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.start')}}</label>
                            <x-locale-date-input id="start" name="start" wire-model="start" :value="$start" :required="true" :label="__('schedule.start')" />
                            <flux:input type='time' wire:model="startTime" id="startTime" name='startTime' class=' text-gray-900 text-sm rounded-lg'>
                            </flux:input>
                        </div>
                        <div class='w-44 space-y-2'>
                            <label for="end" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.end')}}</label>
                            <x-locale-date-input id="end" name="end" wire-model="end" :value="$end" :required="true" :label="__('schedule.end')" />
                            <flux:input type='time' wire:model="endTime" id="endTime" name='endTime' class=' text-gray-900 text-sm rounded-lg'>
                            </flux:input>
                        </div>
                        <div class='w-40'>
                            <label for="color">{{__('schedule.color')}}</label>
                            <flux:input type="color"  wire:model="color" id="color" name='color' class=' bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg'>
                            </flux:input>
                        </div>
                    </div>

                    <div class="py-4">
                        <flux:button variant="primary" type="submit">{{ __('schedule.add') }}</flux:button>
                    </div>

            </form>
        </div>

        <div>
            <form name="schedule-group-change" id="group-change" method="get" action="{{ route('schedule.show')}}">
                <input hidden type='text' class='form-control' id='selectedGroupID' name='selectedGroupID' value='{{ $group_id }}'>
                <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-10 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" variant="primary" type="submit">
                    {{ __('schedule.back') }}
                </button>
            </form>
        </div>
    </div>

{{-- <section class="w-full">
    <form action="{{ URL('/create-schedule') }}" method="POST">
        @csrf
        <input hidden type='text' class='form-control' id='group_id' name='group_id' value='{{ $group_id }}'>

        <label for='title'>{{ __('schedule.title') }}</label>
        <input type='text' class='form-control' id='title' name='title'>

        <label for="start">{{__('schedule.start')}}</label>
        <input type='date' class='form-control' id='start' name='start' required value='{{ now()->toDateString() }}'>

        <label for="end">{{__('schedule.end')}}</label>
        <input type='date' class='form-control' id='end' name='end' required value='{{ now()->toDateString() }}'>


        <label for="description">{{__('schedule.description')}}</label>
        <textarea id="description" name="description"></textarea>

        <label for="color">{{__('schedule.color')}}</label>
        <input type="color" id="color" name="color" />

        <input type="submit" value="Save" class="btn btn-success" />
    </form>
</section> --}}

  </body>
</html>

</section>

