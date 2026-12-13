<div class="m-3 space-y-5">

    <!-- Title Card -->
    <div class="bg-white/95 backdrop-blur-md border border-line rounded-ds-lg shadow-lg overflow-hidden">
        <!-- Gradient Header -->
        <div
            class="bg-gradient-to-r from-primary via-sky-500 to-emerald-500 px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <h1 class="text-xl md:text-2xl font-bold text-white tracking-tight">
                Pest, Temperature & Rainy Days
            </h1>
            <a href="{{ url('/') }}"
                class="inline-flex items-center px-3 py-1 rounded-full bg-red-500 hover:bg-red-600 transition-colors duration-200 text-sm font-semibold text-white">
                <x-icon name="layout-dashboard" size="sm" class="mr-2" /> Home
            </a>
        </div>
        <div class="px-6 py-3 bg-canvas border-t">
            <p class="text-ink-secondary text-sm italic">
                Compare pest severity (0–9), weekly average temperature, and rainy days across multiple seasons.
            </p>
        </div>
        <div class="px-6 py-2">
            <x-pest-damage-risk-guide />
        </div>
    </div>

    <!-- Filter Panel -->
    <div class="bg-surface border border-line rounded-ds-lg shadow-md p-4 space-y-2">
        <h2 class="text-sm font-semibold text-ink-secondary uppercase tracking-wide mb-1">Filters</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Pest -->
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Pest</label>
                <select wire:model="selectedPest"
                    class="w-full rounded-xl border-line-strong text-sm p-2.5 bg-canvas focus:ring-2 focus:ring-primary focus:border-primary shadow-sm dark:shadow-slate-900/50 transition">
                    <option value="">-- Choose Pest --</option>
                    @foreach ($pests as $key => $pest)
                        <option value="{{ $key }}">{{ $pest }}</option>
                    @endforeach
                </select>
            </div>

            <!-- District -->
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">District</label>
                <select wire:model="districtId"
                    class="w-full rounded-xl border-line-strong text-sm p-2.5 bg-canvas focus:ring-2 focus:ring-primary focus:border-primary shadow-sm dark:shadow-slate-900/50 transition">
                    <option value="0">All Districts</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Seasons -->
            <div class="col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-2">Seasons</label>
                <div class="flex flex-wrap gap-2">
                    @foreach ($seasons as $season)
                        <label
                            class="inline-flex items-center gap-2 text-xs px-3 py-1.5 rounded-full border border-line-strong hover:border-primary/30 hover:bg-primary-light cursor-pointer transition font-medium bg-canvas text-ink-secondary">
                            <input type="checkbox" wire:model="selectedSeasons" value="{{ $season->id }}"
                                class="rounded border-line-strong text-primary focus:ring-2 focus:ring-primary">
                            <span>
                                @php
                                    $shortName = preg_replace_callback(
                                        '/(\d{4})(?:\/(\d{4}))?/',
                                        fn($m) => substr($m[1], 2) . (isset($m[2]) ? '/' . substr($m[2], 2) : ''),
                                        $season->name,
                                    );
                                @endphp
                                {{ $shortName }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Reset Buttons -->
        <div class="flex justify-end gap-2 flex-wrap">
            <button wire:click="$set('selectedPest', '')"
                class="px-3 py-1.5 bg-subtle hover:bg-slate-200 dark:bg-slate-700 rounded-full text-xs font-medium text-ink-secondary shadow-sm dark:shadow-slate-900/50 transition">
                Reset Pest
            </button>
            <button wire:click="$set('selectedSeasons', [])"
                class="px-3 py-1.5 bg-subtle hover:bg-slate-200 dark:bg-slate-700 rounded-full text-xs font-medium text-ink-secondary shadow-sm dark:shadow-slate-900/50 transition">
                Reset Seasons
            </button>
            <button wire:click="$set('districtId', 0)"
                class="px-3 py-1.5 bg-subtle hover:bg-slate-200 dark:bg-slate-700 rounded-full text-xs font-medium text-ink-secondary shadow-sm dark:shadow-slate-900/50 transition">
                Reset District
            </button>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-surface border rounded-ds-lg shadow-lg p-5">
        <div class="relative h-[500px]">
            <canvas id="pestTempRainChart"></canvas>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        document.addEventListener('livewire:load', function() {
            const ctx = document.getElementById('pestTempRainChart');
            let chart = null;
            const colors = ['#4F46E5', '#DC2626', '#059669', '#D97706', '#7C3AED', '#DB2777', '#0D9488', '#EA580C'];

            function prepareChartData(pestData) {
                const seasons = Object.values(pestData || {});
                const maxWeeks = Math.max(...seasons.map(s => s.data.length), 0);
                const labels = Array.from({
                    length: maxWeeks
                }, (_, i) => `Week ${i + 1}`);
                const datasets = [];

                seasons.forEach((s, idx) => {
                    // Pest Severity
                    datasets.push({
                        label: `${s.name} (Pest)`,
                        data: s.data,
                        borderColor: colors[idx % colors.length],
                        backgroundColor: colors[idx % colors.length] + '33',
                        borderWidth: 2,
                        tension: 0.3,
                        yAxisID: 'y'
                    });
                    // Temperature
                    if (s.temperature) {
                        datasets.push({
                            label: `${s.name} (Temp °C)`,
                            data: s.temperature,
                            borderColor: '#000000',
                            backgroundColor: '#00000022',
                            borderWidth: 2,
                            borderDash: [6, 4],
                            pointStyle: 'cross',
                            tension: 0.3,
                            yAxisID: 'y1'
                        });
                    }
                    // Rain Days
                    if (s.rainDays) {
                        datasets.push({
                            label: `${s.name} (Rain Days)`,
                            data: s.rainDays,
                            borderColor: '#2563EB',
                            backgroundColor: '#2563EB33',
                            borderWidth: 2,
                            borderDash: [4, 4],
                            pointStyle: 'triangle',
                            tension: 0.3,
                            yAxisID: 'y2'
                        });
                    }
                });

                return {
                    labels,
                    datasets
                };
            }

            function initChart(pestData) {
                if (chart) chart.destroy();
                const {
                    labels,
                    datasets
                } = prepareChartData(pestData);

                chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels,
                        datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 15
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                displayColors: true
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 10,
                                title: {
                                    display: true,
                                    text: 'Pest Severity',
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            },
                            y1: {
                                position: 'right',
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'Temperature (°C)',
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            },
                            y2: {
                                position: 'right',
                                grid: {
                                    drawOnChartArea: false
                                },
                                title: {
                                    display: true,
                                    text: 'Rainy Days',
                                    font: {
                                        weight: 'bold'
                                    }
                                },
                                offset: true
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Weeks',
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Initial Chart
            initChart(@json($pestData));

            // Livewire Updates
            window.addEventListener('chartUpdated', e => {
                initChart(e.detail.pestData);
            });
        });
    </script>
@endpush
