@props(['title', 'description' => null, 'icon' => 'fas fa-chart-line', 'backRoute' => null, 'backText' => 'Back'])

<div
    {{ $attributes->merge([
        'class' => 'mb-4 rounded-xl border border-slate-200/80 bg-white shadow-[0_1px_2px_rgba(0,0,0,0.03)] dark:border-slate-800 dark:bg-slate-900',
    ]) }}>
    <div class="flex items-center justify-between gap-3 px-5 py-4">
        <div class="flex min-w-0 items-center gap-3.5">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary border border-primary/15 dark:bg-emerald-500/15 dark:text-emerald-400">
                <i class="{{ $icon }} text-base" aria-hidden="true"></i>
            </div>

            <div class="min-w-0">
                <h1 class="truncate text-lg sm:text-xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white">
                    {{ $title }}
                </h1>
                @if ($description)
                    <p class="mt-0.5 text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>

        @if ($backRoute)
            <a href="{{ route($backRoute) }}"
                class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                <span>{{ $backText }}</span>
            </a>
        @endif
    </div>
</div>
