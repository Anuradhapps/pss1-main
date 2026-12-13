@props([
    'options' => [],
    'required' => false,
    'name' => '',
    'label' => '',
    'value' => '',
])

@php
    if ($label === '') {
        $label = ucwords(strtolower(implode(' ', preg_split('/(?=[A-Z])/', str_replace('_', ' ', $name)))));
    }

    $options = array_merge(
        [
            'dateFormat' => 'd-m-Y',
            'enableTime' => false,
            'time_24hr' => true,
            'mode' => 'range',
        ],
        $options,
    );
@endphp

<div class="w-full">
    @if ($label !== 'none')
        <label for="{{ $name }}" class="ds-label">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted z-10">
            <x-icon name="calendar" size="sm" />
        </span>
        <input x-data x-init="flatpickr($refs.input, {{ json_encode((object) $options) }})" x-ref="input" type="text" id="{{ $name }}"
            name="{{ $name }}" value="{{ old($name, $value ?: $slot) }}" placeholder="Select date range"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'ds-input pl-9']) }} />

        @error($name)
            <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>
