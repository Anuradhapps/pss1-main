@props([
    'variant' => 'neutral',
    'dot' => false,
])

@php
    $variantClasses = [
        'primary' => 'bg-primary-light text-primary border-primary/20',
        'secondary' => 'bg-secondary/10 text-secondary dark:bg-secondary/30 dark:text-ink border-secondary/20',
        'active' => 'bg-success-light text-success border-success/25',
        'approved' => 'bg-success-light text-success border-success/25',
        'resolved' => 'bg-success-light text-success border-success/25',
        'success' => 'bg-success-light text-success border-success/25',
        'pending' => 'bg-warning-light text-warning border-warning/25',
        'investigating' => 'bg-warning-light text-warning border-warning/25',
        'warning' => 'bg-warning-light text-warning border-warning/25',
        'rejected' => 'bg-danger-light text-danger border-danger/25',
        'critical' => 'bg-danger-light text-danger border-danger/25',
        'danger' => 'bg-danger-light text-danger border-danger/25',
        'info' => 'bg-info-light text-info border-info/25',
        'inactive' => 'bg-subtle text-ink-secondary border-line-strong',
        'neutral' => 'bg-subtle text-ink-secondary border-line-strong',
        'gray' => 'bg-subtle text-ink-secondary border-line-strong',
    ][$variant] ?? 'bg-subtle text-ink-secondary border-line-strong';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-ds-sm text-xs font-medium border {$variantClasses}"]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
    @endif
    {{ $slot }}
</span>
