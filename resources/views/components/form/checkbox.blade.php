@props([
    'name' => '',
    'id' => '',
    'label' => '',
    'value' => '',
    'selected' => null,
])

@php
    $id = $id ?: $name;

    if ($label === '') {
        $label = ucwords(strtolower(implode(' ', preg_split('/(?=[A-Z])/', str_replace('_', ' ', $name)))));
    }
@endphp

<div class="flex items-center mb-2 gap-2.5">
    <input type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
        @checked($selected == $value)
        {{ $attributes->merge([
            'class' => 'h-4 w-4 accent-primary text-primary border-line-strong rounded-ds-sm focus:ring-2 focus:ring-primary/30 cursor-pointer',
        ]) }}>
    <label for="{{ $id }}" class="text-sm text-ink cursor-pointer select-none">
        {{ $label }}
    </label>
</div>
