@props([
    'route' => '',
    'icon' => '',
    'class' => '',
])

@php
    $active = Route::is($route);
    $stateClasses = $active
        ? 'bg-primary text-white font-semibold shadow-xs'
        : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white';
@endphp

<a href="{{ route($route) }}" @click="sidebarOpen = false"
    title="{{ trim(strip_tags($slot)) }}"
    @class([
        'flex items-center gap-3 w-full px-3 py-2.5 text-sm font-medium rounded-ds-md transition-colors duration-150 group',
        $stateClasses,
        $class,
    ])>
    @if ($icon)
        <x-icon :name="$icon" size="md"
            class="{{ $active ? 'text-white' : 'text-sidebar-muted group-hover:text-white transition-colors' }}" />
    @endif
    <span class="sidebar-label truncate">{{ $slot }}</span>
</a>
