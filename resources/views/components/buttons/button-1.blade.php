@props([
    'type' => 'button',
    'color' => 'primary',
    'href' => null,
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 h-10 px-4 text-sm font-medium rounded-ds-md shadow-ds-xs transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1';
    $colors = [
        'primary' => 'text-ink-inverse bg-primary hover:bg-primary-hover focus:ring-primary/40',
        'danger' => 'text-ink-inverse bg-danger hover:bg-danger/90 focus:ring-danger/40',
        'success' => 'text-ink-inverse bg-success hover:bg-success/90 focus:ring-success/40',
        'secondary' => 'text-ink bg-surface border border-line-strong hover:bg-subtle focus:ring-primary/30',
    ];
    $colorClasses = $colors[$color] ?? $colors['primary'];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$baseClasses $colorClasses"]) }}>
        @if ($icon)
            <x-icon :name="$icon" size="sm" />
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $colorClasses"]) }}>
        @if ($icon)
            <x-icon :name="$icon" size="sm" />
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
