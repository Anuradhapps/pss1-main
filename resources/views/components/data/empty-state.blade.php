@props([
    'icon' => 'fas fa-inbox',
    'title' => 'No Data Found',
    'description' => 'There are currently no records to display.',
])

<div class="flex flex-col items-center justify-center py-12 px-6 text-center bg-white dark:bg-slate-900 rounded-xl border border-dashed border-slate-200 dark:border-slate-800">
    <div class="inline-flex items-center justify-center w-14 h-14 mb-4 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500">
        <i class="{{ $icon }} text-2xl" aria-hidden="true"></i>
    </div>

    <h3 class="mb-1.5 text-base font-semibold text-slate-900 dark:text-white">
        {{ $title }}
    </h3>

    <p class="mb-5 max-w-sm text-sm text-slate-500 dark:text-slate-400">
        {{ $description }}
    </p>

    @if(isset($action))
        <div>
            {{ $action }}
        </div>
    @endif
</div>
