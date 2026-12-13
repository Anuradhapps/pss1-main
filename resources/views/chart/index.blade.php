<x-app-layout>
    @section('title', 'Data Analytics')
    <div class="space-y-5">

        <!-- Header -->
        <x-headings.basic_heading title="Data Analytics" description="Generate seasonal, regional, and multi-season pest surveillance visualizations" icon="fas fa-chart-line" />

        {{-- Error Message --}}
        <x-error-massage />

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            {{-- Left Column: Seasonal Analytics + Weekly Risk --}}
            <div class="space-y-5">

                {{-- Seasonal Analytics Card --}}
                <div
                    class="bg-surface rounded-xl border border-line shadow-ds-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-line">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary-light text-primary">
                                <x-icon name="calendar" size="sm" />
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-ink">Seasonal Analytics</h3>
                                <p class="text-xs text-ink-secondary">Generate pest risk charts by season and location</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        {{-- Registered Collectors Stat --}}
                        <div
                            class="flex items-center justify-between px-4 py-3 rounded-xl bg-subtle border border-line">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-lg bg-primary-light flex items-center justify-center text-primary">
                                    <x-icon name="users" size="xs" />
                                </div>
                                <span class="text-sm font-medium text-ink-secondary">Registered Collectors</span>
                            </div>
                            <span class="text-xl font-extrabold tabular-nums text-ink">{{ number_format($collectorCount ?? 0) }}</span>
                        </div>

                        <x-form action="{{ route('chart.show') }}">
                            @csrf
                            @livewire('season-select')
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white transition-all bg-primary hover:bg-primary-hover rounded-xl shadow-sm hover:shadow focus:ring-2 focus:ring-primary/40">
                                <x-icon name="bar-chart-3" size="xs" />
                                <span>Generate Chart</span>
                            </button>
                        </x-form>
                    </div>
                </div>

                {{-- Weekly Pest Risk Index Card --}}
                <div
                    class="bg-surface rounded-xl border border-line shadow-ds-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-line">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center justify-center w-9 h-9 rounded-lg bg-warning-light text-warning">
                                <x-icon name="alert-triangle" size="sm" />
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-ink">Weekly Pest Risk Index</h3>
                                <p class="text-xs text-ink-secondary">Current national risk assessment</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <x-weekly-pest-risk-index-card />
                    </div>
                </div>
            </div>

            {{-- Right Column: Average Analytics --}}
            <div
                class="bg-surface rounded-xl border border-line shadow-ds-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-line">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-9 h-9 rounded-lg bg-info-light text-info">
                            <x-icon name="pie-chart" size="sm" />
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-ink">Average Analytics</h3>
                            <p class="text-xs text-ink-secondary">Compare multi-season averages by geographic level</p>
                        </div>
                    </div>
                </div>
                <div class="p-5 space-y-4">

                    {{-- Nationwide Overview --}}
                    <div
                        class="flex items-center justify-between p-3.5 rounded-xl bg-subtle border border-line">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-primary-light flex items-center justify-center text-primary">
                                <x-icon name="globe" size="xs" />
                            </div>
                            <span class="text-sm font-semibold text-ink">Nationwide Overview</span>
                        </div>
                        <a href="{{ route('chart.show.allSeason', ['sort_by' => 'allIsland']) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary hover:bg-primary-hover text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <x-icon name="file-text" size="sm" /> National Report
                        </a>
                    </div>

                    {{-- Provincial Data --}}
                    <div class="space-y-3 pt-4 border-t border-line/50">
                        <div
                            class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-500 uppercase tracking-wider">
                            <x-icon name="map-pin" size="sm" class="text-slate-400" /> Provincial Data
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($allProvinces as $province)
                                <a href="{{ in_array($province, $dataHaveProvinces) ? route('chart.show.allSeason', ['sort_by' => 'province', 'province' => $province]) : '#' }}"
                                    class="flex items-center justify-center gap-2 px-2 py-2 text-xs font-semibold text-center transition-all duration-200 rounded-xl border
                                        {{ in_array($province, $dataHaveProvinces)
                                            ? 'bg-surface border-green-200 dark:border-green-800 text-primary hover:bg-green-50 dark:hover:bg-green-900/30 hover:border-green-300 dark:hover:border-green-700 shadow-sm hover:shadow'
                                            : 'bg-canvas border-line text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-70' }}">
                                    <x-icon name="map-pin" size="xs" class="{{ in_array($province, $dataHaveProvinces) ? 'text-primary' : 'text-ink-muted' }}" />
                                    <span class="truncate">{{ $province }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- District Data --}}
                    <div class="space-y-3 pt-4 border-t border-line/50">
                        <div
                            class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-500 uppercase tracking-wider">
                            <x-icon name="map" size="sm" class="text-slate-400" /> District Data
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach ($allDistricts as $district)
                                <a href="{{ in_array($district, $dataHaveDistricts) ? route('chart.show.allSeason', ['sort_by' => 'district', 'district' => $district]) : '#' }}"
                                    class="flex items-center justify-center gap-2 px-2 py-2 text-xs font-semibold text-center transition-all duration-200 rounded-xl border
                                        {{ in_array($district, $dataHaveDistricts)
                                            ? 'bg-surface border-green-200 dark:border-green-800 text-primary hover:bg-green-50 dark:hover:bg-green-900/30 hover:border-green-300 dark:hover:border-green-700 shadow-sm hover:shadow'
                                            : 'bg-canvas border-line text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-70' }}">
                                    <x-icon name="map-pin" size="xs" class="{{ in_array($district, $dataHaveDistricts) ? 'text-primary' : 'text-ink-muted' }}" />
                                    <span class="truncate">{{ $district }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>
