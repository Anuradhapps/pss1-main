@props([
    'required' => false,
    'type' => 'text',
    'name' => '',
    'label' => '',
    'value' => '',
    'placeholder' => '',
])

@php
    if ($label === '') {
        $label = ucwords(strtolower(implode(' ', preg_split('/(?=[A-Z])/', str_replace('_', ' ', $name)))));
    }
@endphp

<div class="w-full" x-data="{ showPwd: false }">
    @if ($label !== 'none')
        <label for="{{ $name }}" class="ds-label">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input
            @if ($type === 'password') :type="showPwd ? 'text' : 'password'" @else type="{{ $type }}" @endif
            id="{{ $name }}" name="{{ $name }}"
            value="{{ old($name, $slot ?: $value) }}" placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge([
                'class' =>
                    'ds-input' . ($type === 'password' ? ' pr-10' : ''),
            ]) }} />

        @if ($type === 'password')
            <button type="button" aria-label="Toggle password visibility"
                @click="showPwd = !showPwd"
                class="absolute inset-y-0 right-2.5 flex items-center text-ink-muted hover:text-ink transition-colors">
                <span x-show="!showPwd"><x-icon name="eye" size="sm" /></span>
                <span x-show="showPwd" style="display: none;"><x-icon name="eye-off" size="sm" /></span>
            </button>
        @endif

        @error($name)
            <p class="mt-1.5 text-xs font-medium text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>
