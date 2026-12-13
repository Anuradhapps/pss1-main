@props([
    'title' => '',
    'subtitle' => '',
    'icon' => null,
    'class' => '',
    'buttonText' => null,
    'buttonAction' => '#',
    'buttonIcon' => 'fas fa-plus',
    'buttonColor' => 'blue',
])

@php
    $buttonColors = [
        'blue' => 'bg-primary hover:bg-primary-hover focus:ring-primary/40',
        'red' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500/40',
        'green' => 'bg-primary hover:bg-primary-hover focus:ring-primary/40',
        'gray' => 'bg-slate-700 hover:bg-slate-800 focus:ring-slate-500/40',
        'purple' => 'bg-primary hover:bg-primary-hover focus:ring-primary/40',
    ];

    $buttonColorClasses = $buttonColors[$buttonColor] ?? $buttonColors['blue'];
@endphp

<div
    class="mb-4 w-full rounded-xl border border-slate-200/80 bg-white shadow-[0_1px_2px_rgba(0,0,0,0.03)] transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 {{ $class }}">
    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1 flex items-center gap-3.5">
            @if ($icon)
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary border border-primary/15 dark:bg-emerald-500/15 dark:text-emerald-400">
                    <i class="{{ $icon }} text-base" aria-hidden="true"></i>
                </div>
            @endif

            <div class="min-w-0">
                <h1 class="truncate text-lg sm:text-xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white">
                    {{ $title }}
                </h1>
                @if ($subtitle)
                    <p class="mt-0.5 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>

        @if ($buttonText)
            <a href="{{ $buttonAction }}"
                class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:shadow focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-slate-900 sm:w-auto {{ $buttonColorClasses }}">
                @if ($buttonIcon)
                    <i class="{{ $buttonIcon }} text-xs" aria-hidden="true"></i>
                @endif
                <span>{{ $buttonText }}</span>
            </a>
        @endif
    </div>
</div>
