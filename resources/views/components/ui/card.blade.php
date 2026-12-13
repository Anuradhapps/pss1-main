@props([
    'padding' => 'p-6',
    'shadow' => 'shadow-ds-xs',
])

<div {{ $attributes->merge(['class' => "bg-surface border border-line rounded-ds-lg {$shadow} transition-colors duration-200 overflow-hidden"]) }}>
    @if (isset($header))
        <div class="px-6 py-4 border-b border-line bg-surface">
            {{ $header }}
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="px-6 py-3.5 border-t border-line bg-subtle">
            {{ $footer }}
        </div>
    @endif
</div>
