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
        <input x-data x-init="flatpickr($refs.input, {{ json_encode((object) $options) }})" x-ref="input" id="{{ $name }}" name="{{ $name }}"
            type="text" value="{{ $slot }}" placeholder="dd-mm-yyyy" {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'ds-input']) }} />

        @error($name)
            <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>
