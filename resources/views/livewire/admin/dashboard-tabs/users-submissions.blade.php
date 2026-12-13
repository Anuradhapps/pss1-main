{{-- USERS & SUBMISSIONS TAB (Admin Only): District Volume, Top Submitters, Submission Periods & User Accounts --}}
@php
    $uIntel = $dashboard['usersIntelligence'] ?? [];
    $uSub = $dashboard['userSubmissionAnalytics'] ?? [];
@endphp

<div wire:key="dashboard-tab-users" class="space-y-6">

    {{-- Top Highlight Strip: Who Sent Most, Top District, Active Submitters, Active Periods --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Top Submitter</p>
                    @if (!empty($uSub['topSubmitter']))
                        <p class="mt-2 text-lg font-bold text-ink truncate">{{ $uSub['topSubmitter']['name'] }}</p>
                        <p class="text-xs text-primary font-semibold mt-0.5">
                            {{ $uSub['topSubmitter']['submissions'] }} {{ \Illuminate\Support\Str::plural('report', $uSub['topSubmitter']['submissions']) }}
                            ({{ $uSub['topSubmitter']['share_percent'] }}%) · {{ $uSub['topSubmitter']['district'] }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-ink-muted">No submissions in period</p>
                    @endif
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                    <x-icon name="award" size="md" />
                </span>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Top District</p>
                    @if (!empty($uSub['topDistrict']))
                        <p class="mt-2 text-lg font-bold text-ink truncate">{{ $uSub['topDistrict']['district_name'] }}</p>
                        <p class="text-xs text-primary font-semibold mt-0.5">
                            {{ $uSub['topDistrict']['submissions'] }} reports · {{ $uSub['topDistrict']['unique_submitters'] }} {{ \Illuminate\Support\Str::plural('contributor', $uSub['topDistrict']['unique_submitters']) }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-ink-muted">No district data in period</p>
                    @endif
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="map-pin" size="md" />
                </span>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Active Submitters</p>
                    <p class="mt-2 text-2xl font-bold text-ink tabular-nums">{{ number_format($uSub['uniqueSubmittersCount'] ?? 0) }}</p>
                    <p class="text-xs text-ink-secondary mt-0.5">
                        Across {{ $uSub['activeDistrictsCount'] ?? 0 }} districts · {{ $uSub['totalSubmissions'] ?? 0 }} total reports
                    </p>
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="user-check" size="md" />
                </span>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-5 shadow-ds-xs">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Active Reporting Months</p>
                    <p class="mt-2 text-2xl font-bold text-ink tabular-nums">{{ number_format($uSub['activePeriodsCount'] ?? 0) }}</p>
                    <p class="text-xs text-ink-secondary mt-0.5">
                        {{ $uIntel['active'] ?? 0 }}/{{ $uIntel['total'] ?? 0 }} accounts active · {{ $uIntel['twoFaPercent'] ?? 0 }}% 2FA
                    </p>
                </div>
                <span class="w-10 h-10 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                    <x-icon name="calendar" size="md" />
                </span>
            </div>
        </div>
    </div>

    {{-- Row 1: Submissions by District Chart + Top Submitters Leaderboard Chart --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Submissions by District Chart & Breakdown --}}
        <div class="lg:col-span-6 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                        <x-icon name="bar-chart-3" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Data Submissions by District</h2>
                        <p class="text-xs text-ink-secondary">Volume of reports &amp; distinct contributors per district</p>
                    </div>
                </div>
            </div>

            <div class="p-5 border-b border-line">
                <div wire:ignore class="relative h-64 w-full">
                    <canvas id="npssDistrictSubmissionsChart"></canvas>
                    <div id="npssDistrictSubmissionsEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                        <x-icon name="map-pin" size="lg" class="text-ink-muted/50 mb-2" />
                        <p class="text-xs text-ink-muted">No district submissions in selected timeframe</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>District</th>
                            <th class="text-center">Reports Sent</th>
                            <th class="text-center">Contributors</th>
                            <th class="text-center">Share</th>
                            <th class="text-right">Latest Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($uSub['byDistrict'] ?? [] as $row)
                            <tr>
                                <td class="font-semibold text-ink">
                                    <span class="inline-flex items-center gap-1.5">
                                        <x-icon name="map-pin" size="xs" class="text-primary" />
                                        {{ $row['district_name'] }}
                                    </span>
                                </td>
                                <td class="text-center font-bold text-ink tabular-nums">{{ number_format($row['submissions']) }}</td>
                                <td class="text-center text-ink-secondary tabular-nums">{{ number_format($row['unique_submitters']) }}</td>
                                <td class="text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-primary-light text-primary tabular-nums">
                                        {{ $row['share_percent'] }}%
                                    </span>
                                </td>
                                <td class="text-right text-xs text-ink-muted tabular-nums whitespace-nowrap">{{ $row['latest_date'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-xs text-ink-muted">No district submission records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Submitters Chart (Who Submitted Most) --}}
        <div class="lg:col-span-6 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                        <x-icon name="award" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-ink">Top Data Submitters</h2>
                        <p class="text-xs text-ink-secondary">Users who submitted the highest number of surveillance reports</p>
                    </div>
                </div>
                <a href="{{ route('admin.collector.records') }}" class="text-xs font-semibold text-primary hover:underline">Collectors</a>
            </div>

            <div class="p-5 border-b border-line">
                <div wire:ignore class="relative h-64 w-full">
                    <canvas id="npssTopSubmittersChart"></canvas>
                    <div id="npssTopSubmittersEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                        <x-icon name="users" size="lg" class="text-ink-muted/50 mb-2" />
                        <p class="text-xs text-ink-muted">No submitter data in selected timeframe</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Submitter &amp; District</th>
                            <th class="text-center">Reports</th>
                            <th>Active Periods</th>
                            <th class="text-right">Last Sent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($uSub['topSubmitters'] ?? [] as $idx => $person)
                            <tr>
                                <td class="font-bold text-xs tabular-nums {{ $idx === 0 ? 'text-warning' : 'text-ink-muted' }}">
                                    #{{ $idx + 1 }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-2.5 min-w-[160px]">
                                        @if (storage_exists($person['image']))
                                            <img src="{{ storage_url($person['image']) }}" alt="{{ $person['name'] }}"
                                                class="w-7 h-7 rounded-full object-cover border border-line shrink-0" />
                                        @else
                                            <span class="w-7 h-7 rounded-full bg-primary-light text-primary text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($person['name'], 0, 1)) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-ink truncate">{{ $person['name'] }}</p>
                                            <p class="text-[11px] text-ink-muted truncate">{{ $person['district'] }} · {{ $person['ai_range'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-primary-light text-primary tabular-nums">
                                        {{ $person['submissions'] }}
                                    </span>
                                    <span class="block text-[10px] text-ink-muted mt-0.5">{{ $person['share_percent'] }}%</span>
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-1 max-w-[200px]">
                                        @foreach (array_slice($person['active_months'], -3) as $month)
                                            <span class="px-1.5 py-0.5 rounded-ds-sm text-[10px] font-medium bg-subtle border border-line text-ink-secondary">
                                                {{ $month }}
                                            </span>
                                        @endforeach
                                        @if (count($person['active_months']) > 3)
                                            <span class="text-[10px] text-ink-muted">+{{ count($person['active_months']) - 3 }} more</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-right text-xs text-ink-secondary tabular-nums whitespace-nowrap">{{ $person['last_submission'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-xs text-ink-muted">No user submissions recorded in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Row 2: Submission Activity Timeline (When Users Submitted Data) --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="calendar" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Submission Activity by Time Period</h2>
                    <p class="text-xs text-ink-secondary">Which months &amp; cropping seasons users submitted surveillance data</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 p-5 border-b lg:border-b-0 lg:border-r border-line">
                <div wire:ignore class="relative h-72 w-full">
                    <canvas id="npssSubmissionPeriodsChart"></canvas>
                    <div id="npssSubmissionPeriodsEmpty" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center">
                        <x-icon name="calendar" size="lg" class="text-ink-muted/50 mb-2" />
                        <p class="text-xs text-ink-muted">No submission periods available</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5 overflow-x-auto max-h-80 overflow-y-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Season</th>
                            <th class="text-center">Reports</th>
                            <th class="text-center">Users</th>
                            <th class="text-center">Districts</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (array_reverse($uSub['byPeriod'] ?? []) as $p)
                            <tr>
                                <td class="font-semibold text-ink whitespace-nowrap">{{ $p['month_label'] }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $p['season_type'] === 'Yala' ? 'bg-warning-light text-warning' : 'bg-info-light text-info' }}">
                                        {{ $p['season_name'] }}
                                    </span>
                                </td>
                                <td class="text-center font-bold text-ink tabular-nums">{{ $p['submissions'] }}</td>
                                <td class="text-center text-ink-secondary tabular-nums">{{ $p['unique_submitters'] }}</td>
                                <td class="text-center text-ink-secondary tabular-nums">{{ $p['districts_count'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-xs text-ink-muted">No timeline records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Row 3: Native Interactive Users, Roles & Permissions Workspace --}}
    <livewire:admin.dashboard.users-access-workspace :key="'users-access-ws'" />

    {{-- Row 4: Role Distribution Summary & Provincial Coverage --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                    <x-icon name="users" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Account Health &amp; Role Share</h2>
                    <p class="text-xs text-ink-secondary">Active accounts, 2FA adoption &amp; role distribution</p>
                </div>
            </div>

            <div class="p-5 space-y-5 flex-1">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-ds-md bg-subtle border border-line px-3.5 py-2.5">
                        <p class="text-[11px] font-medium text-ink-muted">Active / Inactive</p>
                        <p class="text-lg font-bold text-ink mt-0.5 tabular-nums">
                            {{ $uIntel['active'] ?? 0 }}
                            <span class="text-xs font-semibold {{ ($uIntel['inactive'] ?? 0) > 0 ? 'text-danger' : 'text-ink-muted' }}">
                                / {{ $uIntel['inactive'] ?? 0 }} off
                            </span>
                        </p>
                    </div>
                    <div class="rounded-ds-md bg-subtle border border-line px-3.5 py-2.5">
                        <p class="text-[11px] font-medium text-ink-muted">2FA Adoption</p>
                        <p class="text-lg font-bold text-ink mt-0.5 tabular-nums">
                            {{ $uIntel['twoFaPercent'] ?? 0 }}%
                            <span class="text-xs font-normal text-ink-secondary">({{ $uIntel['twoFaEnabled'] ?? 0 }})</span>
                        </p>
                    </div>
                    <div class="rounded-ds-md bg-subtle border border-line px-3.5 py-2.5">
                        <p class="text-[11px] font-medium text-ink-muted">Logged In (7d)</p>
                        <p class="text-lg font-bold text-primary mt-0.5 tabular-nums">{{ $uIntel['activeLast7Days'] ?? 0 }}</p>
                    </div>
                    <div class="rounded-ds-md bg-subtle border border-line px-3.5 py-2.5">
                        <p class="text-[11px] font-medium text-ink-muted">New (30d) / Invites</p>
                        <p class="text-lg font-bold text-ink mt-0.5 tabular-nums">
                            +{{ $uIntel['newLast30Days'] ?? 0 }}
                            <span class="text-xs font-normal text-ink-secondary">· {{ $uIntel['pendingInvites'] ?? 0 }} pending</span>
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Breakdown by Role</h3>
                    @foreach ($uIntel['roleBreakdown'] ?? [] as $role)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-medium text-ink truncate pr-2">{{ $role['label'] }}</span>
                                <span class="text-ink-secondary tabular-nums shrink-0">
                                    <strong class="text-ink">{{ $role['count'] }}</strong> ({{ $role['percent'] }}%)
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-subtle overflow-hidden">
                                <div class="h-full rounded-full bg-primary transition-all duration-300"
                                    style="width: {{ min(100, max($role['count'] > 0 ? 4 : 0, $role['percent'])) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-line flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="globe" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Provincial Coverage Overview</h2>
                    <p class="text-xs text-ink-secondary">Registered collectors, submissions &amp; critical alerts by province</p>
                </div>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Province</th>
                            <th class="text-center">Registered Collectors</th>
                            <th class="text-center">Reports Sent</th>
                            <th class="text-right">Critical Reports</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dashboard['provincialCoverage'] ?? [] as $prov)
                            <tr>
                                <td class="font-semibold text-ink">{{ $prov['name'] }}</td>
                                <td class="text-center tabular-nums text-ink-secondary">{{ $prov['collectors'] }}</td>
                                <td class="text-center tabular-nums font-bold text-ink">{{ $prov['submissions'] }}</td>
                                <td class="text-right tabular-nums font-semibold {{ $prov['criticalSubmissions'] > 0 ? 'text-danger' : 'text-ink-muted' }}">
                                    {{ $prov['criticalSubmissions'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-xs text-ink-muted">No provincial coverage data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
