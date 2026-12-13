{{-- OTHER INFO TAB: Dedicated Separate Panel for Field Notes & Emerging Observations --}}
@php
    $otherSummary = $dashboard['otherInfoFeed'] ?? ['total' => 0, 'yalaCount' => 0, 'mahaCount' => 0, 'districtsCount' => 0, 'items' => []];
@endphp

<div wire:key="dashboard-tab-other-info" class="space-y-6">

    {{-- Summary KPI Row for Other Info --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                <x-icon name="sticky-note" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Total Field Notes</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($otherSummary['total']) }}</p>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                <x-icon name="sun" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Yala Notes</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($otherSummary['yalaCount']) }}</p>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                <x-icon name="cloud-rain" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Maha Notes</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($otherSummary['mahaCount']) }}</p>
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <x-icon name="map-pin" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Districts with Notes</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($otherSummary['districtsCount']) }}</p>
            </div>
        </div>
    </div>

    {{-- Dedicated Other Info Viewer Card --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-icon name="sticky-note" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Other Info — Field Observations &amp; Emerging Threats</h2>
                    <p class="text-xs text-ink-secondary">
                        Additional field notes reported by collectors (e.g., Black Bug, Weedy Rice, secondary pests, weather notes)
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                {{-- Search Input --}}
                <div class="relative">
                    <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text"
                        wire:model.debounce.300ms="otherInfoSearch"
                        placeholder="Search notes, district, collector..."
                        class="ds-input h-9 pl-8 pr-3 text-xs min-w-[220px]" />
                </div>

                {{-- Season Filter Pills --}}
                <div class="inline-flex items-center rounded-ds-md bg-subtle p-1 border border-line">
                    @foreach (['all' => 'All', 'Yala' => 'Yala', 'Maha' => 'Maha'] as $sKey => $sLabel)
                        <button type="button"
                            wire:click="setOtherInfoSeasonType('{{ $sKey }}')"
                            class="px-2.5 py-1 text-xs font-semibold rounded-ds-sm transition-colors {{ $otherInfoSeasonType === $sKey ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                            {{ $sLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        @if (empty($filteredOtherInfo))
            <div class="p-8">
                <x-data.empty-state
                    icon="sticky-note"
                    title="No Field Notes Found"
                    description="No 'Other Info' field observations matched your current search or season filter." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th>Date &amp; Season</th>
                            <th>District &amp; Collector</th>
                            <th class="min-w-[280px]">Other Info (Field Note)</th>
                            <th class="text-center">Peak Standard Pest</th>
                            @if ($isAdmin)
                                <th class="text-right">Report</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($filteredOtherInfo as $note)
                            @php $nLvl = $riskLevel($note['peak_code']); @endphp
                            <tr>
                                <td class="whitespace-nowrap">
                                    <p class="text-xs font-semibold text-ink tabular-nums">{{ $note['date'] }}</p>
                                    <span class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $note['season_type'] === 'Yala' ? 'bg-warning-light text-warning' : 'bg-info-light text-info' }}">
                                        {{ $note['season_name'] }}
                                    </span>
                                </td>
                                <td>
                                    <p class="text-sm font-semibold text-ink flex items-center gap-1.5">
                                        <x-icon name="map-pin" size="xs" class="text-primary shrink-0" />
                                        {{ $note['district'] }}
                                    </p>
                                    <p class="text-xs text-ink-muted mt-0.5">{{ $note['collector'] }} · {{ $note['ai_range'] }}</p>
                                    <p class="text-[11px] text-ink-muted">Variety: {{ $note['rice_variety'] }}</p>
                                </td>
                                <td>
                                    <div class="rounded-ds-md bg-subtle/80 border border-line border-l-4 border-l-primary px-3.5 py-2.5 text-sm text-ink leading-relaxed">
                                        {{ $note['otherinfo'] }}
                                    </div>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs ring-1 ring-inset {{ $nLvl['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $nLvl['dot'] }}"></span>
                                        {{ $note['peak_code'] > 0 ? $note['peak_pest'] . ' (' . $note['peak_code'] . ')' : 'None (0)' }}
                                    </span>
                                </td>
                                @if ($isAdmin)
                                    <td class="text-right whitespace-nowrap">
                                        <a href="{{ route('admin.collector.pest.show', $note['submission_id']) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary hover:border-primary/40 transition-colors">
                                            <x-icon name="eye" size="xs" /> View
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
