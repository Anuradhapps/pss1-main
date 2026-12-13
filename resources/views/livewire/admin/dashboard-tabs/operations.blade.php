{{-- OPERATIONS & GOVERNANCE TAB (Admin Only): Recent Field Reports, Training Programs, Alert Feed & Audit Activity --}}
<div wire:key="dashboard-tab-operations" class="space-y-6">

    {{-- Recent Field Surveillance Submissions --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="clipboard-check" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Recent Field Surveillance Reports</h2>
                    <p class="text-xs text-ink-secondary">Latest weekly pest assessments with peak threat levels</p>
                </div>
            </div>
            <a href="{{ route('all-details') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                All Records <x-icon name="arrow-right" size="xs" />
            </a>
        </div>

        @if (empty($recentSubmissions))
            <div class="p-6">
                <x-data.empty-state
                    icon="clipboard-list"
                    title="No Recent Submissions"
                    description="No field surveillance submissions found in the selected timeframe." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Collector &amp; Location</th>
                            <th>Crop / Weather</th>
                            <th class="text-center">Peak Threat</th>
                            <th class="text-right">Inspect</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentSubmissions as $sub)
                            @php $subLvl = $riskLevel($sub['peak_code']); @endphp
                            <tr>
                                <td class="whitespace-nowrap text-xs font-semibold text-ink tabular-nums">{{ $sub['date'] }}</td>
                                <td>
                                    <p class="text-sm font-semibold text-ink">{{ $sub['collector'] }}</p>
                                    <p class="text-xs text-ink-muted">{{ $sub['district'] }} · {{ $sub['ai_range'] }}</p>
                                </td>
                                <td class="text-xs text-ink-secondary">
                                    <p class="font-medium text-ink">{{ $sub['rice_variety'] }} <span class="text-ink-muted font-normal">· {{ $sub['growth_stage'] }}</span></p>
                                    <p class="text-ink-muted mt-0.5">
                                        {{ $sub['temperature'] !== null ? $sub['temperature'] . '°C' : '—' }}
                                        · {{ $sub['rain_days'] !== null ? $sub['rain_days'] . 'd rain' : '—' }}
                                    </p>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs ring-1 ring-inset {{ $subLvl['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $subLvl['dot'] }}"></span>
                                        {{ $sub['peak_code'] > 0 ? $sub['peak_pest'] . ' (' . $sub['peak_code'] . ')' : 'Clean (0)' }}
                                    </span>
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <a href="{{ route('admin.collector.pest.show', $sub['id']) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary hover:border-primary/40 transition-colors">
                                        <x-icon name="eye" size="xs" /> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- 3-Column Operations Deck: Conducted Programs, Alert Feed & Audit Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @php $programs = $dashboard['trainingPrograms'] ?? ['total' => 0, 'participants' => 0, 'latest' => []]; @endphp
        <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                        <x-icon name="graduation-cap" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Conducted Programs</h2>
                        <p class="text-[11px] text-ink-secondary">{{ $programs['total'] }} sessions · {{ number_format($programs['participants']) }} trained</p>
                    </div>
                </div>
                <a href="{{ route('admin.conducted-programs') }}" class="text-xs font-semibold text-primary hover:underline">Manage</a>
            </div>
            <div class="divide-y divide-line flex-1">
                @forelse ($programs['latest'] as $prog)
                    <div class="px-5 py-3 flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-ink truncate">{{ $prog['name'] }}</p>
                            <p class="text-[11px] text-ink-muted mt-0.5">{{ $prog['district'] }} · {{ $prog['date'] }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-info-light text-info tabular-nums">
                            {{ number_format($prog['participants']) }} ppl
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-ink-muted">No training programs logged yet.</div>
                @endforelse
            </div>
        </div>

        @php $alerts = $dashboard['recentAlerts'] ?? ['unreadCount' => 0, 'latest' => []]; @endphp
        <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                        <x-icon name="bell" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Alert Dispatch Feed</h2>
                        <p class="text-[11px] text-ink-secondary">{{ $alerts['unreadCount'] }} unread notifications</p>
                    </div>
                </div>
                <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-primary hover:underline">All Alerts</a>
            </div>
            <div class="divide-y divide-line flex-1">
                @forelse ($alerts['latest'] as $alert)
                    @php
                        $sevDot = match ($alert['severity']) {
                            'critical' => 'bg-danger',
                            'warning' => 'bg-warning',
                            default => 'bg-info',
                        };
                    @endphp
                    <div class="px-5 py-3 flex items-start gap-2.5 {{ $alert['unread'] ? 'bg-primary-light/25' : '' }}">
                        <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $sevDot }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-ink line-clamp-2">{{ $alert['title'] }}</p>
                            <p class="text-[11px] text-ink-muted mt-0.5">To {{ $alert['recipient'] }} · {{ $alert['time'] }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-ink-muted">No recent alerts dispatched.</div>
                @endforelse
            </div>
        </div>

        @php $audits = $dashboard['recentAuditTrails'] ?? []; @endphp
        <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                        <x-icon name="history" size="sm" />
                    </span>
                    <div>
                        <h2 class="text-sm font-semibold text-ink">System Audit Activity</h2>
                        <p class="text-[11px] text-ink-secondary">Latest administrative &amp; user actions</p>
                    </div>
                </div>
                <a href="{{ route('admin.settings.audit-trails.index') }}" class="text-xs font-semibold text-primary hover:underline">Audit Log</a>
            </div>
            <div class="divide-y divide-line flex-1">
                @forelse ($audits as $log)
                    <div class="px-5 py-3 flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-ink line-clamp-1">{{ $log['title'] }}</p>
                            <p class="text-[11px] text-ink-muted mt-0.5">{{ $log['user'] }} · {{ $log['time'] }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-ds-sm text-[10px] font-semibold uppercase tracking-wide bg-subtle text-ink-secondary border border-line">
                            {{ $log['section'] }}
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-ink-muted">No audit events recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
