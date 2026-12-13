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
                    class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary/10 dark:bg-emerald-500/15 text-primary dark:text-emerald-400">
                                <i class="fas fa-calendar-alt text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Seasonal Analytics</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Generate pest risk charts by season and location</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-4">
                        @php
                            $CollectorCount = \App\Models\Collector::count();
                        @endphp

                        {{-- Registered Collectors Stat --}}
                        <div
                            class="flex items-center justify-between px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-lg bg-primary/10 dark:bg-emerald-500/15 flex items-center justify-center text-primary dark:text-emerald-400">
                                    <i class="fas fa-users text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Registered Collectors</span>
                            </div>
                            <span class="text-xl font-extrabold tabular-nums text-slate-900 dark:text-white">{{ number_format($CollectorCount) }}</span>
                        </div>

                        <x-form action="{{ route('chart.show') }}">
                            @csrf
                            @livewire('season-select')
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white transition-all bg-primary hover:bg-primary-hover rounded-xl shadow-sm hover:shadow focus:ring-2 focus:ring-primary/40">
                                <i class="fas fa-chart-column text-xs"></i>
                                <span>Generate Chart</span>
                            </button>
                        </x-form>
                    </div>
                </div>

                {{-- Weekly Pest Risk Index Card --}}
                <div
                    class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex items-center justify-center w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400">
                                <i class="fas fa-triangle-exclamation text-sm"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Weekly Pest Risk Index</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Current national risk assessment</p>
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
                class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex items-center justify-center w-9 h-9 rounded-lg bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-400">
                            <i class="fas fa-chart-pie text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Average Analytics</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Compare multi-season averages by geographic level</p>
                        </div>
                    </div>
                </div>
                <div class="p-5 space-y-4">

                    {{-- Nationwide Overview --}}
                    <div
                        class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700/60">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-primary/10 dark:bg-emerald-500/15 flex items-center justify-center text-primary dark:text-emerald-400">
                                <i class="fas fa-globe text-xs"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200">Nationwide Overview</span>
                        </div>
                        <a href="{{ route('chart.show.allSeason', ['sort_by' => 'allIsland']) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary hover:bg-primary-hover text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <i class="fas fa-file-alt"></i> National Report
                        </a>
                    </div>

                    {{-- Provincial Data --}}
                    <div class="space-y-3 pt-4 border-t border-slate-200 dark:border-slate-700/50">
                        <div
                            class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-500 uppercase tracking-wider">
                            <i class="fas fa-map-marked-alt text-slate-400"></i> Provincial Data
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($allProvinces as $province)
                                <a href="{{ in_array($province, $dataHaveProvinces) ? route('chart.show.allSeason', ['sort_by' => 'province', 'province' => $province]) : '#' }}"
                                    class="flex items-center justify-center gap-2 px-2 py-2 text-xs font-semibold text-center transition-all duration-200 rounded-xl border
                                        {{ in_array($province, $dataHaveProvinces)
                                            ? 'bg-white dark:bg-slate-800 border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 hover:border-green-300 dark:hover:border-green-700 shadow-sm hover:shadow'
                                            : 'bg-slate-50 dark:bg-slate-950/50 border-slate-100 dark:border-slate-800 text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-70' }}">
                                    <i
                                        class="fas {{ in_array($province, $dataHaveProvinces) ? 'fa-map-marker-alt text-green-500' : 'fa-map-marker text-slate-400' }}"></i>
                                    <span class="truncate">{{ $province }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- District Data --}}
                    <div class="space-y-3 pt-4 border-t border-slate-200 dark:border-slate-700/50">
                        <div
                            class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-500 uppercase tracking-wider">
                            <i class="fas fa-map text-slate-400"></i> District Data
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach ($allDistricts as $district)
                                <a href="{{ in_array($district, $dataHaveDistricts) ? route('chart.show.allSeason', ['sort_by' => 'district', 'district' => $district]) : '#' }}"
                                    class="flex items-center justify-center gap-2 px-2 py-2 text-xs font-semibold text-center transition-all duration-200 rounded-xl border
                                        {{ in_array($district, $dataHaveDistricts)
                                            ? 'bg-white dark:bg-slate-800 border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 hover:border-green-300 dark:hover:border-green-700 shadow-sm hover:shadow'
                                            : 'bg-slate-50 dark:bg-slate-950/50 border-slate-100 dark:border-slate-800 text-slate-400 dark:text-slate-600 cursor-not-allowed opacity-70' }}">
                                    <i
                                        class="fas {{ in_array($district, $dataHaveDistricts) ? 'fa-location-dot text-green-500' : 'fa-location-pin text-slate-400' }}"></i>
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
