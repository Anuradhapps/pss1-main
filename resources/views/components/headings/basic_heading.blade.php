@props(['title', 'description' => null, 'icon' => null, 'breadcrumbs' => null])

<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-surface px-6 py-5 rounded-ds-lg border border-line shadow-ds-xs">
    <div class="flex items-center gap-4 min-w-0">
        @if ($icon)
            <div class="w-11 h-11 shrink-0 rounded-ds-md bg-primary-light border border-primary/15 flex items-center justify-center text-primary">
                <x-icon :name="$icon" size="lg" />
            </div>
        @endif
        <div class="min-w-0">
            @if ($breadcrumbs)
                <div class="text-xs text-ink-muted mb-1 flex items-center gap-1.5">
                    {{ $breadcrumbs }}
                </div>
            @endif
            <h1 class="text-xl sm:text-2xl font-bold text-ink tracking-tight leading-tight truncate">
                {{ $title }}
            </h1>
            @if ($description)
                <p class="text-[13px] text-ink-secondary mt-1">{{ $description }}</p>
            @endif
        </div>
    </div>

    @if (isset($actions))
        <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto">
            {{ $actions }}
        </div>
    @endif
</div>
