@props([
    'id',
    'name' => null,
    'wireModel' => null,
    'value' => null,
    'required' => false,
    'label' => null,
    'inputClass' => 'w-full rounded-lg border border-zinc-300 bg-white py-2 ps-3 pe-9 text-sm text-gray-900 shadow-xs focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white',
])

@php
    $name ??= $id;
    $initialIso = is_string($value) && trim($value) !== ''
        ? substr(str_replace('/', '-', trim($value)), 0, 10)
        : '';
    $initialDisplay = $initialIso !== ''
        ? str_replace('-', '/', $initialIso)
        : '';
@endphp

@if(app()->isLocale('ja'))
    <div
        x-data="{
            @if($wireModel)
                iso: $wire.entangle(@js($wireModel)),
            @else
                iso: @js($initialIso),
            @endif
            display: @js($initialDisplay),
            init() {
                const readCurrentIso = () => {
                    if (typeof this.iso === 'string' && this.iso) {
                        return this.iso;
                    }
                    @if($wireModel)
                    if (typeof $wire !== 'undefined' && typeof $wire.get === 'function') {
                        const wireVal = $wire.get(@js($wireModel));
                        if (typeof wireVal === 'string' && wireVal) {
                            return wireVal;
                        }
                    }
                    @endif
                    return @js($initialIso);
                };

                this.syncDisplay(readCurrentIso());
                this.$nextTick(() => this.syncDisplay(readCurrentIso()));
                this.$watch('iso', (val) => {
                    if (typeof val === 'string') {
                        this.syncDisplay(val);
                    }
                });
            },
            syncDisplay(val) {
                if (!val) {
                    this.display = '';
                    return;
                }
                this.display = String(val).slice(0, 10).replace(/-/g, '/');
            },
            setFromIso(val) {
                this.iso = val ? String(val).slice(0, 10).replace(/\//g, '-') : '';
                this.syncDisplay(this.iso);
            },
            onTextChange() {
                const raw = (this.display || '').trim();
                if (!raw) {
                    this.iso = '';
                    return;
                }
                const m = raw.match(/^(\d{4})[\/-](\d{1,2})[\/-](\d{1,2})$/);
                if (m) {
                    const yyyy = m[1];
                    const mm = m[2].padStart(2, '0');
                    const dd = m[3].padStart(2, '0');
                    this.iso = `${yyyy}-${mm}-${dd}`;
                    this.display = `${yyyy}/${mm}/${dd}`;
                }
            },
            openPicker(el) {
                try {
                    if (el && typeof el.showPicker === 'function') {
                        el.showPicker();
                    }
                } catch (_) {}
            }
        }"
        x-on:set-locale-date.window="if ($event.detail?.id === '{{ $id }}') setFromIso($event.detail.value)"
        class="relative flex items-center"
    >
        @if(! $wireModel)
            <input type="hidden" id="{{ $id }}" name="{{ $name }}" value="{{ $initialIso }}" x-model="iso" />
        @endif

        <input
            type="text"
            @if($wireModel) id="{{ $id }}" name="{{ $name }}" @endif
            value="{{ $initialDisplay }}"
            x-model="display"
            x-on:change="onTextChange()"
            placeholder="yyyy/mm/dd"
            inputmode="numeric"
            @if($required) required @endif
            class="{{ $inputClass }}"
        />
        <span
            aria-hidden="true"
            class="pointer-events-none absolute end-2.5 text-zinc-500 dark:text-zinc-300"
        >
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
        </span>
        <input
            type="date"
            x-ref="picker"
            value="{{ $initialIso }}"
            x-model="iso"
            x-on:input="syncDisplay($el.value)"
            x-on:change="iso = $el.value; syncDisplay($el.value)"
            x-on:click="openPicker($el)"
            aria-label="{{ $label ?? $name }}"
            title="{{ $label ?? $name }}"
            class="absolute end-0 top-0 z-10 h-full w-9 cursor-pointer opacity-0 [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:cursor-pointer"
        />
    </div>
    @if($wireModel)
        @error($wireModel)
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
@else
    <flux:input
        @if($wireModel) wire:model="{{ $wireModel }}" @endif
        type="date"
        id="{{ $id }}"
        name="{{ $name }}"
        :value="$initialIso"
        :required="$required"
        class="text-gray-900 text-sm rounded-lg"
    />
@endif
