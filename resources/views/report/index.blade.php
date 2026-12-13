<x-app-layout>
    @section('title', 'Reports')
    <div class="space-y-6">
        <!-- Header -->
        <x-headings.basic_heading title="Reports & Exports" description="Weekly surveillance memos, collector lists, and Excel datasets" icon="fas fa-file-lines" />
        {{-- Last Week's Pest Damage Levels --}}
        <div
            class="bg-surface border border-line rounded-xl shadow-ds-xs overflow-hidden">
            <div x-data="{ open: false }" wire:ignore.self>
                {{-- Header --}}
                <div @click="open = !open"
                    class="flex items-center justify-between bg-subtle px-4 sm:px-6 py-4 cursor-pointer select-none transition-colors duration-200 hover:bg-slate-100/80 dark:hover:bg-slate-800 group">

                    <div class="flex items-center gap-3.5 min-w-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 shrink-0 rounded-lg bg-warning-light text-warning">
                            <x-icon name="bar-chart-3" size="md" />
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-sm sm:text-base font-bold text-ink tracking-tight truncate">
                                Last Week's Pest Damage Levels by District</h2>
                            <p class="text-xs text-ink-secondary mt-0.5"
                                x-text="open ? 'Click to collapse' : 'Click to expand'"></p>
                        </div>
                    </div>

                    <div
                        class="w-9 h-9 shrink-0 rounded-lg bg-surface border border-line flex items-center justify-center text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-200 transition-colors">
                        <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform duration-300"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                {{-- Content --}}
                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2" x-cloak
                    class="p-6 border-t border-line">
                    <div class="space-y-6">
                        @foreach ($districts as $district)
                            <div
                                class="bg-canvas border border-line rounded-xl p-5 transition-all hover:border-slate-300 dark:hover:border-slate-700">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 mr-3">
                                        <x-icon name="bug" size="sm" />
                                    </div>
                                    <h3 class="text-base font-semibold text-ink">
                                        <span
                                            class="text-orange-600 dark:text-orange-400 mr-1">{{ $district->name }}</span>
                                        <span class="text-ink-secondary font-medium text-sm">| Pest
                                            Density This Week</span>
                                    </h3>
                                </div>
                                <livewire:pest-memo-card :districtId="$district->id" :days="7" :key="'pest-' . $district->id" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        {{-- Flash Messages --}}
        {{-- Reports Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Full Data Export Card --}}
            <div
                class="bg-surface rounded-xl border border-line shadow-ds-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-line">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary-light text-primary">
                            <x-icon name="database" size="sm" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Full Data Export</h3>
                            <p class="text-xs text-ink-secondary mt-0.5">Export comprehensive pest data</p>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <x-form id="export-form" class="space-y-4" action="{{ route('export.allpestdata') }}"
                        method="post">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-ink-secondary">Start
                                    Date</label>
                                <input type="date" name="start_date" required
                                    class="w-full px-2 py-1 text-ink bg-white dark:bg-slate-950 border border-line-strong rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all outline-none shadow-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-sm font-medium text-ink-secondary">End
                                    Date</label>
                                <input type="date" name="end_date" required
                                    class="w-full px-2 py-1 text-ink bg-white dark:bg-slate-950 border border-line-strong rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all outline-none shadow-sm">
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white transition-all bg-primary hover:bg-primary-hover rounded-xl shadow-sm hover:shadow-md focus:ring-2 focus:ring-green-500/50">
                            <x-icon name="file-spreadsheet" size="sm" class="mr-2" /> Export Excel
                        </button>
                    </x-form>
                </div>
            </div>

            {{-- Recent Memos Card --}}
            <div
                class="bg-surface rounded-ds-lg border border-line shadow-sm overflow-hidden">
                <div class="p-6 pb-0 border-b border-line">
                    <div class="flex items-center gap-3 mb-1">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-xl bg-info-light text-info">
                            <x-icon name="clock" size="lg" />
                        </div>
                        <div>
                            <h3 class="my-0 py-0 text-lg font-semibold text-ink">Recent Memos</h3>
                            <p class="my-0 py-0 text-sm text-ink-secondary">Last 2 weeks by province</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm text-ink-secondary mb-4">Generated memos for each province:</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($provinces as $province)
                            @php
                                $hasData = in_array($province->id, $dataHaveProvinces);
                            @endphp
                            <a href="{{ $hasData ? route('export.last2weeksDataexportToPDF', ['id' => $province->id]) : '#' }}"
                                class="flex items-center justify-center px-2 py-2.5 text-xs font-semibold transition-all rounded-xl border {{ $hasData
                                    ? 'text-ink bg-surface border-line hover:bg-slate-50 dark:hover:bg-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm hover:shadow'
                                    : 'text-slate-400 dark:text-slate-600 bg-canvas border-line cursor-not-allowed opacity-70' }}">
                                <x-icon name="file-text" size="sm"
                                    class="mr-2 {{ $hasData ? 'text-danger' : 'text-ink-muted' }}" />
                                <span class="truncate">{{ $province->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            {{-- Quick Exports Section --}}
            <div
                class="bg-surface rounded-ds-lg border border-line shadow-sm overflow-hidden">
                <div class="p-6 pb-0 border-b border-line">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-xl bg-info-light text-info">
                            <x-icon name="download" size="lg" />
                        </div>
                        <div>
                            <h3 class="my-0 py-0 text-lg font-semibold text-ink">Quick Exports
                            </h3>
                            <p class="my-0 py-0 text-sm text-ink-secondary">One-click downloads for
                                common
                                datasets
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('export.reportOfOtherInfo') }}"
                            class="flex items-center justify-between p-4 bg-surface/50 border border-line rounded-xl hover:border-blue-300 dark:hover:border-blue-500/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-info-light text-info">
                                    <x-icon name="info" size="sm" />
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink">Collectors Other
                                        Info</p>

                                </div>
                            </div>
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full text-slate-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 group-hover:bg-blue-50 dark:group-hover:bg-blue-500/20 transition-all">
                                <x-icon name="download" size="sm" />
                            </div>
                        </a>

                        <a href="{{ route('export.collectorsList') }}"
                            class="flex items-center justify-between p-4 bg-surface/50 border border-line rounded-xl hover:border-primary/30 dark:hover:border-primary/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-10 h-10 rounded-full bg-primary-light text-primary">
                                    <x-icon name="users" size="sm" />
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-ink">Collectors
                                        Registry
                                    </p>

                                </div>
                            </div>
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full text-slate-400 group-hover:text-primary dark:group-hover:text-primary group-hover:bg-primary-light dark:group-hover:bg-primary-hover/20 transition-all">
                                <x-icon name="download" size="sm" />
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>





    </div>

    {{-- JS Export Script --}}
    <script>
        document.getElementById('export-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Export failed with status ' + response.status);
                    }
                    return response.blob();
                })
                .then(blob => {
                    const link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'pest_data_export.xlsx';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</x-app-layout>
