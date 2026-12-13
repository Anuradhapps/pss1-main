@props([
    'icon' => 'inbox',
    'title' => 'No Data Found',
    'description' => 'There are currently no records to display.',
])

<div class="flex flex-col items-center justify-center py-12 px-6 text-center bg-surface rounded-ds-lg border border-dashed border-line-strong">
    <div class="inline-flex items-center justify-center w-12 h-12 mb-4 rounded-ds-lg bg-subtle text-ink-muted">
        <x-icon :name="$icon" size="xl" />
    </div>

    <h3 class="mb-1 text-base font-semibold text-ink">
        {{ $title }}
    </h3>

    <p class="mb-5 max-w-sm text-[13px] text-ink-secondary">
        {{ $description }}
    </p>

    @if(isset($action))
        <div>
            {{ $action }}
        </div>
    @endif
</div>
