@props(['type' => 'submit', 'variant' => 'primary'])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 text-sm font-medium rounded-ds-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'text-ink-inverse bg-primary hover:bg-primary-hover shadow-ds-xs focus:ring-primary/40',
        'secondary' => 'text-ink-inverse bg-secondary hover:bg-secondary-hover shadow-ds-xs focus:ring-secondary/40',
        'outline' => 'text-ink bg-surface border border-line-strong hover:bg-subtle focus:ring-primary/30',
        'danger' => 'text-ink-inverse bg-danger hover:bg-danger/90 shadow-ds-xs focus:ring-danger/40',
        'ghost' => 'text-ink-secondary hover:bg-subtle hover:text-ink focus:ring-primary/30',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
