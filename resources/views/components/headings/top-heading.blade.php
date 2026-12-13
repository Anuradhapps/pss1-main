@props([
    'title' => '',
    'subtitle' => '',
    'icon' => null,
    'class' => '',
    'buttonText' => null,
    'buttonAction' => '#',
    'buttonIcon' => 'plus',
    'buttonColor' => 'primary',
])

@php
    $buttonColors = [
        'primary' => 'bg-primary hover:bg-primary-hover text-ink-inverse focus:ring-primary/40',
        'blue' => 'bg-primary hover:bg-primary-hover text-ink-inverse focus:ring-primary/40',
        'green' => 'bg-primary hover:bg-primary-hover text-ink-inverse focus:ring-primary/40',
        'purple' => 'bg-primary hover:bg-primary-hover text-ink-inverse focus:ring-primary/40',
        'red' => 'bg-danger hover:bg-danger/90 text-ink-inverse focus:ring-danger/40',
        'gray' => 'bg-secondary hover:bg-secondary-hover text-ink-inverse focus:ring-secondary/40',
    ];

    $buttonColorClasses = $buttonColors[$buttonColor] ?? $buttonColors['primary'];
@endphp

<div class="mb-6 w-full rounded-ds-lg border border-line bg-surface shadow-ds-xs {{ $class }}">
    <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1 flex items-center gap-4">
            @if ($icon)
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-ds-md bg-primary-light text-primary border border-primary/15">
                    <x-icon :name="$icon" size="lg" />
                </div>
            @endif

            <div class="min-w-0">
                <h1 class="truncate text-xl sm:text-2xl font-bold leading-tight tracking-tight text-ink">
                    {{ $title }}
                </h1>
                @if ($subtitle)
                    <p class="mt-1 text-[13px] text-ink-secondary">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>

        @if ($buttonText)
            <a href="{{ $buttonAction }}"
                class="inline-flex w-full sm:w-auto shrink-0 items-center justify-center gap-2 h-10 rounded-ds-md px-4 text-sm font-medium shadow-ds-xs transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $buttonColorClasses }}">
                @if ($buttonIcon)
                    <x-icon :name="$buttonIcon" size="sm" />
                @endif
                <span>{{ $buttonText }}</span>
            </a>
        @endif
    </div>
</div>
