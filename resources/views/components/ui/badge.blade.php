@props([
    'variant' => 'info',
])

@php
    $variantClasses = [
        'primary' => 'bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-300 border-primary/20',
        'secondary' => 'bg-secondary/10 text-secondary dark:bg-sky-500/15 dark:text-sky-300 border-secondary/20',
        'success' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/25',
        'warning' => 'bg-amber-50 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300 border-amber-200 dark:border-amber-500/25',
        'danger' => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300 border-red-200 dark:border-red-500/25',
        'info' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300 border-sky-200 dark:border-sky-500/25',
        'gray' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700',
    ][$variant] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold border $variantClasses"]) }}>
    {{ $slot }}
</span>
