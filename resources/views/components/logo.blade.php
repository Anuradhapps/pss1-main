@props([
    'variant' => 'light', // 'dark' for Deep Navy sidebar, 'light' for white/warm surfaces
])

@php
    $isDarkSurface = $variant === 'dark';
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3 w-full min-w-0']) }}>
    <div class="flex-shrink-0 flex items-center justify-center h-9 w-9 rounded-ds-md {{ $isDarkSurface ? 'bg-white/95 border border-white/15 shadow-xs' : 'bg-surface border border-line shadow-ds-xs' }}">
        <img src="{{ asset('images/LOGO.webp') }}" alt="National Pest Surveillance System Logo"
            class="h-7 w-7 object-contain" />
    </div>

    <div class="sidebar-label flex flex-col justify-center min-w-0 leading-tight">
        <span class="text-[15px] font-bold tracking-tight {{ $isDarkSurface ? 'text-white' : 'text-ink' }}">
            NPSS
        </span>
        <span class="mt-0.5 text-[10px] font-medium uppercase tracking-wider truncate {{ $isDarkSurface ? 'text-sidebar-muted' : 'text-ink-secondary' }}">
            Pest Surveillance
        </span>
    </div>
</div>
