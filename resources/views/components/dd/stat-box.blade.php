@props(['value', 'title', 'color' => 'blue'])

@php
    $styles = [
        'green' => [
            'text' => 'text-primary dark:text-emerald-400',
            'bg' => 'bg-primary/10 dark:bg-emerald-500/15',
            'border' => 'border-l-primary',
            'icon' => 'fa-user-check',
        ],
        'red' => [
            'text' => 'text-red-700 dark:text-red-400',
            'bg' => 'bg-red-50 dark:bg-red-500/15',
            'border' => 'border-l-red-600',
            'icon' => 'fa-user-slash',
        ],
        'blue' => [
            'text' => 'text-sky-700 dark:text-sky-400',
            'bg' => 'bg-sky-50 dark:bg-sky-500/15',
            'border' => 'border-l-sky-600',
            'icon' => 'fa-users',
        ],
        'yellow' => [
            'text' => 'text-amber-700 dark:text-amber-400',
            'bg' => 'bg-amber-50 dark:bg-amber-500/15',
            'border' => 'border-l-amber-600',
            'icon' => 'fa-user-clock',
        ],
    ];

    $style = $styles[$color] ?? $styles['blue'];
@endphp

<div
    class="rounded-xl border border-slate-200/80 dark:border-slate-800 border-l-4 {{ $style['border'] }} bg-white dark:bg-slate-900 px-4 py-3.5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] transition-all duration-200 hover:shadow-sm">
    <div class="flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                {{ $title }}
            </p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight tabular-nums text-slate-900 dark:text-white">
                {{ is_numeric($value) ? number_format((int) $value) : $value }}
            </h2>
        </div>

        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $style['bg'] }}">
            <i class="fas {{ $style['icon'] }} text-sm {{ $style['text'] }}" aria-hidden="true"></i>
        </div>
    </div>
</div>
