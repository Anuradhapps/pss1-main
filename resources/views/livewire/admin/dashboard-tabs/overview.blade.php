{{-- OVERVIEW TAB: Executive Pest Damage Analytics, Hotspots, District Matrix & Inventory --}}
<div wire:key="dashboard-tab-overview" class="space-y-6">

    {{-- Surveillance Trend & Risk Tier Distribution Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                        <x-icon name="trending-up" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Surveillance Activity &amp; Pest Damage Trend</h2>
                        <p class="text-xs text-ink-secondary">Field submissions volume vs. discrete peak pest damage code (1, 3, 5, 7, 9)</p>
                    </div>
                </div>
                <a href="{{ route('weekly-pest-risk.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                    Full Analytics <x-icon name="arrow-right" size="xs" />
                </a>
            </div>
            <div class="p-5 flex-1">
                <div wire:ignore class="relative h-72 w-full">
                    <canvas id="npssAdminTrendChart"></canvas>
                    <div id="npssAdminTrendEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                        <x-icon name="bar-chart-3" size="xl" class="text-ink-muted/50 mb-2" />
                        <p class="text-sm font-medium text-ink-secondary">No submission trend data in this period</p>
                        <p class="text-xs text-ink-muted mt-0.5">Try selecting Season or All Time to view historical activity.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                    <x-icon name="pie-chart" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Risk Tier Distribution</h2>
                    <p class="text-xs text-ink-secondary">{{ number_format($pestAnalytics['totals']['totalReadings']) }} pest readings scored</p>
                </div>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                <div wire:ignore class="relative h-52 w-full flex items-center justify-center">
                    <canvas id="npssAdminTierChart"></canvas>
                    <div id="npssAdminTierEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center p-4">
                        <x-icon name="pie-chart" size="xl" class="text-ink-muted/50 mb-2" />
                        <p class="text-xs font-medium text-ink-muted">No pest readings in period</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-line text-xs">
                    @foreach ([
                        ['label' => 'Critical (7–9)', 'val' => $pestAnalytics['tiers']['critical'], 'dot' => 'bg-danger'],
                        ['label' => 'Threshold (5)', 'val' => $pestAnalytics['tiers']['threshold'], 'dot' => 'bg-warning'],
                        ['label' => 'Low (1–3)', 'val' => $pestAnalytics['tiers']['low'], 'dot' => 'bg-primary'],
                        ['label' => 'None (0)', 'val' => $pestAnalytics['tiers']['none'], 'dot' => 'bg-line-strong'],
                    ] as $tier)
                        <div class="flex items-center justify-between px-2.5 py-1.5 rounded-ds-sm bg-subtle">
                            <span class="inline-flex items-center gap-1.5 text-ink-secondary truncate">
                                <span class="w-2 h-2 rounded-full {{ $tier['dot'] }} shrink-0"></span>
                                {{ $tier['label'] }}
                            </span>
                            <span class="font-bold text-ink tabular-nums">{{ $tier['val'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Per-Species Pest Damage Breakdown & Critical Hotspots --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                        <x-icon name="bug" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Pest Species Damage Intelligence</h2>
                        <p class="text-xs text-ink-secondary">Averaged &amp; peak damage codes (1, 3, 5, 7, 9 scale) per pest</p>
                    </div>
                </div>
                <button type="button" wire:click="setTab('seasons')" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                    Compare Yala &amp; Maha <x-icon name="arrow-right" size="xs" />
                </button>
            </div>

            <div class="p-5 border-b border-line">
                <div wire:ignore class="relative h-56 w-full">
                    <canvas id="npssAdminPestBarChart"></canvas>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Pest Species</th>
                            <th class="text-right">Readings</th>
                            <th class="text-right">Total Count</th>
                            <th class="text-center">Avg Code</th>
                            <th class="text-center">Peak</th>
                            <th class="text-center">Critical (≥7)</th>
                            <th class="text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pestAnalytics['rankedSpecies'] as $species)
                            @php
                                $lvl = $riskLevel($species['maxCode']);
                                $avgLvl = $riskLevel($species['avgCode']);
                            @endphp
                            <tr>
                                <td class="font-semibold text-ink whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $species['color'] }}"></span>
                                        {{ $species['label'] }}
                                    </span>
                                </td>
                                <td class="text-right tabular-nums text-ink-secondary">{{ number_format($species['readings']) }}</td>
                                <td class="text-right tabular-nums text-ink-secondary">{{ number_format($species['totalCount']) }}</td>
                                <td class="text-center">
                                    <span title="{{ $species['label'] }} average code: {{ $species['avgCode'] }}"
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $avgLvl['badge'] }}">
                                        {{ $species['avgCode'] }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $lvl['badge'] }}">
                                        {{ $species['maxCode'] }}
                                    </span>
                                </td>
                                <td class="text-center tabular-nums font-semibold {{ $species['criticalCount'] > 0 ? 'text-danger' : 'text-ink-muted' }}">
                                    {{ $species['criticalCount'] }}
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs ring-1 ring-inset {{ $lvl['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $lvl['dot'] }}"></span>
                                        {{ $lvl['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-5 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-ds-md bg-danger-light text-danger flex items-center justify-center shrink-0">
                        <x-icon name="alert-triangle" size="sm" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="text-base font-semibold text-ink truncate">High-Risk Pest Hotspots</h2>
                        <p class="text-xs text-ink-secondary">Field detections at Threshold (5) or Critical (7–9)</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold tabular-nums {{ count($pestAnalytics['hotspots']) > 0 ? 'bg-danger-light text-danger' : 'bg-success-light text-success' }}">
                    {{ count($pestAnalytics['hotspots']) }}
                </span>
            </div>

            @if (empty($pestAnalytics['hotspots']))
                <div class="p-6 flex-1 flex items-center justify-center">
                    <x-data.empty-state
                        icon="check-circle-2"
                        title="No Outbreak Hotspots"
                        description="No threshold (5) or critical (7–9) pest detections recorded in the selected timeframe." />
                </div>
            @else
                <div class="divide-y divide-line flex-1 overflow-y-auto max-h-[540px]">
                    @foreach ($pestAnalytics['hotspots'] as $spot)
                        @php $spotLvl = $riskLevel($spot['code']); @endphp
                        <div class="px-5 py-3.5 hover:bg-subtle/60 transition-colors flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink">
                                        <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $spot['pest_color'] }}"></span>
                                        {{ $spot['pest_label'] }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] ring-1 ring-inset {{ $spotLvl['badge'] }}">
                                        Code {{ $spot['code'] }} · {{ $spotLvl['label'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-ink-secondary mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                    <span class="inline-flex items-center gap-1 font-medium text-ink">
                                        <x-icon name="map-pin" size="xs" class="text-primary" />
                                        {{ $spot['district'] }}
                                    </span>
                                    <span>· {{ $spot['ai_range'] }}</span>
                                    <span>· Count: {{ number_format($spot['total']) }}</span>
                                </p>
                                <p class="text-[11px] text-ink-muted mt-1">
                                    Reported by {{ $spot['collector'] }} on {{ $spot['date'] }}
                                </p>
                            </div>
                            @if ($isAdmin)
                                <a href="{{ route('admin.collector.pest.show', $spot['submission_id']) }}"
                                    title="Inspect full report"
                                    class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary hover:border-primary/40 transition-colors">
                                    <x-icon name="eye" size="xs" />
                                    <span class="hidden sm:inline">View</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- District Pest Risk Matrix + Crop & Micro-Climate Context --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 border-b border-line">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 shrink-0 rounded-ds-md bg-primary-light text-primary flex items-center justify-center">
                    <x-icon name="map" size="sm" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink leading-tight truncate">District Pest Risk Matrix</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">
                        {{ $periodInfo['label'] }} · Averaged risk codes (1, 3, 5, 7, 9 scale) ordered by severity
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3.5 shrink-0">
                @foreach ([7 => 'Critical (7–9)', 5 => 'Threshold (5)', 1 => 'Low (1–3)', 0 => 'None (0)'] as $code => $label)
                    @php $lvl = $riskLevel($code); @endphp
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-secondary">
                        <span class="w-2 h-2 rounded-full {{ $lvl['dot'] }}"></span>
                        {{ $label }}
                    </span>
                @endforeach
            </div>
        </div>

        @if (empty($districtMatrix))
            <div class="p-6">
                <x-data.empty-state
                    icon="folder-open"
                    title="No District Surveillance Records"
                    description="No pest surveillance records matched your selected timeframe and district filter." />
            </div>
        @else
            <div class="hidden md:block overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th scope="col" class="sticky left-0 z-10 bg-subtle">District</th>
                            <th scope="col" class="text-center">Reports</th>
                            @foreach ($pestCols as $label)
                                <th scope="col" class="text-center min-w-[92px]">{{ $label }}</th>
                            @endforeach
                            <th scope="col" class="text-right">Risk Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($districtMatrix as $row)
                            @php $worstLvl = $riskLevel($row['worstCode']); @endphp
                            <tr>
                                <td class="sticky left-0 z-10 bg-surface font-semibold text-ink whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2">
                                        <x-icon name="map-pin" size="xs" class="text-primary" />
                                        {{ $row['name'] }}
                                    </span>
                                    <span class="block text-[11px] font-normal text-ink-muted pl-5">
                                        {{ $row['collectorCount'] }} {{ \Illuminate\Support\Str::plural('collector', $row['collectorCount']) }}
                                    </span>
                                </td>
                                <td class="text-center tabular-nums font-semibold text-ink">{{ $row['submissions'] }}</td>
                                @foreach ($pestCols as $pestKey => $label)
                                    @php
                                        $code = $row['pests'][$pestKey] ?? 0;
                                        $lvl = $riskLevel($code);
                                    @endphp
                                    <td class="text-center">
                                        <span title="{{ $label }}: {{ $lvl['label'] }} (code {{ $code }})"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-ds-sm text-sm tabular-nums ring-1 ring-inset {{ $lvl['badge'] }}">
                                            {{ $code }}
                                        </span>
                                    </td>
                                @endforeach
                                <td class="text-right whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs ring-1 ring-inset {{ $worstLvl['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $worstLvl['dot'] }}"></span>
                                        {{ $worstLvl['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden divide-y divide-line">
                @foreach ($districtMatrix as $row)
                    @php $worstLvl = $riskLevel($row['worstCode']); @endphp
                    <details class="group">
                        <summary class="list-none flex items-center justify-between gap-2 px-4 py-3 cursor-pointer select-none active:bg-subtle">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <x-icon name="map-pin" size="sm" class="text-primary shrink-0" />
                                    <span class="font-semibold text-ink text-sm truncate">{{ $row['name'] }}</span>
                                </div>
                                <span class="text-[11px] text-ink-muted pl-6">{{ $row['submissions'] }} reports · {{ $row['collectorCount'] }} collectors</span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="inline-flex items-center gap-1.5 text-xs px-2.5 py-0.5 rounded-full ring-1 ring-inset {{ $worstLvl['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $worstLvl['dot'] }}"></span>
                                    {{ $worstLvl['label'] }}
                                </span>
                                <x-icon name="chevron-down" size="sm" class="text-ink-muted transition-transform duration-150 group-open:rotate-180" />
                            </div>
                        </summary>
                        <div class="px-4 pb-4 pt-1 bg-canvas">
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($pestCols as $pestKey => $label)
                                    @php
                                        $code = $row['pests'][$pestKey] ?? 0;
                                        $lvl = $riskLevel($code);
                                    @endphp
                                    <div class="flex items-center justify-between gap-2 rounded-ds-md bg-surface border border-line px-3 py-2">
                                        <span class="text-xs font-medium text-ink truncate">{{ $label }}</span>
                                        <span class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $lvl['badge'] }}">
                                            {{ $code }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endforeach
            </div>
        @endif

        <div class="px-6 py-4 bg-subtle/60 border-t border-line grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                    <x-icon name="thermometer" size="sm" />
                </span>
                <div>
                    <p class="text-ink-muted font-medium">Field Climate (Avg)</p>
                    <p class="font-semibold text-ink mt-0.5">
                        @if ($env['avgTemperature'] !== null)
                            {{ $env['avgTemperature'] }}°C
                            <span class="text-ink-muted font-normal">({{ $env['minTemperature'] }}°–{{ $env['maxTemperature'] }}°C)</span>
                        @else
                            No temperature data
                        @endif
                        @if ($env['avgRainDays'] !== null)
                            <span class="text-line-strong mx-1">·</span>
                            <span class="text-info">{{ $env['avgRainDays'] }} rainy days/wk</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="sprout" size="sm" />
                </span>
                <div class="min-w-0">
                    <p class="text-ink-muted font-medium">Top Rice Varieties</p>
                    <div class="flex flex-wrap gap-1 mt-1">
                        @forelse ($env['topVarieties'] as $varName => $count)
                            <span class="px-2 py-0.5 rounded-ds-sm bg-surface border border-line text-ink font-medium">{{ $varName }} ({{ $count }})</span>
                        @empty
                            <span class="text-ink-muted">No variety data recorded</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="layers" size="sm" />
                </span>
                <div class="min-w-0">
                    <p class="text-ink-muted font-medium">Crop Growth Stages</p>
                    <div class="flex flex-wrap gap-1 mt-1">
                        @forelse ($env['growthStages'] as $stage => $count)
                            <span class="px-2 py-0.5 rounded-ds-sm bg-surface border border-line text-ink font-medium">{{ $stage }} ({{ $count }})</span>
                        @empty
                            <span class="text-ink-muted">No growth stage data</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- National Surveillance Infrastructure Inventory Strip --}}
    <div class="rounded-ds-lg border border-line bg-surface px-5 py-4 shadow-ds-xs">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-ink-muted flex items-center gap-2">
                <x-icon name="network" size="xs" class="text-primary" />
                National Surveillance Infrastructure Inventory
            </h2>
            @if ($isAdmin)
                <a href="{{ route('location.settings') }}" class="text-xs font-semibold text-primary hover:underline">Manage Locations</a>
            @endif
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2.5">
            @foreach ([
                ['label' => 'Provinces', 'value' => $network['provinces'], 'icon' => 'map'],
                ['label' => 'Districts', 'value' => $network['districts'], 'icon' => 'map-pin'],
                ['label' => 'ASCs', 'value' => $network['ascs'], 'icon' => 'building-2'],
                ['label' => 'AI Ranges', 'value' => $network['aiRanges'], 'icon' => 'compass'],
                ['label' => 'Collectors', 'value' => $network['collectors'], 'icon' => 'user-check'],
                ['label' => 'Pest Species', 'value' => $network['pests'], 'icon' => 'bug'],
                ['label' => 'Programs', 'value' => $network['conductedPrograms'], 'icon' => 'graduation-cap'],
                ['label' => 'Participants', 'value' => $network['totalParticipants'], 'icon' => 'users'],
            ] as $item)
                <div class="rounded-ds-md bg-subtle/80 border border-line px-3 py-2.5 flex items-center gap-2.5">
                    <x-icon name="{{ $item['icon'] }}" size="xs" class="text-primary shrink-0" />
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-ink tabular-nums leading-tight">{{ number_format($item['value']) }}</p>
                        <p class="text-[11px] text-ink-muted truncate">{{ $item['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
