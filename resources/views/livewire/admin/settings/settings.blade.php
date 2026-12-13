@section('title', 'System Settings')

<div class="space-y-6">
    <div class="flex flex-col gap-2 rounded-ds-lg border border-slate-200 bg-white p-6 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-ds-lg bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">
                <x-icon name="settings" size="lg" />
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink">System Settings</h1>
                <p class="text-sm text-ink-secondary">Manage system-wide configurations</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-ds-lg border border-slate-200 bg-white p-6 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-4 text-lg font-semibold text-ink">Application Settings</h2>
            <livewire:admin.settings.application-settings />
        </div>
    </div>
</div>
