@props([
    'route' => '',
    'icon' => '',
    'class' => '', // Allow external class merging
])

@php
    $active = Route::is($route);
    $isActive = $active
        ? 'bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-400 font-semibold shadow-[inset_3px_0_0_0_rgb(var(--primary))]'
        : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-slate-800/60 hover:text-slate-900 dark:hover:text-slate-100';
@endphp

<a href="{{ route($route) }}" @click="sidebarOpen = false" @class([
    'flex items-center w-full px-3.5 py-2.5 text-sm font-medium transition-all duration-200 group rounded-xl mb-1',
    $isActive,
    $class,
])>
    @if ($icon)
        <i
            class="{{ $icon }} w-5 mr-3 text-base {{ $active ? '!text-primary dark:!text-emerald-400' : 'text-slate-400 dark:text-slate-500 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors' }}"></i>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
