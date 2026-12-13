@props([
    'route' => '',
    'href' => null,
    'active' => null,
    'icon' => '',
    'badge' => null,
    'class' => '',
])

@php
    $isActive = $active !== null ? (bool) $active : ($route !== '' && Route::is($route));
    $url = $href ?? ($route !== '' ? route($route) : '#');
    $stateClasses = $isActive
        ? 'bg-primary text-white font-semibold shadow-xs'
        : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white';
@endphp

<a href="{{ $url }}" @click="sidebarOpen = false"
    title="{{ trim(strip_tags($slot)) }}"
    @class([
        'flex items-center gap-3 w-full px-3 py-2.5 text-sm font-medium rounded-ds-md transition-colors duration-150 group',
        $stateClasses,
        $class,
    ])>
    @if ($icon)
        <span class="relative inline-flex items-center justify-center shrink-0">
            <x-icon :name="$icon" size="md"
                class="{{ $isActive ? 'text-white' : 'text-sidebar-muted group-hover:text-white transition-colors' }}" />
            @if (is_numeric($badge) && (int) $badge > 0)
                <span class="hidden [.npss-sidebar-collapsed_&]:block absolute -top-1 -right-1 w-2 h-2 rounded-full bg-danger"></span>
            @endif
        </span>
    @endif
    <span class="sidebar-label truncate flex-1">{{ $slot }}</span>
    @if (is_numeric($badge) && (int) $badge > 0)
        <span class="sidebar-label inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-bold rounded-full tabular-nums {{ $isActive ? 'bg-white/20 text-white' : 'bg-danger text-white' }}">
            {{ (int) $badge > 99 ? '99+' : (int) $badge }}
        </span>
    @endif
</a>
