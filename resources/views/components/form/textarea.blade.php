@props([
    'name' => '',
    'label' => '',
    'value' => '',
    'required' => '',
])

@if ($label === 'none')
@elseif ($label === '')
    @php
        $label = str_replace('_', ' ', $name);
        $label = preg_split('/(?=[A-Z])/', $label);
        $label = implode(' ', $label);
        $label = ucwords(strtolower($label));
    @endphp
@endif

<div class="w-full">
    @if ($label != 'none')
        <label for="{{ $name }}" class="ds-label">
            {{ $label }}
            @if ($required != '')
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <textarea name="{{ $name }}" id="{{ $name }}"
        {{ $attributes->merge(['class' => 'ds-input min-h-[96px]']) }}>{{ $slot }}</textarea>

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
