@props(['title', 'description' => null, 'icon' => 'trending-up', 'backRoute' => null, 'backText' => 'Back'])

<div {{ $attributes->merge([
    'class' => 'mb-6 rounded-ds-lg border border-line bg-surface shadow-ds-xs',
]) }}>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-5">
        <div class="flex min-w-0 items-center gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-ds-md bg-primary-light text-primary border border-primary/15">
                <x-icon :name="$icon" size="lg" />
            </div>

            <div class="min-w-0">
                <h1 class="truncate text-xl sm:text-2xl font-bold leading-tight tracking-tight text-ink">
                    {{ $title }}
                </h1>
                @if ($description)
                    <p class="mt-1 text-[13px] text-ink-secondary truncate">
                        {{ $description }}
                    </p>
                @endif
            </div>
        </div>

        @if ($backRoute)
            <a href="{{ route($backRoute) }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 h-10 rounded-ds-md border border-line-strong bg-surface px-4 text-sm font-medium text-ink shadow-ds-xs transition-colors hover:bg-subtle">
                <x-icon name="arrow-left" size="sm" />
                <span>{{ $backText }}</span>
            </a>
        @endif
    </div>
</div>
