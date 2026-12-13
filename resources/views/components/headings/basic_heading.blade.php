@props(['title', 'description' => null, 'icon' => null])

<div
    class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 bg-white dark:bg-slate-900 px-5 py-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
    <div class="flex items-center gap-3.5 min-w-0">
        @if ($icon)
            <div
                class="w-10 h-10 shrink-0 rounded-lg bg-primary/10 dark:bg-emerald-500/15 border border-primary/15 flex items-center justify-center text-primary dark:text-emerald-400">
                <i class="{{ $icon }} text-base" aria-hidden="true"></i>
            </div>
        @endif
        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight truncate">
                {{ $title }}
            </h1>
            @if ($description)
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $description }}</p>
            @endif
        </div>
    </div>

    @if (isset($actions))
        <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
            {{ $actions }}
        </div>
    @endif
</div>
