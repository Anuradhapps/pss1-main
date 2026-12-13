<div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
    {{-- Header + Mode Switcher --}}
    <div class="px-6 py-4 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                <x-icon name="network" size="sm" />
            </span>
            <div>
                <h2 class="text-base font-semibold text-ink">Field Collectors &amp; Surveillance Data Hierarchy</h2>
                <p class="text-xs text-ink-secondary">Manage registered field collectors and drill down Region → Province → District → ASC → AI Range</p>
            </div>
        </div>

        <div class="inline-flex items-center rounded-ds-md bg-subtle p-1 border border-line shrink-0">
            <button type="button" wire:click="setSubTab('directory')"
                class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'directory' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                Collectors Directory
            </button>
            <button type="button" wire:click="setSubTab('hierarchy')"
                class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'hierarchy' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                Data Hierarchy Explorer
            </button>
        </div>
    </div>

    @if ($feedback)
        <div class="px-6 py-3 border-b border-line bg-success-light text-success text-xs font-medium flex items-center justify-between">
            <span>{{ $feedback }}</span>
            <button type="button" wire:click="$set('feedback', null)"><x-icon name="x" size="xs" /></button>
        </div>
    @endif

    {{-- SUB-TAB A: COLLECTORS DIRECTORY --}}
    @if ($subTab === 'directory')
        <div class="px-6 py-3.5 bg-subtle/50 border-b border-line flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="text" wire:model.debounce.300ms="search"
                    placeholder="Search collector, district, ASC, AI range, rice variety..."
                    class="ds-input h-9 pl-8 pr-3 text-xs w-full" />
            </div>

            <select wire:model="districtFilter" aria-label="Filter collectors by district" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[155px]">
                <option value="">All Districts</option>
                @foreach ($districts as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>

            <select wire:model="seasonFilter" aria-label="Filter collectors by season" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[155px]">
                <option value="">All Seasons</option>
                @foreach ($seasons as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="ds-table">
                <thead>
                    <tr>
                        <th>Collector</th>
                        <th>Geographic Assignment</th>
                        <th>Season &amp; Variety</th>
                        <th class="text-center">
                            <button type="button" wire:click="sortBy('common_data_collect_count')" class="inline-flex items-center gap-1 hover:text-primary">
                                Reports <x-icon name="arrow-up-down" size="xs" />
                            </button>
                        </th>
                        <th>Last Report</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($collectors as $c)
                        <tr>
                            <td>
                                <p class="font-semibold text-ink text-sm">{{ $c->user?->name ?? 'Unnamed Collector' }}</p>
                                <p class="text-xs text-ink-muted">{{ $c->phone_no ?: ($c->user?->email ?? '—') }}</p>
                            </td>
                            <td>
                                <p class="text-sm font-medium text-ink">{{ $c->getDistrict?->name ?? '—' }} <span class="text-xs text-ink-muted">({{ $c->getProvince?->name ?? '—' }})</span></p>
                                <p class="text-xs text-ink-muted">{{ $c->getAsCenter?->name ?? '—' }} → {{ $c->getAiRange?->name ?? '—' }}</p>
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-primary-light text-primary">
                                    {{ $c->riceSeason?->name ?? '—' }}
                                </span>
                                <p class="text-xs text-ink-secondary mt-0.5">{{ $c->rice_variety ?: '—' }}</p>
                            </td>
                            <td class="text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold tabular-nums {{ $c->common_data_collect_count > 0 ? 'bg-primary-light text-primary' : 'bg-subtle text-ink-muted' }}">
                                    {{ $c->common_data_collect_count }}
                                </span>
                            </td>
                            <td class="text-xs text-ink-secondary tabular-nums whitespace-nowrap">
                                {{ $c->last_report_date ?: 'No reports' }}
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.collector.pest.view', $c->id) }}" title="View pest submissions"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary hover:border-primary/40 transition-colors">
                                        <x-icon name="bug" size="xs" /> Data
                                    </a>
                                    <a href="{{ route('admin.collectors.view', $c->id) }}" title="Collector details"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary transition-colors">
                                        <x-icon name="eye" size="xs" />
                                    </a>
                                    <a href="{{ route('admin.collector.edit', $c->id) }}" title="Edit collector"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary transition-colors">
                                        <x-icon name="pencil" size="xs" />
                                    </a>
                                    <button type="button"
                                        onclick="if(!confirm('Delete this collector record?')) return false;"
                                        wire:click="deleteCollector({{ $c->id }})"
                                        title="Delete collector"
                                        class="inline-flex items-center p-1 rounded-ds-sm border border-danger/30 text-danger hover:bg-danger-light transition-colors">
                                        <x-icon name="trash-2" size="xs" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-sm text-ink-muted">No collectors matched your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($collectors->hasPages())
            <div class="px-6 py-3.5 border-t border-line bg-subtle/30">
                {{ $collectors->links() }}
            </div>
        @endif
    @endif

    {{-- SUB-TAB B: INTERACTIVE DATA HIERARCHY EXPLORER --}}
    @if ($subTab === 'hierarchy')
        <div class="px-6 py-4 bg-subtle/50 border-b border-line flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <label class="text-xs font-semibold text-ink">Cropping Season:</label>
                <select wire:model="hierarchySeasonId" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[180px]">
                    <option value="">All Seasons Combined</option>
                    @foreach ($seasons as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <p class="text-xs text-ink-muted">
                Click any Region, Province, or District to expand down to AI Ranges &amp; Field Collectors
            </p>
        </div>

        <div class="p-6 space-y-4">
            @forelse ($hierarchyTree as $regionName => $provinces)
                <details open class="rounded-ds-lg border border-line bg-canvas overflow-hidden">
                    <summary class="px-4 py-3 bg-subtle cursor-pointer select-none flex items-center justify-between font-semibold text-sm text-ink">
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="globe" size="sm" class="text-primary" />
                            Region: {{ $regionName }}
                        </span>
                        <span class="text-xs font-medium text-ink-muted">{{ count($provinces) }} {{ \Illuminate\Support\Str::plural('province', count($provinces)) }}</span>
                    </summary>

                    <div class="p-4 space-y-3">
                        @foreach ($provinces as $provName => $districtsMap)
                            <details open class="rounded-ds-md border border-line bg-surface overflow-hidden">
                                <summary class="px-4 py-2.5 bg-subtle/50 cursor-pointer select-none flex items-center justify-between text-xs font-bold text-ink">
                                    <span class="inline-flex items-center gap-2">
                                        <x-icon name="map" size="xs" class="text-info" />
                                        Province: {{ $provName }}
                                    </span>
                                    <span class="text-ink-muted font-medium">{{ count($districtsMap) }} {{ \Illuminate\Support\Str::plural('district', count($districtsMap)) }}</span>
                                </summary>

                                <div class="p-3.5 space-y-3">
                                    @foreach ($districtsMap as $distName => $ascsMap)
                                        <div class="rounded-ds-md border border-line p-3 bg-canvas/60">
                                            <p class="text-xs font-bold text-ink flex items-center gap-1.5 mb-2.5">
                                                <x-icon name="map-pin" size="xs" class="text-primary" />
                                                District: {{ $distName }}
                                            </p>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                                                @foreach ($ascsMap as $ascName => $aiMap)
                                                    <div class="rounded-ds-sm border border-line bg-surface p-3 space-y-2">
                                                        <p class="text-xs font-semibold text-ink-secondary flex items-center gap-1.5">
                                                            <x-icon name="building-2" size="xs" class="text-secondary" />
                                                            ASC: {{ $ascName }}
                                                        </p>
                                                        @foreach ($aiMap as $aiName => $colList)
                                                            <div class="pl-3 border-l-2 border-primary/30 space-y-1.5">
                                                                <p class="text-[11px] font-semibold text-primary">AI Range: {{ $aiName }}</p>
                                                                @foreach ($colList as $item)
                                                                    <div class="flex items-center justify-between gap-2 text-xs py-1">
                                                                        <div class="min-w-0">
                                                                            <a href="{{ route('admin.collector.pest.view', $item['id']) }}" class="font-semibold text-ink hover:text-primary truncate block">
                                                                                {{ $item['name'] }}
                                                                            </a>
                                                                            <span class="text-[11px] text-ink-muted">{{ $item['variety'] }} · Last: {{ $item['latest_date'] }}</span>
                                                                        </div>
                                                                        <div class="flex items-center gap-1.5 shrink-0">
                                                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-subtle text-ink">
                                                                                {{ $item['reports_count'] }} rpt
                                                                            </span>
                                                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item['peak_code'] >= 7 ? 'bg-danger-light text-danger' : ($item['peak_code'] >= 5 ? 'bg-warning-light text-warning' : 'bg-primary-light text-primary') }}">
                                                                                Peak {{ $item['peak_code'] }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        @endforeach
                    </div>
                </details>
            @empty
                <x-data.empty-state
                    icon="network"
                    title="No Hierarchy Records"
                    description="No registered collectors were found for the selected cropping season." />
            @endforelse
        </div>
    @endif
</div>
