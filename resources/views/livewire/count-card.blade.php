@php
    $toneMap = [
        'Users' => ['border' => 'border-l-secondary', 'badge' => 'bg-secondary/10 text-secondary dark:bg-secondary/40 dark:text-ink'],
        'Collectors' => ['border' => 'border-l-primary', 'badge' => 'bg-primary-light text-primary'],
        'Provinces' => ['border' => 'border-l-info', 'badge' => 'bg-info-light text-info'],
        'Districts' => ['border' => 'border-l-primary', 'badge' => 'bg-primary-light text-primary'],
        'ASC' => ['border' => 'border-l-secondary', 'badge' => 'bg-subtle text-ink-secondary'],
        'AiRanges' => ['border' => 'border-l-success', 'badge' => 'bg-success-light text-success'],
        'Pests' => ['border' => 'border-l-warning', 'badge' => 'bg-warning-light text-warning'],
        'ConductedPrograms' => ['border' => 'border-l-info', 'badge' => 'bg-info-light text-info'],
    ];
    $tone = $toneMap[$cardName] ?? ['border' => 'border-l-primary', 'badge' => 'bg-primary-light text-primary'];
@endphp

<div wire:key="{{ $cardName }}"
    class="bg-surface border border-line border-l-4 {{ $tone['border'] }} rounded-ds-lg px-5 py-4 shadow-ds-xs transition-shadow duration-150 hover:shadow-ds-sm">
    <div class="flex items-center justify-between gap-3">
        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-secondary truncate">
                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', $cardName) }}
            </p>
            <h3 class="mt-1.5 text-2xl font-bold leading-none tracking-tight tabular-nums text-ink">
                {{ number_format((int) $userCount) }}
            </h3>
        </div>

        <div class="shrink-0 w-10 h-10 rounded-ds-md flex items-center justify-center {{ $tone['badge'] }}">
            <x-icon :name="$iconName" size="md" />
        </div>
    </div>
</div>
