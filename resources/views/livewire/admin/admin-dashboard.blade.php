@section('title', 'Admin Dashboard')

@php
    $kpis = $dashboard['kpis'];
    $network = $dashboard['network'];
    $pestAnalytics = $dashboard['pestAnalytics'];
    $districtMatrix = $dashboard['districtMatrix'];
    $env = $dashboard['environmentAndCrops'];
    $recentSubmissions = $dashboard['recentSubmissions'];
    $periodInfo = $dashboard['period'];
    $charts = $dashboard['charts'];
    $otherInfoTotal = $dashboard['otherInfoFeed']['total'] ?? 0;

    $pestCols = [
        'thrips' => 'Thrips',
        'gallMidge' => 'Gall Midge',
        'leaffolder' => 'Leaffolder',
        'yellowStemBorer' => 'Stem Borer',
        'bphWbph' => 'BPH / WBPH',
        'paddyBug' => 'Paddy Bug',
    ];

    $riskLevel = static function (int|float $code): array {
        return match (true) {
            $code >= 7 => [
                'badge' => 'bg-danger-light text-danger ring-danger/25 font-bold',
                'dot' => 'bg-danger',
                'label' => 'Critical',
            ],
            $code >= 5 => [
                'badge' => 'bg-warning-light text-warning ring-warning/25 font-bold',
                'dot' => 'bg-warning',
                'label' => 'Threshold',
            ],
            $code >= 1 => [
                'badge' => 'bg-primary-light text-primary ring-primary/20 font-semibold',
                'dot' => 'bg-primary',
                'label' => 'Low',
            ],
            default => [
                'badge' => 'bg-subtle text-ink-muted ring-line font-medium',
                'dot' => 'bg-ink-muted',
                'label' => 'None',
            ],
        };
    };

    $periodOptions = [
        '7d' => '7D',
        '30d' => '30D',
        '90d' => '90D',
        'season' => 'Season',
        'all' => 'All Time',
    ];

    $tabs = [
        ['key' => 'overview', 'label' => 'Overview', 'icon' => 'layout-dashboard', 'badge' => null],
        ['key' => 'users', 'label' => 'Users & Access', 'icon' => 'users', 'badge' => $kpis['totalUsers']],
        ['key' => 'collectors', 'label' => 'Collectors & Hierarchy', 'icon' => 'network', 'badge' => $network['collectors']],
        ['key' => 'seasons', 'label' => 'Yala & Maha Analytics', 'icon' => 'sprout', 'badge' => count($dashboard['seasonalComparison']['allSeasons'] ?? [])],
        ['key' => 'reports', 'label' => 'Reports & Other Info', 'icon' => 'file-text', 'badge' => $otherInfoTotal],
        ['key' => 'programs', 'label' => 'Training Programs', 'icon' => 'graduation-cap', 'badge' => $network['conductedPrograms']],
        ['key' => 'system', 'label' => 'Locations & System', 'icon' => 'settings', 'badge' => $kpis['unreadAlerts'] > 0 ? $kpis['unreadAlerts'] : null],
    ];
@endphp

<div class="space-y-6">

    {{-- ===================================================================== --}}
    {{-- 1. COMMAND HEADER & INTERACTIVE FILTER TOOLBAR                        --}}
    {{-- ===================================================================== --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-5 py-5 sm:px-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-start gap-3.5 min-w-0">
                <div class="w-11 h-11 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="shield-check" size="lg" />
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-bold text-ink tracking-tight">
                            Admin Surveillance Command Center
                        </h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary-light text-primary ring-1 ring-inset ring-primary/20">
                            <x-icon name="sprout" size="xs" />
                            {{ $periodInfo['season']['seasonName'] }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-ink-secondary mt-1 flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span>National Plant Protection Service · {{ $periodInfo['label'] }}</span>
                        <span class="text-line-strong">•</span>
                        <span class="inline-flex items-center gap-1 text-ink-muted">
                            <x-icon name="clock" size="xs" />
                            Updated {{ $dashboard['generatedAt'] }}
                        </span>
                    </p>
                </div>
            </div>

            {{-- Filter Controls --}}
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <div class="inline-flex items-center rounded-ds-md bg-subtle p-1 border border-line" role="group" aria-label="Time window filter">
                    @foreach ($periodOptions as $key => $label)
                        <button type="button"
                            wire:click="setPeriod('{{ $key }}')"
                            class="px-2.5 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $period === $key ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink hover:bg-surface/70' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="relative">
                    <select wire:model="districtId"
                        aria-label="Filter by district"
                        class="ds-input h-9 py-1.5 pl-3 pr-8 text-xs font-medium min-w-[155px]">
                        <option value="">All Districts ({{ $network['districts'] }})</option>
                        @foreach ($dashboard['districtsFilter'] as $dist)
                            <option value="{{ $dist->id }}">{{ $dist->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button"
                    wire:click="refreshDashboard"
                    wire:loading.attr="disabled"
                    title="Refresh live analytics"
                    class="inline-flex items-center gap-1.5 h-9 px-3 rounded-ds-md border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-ink hover:bg-subtle transition-colors">
                    <x-icon name="refresh-cw" size="xs" wire:loading.class="animate-spin" wire:target="refreshDashboard,setPeriod,districtId,setTab" />
                    <span class="hidden sm:inline">Refresh</span>
                </button>
            </div>
        </div>

        {{-- Admin Dashboard Unified Management Workspace Tabs --}}
        <div class="px-4 sm:px-6 border-t border-line bg-subtle/40 flex items-center gap-1 overflow-x-auto" role="tablist" aria-label="Admin management workspaces">
            @foreach ($tabs as $tab)
                @php $isActive = $activeTab === $tab['key']; @endphp
                <button type="button"
                    role="tab"
                    aria-selected="{{ $isActive ? 'true' : 'false' }}"
                    wire:click="setTab('{{ $tab['key'] }}')"
                    class="relative inline-flex items-center gap-2 px-3.5 py-3 text-xs sm:text-sm font-semibold whitespace-nowrap border-b-2 transition-colors {{ $isActive ? 'border-primary text-primary bg-surface/80' : 'border-transparent text-ink-secondary hover:text-ink hover:border-line-strong' }}">
                    <x-icon name="{{ $tab['icon'] }}" size="xs" />
                    <span>{{ $tab['label'] }}</span>
                    @if ($tab['badge'] !== null && $tab['badge'] > 0)
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $isActive ? 'bg-primary-light text-primary' : 'bg-surface border border-line text-ink-muted' }}">
                            {{ $tab['badge'] }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 2. EXECUTIVE KPI ROW                                                  --}}
    {{-- ===================================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Field Submissions</p>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ number_format($kpis['periodSubmissions']) }}</span>
                        <span class="text-xs font-medium text-ink-secondary">of {{ number_format($kpis['totalSubmissions']) }} total</span>
                    </div>
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="clipboard-list" size="md" />
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-line flex items-center justify-between text-xs text-ink-secondary">
                <span>Active Collectors</span>
                <span class="font-semibold text-ink tabular-nums">{{ $kpis['activeCollectorsInPeriod'] }} / {{ $kpis['totalCollectors'] }}</span>
            </div>
        </div>

        @php $hasCritical = $kpis['criticalIncidents'] > 0; @endphp
        <div class="rounded-ds-lg border {{ $hasCritical ? 'border-danger/35' : 'border-line' }} bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Critical Damage (7–9)</p>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-bold tabular-nums {{ $hasCritical ? 'text-danger' : 'text-ink' }}">
                            {{ number_format($kpis['criticalIncidents']) }}
                        </span>
                        <span class="text-xs font-medium text-warning">+{{ number_format($kpis['thresholdIncidents']) }} threshold</span>
                    </div>
                </div>
                <span class="w-10 h-10 rounded-ds-md {{ $hasCritical ? 'bg-danger-light text-danger' : 'bg-success-light text-success' }} flex items-center justify-center shrink-0">
                    <x-icon name="{{ $hasCritical ? 'shield-alert' : 'check-circle-2' }}" size="md" />
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-line flex items-center justify-between text-xs text-ink-secondary">
                <span>Affected Field Reports</span>
                <span class="font-semibold text-ink tabular-nums">{{ $kpis['highRiskSubmissions'] }} reports</span>
            </div>
        </div>

        @php $avgRiskLvl = $riskLevel($kpis['overallAvgRisk']); @endphp
        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Avg Pest Damage Code</p>
                    <div class="mt-2 flex items-center gap-2.5">
                        <span class="text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ $kpis['overallAvgRisk'] }}</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs ring-1 ring-inset {{ $avgRiskLvl['badge'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $avgRiskLvl['dot'] }}"></span>
                            {{ $avgRiskLvl['label'] }}
                        </span>
                    </div>
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                    <x-icon name="bug" size="md" />
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-line flex items-center justify-between text-xs text-ink-secondary gap-2">
                <span class="truncate">Top Threat</span>
                @if ($kpis['dominantPest'])
                    <span class="inline-flex items-center gap-1.5 font-semibold text-ink truncate">
                        <span class="w-2 h-2 rounded-full {{ $riskLevel($kpis['dominantPest']['maxCode'])['dot'] }}"></span>
                        {{ $kpis['dominantPest']['label'] }} (Peak {{ $kpis['dominantPest']['maxCode'] }})
                    </span>
                @else
                    <span class="text-ink-muted font-medium">No active detections</span>
                @endif
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Users &amp; Coverage</p>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-2xl sm:text-3xl font-bold text-ink tabular-nums">{{ number_format($kpis['activeUsers']) }}</span>
                        <span class="text-xs font-medium text-ink-secondary">/ {{ number_format($kpis['totalUsers']) }} active</span>
                    </div>
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="users" size="md" />
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-line flex items-center justify-between text-xs text-ink-secondary">
                <span>Reporting Districts</span>
                <span class="font-semibold text-ink tabular-nums">
                    {{ $kpis['activeReportingDistricts'] }} / {{ $kpis['totalDistricts'] }}
                    @if ($otherInfoTotal > 0)
                        <span class="ml-1.5 text-primary">· {{ $otherInfoTotal }} notes</span>
                    @endif
                </span>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 3. ACTIVE UNIFIED MANAGEMENT WORKSPACE                                --}}
    {{-- ===================================================================== --}}
    @if ($activeTab === 'overview')
        @include('livewire.admin.dashboard-tabs.overview')
    @elseif ($activeTab === 'users')
        @include('livewire.admin.dashboard-tabs.users-submissions')
    @elseif ($activeTab === 'collectors')
        <div wire:key="dashboard-tab-collectors" class="space-y-6">
            <livewire:admin.dashboard.collectors-hierarchy-workspace :key="'collectors-hierarchy-ws'" />
        </div>
    @elseif ($activeTab === 'seasons')
        @include('livewire.admin.dashboard-tabs.seasons')
    @elseif ($activeTab === 'reports')
        <div wire:key="dashboard-tab-reports" class="space-y-6">
            <livewire:admin.dashboard.reports-exports-workspace :key="'reports-exports-ws'" />
            @include('livewire.admin.dashboard-tabs.other-info')
        </div>
    @elseif ($activeTab === 'programs')
        <div wire:key="dashboard-tab-programs" class="space-y-6">
            <livewire:admin.dashboard.programs-workspace :key="'programs-ws'" />
        </div>
    @elseif ($activeTab === 'system')
        <div wire:key="dashboard-tab-system" class="space-y-6">
            <livewire:admin.dashboard.system-control-workspace :key="'system-control-ws'" />
            @include('livewire.admin.dashboard-tabs.operations')
        </div>
    @endif
</div>

@push('scripts')
<script>
    (function () {
        let currentState = {
            charts: @json($charts),
            activeTab: @json($activeTab),
            selectedPest: @json($selectedPest),
        };
        const instances = {};

        function getThemeColors() {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                text: isDark ? '#A2B1AA' : '#68756F',
                grid: isDark ? 'rgba(38, 53, 48, 0.85)' : 'rgba(225, 232, 227, 0.85)',
                surface: isDark ? '#141F1C' : '#FFFFFF',
            };
        }

        function destroyChart(key) {
            if (instances[key]) {
                instances[key].destroy();
                instances[key] = null;
            }
        }

        function discreteRiskAxis(theme, titleText, position) {
            return {
                type: 'linear',
                position: position || 'left',
                min: 0,
                max: 9,
                afterBuildTicks: function (axis) {
                    axis.ticks = [0, 1, 3, 5, 7, 9].map(v => ({ value: v }));
                },
                ticks: { color: theme.text },
                grid: position === 'right' ? { drawOnChartArea: false } : { color: theme.grid },
                title: { display: true, text: titleText || 'Damage Code (1,3,5,7,9)', color: theme.text, font: { size: 11 } }
            };
        }

        function renderAllVisibleCharts(data, activeTab, selectedPest) {
            if (typeof window.Chart === 'undefined' || !data) {
                return;
            }

            const theme = getThemeColors();

            // --- OVERVIEW TAB CHARTS ---
            const trendCanvas = document.getElementById('npssAdminTrendChart');
            const trendEmpty = document.getElementById('npssAdminTrendEmpty');
            destroyChart('trend');
            if (trendCanvas && data.trend) {
                const hasTrend = data.trend.labels && data.trend.labels.length > 0;
                if (trendEmpty) trendEmpty.classList.toggle('hidden', hasTrend);
                if (hasTrend) {
                    instances.trend = new window.Chart(trendCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.trend.labels,
                            datasets: [
                                {
                                    type: 'bar',
                                    label: 'Field Submissions',
                                    data: data.trend.submissions,
                                    backgroundColor: 'rgba(23, 107, 80, 0.22)',
                                    borderColor: '#176B50',
                                    borderWidth: 1.5,
                                    borderRadius: 6,
                                    yAxisID: 'yCount',
                                    order: 3,
                                },
                                {
                                    type: 'line',
                                    label: 'Avg Peak Damage Code',
                                    data: data.trend.avgPeakRisk,
                                    borderColor: '#172B3A',
                                    backgroundColor: '#172B3A',
                                    tension: 0.35,
                                    pointRadius: 3.5,
                                    pointHoverRadius: 6,
                                    yAxisID: 'yRisk',
                                    order: 1,
                                },
                                {
                                    type: 'line',
                                    label: 'Critical Readings (≥7)',
                                    data: data.trend.critical,
                                    borderColor: '#C34D4D',
                                    backgroundColor: '#C34D4D',
                                    borderDash: [5, 4],
                                    tension: 0.3,
                                    pointRadius: 3,
                                    yAxisID: 'yCount',
                                    order: 2,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: { legend: { position: 'top', align: 'end' } },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: theme.text } },
                                yCount: {
                                    type: 'linear',
                                    position: 'left',
                                    beginAtZero: true,
                                    ticks: { precision: 0, color: theme.text },
                                    grid: { color: theme.grid },
                                    title: { display: true, text: 'Submissions / Alerts', color: theme.text, font: { size: 11 } }
                                },
                                yRisk: discreteRiskAxis(theme, 'Damage Code (1,3,5,7,9)', 'right')
                            }
                        }
                    });
                }
            }

            const tierCanvas = document.getElementById('npssAdminTierChart');
            const tierEmpty = document.getElementById('npssAdminTierEmpty');
            destroyChart('tier');
            if (tierCanvas && data.riskTiers) {
                const totalTiers = (data.riskTiers.values || []).reduce((a, b) => a + b, 0);
                if (tierEmpty) tierEmpty.classList.toggle('hidden', totalTiers > 0);
                if (totalTiers > 0) {
                    instances.tier = new window.Chart(tierCanvas.getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: data.riskTiers.labels,
                            datasets: [{
                                data: data.riskTiers.values,
                                backgroundColor: data.riskTiers.colors,
                                borderColor: theme.surface,
                                borderWidth: 2,
                                hoverOffset: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '66%',
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            }

            const pestCanvas = document.getElementById('npssAdminPestBarChart');
            destroyChart('pestBar');
            if (pestCanvas && data.pestSeverity) {
                instances.pestBar = new window.Chart(pestCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.pestSeverity.labels,
                        datasets: [
                            { label: 'Average Code', data: data.pestSeverity.avgCodes, backgroundColor: '#176B50', borderRadius: 5, maxBarThickness: 24 },
                            { label: 'Peak Code', data: data.pestSeverity.maxCodes, backgroundColor: 'rgba(195, 77, 77, 0.78)', borderRadius: 5, maxBarThickness: 24 }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'top', align: 'end' } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: theme.text } },
                            y: discreteRiskAxis(theme, 'Damage Code (1,3,5,7,9)', 'left')
                        }
                    }
                });
            }

            // --- USERS & SUBMISSIONS TAB CHARTS ---
            const distSubCanvas = document.getElementById('npssDistrictSubmissionsChart');
            const distSubEmpty = document.getElementById('npssDistrictSubmissionsEmpty');
            destroyChart('districtSubmissions');
            if (distSubCanvas && data.districtSubmissions) {
                const hasDist = data.districtSubmissions.labels && data.districtSubmissions.labels.length > 0;
                if (distSubEmpty) distSubEmpty.classList.toggle('hidden', hasDist);
                if (hasDist) {
                    instances.districtSubmissions = new window.Chart(distSubCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.districtSubmissions.labels,
                            datasets: [
                                { label: 'Reports Sent', data: data.districtSubmissions.submissions, backgroundColor: '#176B50', borderRadius: 5, maxBarThickness: 22 },
                                { label: 'Contributors', data: data.districtSubmissions.submitters, backgroundColor: '#3478A5', borderRadius: 5, maxBarThickness: 22 }
                            ]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'top', align: 'end' } },
                            scales: {
                                x: { beginAtZero: true, ticks: { precision: 0, color: theme.text }, grid: { color: theme.grid } },
                                y: { grid: { display: false }, ticks: { color: theme.text } }
                            }
                        }
                    });
                }
            }

            const topSubCanvas = document.getElementById('npssTopSubmittersChart');
            const topSubEmpty = document.getElementById('npssTopSubmittersEmpty');
            destroyChart('topSubmitters');
            if (topSubCanvas && data.topSubmitters) {
                const hasTop = data.topSubmitters.labels && data.topSubmitters.labels.length > 0;
                if (topSubEmpty) topSubEmpty.classList.toggle('hidden', hasTop);
                if (hasTop) {
                    instances.topSubmitters = new window.Chart(topSubCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.topSubmitters.labels,
                            datasets: [{
                                label: 'Reports Submitted',
                                data: data.topSubmitters.submissions,
                                backgroundColor: '#172B3A',
                                hoverBackgroundColor: '#176B50',
                                borderRadius: 6,
                                maxBarThickness: 24,
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                x: { beginAtZero: true, ticks: { precision: 0, color: theme.text }, grid: { color: theme.grid } },
                                y: { grid: { display: false }, ticks: { color: theme.text } }
                            }
                        }
                    });
                }
            }

            const periodCanvas = document.getElementById('npssSubmissionPeriodsChart');
            const periodEmpty = document.getElementById('npssSubmissionPeriodsEmpty');
            destroyChart('submissionPeriods');
            if (periodCanvas && data.submissionPeriods) {
                const hasPeriods = data.submissionPeriods.labels && data.submissionPeriods.labels.length > 0;
                if (periodEmpty) periodEmpty.classList.toggle('hidden', hasPeriods);
                if (hasPeriods) {
                    instances.submissionPeriods = new window.Chart(periodCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.submissionPeriods.labels,
                            datasets: [
                                {
                                    type: 'bar',
                                    label: 'Reports Submitted',
                                    data: data.submissionPeriods.submissions,
                                    backgroundColor: 'rgba(23, 107, 80, 0.25)',
                                    borderColor: '#176B50',
                                    borderWidth: 1.5,
                                    borderRadius: 6,
                                    maxBarThickness: 36,
                                },
                                {
                                    type: 'line',
                                    label: 'Unique Contributors',
                                    data: data.submissionPeriods.submitters,
                                    borderColor: '#B87922',
                                    backgroundColor: '#B87922',
                                    tension: 0.35,
                                    pointRadius: 4,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { position: 'top', align: 'end' },
                                tooltip: {
                                    callbacks: {
                                        afterTitle: function (items) {
                                            const idx = items[0]?.dataIndex;
                                            const sName = data.submissionPeriods.seasons?.[idx];
                                            return sName ? 'Season: ' + sName : '';
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: theme.text } },
                                y: { beginAtZero: true, ticks: { precision: 0, color: theme.text }, grid: { color: theme.grid } }
                            }
                        }
                    });
                }
            }

            // --- SEASONS TAB CHARTS ---
            const yalaCanvas = document.getElementById('npssYalaComparisonChart');
            const yalaEmpty = document.getElementById('npssYalaEmpty');
            destroyChart('yalaComparison');
            if (yalaCanvas && data.yalaComparison) {
                const hasYala = data.yalaComparison.datasets && data.yalaComparison.datasets.length > 0;
                if (yalaEmpty) yalaEmpty.classList.toggle('hidden', hasYala);
                if (hasYala) {
                    instances.yalaComparison = new window.Chart(yalaCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.yalaComparison.labels,
                            datasets: data.yalaComparison.datasets.map(ds => ({
                                ...ds,
                                borderRadius: 5,
                                maxBarThickness: 26,
                            }))
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'top', align: 'end' } },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: theme.text } },
                                y: discreteRiskAxis(theme, 'Avg Damage Code (1,3,5,7,9)', 'left')
                            }
                        }
                    });
                }
            }

            const mahaCanvas = document.getElementById('npssMahaComparisonChart');
            const mahaEmpty = document.getElementById('npssMahaEmpty');
            destroyChart('mahaComparison');
            if (mahaCanvas && data.mahaComparison) {
                const hasMaha = data.mahaComparison.datasets && data.mahaComparison.datasets.length > 0;
                if (mahaEmpty) mahaEmpty.classList.toggle('hidden', hasMaha);
                if (hasMaha) {
                    instances.mahaComparison = new window.Chart(mahaCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: data.mahaComparison.labels,
                            datasets: data.mahaComparison.datasets.map(ds => ({
                                ...ds,
                                borderRadius: 5,
                                maxBarThickness: 26,
                            }))
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'top', align: 'end' } },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: theme.text } },
                                y: discreteRiskAxis(theme, 'Avg Damage Code (1,3,5,7,9)', 'left')
                            }
                        }
                    });
                }
            }

            const pestSeasonCanvas = document.getElementById('npssPestBySeasonChart');
            const pestSeasonEmpty = document.getElementById('npssPestBySeasonEmpty');
            destroyChart('pestBySeason');
            if (pestSeasonCanvas && data.pestBySeason) {
                const labels = data.pestBySeason.seasonLabels || [];
                const hasSeasons = labels.length > 0;
                if (pestSeasonEmpty) pestSeasonEmpty.classList.toggle('hidden', hasSeasons);
                if (hasSeasons) {
                    let datasets = [];
                    const series = data.pestBySeason.series || {};
                    if (selectedPest && selectedPest !== 'all' && series[selectedPest]) {
                        const s = series[selectedPest];
                        datasets = [
                            {
                                type: 'bar',
                                label: s.label + ' — Avg Code',
                                data: s.avgCodes,
                                backgroundColor: s.color,
                                borderRadius: 6,
                                maxBarThickness: 36,
                            },
                            {
                                type: 'line',
                                label: s.label + ' — Peak Code',
                                data: s.maxCodes,
                                borderColor: '#C34D4D',
                                backgroundColor: '#C34D4D',
                                borderDash: [5, 4],
                                tension: 0.3,
                                pointRadius: 4,
                            }
                        ];
                    } else {
                        datasets = Object.values(series).map(s => ({
                            type: 'bar',
                            label: s.label,
                            data: s.avgCodes,
                            backgroundColor: s.color,
                            borderRadius: 4,
                            maxBarThickness: 20,
                        }));
                    }

                    instances.pestBySeason = new window.Chart(pestSeasonCanvas.getContext('2d'), {
                        type: 'bar',
                        data: { labels: labels, datasets: datasets },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: { legend: { position: 'top', align: 'end' } },
                            scales: {
                                x: { grid: { display: false }, ticks: { color: theme.text } },
                                y: discreteRiskAxis(theme, 'Damage Code (1,3,5,7,9)', 'left')
                            }
                        }
                    });
                }
            }
        }

        function bootCharts() {
            if (typeof window.Chart !== 'undefined') {
                requestAnimationFrame(() => renderAllVisibleCharts(currentState.charts, currentState.activeTab, currentState.selectedPest));
            } else {
                setTimeout(bootCharts, 100);
            }
        }

        document.addEventListener('DOMContentLoaded', bootCharts);
        if (document.readyState !== 'loading') {
            bootCharts();
        }

        window.addEventListener('dashboard-charts-updated', function (event) {
            if (event.detail) {
                currentState = {
                    charts: event.detail.charts || currentState.charts,
                    activeTab: event.detail.activeTab || currentState.activeTab,
                    selectedPest: event.detail.selectedPest || currentState.selectedPest,
                };
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        renderAllVisibleCharts(currentState.charts, currentState.activeTab, currentState.selectedPest);
                    });
                });
            }
        });
    })();
</script>
@endpush
