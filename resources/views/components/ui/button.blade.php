@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'loading' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-medium rounded-ds-md transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed';

    $sizeClasses = [
        'sm' => 'h-8 px-3 text-xs',
        'md' => 'h-10 px-4 text-sm',
        'lg' => 'h-11 px-5 text-sm',
        'icon' => 'h-9 w-9 p-0',
    ][$size] ?? 'h-10 px-4 text-sm';

    $variantClasses = [
        'primary' => 'bg-primary hover:bg-primary-hover text-ink-inverse shadow-ds-xs focus:ring-primary/40',
        'secondary' => 'bg-secondary hover:bg-secondary-hover text-ink-inverse shadow-ds-xs focus:ring-secondary/40',
        'outline' => 'bg-surface hover:bg-subtle text-ink border border-line-strong focus:ring-primary/30',
        'ghost' => 'bg-transparent hover:bg-subtle text-ink-secondary hover:text-ink focus:ring-primary/30',
        'danger' => 'bg-danger hover:bg-danger/90 text-ink-inverse shadow-ds-xs focus:ring-danger/40',
        'success' => 'bg-success hover:bg-success/90 text-ink-inverse shadow-ds-xs focus:ring-success/40',
        'icon' => 'bg-transparent hover:bg-subtle text-ink-secondary hover:text-ink border border-transparent hover:border-line focus:ring-primary/30',
    ][$variant] ?? 'bg-primary hover:bg-primary-hover text-ink-inverse shadow-ds-xs focus:ring-primary/40';
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => "$baseClasses $sizeClasses $variantClasses"]) }}
    @if($loading) disabled @endif>
    @if($loading)
        <x-icon name="loader-2" size="sm" class="animate-spin" />
    @endif
    {{ $slot }}
</button>
