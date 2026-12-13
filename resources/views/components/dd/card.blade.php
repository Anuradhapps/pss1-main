@props(['title'])

<div
    class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900">

    @if (isset($title))
        <div class="mb-4 pb-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <h2 class="text-base font-bold tracking-tight text-slate-900 dark:text-slate-100">
                {{ $title }}
            </h2>
        </div>
    @endif

    <div class="space-y-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
        {{ $slot }}
    </div>
</div>
