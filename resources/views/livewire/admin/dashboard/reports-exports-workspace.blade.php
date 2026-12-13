<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Card 1: Full Excel Dataset Export --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-line flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                <x-icon name="file-spreadsheet" size="sm" />
            </span>
            <div>
                <h2 class="text-sm font-semibold text-ink">Excel Dataset Export</h2>
                <p class="text-xs text-ink-secondary">Export raw pest surveillance records by date range</p>
            </div>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between">
            <form action="{{ route('export.allpestdata') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $exportStartDate }}" required class="ds-input w-full text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $exportEndDate }}" required class="ds-input w-full text-xs" />
                    </div>
                </div>
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 h-10 px-4 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shadow-ds-xs transition-colors">
                    <x-icon name="download" size="sm" /> Download Excel (.xlsx)
                </button>
            </form>
        </div>
    </div>

    {{-- Card 2: Last 2 Weeks Provincial PDF Memos --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-line flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                <x-icon name="file-text" size="sm" />
            </span>
            <div>
                <h2 class="text-sm font-semibold text-ink">2-Week Provincial PDF Memos</h2>
                <p class="text-xs text-ink-secondary">{{ $season['seasonName'] }} · Highlighted provinces have recent data</p>
            </div>
        </div>
        <div class="p-5 grid grid-cols-2 gap-2">
            @foreach ($provinces as $province)
                @php $hasData = in_array($province->id, $activeProvinceIds, false); @endphp
                @if ($hasData)
                    <a href="{{ route('export.last2weeksDataexportToPDF', ['id' => $province->id]) }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-ds-md border border-primary/30 bg-primary-light/40 text-xs font-semibold text-ink hover:bg-primary-light transition-colors">
                        <x-icon name="file-text" size="xs" class="text-danger shrink-0" />
                        <span class="truncate">{{ $province->name }}</span>
                    </a>
                @else
                    <span title="No data in last 2 weeks"
                        class="flex items-center gap-2 px-3 py-2 rounded-ds-md border border-line bg-subtle/60 text-xs font-medium text-ink-muted opacity-65 cursor-not-allowed">
                        <x-icon name="file-text" size="xs" class="shrink-0" />
                        <span class="truncate">{{ $province->name }}</span>
                    </span>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Card 3: Official Registry & System Backups --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-line flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                <x-icon name="download" size="sm" />
            </span>
            <div>
                <h2 class="text-sm font-semibold text-ink">Official PDF &amp; Backup Downloads</h2>
                <p class="text-xs text-ink-secondary">One-click surveillance reports &amp; full SQL snapshot</p>
            </div>
        </div>
        <div class="p-5 space-y-2.5 flex-1">
            <a href="{{ route('export.collectorsList') }}"
                class="flex items-center justify-between px-4 py-3 rounded-ds-md border border-line bg-canvas hover:border-primary/40 hover:bg-subtle transition-colors">
                <span class="flex items-center gap-2.5 text-xs font-semibold text-ink">
                    <x-icon name="users" size="sm" class="text-primary" />
                    Collectors Registry (PDF)
                </span>
                <x-icon name="download" size="xs" class="text-ink-muted" />
            </a>
            <a href="{{ route('export.reportOfOtherInfo') }}"
                class="flex items-center justify-between px-4 py-3 rounded-ds-md border border-line bg-canvas hover:border-primary/40 hover:bg-subtle transition-colors">
                <span class="flex items-center gap-2.5 text-xs font-semibold text-ink">
                    <x-icon name="sticky-note" size="sm" class="text-info" />
                    Collectors Other Info Report (PDF)
                </span>
                <x-icon name="download" size="xs" class="text-ink-muted" />
            </a>
            <a href="{{ route('database-backup.download') }}"
                class="flex items-center justify-between px-4 py-3 rounded-ds-md border border-line bg-canvas hover:border-primary/40 hover:bg-subtle transition-colors">
                <span class="flex items-center gap-2.5 text-xs font-semibold text-ink">
                    <x-icon name="database" size="sm" class="text-secondary" />
                    Full Database SQL Backup
                </span>
                <x-icon name="download" size="xs" class="text-ink-muted" />
            </a>
        </div>
    </div>
</div>
