<x-app-layout>
    @section('title', 'Pest Registry')

    <div class="space-y-5">
        <x-headings.top-heading title="Pest Registry" subtitle="Manage monitored rice pest species" icon="fas fa-bug"
            buttonText="Add Pest" buttonAction="{{ route('pest.create') }}" buttonIcon="fas fa-plus" buttonColor="green" />

        <x-success-massage />

        @if (!empty($pests) && $pests->count())
            <x-data.table>
                <x-slot name="header">
                    <th class="px-6 py-3.5 text-left">ID</th>
                    <th class="px-6 py-3.5 text-left">Pest Name</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </x-slot>

                @foreach ($pests as $pest)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-6 py-3.5 text-sm font-medium text-slate-500 dark:text-slate-400 tabular-nums">#{{ $pest->id }}</td>
                        <td class="px-6 py-3.5 text-sm font-semibold text-slate-900 dark:text-white">{{ $pest->name }}</td>
                        <td class="px-6 py-3.5 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('pest.edit', $pest->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors">
                                    <i class="fas fa-pen text-[10px]"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('pest.destroy', $pest->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this pest?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 rounded-lg transition-colors">
                                        <i class="fas fa-trash-alt text-[10px]"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-data.table>
        @else
            <x-data.empty-state icon="fas fa-bug" title="No Pests Registered"
                description="Add monitored pest species to begin recording field observations." />
        @endif
    </div>
</x-app-layout>
