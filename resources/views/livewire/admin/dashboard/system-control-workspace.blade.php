<div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
    {{-- Header + Sub-Mode Switcher --}}
    <div class="px-6 py-4 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                <x-icon name="settings" size="sm" />
            </span>
            <div>
                <h2 class="text-base font-semibold text-ink">Locations, System Settings &amp; Audit Control</h2>
                <p class="text-xs text-ink-secondary">Manage geographic hierarchy, platform configuration, pest catalog &amp; live audit trails</p>
            </div>
        </div>

        <div class="inline-flex items-center rounded-ds-md bg-subtle p-1 border border-line shrink-0">
            <button type="button" wire:click="setSubTab('locations')"
                class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'locations' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                Locations
            </button>
            <button type="button" wire:click="setSubTab('settings')"
                class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'settings' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                Settings &amp; Pests
            </button>
            <button type="button" wire:click="setSubTab('audit')"
                class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'audit' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                Audit Trails
            </button>
        </div>
    </div>

    @if ($feedback)
        <div class="px-6 py-3 border-b border-line flex items-center justify-between text-xs font-medium {{ $feedbackType === 'error' ? 'bg-danger-light text-danger' : 'bg-success-light text-success' }}">
            <span>{{ $feedback }}</span>
            <button type="button" wire:click="$set('feedback', null)"><x-icon name="x" size="xs" /></button>
        </div>
    @endif

    {{-- SUB-TAB A: 4-LEVEL CASCADING LOCATION BUILDER --}}
    @if ($subTab === 'locations')
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-line">
            {{-- Col 1: Provinces --}}
            <div class="p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink-muted">1. Provinces ({{ $provinces->count() }})</h3>
                </div>
                <form wire:submit.prevent="addProvince" class="flex gap-1.5">
                    <input type="text" wire:model.defer="newProvinceName" placeholder="Add province..." class="ds-input h-8 text-xs flex-1" />
                    <button type="submit" class="px-2.5 h-8 rounded-ds-sm bg-primary text-ink-inverse text-xs font-semibold">+</button>
                </form>
                @error('newProvinceName') <p class="text-[11px] text-danger">{{ $message }}</p> @enderror
                <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @foreach ($provinces as $p)
                        <button type="button" wire:click="selectProvince({{ $p->id }})"
                            class="w-full text-left px-3 py-2 rounded-ds-sm text-xs font-medium flex items-center justify-between transition-colors {{ $selectedProvinceId === $p->id ? 'bg-primary text-ink-inverse font-semibold' : 'bg-subtle/60 text-ink hover:bg-subtle' }}">
                            <span class="truncate">{{ $p->name }}</span>
                            <x-icon name="chevron-right" size="xs" />
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Col 2: Districts --}}
            <div class="p-4 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ink-muted">2. Districts ({{ $districts->count() }})</h3>
                <form wire:submit.prevent="addDistrict" class="flex gap-1.5">
                    <input type="text" wire:model.defer="newDistrictName" @disabled(!$selectedProvinceId) placeholder="Add district..." class="ds-input h-8 text-xs flex-1" />
                    <button type="submit" @disabled(!$selectedProvinceId) class="px-2.5 h-8 rounded-ds-sm bg-primary text-ink-inverse text-xs font-semibold disabled:opacity-40">+</button>
                </form>
                @error('newDistrictName') <p class="text-[11px] text-danger">{{ $message }}</p> @enderror
                <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @forelse ($districts as $d)
                        <button type="button" wire:click="selectDistrict({{ $d->id }})"
                            class="w-full text-left px-3 py-2 rounded-ds-sm text-xs font-medium flex items-center justify-between transition-colors {{ $selectedDistrictId === $d->id ? 'bg-primary text-ink-inverse font-semibold' : 'bg-subtle/60 text-ink hover:bg-subtle' }}">
                            <span class="truncate">{{ $d->name }}</span>
                            <x-icon name="chevron-right" size="xs" />
                        </button>
                    @empty
                        <p class="text-xs text-ink-muted py-4 text-center">Select a province</p>
                    @endforelse
                </div>
            </div>

            {{-- Col 3: ASCs --}}
            <div class="p-4 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ink-muted">3. AS Centers ({{ $ascs->count() }})</h3>
                <form wire:submit.prevent="addAsc" class="flex gap-1.5">
                    <input type="text" wire:model.defer="newAscName" @disabled(!$selectedDistrictId) placeholder="Add ASC..." class="ds-input h-8 text-xs flex-1" />
                    <button type="submit" @disabled(!$selectedDistrictId) class="px-2.5 h-8 rounded-ds-sm bg-primary text-ink-inverse text-xs font-semibold disabled:opacity-40">+</button>
                </form>
                @error('newAscName') <p class="text-[11px] text-danger">{{ $message }}</p> @enderror
                <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @forelse ($ascs as $a)
                        <button type="button" wire:click="selectAsc({{ $a->id }})"
                            class="w-full text-left px-3 py-2 rounded-ds-sm text-xs font-medium flex items-center justify-between transition-colors {{ $selectedAscId === $a->id ? 'bg-primary text-ink-inverse font-semibold' : 'bg-subtle/60 text-ink hover:bg-subtle' }}">
                            <span class="truncate">{{ $a->name }}</span>
                            <x-icon name="chevron-right" size="xs" />
                        </button>
                    @empty
                        <p class="text-xs text-ink-muted py-4 text-center">Select a district</p>
                    @endforelse
                </div>
            </div>

            {{-- Col 4: AI Ranges --}}
            <div class="p-4 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-ink-muted">4. AI Ranges ({{ $aiRanges->count() }})</h3>
                <form wire:submit.prevent="addAiRange" class="flex gap-1.5">
                    <input type="text" wire:model.defer="newAiRangeName" @disabled(!$selectedAscId) placeholder="Add AI range..." class="ds-input h-8 text-xs flex-1" />
                    <button type="submit" @disabled(!$selectedAscId) class="px-2.5 h-8 rounded-ds-sm bg-primary text-ink-inverse text-xs font-semibold disabled:opacity-40">+</button>
                </form>
                @error('newAiRangeName') <p class="text-[11px] text-danger">{{ $message }}</p> @enderror
                <div class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @forelse ($aiRanges as $ai)
                        <div class="px-3 py-2 rounded-ds-sm text-xs font-medium bg-subtle/60 text-ink flex items-center gap-2">
                            <x-icon name="compass" size="xs" class="text-primary shrink-0" />
                            <span class="truncate">{{ $ai->name }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-ink-muted py-4 text-center">Select an ASC</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    {{-- SUB-TAB B: APPLICATION SETTINGS & PEST CATALOG --}}
    @if ($subTab === 'settings')
        <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-line">
            <div class="lg:col-span-6 p-6 space-y-5">
                <h3 class="text-sm font-bold text-ink">Application Configuration &amp; Security</h3>
                <form wire:submit.prevent="saveSettings" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">System Display Name *</label>
                        <input type="text" wire:model.defer="siteName" class="ds-input w-full text-sm" />
                        @error('siteName') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-start gap-3 rounded-ds-md border border-line bg-subtle/50 p-3.5 cursor-pointer">
                        <input type="checkbox" wire:model.defer="isForced2Fa" class="mt-0.5 rounded border-line-strong text-primary focus:ring-primary" />
                        <div>
                            <p class="text-xs font-semibold text-ink">Enforce Two-Factor Authentication (2FA)</p>
                            <p class="text-[11px] text-ink-secondary mt-0.5">Require every user account to configure 2FA on login.</p>
                        </div>
                    </label>

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shadow-ds-xs">
                        <x-icon name="save" size="xs" /> Save Configuration
                    </button>
                </form>
            </div>

            <div class="lg:col-span-6 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-ink">Registered Pest Species Catalog ({{ $pests->count() }})</h3>
                </div>
                <form wire:submit.prevent="addPest" class="flex gap-2">
                    <input type="text" wire:model.defer="newPestName" placeholder="Add new pest species..." class="ds-input h-9 text-xs flex-1" />
                    <button type="submit" class="px-3.5 h-9 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shrink-0">
                        + Add Pest
                    </button>
                </form>
                @error('newPestName') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                <div class="divide-y divide-line border border-line rounded-ds-md max-h-64 overflow-y-auto">
                    @forelse ($pests as $pest)
                        <div class="px-3.5 py-2.5 flex items-center justify-between text-xs">
                            <span class="font-medium text-ink flex items-center gap-2">
                                <x-icon name="bug" size="xs" class="text-warning" />
                                {{ $pest->name }}
                            </span>
                            <button type="button"
                                onclick="if(!confirm('Remove this pest from catalog?')) return false;"
                                wire:click="deletePest({{ $pest->id }})"
                                class="text-ink-muted hover:text-danger p-1 rounded">
                                <x-icon name="trash-2" size="xs" />
                            </button>
                        </div>
                    @empty
                        <p class="text-xs text-ink-muted text-center py-4">No pest species registered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    {{-- SUB-TAB C: SEARCHABLE AUDIT TRAILS --}}
    @if ($subTab === 'audit')
        <div class="px-6 py-3.5 bg-subtle/50 border-b border-line flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="text" wire:model.debounce.300ms="auditSearch"
                    placeholder="Search audit action, user, section..."
                    class="ds-input h-9 pl-8 pr-3 text-xs w-full" />
            </div>
            <select wire:model="auditSection" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[160px]">
                <option value="">All Sections</option>
                @foreach ($auditSections as $sec)
                    <option value="{{ $sec }}">{{ $sec }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="ds-table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>User</th>
                        <th>Section</th>
                        <th>Type</th>
                        <th class="text-right">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($auditLogs as $log)
                        <tr>
                            <td class="text-sm font-medium text-ink">{{ $log->title }}</td>
                            <td class="text-xs text-ink-secondary">{{ $log->user?->name ?? 'System' }}</td>
                            <td>
                                <span class="px-2 py-0.5 rounded-ds-sm text-[11px] font-semibold bg-subtle text-ink-secondary border border-line">
                                    {{ $log->section ?: 'System' }}
                                </span>
                            </td>
                            <td class="text-xs text-ink-muted">{{ $log->type ?: '—' }}</td>
                            <td class="text-right text-xs text-ink-muted whitespace-nowrap tabular-nums">
                                {{ optional($log->created_at)->format('M d, Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-sm text-ink-muted">No audit logs matched your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($auditLogs && $auditLogs->hasPages())
            <div class="px-6 py-3.5 border-t border-line bg-subtle/30">
                {{ $auditLogs->links() }}
            </div>
        @endif
    @endif
</div>
