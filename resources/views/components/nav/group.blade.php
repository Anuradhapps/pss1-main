@props([
    'label' => '',
    'icon' => '',
    'route' => '',
    'activeRoutes' => null,
])

@php
    $activeRoutes = $activeRoutes ?: $route . '*';
    $isAnyActive = collect(explode('|', $activeRoutes))->contains(fn($pattern) => Route::is(trim($pattern)));
    $openState = $isAnyActive ? '{ isOpen: true }' : '{ isOpen: false }';
@endphp

<div x-data="{{ $openState }}" class="block w-full">
    <button type="button" @click="isOpen = !isOpen" :aria-expanded="isOpen" title="{{ $label }}"
        class="w-full flex items-center justify-between px-3 py-2.5 cursor-pointer transition-colors duration-150 group rounded-ds-md
               {{ $isAnyActive ? 'bg-sidebar-hover text-white font-semibold' : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">

        <div class="flex items-center gap-3 min-w-0">
            @if ($icon)
                <x-icon :name="$icon" size="md"
                    class="{{ $isAnyActive ? 'text-white' : 'text-sidebar-muted group-hover:text-white transition-colors' }}" />
            @endif
            <span class="sidebar-label text-sm font-medium truncate">{{ $label }}</span>
        </div>

        <span class="sidebar-chevron transition-transform duration-200 text-sidebar-muted" :class="{ 'rotate-180': isOpen }">
            <x-icon name="chevron-down" size="xs" />
        </span>
    </button>

    <div x-show="isOpen" x-collapse
        class="sidebar-submenu mt-1 ml-4 border-l border-sidebar-border pl-3 space-y-1 overflow-hidden">
        {{ $slot }}
    </div>
</div>
