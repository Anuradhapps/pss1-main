@props(['value', 'title', 'color' => 'green', 'icon' => null])

@php
    $styles = [
        'green' => [
            'text' => 'text-primary',
            'bg' => 'bg-primary-light',
            'border' => 'border-l-primary',
            'icon' => 'user-check',
        ],
        'red' => [
            'text' => 'text-danger',
            'bg' => 'bg-danger-light',
            'border' => 'border-l-danger',
            'icon' => 'user-x',
        ],
        'blue' => [
            'text' => 'text-info',
            'bg' => 'bg-info-light',
            'border' => 'border-l-info',
            'icon' => 'users',
        ],
        'yellow' => [
            'text' => 'text-warning',
            'bg' => 'bg-warning-light',
            'border' => 'border-l-warning',
            'icon' => 'clock',
        ],
    ];

    $style = $styles[$color] ?? $styles['green'];
    $iconName = $icon ?? $style['icon'];
@endphp

<div class="rounded-ds-lg border border-line border-l-4 {{ $style['border'] }} bg-surface px-5 py-4 shadow-ds-xs transition-shadow duration-150 hover:shadow-ds-sm">
    <div class="flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate text-xs font-semibold uppercase tracking-wider text-ink-secondary">
                {{ $title }}
            </p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight tabular-nums text-ink">
                {{ is_numeric($value) ? number_format((int) $value) : $value }}
            </h2>
        </div>

        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-ds-md {{ $style['bg'] }} {{ $style['text'] }}">
            <x-icon :name="$iconName" size="md" />
        </div>
    </div>
</div>
