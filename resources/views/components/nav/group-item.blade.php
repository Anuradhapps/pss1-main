@props([
    'route' => '',
    'icon' => '',
])

@php $active = Route::is($route); @endphp

<a href="{{ route($route) }}" @click="sidebarOpen = false"
    class="flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium transition-colors duration-150 rounded-ds-md
          {{ $active
              ? 'bg-primary text-white font-semibold'
              : 'text-sidebar-text/85 hover:bg-sidebar-hover hover:text-white' }}">
    @if ($icon)
        <x-icon :name="$icon" size="sm" class="{{ $active ? 'text-white' : 'text-sidebar-muted' }}" />
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
