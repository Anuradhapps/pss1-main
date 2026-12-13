@props([
    'route' => '',
    'icon' => '',
])

@php $active = Route::is($route); @endphp
<a href="{{ route($route) }}" @click="sidebarOpen = false"
    class="flex items-center gap-2 px-3.5 py-2 text-sm font-medium transition-all duration-200 group rounded-xl mb-0.5
          {{ $active
              ? 'bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-400 font-semibold'
              : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100/80 dark:hover:bg-slate-800/60 hover:text-slate-800 dark:hover:text-slate-100' }}
          ">

    @if ($icon)
        <i
            class="{{ $icon }} w-5 mr-1 text-base {{ $active ? '!text-primary dark:!text-emerald-400' : 'text-slate-400 dark:text-slate-500 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors' }}"></i>
    @endif

    <span class="truncate">{{ $slot }}</span>
</a>
