<x-app-layout>
    @section('title', 'Add Pest')

    <div class="max-w-2xl space-y-5">
        <x-headings.chart_heading title="Add Pest Species" description="Register a new pest for surveillance tracking"
            icon="fas fa-bug" backRoute="pest.index" backText="Back to Registry" />

        <x-ui.card>
            <x-form method="POST" action="{{ route('pest.store') }}" class="space-y-5">
                @csrf
                <x-form.input name="name" label="Pest Name" placeholder="e.g., Brown Planthopper" required />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                    <a href="{{ route('pest.index') }}"
                        class="px-4 py-2.5 text-sm font-semibold text-ink-secondary bg-surface border border-line rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Cancel
                    </a>
                    <x-button type="submit">
                        <x-icon name="plus" size="xs" />
                        <span>Save Pest</span>
                    </x-button>
                </div>
            </x-form>
        </x-ui.card>
    </div>
</x-app-layout>
