@props([
    'alignment' => 'right',
    'label' => '',
])

@php
    $alignmentClasses = [
        'left' => 'left-0',
        'right' => 'right-0',
    ];
@endphp

<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <div>
        <button @click="open = !open" type="button"
            {{ $attributes->merge(['class' => 'inline-flex items-center justify-between gap-2 w-full h-10 rounded-ds-md border border-line-strong px-3.5 bg-surface text-sm font-medium text-ink hover:bg-subtle focus:outline-none focus:ring-2 focus:ring-primary/30 transition-colors duration-150']) }}
            id="options-menu" aria-haspopup="true" :aria-expanded="open">
            <span>{{ $label }}</span>
            <x-icon name="chevron-down" size="sm" class="text-ink-muted transition-transform duration-150"
                x-bind:class="open ? 'rotate-180' : ''" />
        </button>
    </div>

    <div class="absolute {{ $alignmentClasses[$alignment] ?? 'right-0' }} z-40 bg-surface border border-line rounded-ds-lg shadow-ds-md mt-1.5 min-w-[180px] w-full p-1.5"
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
        style="display: none;">
        {{ $slot }}
    </div>
</div>
