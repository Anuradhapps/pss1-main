<div class="space-y-6">
    {{-- KPI Summary Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                <x-icon name="graduation-cap" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Conducted Programs</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($totalSessions) }}</p>
            </div>
        </div>
        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                <x-icon name="users" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Total Participants Trained</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($totalParticipants) }}</p>
            </div>
        </div>
        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs flex items-center gap-3.5">
            <span class="w-10 h-10 rounded-ds-md bg-warning-light text-warning flex items-center justify-center shrink-0">
                <x-icon name="map-pin" size="md" />
            </span>
            <div>
                <p class="text-xs font-medium text-ink-muted">Districts Covered</p>
                <p class="text-2xl font-bold text-ink tabular-nums">{{ number_format($districtsCovered) }}</p>
            </div>
        </div>
    </div>

    {{-- Programs CRUD Manager --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-ds-md bg-info-light text-info flex items-center justify-center shrink-0">
                    <x-icon name="calendar-check" size="sm" />
                </span>
                <div>
                    <h2 class="text-base font-semibold text-ink">Training &amp; Awareness Programs Manager</h2>
                    <p class="text-xs text-ink-secondary">Schedule, update, and track collector/farmer training sessions &amp; onboarded users</p>
                </div>
            </div>

            <button type="button" wire:click="openCreate"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shadow-ds-xs transition-colors">
                <x-icon name="plus" size="xs" /> Record Program
            </button>
        </div>

        @if ($feedback)
            <div class="px-6 py-3 border-b border-line bg-success-light text-success text-xs font-medium flex items-center justify-between">
                <span>{{ $feedback }}</span>
                <button type="button" wire:click="$set('feedback', null)"><x-icon name="x" size="xs" /></button>
            </div>
        @endif

        <div class="px-6 py-3.5 bg-subtle/50 border-b border-line flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="text" wire:model.debounce.300ms="search"
                    placeholder="Search program title, district, details..."
                    class="ds-input h-9 pl-8 pr-3 text-xs w-full" />
            </div>
            <select wire:model="districtFilter" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[160px]">
                <option value="">All Districts</option>
                @foreach ($districts as $d)
                    <option value="{{ $d->name }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="ds-table">
                <thead>
                    <tr>
                        <th>Program Name</th>
                        <th>District</th>
                        <th>Date &amp; Time</th>
                        <th class="text-center">Participants</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $prog)
                        <tr>
                            <td>
                                <p class="font-semibold text-ink text-sm">{{ $prog->program_name }}</p>
                                @if ($prog->other_details)
                                    <p class="text-xs text-ink-muted line-clamp-1 mt-0.5">{{ $prog->other_details }}</p>
                                @endif
                            </td>
                            <td class="text-sm text-ink-secondary whitespace-nowrap">{{ $prog->district }}</td>
                            <td class="text-xs text-ink-secondary whitespace-nowrap tabular-nums">
                                <p class="font-semibold text-ink">{{ $prog->conducted_date }}</p>
                                <p class="text-ink-muted">{{ substr((string) $prog->start_time, 0, 5) }} – {{ substr((string) $prog->end_time, 0, 5) }}</p>
                            </td>
                            <td class="text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-info-light text-info tabular-nums">
                                    {{ number_format((int) $prog->participants_count) }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="inspectRegistrations({{ $prog->id }})"
                                        title="Users registered during this session"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary transition-colors">
                                        <x-icon name="users" size="xs" /> Signups
                                    </button>
                                    <button type="button" wire:click="openEdit({{ $prog->id }})"
                                        class="inline-flex items-center p-1 rounded-ds-sm border border-line bg-surface text-ink-secondary hover:text-primary transition-colors">
                                        <x-icon name="pencil" size="xs" />
                                    </button>
                                    <button type="button"
                                        onclick="if(!confirm('Delete this training program?')) return false;"
                                        wire:click="deleteProgram({{ $prog->id }})"
                                        class="inline-flex items-center p-1 rounded-ds-sm border border-danger/30 text-danger hover:bg-danger-light transition-colors">
                                        <x-icon name="trash-2" size="xs" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-sm text-ink-muted">No training programs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($programs->hasPages())
            <div class="px-6 py-3.5 border-t border-line bg-subtle/30">
                {{ $programs->links() }}
            </div>
        @endif
    </div>

    {{-- Registered Signups Panel --}}
    @if ($inspectProgramId)
        <div class="rounded-ds-lg border border-primary/30 bg-surface shadow-ds-xs overflow-hidden">
            <div class="px-6 py-3.5 bg-primary-light/40 border-b border-line flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink">
                    Users Registered During "{{ $inspectProgramName }}" ({{ count($registeredUsers) }})
                </h3>
                <button type="button" wire:click="closeInspector" class="text-xs font-semibold text-ink-secondary hover:text-ink">Close</button>
            </div>
            <div class="p-4">
                @forelse ($registeredUsers as $u)
                    <div class="flex items-center justify-between py-2 border-b last:border-b-0 border-line text-xs">
                        <span class="font-semibold text-ink">{{ $u['name'] }} <span class="font-normal text-ink-muted">({{ $u['email'] }})</span></span>
                        <span class="text-ink-muted tabular-nums">{{ $u['joined'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-ink-muted text-center py-3">No new accounts were registered within this session's time window.</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- Create/Edit Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-secondary/60 p-4">
            <div class="w-full max-w-lg rounded-ds-lg border border-line bg-surface shadow-ds-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                    <h3 class="text-base font-semibold text-ink">{{ $editingId ? 'Edit Training Program' : 'Record Training Program' }}</h3>
                    <button type="button" wire:click="$set('showModal', false)" class="text-ink-muted hover:text-ink">
                        <x-icon name="x" size="sm" />
                    </button>
                </div>
                <form wire:submit.prevent="save" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Program Name *</label>
                        <input type="text" wire:model.defer="program_name" class="ds-input w-full text-sm" placeholder="e.g., IPM Field Surveillance Workshop" />
                        @error('program_name') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">District *</label>
                            <select wire:model.defer="district" class="ds-input w-full text-sm">
                                <option value="">Select District</option>
                                @foreach ($districts as $d)
                                    <option value="{{ $d->name }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                            @error('district') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Conducted Date *</label>
                            <input type="date" wire:model.defer="conducted_date" class="ds-input w-full text-sm" />
                            @error('conducted_date') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Start Time *</label>
                            <input type="time" wire:model.defer="start_time" class="ds-input w-full text-sm" />
                            @error('start_time') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">End Time *</label>
                            <input type="time" wire:model.defer="end_time" class="ds-input w-full text-sm" />
                            @error('end_time') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Participants *</label>
                            <input type="number" min="0" wire:model.defer="participants_count" class="ds-input w-full text-sm" />
                            @error('participants_count') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Notes / Details</label>
                        <textarea wire:model.defer="other_details" rows="3" class="ds-input w-full text-sm" placeholder="Optional training summary or venue notes..."></textarea>
                    </div>
                    <div class="pt-3 border-t border-line flex justify-end gap-2">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="px-4 py-2 rounded-ds-md border border-line text-xs font-semibold text-ink-secondary hover:bg-subtle">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold">
                            {{ $editingId ? 'Save Changes' : 'Create Program' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
