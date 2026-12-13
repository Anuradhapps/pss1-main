<x-app-layout>
    @section('title', 'Edit Pest')

    <div class="max-w-2xl space-y-5">
        <x-headings.chart_heading title="Edit Pest Species" description="Update surveillance pest details"
            icon="fas fa-bug" backRoute="pest.index" backText="Back to Registry" />

        <x-ui.card>
            <x-form method="POST" action="{{ route('pest.update', $pest->id) }}" class="space-y-5">
                @csrf
                @method('PUT')
                <x-form.input name="name" label="Pest Name" required>{{ old('name', $pest->name) }}</x-form.input>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <a href="{{ route('pest.index') }}"
                        class="px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Cancel
                    </a>
                    <x-button type="submit">
                        <i class="fas fa-save text-xs"></i>
                        <span>Update Pest</span>
                    </x-button>
                </div>
            </x-form>
        </x-ui.card>
    </div>
</x-app-layout>
