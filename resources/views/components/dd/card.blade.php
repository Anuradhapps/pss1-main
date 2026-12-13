@props(['title' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'rounded-ds-lg border border-line bg-surface p-6 shadow-ds-xs transition-colors duration-200']) }}>
    @if ($title)
        <div class="mb-4 pb-3 border-b border-line flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                @if ($icon)
                    <div class="w-8 h-8 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                        <x-icon :name="$icon" size="sm" />
                    </div>
                @endif
                <h2 class="text-base font-semibold tracking-tight text-ink truncate">
                    {{ $title }}
                </h2>
            </div>
        </div>
    @endif

    <div class="space-y-4 text-sm leading-relaxed text-ink-secondary">
        {{ $slot }}
    </div>
</div>
