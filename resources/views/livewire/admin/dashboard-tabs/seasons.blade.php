{{-- SEASONAL PEST COMPARISON TAB: Separate Yala Comparison, Separate Maha Comparison & Per-Pest Across All Seasons --}}
@php
    $seasonal = $dashboard['seasonalComparison'];
    $yalaSeasons = $seasonal['yalaSeasons'] ?? [];
    $mahaSeasons = $seasonal['mahaSeasons'] ?? [];
    $allSeasons = $seasonal['allSeasons'] ?? [];

    $pestOptions = [
        'all' => 'All 6 Pests',
        'thrips' => 'Thrips',
        'gallMidge' => 'Gall Midge',
        'leaffolder' => 'Leaffolder',
        'yellowStemBorer' => 'Stem Borer',
        'bphWbph' => 'BPH / WBPH',
        'paddyBug' => 'Paddy Bug',
    ];
@endphp

<div wire:key="dashboard-tab-seasons" class="space-y-6">

    {{-- 1. SEPARATE YALA SEASONS COMPARISON vs SEPARATE MAHA SEASONS COMPARISON --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- YALA SEASONS COMPARISON (SEPARATE) --}}
        <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2 bg-warning-light/30">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                        <x-icon name="sun" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Yala Seasons Comparison</h2>
                        <p class="text-xs text-ink-secondary">March – September · Averaged pest damage codes (1, 3, 5, 7, 9)</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-warning-light text-warning tabular-nums">
                    {{ count($yalaSeasons) }} {{ \Illuminate\Support\Str::plural('Yala season', count($yalaSeasons)) }}
                </span>
            </div>

            <div class="p-5 border-b border-line">
                <div wire:ignore class="relative h-64 w-full">
                    <canvas id="npssYalaComparisonChart"></canvas>
                    <div id="npssYalaEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                        <x-icon name="sun" size="lg" class="text-ink-muted/50 mb-2" />
                        <p class="text-sm font-medium text-ink-secondary">No Yala season data recorded</p>
                    </div>
                </div>
            </div>

            @if (empty($yalaSeasons))
                <div class="p-6 text-center text-xs text-ink-muted">No Yala surveillance records found for the selected district.</div>
            @else
                <div class="overflow-x-auto flex-1">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th>Yala Season</th>
                                <th class="text-center">Reports</th>
                                @foreach ($pestCols as $label)
                                    <th class="text-center text-[11px]">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($yalaSeasons as $s)
                                <tr>
                                    <td class="font-semibold text-ink whitespace-nowrap">
                                        {{ $s['season_name'] }}
                                        <span class="block text-[11px] font-normal text-ink-muted">{{ $s['districts'] }} districts · {{ $s['contributors'] }} users</span>
                                    </td>
                                    <td class="text-center font-bold text-ink tabular-nums">{{ $s['submissions'] }}</td>
                                    @foreach ($pestCols as $pKey => $label)
                                        @php
                                            $pCode = $s['pests'][$pKey]['avgCode'] ?? 0;
                                            $pLvl = $riskLevel($pCode);
                                        @endphp
                                        <td class="text-center">
                                            <span title="{{ $label }} in {{ $s['season_name'] }}: Avg {{ $pCode }} (Peak {{ $s['pests'][$pKey]['maxCode'] ?? 0 }})"
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $pLvl['badge'] }}">
                                                {{ $pCode }}
                                            </span>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- MAHA SEASONS COMPARISON (SEPARATE) --}}
        <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2 bg-info-light/30">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                        <x-icon name="cloud-rain" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Maha Seasons Comparison</h2>
                        <p class="text-xs text-ink-secondary">October – February · Averaged pest damage codes (1, 3, 5, 7, 9)</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-info-light text-info tabular-nums">
                    {{ count($mahaSeasons) }} {{ \Illuminate\Support\Str::plural('Maha season', count($mahaSeasons)) }}
                </span>
            </div>

            <div class="p-5 border-b border-line">
                <div wire:ignore class="relative h-64 w-full">
                    <canvas id="npssMahaComparisonChart"></canvas>
                    <div id="npssMahaEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                        <x-icon name="cloud-rain" size="lg" class="text-ink-muted/50 mb-2" />
                        <p class="text-sm font-medium text-ink-secondary">No Maha season data recorded</p>
                    </div>
                </div>
            </div>

            @if (empty($mahaSeasons))
                <div class="p-6 text-center text-xs text-ink-muted">No Maha surveillance records found for the selected district.</div>
            @else
                <div class="overflow-x-auto flex-1">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th>Maha Season</th>
                                <th class="text-center">Reports</th>
                                @foreach ($pestCols as $label)
                                    <th class="text-center text-[11px]">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahaSeasons as $s)
                                <tr>
                                    <td class="font-semibold text-ink whitespace-nowrap">
                                        {{ $s['season_name'] }}
                                        <span class="block text-[11px] font-normal text-ink-muted">{{ $s['districts'] }} districts · {{ $s['contributors'] }} users</span>
                                    </td>
                                    <td class="text-center font-bold text-ink tabular-nums">{{ $s['submissions'] }}</td>
                                    @foreach ($pestCols as $pKey => $label)
                                        @php
                                            $pCode = $s['pests'][$pKey]['avgCode'] ?? 0;
                                            $pLvl = $riskLevel($pCode);
                                        @endphp
                                        <td class="text-center">
                                            <span title="{{ $label }} in {{ $s['season_name'] }}: Avg {{ $pCode }} (Peak {{ $s['pests'][$pKey]['maxCode'] ?? 0 }})"
                                                class="inline-flex items-center justify-center w-7 h-7 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $pLvl['badge'] }}">
                                                {{ $pCode }}
                                            </span>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- 2. PER-PEST SEASONAL PROGRESSION EXPLORER (EACH PEST ACROSS EVERY SEASON) --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="bug" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Pest Behavior Across Seasons</h2>
                    <p class="text-xs text-ink-secondary">Select any pest species to inspect its damage code progression across all Yala &amp; Maha seasons</p>
                </div>
            </div>

            {{-- Interactive Pest Selector Pills --}}
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach ($pestOptions as $key => $label)
                    <button type="button"
                        wire:click="setSelectedPest('{{ $key }}')"
                        class="px-3 py-1.5 rounded-ds-sm text-xs font-semibold transition-colors {{ $selectedPest === $key ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'bg-subtle text-ink-secondary border border-line hover:text-ink' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="p-5 border-b border-line">
            <div wire:ignore class="relative h-72 w-full">
                <canvas id="npssPestBySeasonChart"></canvas>
                <div id="npssPestBySeasonEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                    <x-icon name="sprout" size="lg" class="text-ink-muted/50 mb-2" />
                    <p class="text-sm font-medium text-ink-secondary">No seasonal pest records found</p>
                </div>
            </div>
        </div>

        {{-- Detailed Full Chronological Season Matrix --}}
        @if (!empty($allSeasons))
            <div class="overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Season</th>
                            <th>Type</th>
                            <th class="text-center">Reports</th>
                            @if ($selectedPest === 'all')
                                @foreach ($pestCols as $label)
                                    <th class="text-center">{{ $label }}</th>
                                @endforeach
                            @else
                                <th class="text-center">{{ $pestOptions[$selectedPest] }} Avg Code</th>
                                <th class="text-center">Peak Code</th>
                                <th class="text-center">Critical Readings (≥7)</th>
                                <th class="text-right">Total Pest Count</th>
                            @endif
                            <th class="text-right">Dominant Threat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($allSeasons as $s)
                            <tr>
                                <td class="font-semibold text-ink whitespace-nowrap">{{ $s['season_name'] }}</td>
                                <td>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $s['season_type'] === 'Yala' ? 'bg-warning-light text-warning' : 'bg-info-light text-info' }}">
                                        {{ $s['season_type'] }}
                                    </span>
                                </td>
                                <td class="text-center font-bold text-ink tabular-nums">{{ $s['submissions'] }}</td>

                                @if ($selectedPest === 'all')
                                    @foreach ($pestCols as $pKey => $label)
                                        @php
                                            $pCode = $s['pests'][$pKey]['avgCode'] ?? 0;
                                            $pLvl = $riskLevel($pCode);
                                        @endphp
                                        <td class="text-center">
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $pLvl['badge'] }}">
                                                {{ $pCode }}
                                            </span>
                                        </td>
                                    @endforeach
                                @else
                                    @php
                                        $sp = $s['pests'][$selectedPest] ?? ['avgCode' => 0, 'maxCode' => 0, 'criticalCount' => 0, 'totalCount' => 0];
                                        $avgL = $riskLevel($sp['avgCode']);
                                        $maxL = $riskLevel($sp['maxCode']);
                                    @endphp
                                    <td class="text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-ds-sm text-sm tabular-nums ring-1 ring-inset {{ $avgL['badge'] }}">
                                            {{ $sp['avgCode'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-ds-sm text-sm tabular-nums ring-1 ring-inset {{ $maxL['badge'] }}">
                                            {{ $sp['maxCode'] }}
                                        </span>
                                    </td>
                                    <td class="text-center font-bold tabular-nums {{ $sp['criticalCount'] > 0 ? 'text-danger' : 'text-ink-muted' }}">
                                        {{ $sp['criticalCount'] }}
                                    </td>
                                    <td class="text-right tabular-nums text-ink-secondary">{{ number_format($sp['totalCount']) }}</td>
                                @endif

                                <td class="text-right whitespace-nowrap">
                                    @php $wLvl = $riskLevel($s['worst_code']); @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs ring-1 ring-inset {{ $wLvl['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $wLvl['dot'] }}"></span>
                                        {{ $s['worst_code'] > 0 ? $s['worst_pest'] . ' (' . $s['worst_code'] . ')' : 'None' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
