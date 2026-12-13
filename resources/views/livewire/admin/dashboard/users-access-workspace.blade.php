<div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
    {{-- Header + Sub-Mode Switcher --}}
    <div class="px-6 py-4 border-b border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                <x-icon name="user-cog" size="sm" />
            </span>
            <div>
                <h2 class="text-base font-semibold text-ink">User Accounts, Roles &amp; Permissions Control</h2>
                <p class="text-xs text-ink-secondary">Create accounts, toggle status, assign roles &amp; manage role permissions directly</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex items-center rounded-ds-md bg-subtle p-1 border border-line">
                <button type="button" wire:click="setSubTab('directory')"
                    class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'directory' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                    Users Directory
                </button>
                <button type="button" wire:click="setSubTab('roles')"
                    class="px-3 py-1.5 text-xs font-semibold rounded-ds-sm transition-colors {{ $subTab === 'roles' ? 'bg-primary text-ink-inverse shadow-ds-xs' : 'text-ink-secondary hover:text-ink' }}">
                    Roles &amp; Permissions
                </button>
            </div>

            @if ($subTab === 'directory')
                <button type="button" wire:click="openCreateUser"
                    class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shadow-ds-xs transition-colors">
                    <x-icon name="user-plus" size="xs" /> New User
                </button>
            @endif
        </div>
    </div>

    {{-- Feedback Banner --}}
    @if ($feedback)
        <div class="px-6 py-3 border-b border-line flex items-center justify-between gap-3 text-xs font-medium {{ $feedbackType === 'error' ? 'bg-danger-light text-danger' : 'bg-success-light text-success' }}">
            <span class="inline-flex items-center gap-2">
                <x-icon name="{{ $feedbackType === 'error' ? 'alert-circle' : 'check-circle-2' }}" size="sm" />
                {{ $feedback }}
            </span>
            <button type="button" wire:click="$set('feedback', null)" class="opacity-75 hover:opacity-100">
                <x-icon name="x" size="xs" />
            </button>
        </div>
    @endif

    {{-- SUB-TAB A: LIVE USER DIRECTORY --}}
    @if ($subTab === 'directory')
        <div class="px-6 py-3.5 bg-subtle/50 border-b border-line flex flex-wrap items-center gap-2.5">
            <div class="relative flex-1 min-w-[200px]">
                <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input type="text" wire:model.debounce.300ms="search"
                    placeholder="Search user name or email..."
                    class="ds-input h-9 pl-8 pr-3 text-xs w-full" />
            </div>

            <select wire:model="roleFilter" aria-label="Filter by role" class="ds-input h-9 py-1.5 px-3 text-xs min-w-[150px]">
                <option value="">All Roles</option>
                @foreach ($roles as $r)
                    <option value="{{ $r->id }}">{{ $r->label ?: ucfirst($r->name) }} ({{ $r->users_count }})</option>
                @endforeach
            </select>

            <div class="inline-flex items-center rounded-ds-md bg-surface p-0.5 border border-line text-xs">
                @foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Suspended'] as $stKey => $stLabel)
                    <button type="button" wire:click="$set('statusFilter', '{{ $stKey }}')"
                        class="px-2.5 py-1 rounded-ds-sm font-semibold transition-colors {{ $statusFilter === $stKey ? 'bg-primary text-ink-inverse' : 'text-ink-secondary hover:text-ink' }}">
                        {{ $stLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="ds-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Assigned Roles</th>
                        <th class="text-center">Reports</th>
                        <th class="text-center">Status</th>
                        <th>Last Login</th>
                        <th class="text-right">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3 min-w-[190px]">
                                    @if (storage_exists($u->image))
                                        <img src="{{ storage_url($u->image) }}" alt="{{ $u->name }}"
                                            class="w-8 h-8 rounded-full object-cover border border-line shrink-0" />
                                    @else
                                        <span class="w-8 h-8 rounded-full bg-primary-light text-primary text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-ink text-sm truncate">{{ $u->name }}</p>
                                        <p class="text-xs text-ink-muted truncate">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($u->roles as $role)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-subtle text-ink-secondary border border-line">
                                            {{ $role->label ?: ucfirst($role->name) }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-ink-muted">No role</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="text-center font-semibold text-ink tabular-nums">
                                {{ $u->common_data_collect_count }}
                            </td>
                            <td class="text-center whitespace-nowrap">
                                @if ($u->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-success-light text-success">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-danger-light text-danger">
                                        <span class="w-1.5 h-1.5 rounded-full bg-danger"></span> Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="text-xs text-ink-secondary whitespace-nowrap">
                                {{ $u->last_logged_in_at ? \Carbon\Carbon::parse($u->last_logged_in_at)->diffForHumans() : 'Never' }}
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" wire:click="openRoleEditor('{{ $u->id }}')"
                                        title="Assign roles"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary hover:border-primary/40 transition-colors">
                                        <x-icon name="shield-check" size="xs" /> Roles
                                    </button>
                                    <button type="button" wire:click="toggleUserStatus('{{ $u->id }}')"
                                        title="{{ $u->is_active ? 'Suspend account' : 'Activate account' }}"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border text-xs font-semibold transition-colors {{ $u->is_active ? 'border-danger/30 text-danger hover:bg-danger-light' : 'border-success/30 text-success hover:bg-success-light' }}">
                                        {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                    </button>
                                    <a href="{{ route('admin.users.edit', $u->id) }}"
                                        title="Full profile & security edit"
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-ds-sm border border-line bg-surface text-xs font-semibold text-ink-secondary hover:text-primary transition-colors">
                                        <x-icon name="pencil" size="xs" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-sm text-ink-muted">No users matched your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-3.5 border-t border-line bg-subtle/30">
                {{ $users->links() }}
            </div>
        @endif

        {{-- Create User Modal --}}
        @if ($showCreateUserModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-secondary/60 p-4">
                <div class="w-full max-w-lg rounded-ds-lg border border-line bg-surface shadow-ds-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                        <h3 class="text-base font-semibold text-ink">Create New User Account</h3>
                        <button type="button" wire:click="$set('showCreateUserModal', false)" class="text-ink-muted hover:text-ink">
                            <x-icon name="x" size="sm" />
                        </button>
                    </div>
                    <form wire:submit.prevent="createUser" class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Full Name *</label>
                            <input type="text" wire:model.defer="newName" class="ds-input w-full text-sm" placeholder="e.g., Kamal Perera" />
                            @error('newName') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1">Email Address *</label>
                                <input type="email" wire:model.defer="newEmail" class="ds-input w-full text-sm" placeholder="name@doa.gov.lk" />
                                @error('newEmail') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-1">Password (min 8 chars) *</label>
                                <input type="password" wire:model.defer="newPassword" class="ds-input w-full text-sm" placeholder="••••••••" />
                                @error('newPassword') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1.5">Assign Roles *</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($roles as $r)
                                    <label class="flex items-center gap-2 rounded-ds-sm border border-line px-3 py-2 text-xs text-ink cursor-pointer hover:bg-subtle">
                                        <input type="checkbox" wire:model.defer="newRoleIds" value="{{ $r->id }}" class="rounded border-line-strong text-primary focus:ring-primary" />
                                        <span class="font-medium truncate">{{ $r->label ?: ucfirst($r->name) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('newRoleIds') <p class="text-xs text-danger mt-1">{{ $message }}</p> @enderror
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink">
                            <input type="checkbox" wire:model.defer="newIsActive" class="rounded border-line-strong text-primary focus:ring-primary" />
                            Account active immediately
                        </label>
                        <div class="pt-3 border-t border-line flex justify-end gap-2">
                            <button type="button" wire:click="$set('showCreateUserModal', false)"
                                class="px-4 py-2 rounded-ds-md border border-line text-xs font-semibold text-ink-secondary hover:bg-subtle">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold">Create User</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Inline Role Assignment Modal --}}
        @if ($editingUserId)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-secondary/60 p-4">
                <div class="w-full max-w-md rounded-ds-lg border border-line bg-surface shadow-ds-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                        <h3 class="text-base font-semibold text-ink">Assign Roles — {{ $editingUserName }}</h3>
                        <button type="button" wire:click="$set('editingUserId', null)" class="text-ink-muted hover:text-ink">
                            <x-icon name="x" size="sm" />
                        </button>
                    </div>
                    <form wire:submit.prevent="saveUserRoles" class="p-6 space-y-4">
                        <div class="space-y-2">
                            @foreach ($roles as $r)
                                <label class="flex items-center justify-between rounded-ds-md border border-line px-3.5 py-2.5 text-sm text-ink cursor-pointer hover:bg-subtle">
                                    <span class="flex items-center gap-2.5">
                                        <input type="checkbox" wire:model.defer="editingUserRoleIds" value="{{ $r->id }}" class="rounded border-line-strong text-primary focus:ring-primary" />
                                        <span class="font-medium">{{ $r->label ?: ucfirst($r->name) }}</span>
                                    </span>
                                    <span class="text-xs text-ink-muted">{{ $r->users_count }} users</span>
                                </label>
                            @endforeach
                        </div>
                        @error('editingUserRoleIds') <p class="text-xs text-danger">{{ $message }}</p> @enderror
                        <div class="pt-3 border-t border-line flex justify-end gap-2">
                            <button type="button" wire:click="$set('editingUserId', null)"
                                class="px-4 py-2 rounded-ds-md border border-line text-xs font-semibold text-ink-secondary hover:bg-subtle">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold">Save Roles</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endif

    {{-- SUB-TAB B: ROLES & PERMISSIONS MATRIX --}}
    @if ($subTab === 'roles')
        <div class="grid grid-cols-1 lg:grid-cols-12">
            {{-- Left: Roles List + Create Role --}}
            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-line p-5 space-y-4">
                <form wire:submit.prevent="createRole" class="flex gap-2">
                    <input type="text" wire:model.defer="newRoleLabel"
                        placeholder="New role name (e.g., Regional Officer)"
                        class="ds-input h-9 text-xs flex-1" />
                    <button type="submit"
                        class="inline-flex items-center gap-1 px-3 h-9 rounded-ds-md bg-primary hover:bg-primary-hover text-ink-inverse text-xs font-semibold shrink-0">
                        <x-icon name="plus" size="xs" /> Add
                    </button>
                </form>
                @error('newRoleLabel') <p class="text-xs text-danger">{{ $message }}</p> @enderror

                <div class="space-y-1.5">
                    @foreach ($roles as $r)
                        @php $isSelected = $selectedRole && (string) $selectedRole->id === (string) $r->id; @endphp
                        <div class="flex items-center justify-between gap-2 rounded-ds-md border px-3.5 py-2.5 transition-colors {{ $isSelected ? 'border-primary bg-primary-light/50' : 'border-line bg-surface hover:bg-subtle' }}">
                            <button type="button" wire:click="$set('selectedRoleId', '{{ $r->id }}')" class="flex-1 text-left min-w-0">
                                <p class="text-sm font-semibold text-ink truncate">{{ $r->label ?: ucfirst($r->name) }}</p>
                                <p class="text-[11px] text-ink-muted">{{ $r->users_count }} users · {{ $r->permissions_count }} permissions</p>
                            </button>
                            @if (!in_array($r->name, ['admin', 'collector', 'user'], true))
                                <button type="button" wire:click="deleteRole('{{ $r->id }}')"
                                    title="Delete custom role"
                                    class="p-1.5 rounded-ds-sm text-ink-muted hover:text-danger hover:bg-danger-light transition-colors">
                                    <x-icon name="trash-2" size="xs" />
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Interactive Permissions Toggle Grid --}}
            <div class="lg:col-span-8 p-5 space-y-4">
                @if ($selectedRole)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-ink">
                                Permissions for {{ $selectedRole->label ?: ucfirst($selectedRole->name) }}
                            </h3>
                            <p class="text-xs text-ink-secondary">
                                {{ $selectedRole->name === 'admin' ? 'Administrator has full access across all modules.' : 'Click any permission to grant or revoke immediately.' }}
                            </p>
                        </div>
                        <div class="relative min-w-[200px]">
                            <x-icon name="search" size="xs" class="text-ink-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                            <input type="text" wire:model.debounce.300ms="permissionSearch"
                                placeholder="Filter permissions..."
                                class="ds-input h-8 pl-8 pr-3 text-xs w-full" />
                        </div>
                    </div>

                    <div class="space-y-4 max-h-[440px] overflow-y-auto pr-1">
                        @forelse ($groupedPermissions as $module => $perms)
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-muted mb-2">{{ $module }}</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach ($perms as $perm)
                                        @php $granted = $selectedRole->name === 'admin' || in_array($perm->id, $selectedRolePermissionIds, true); @endphp
                                        <button type="button"
                                            wire:click="togglePermission('{{ $perm->id }}')"
                                            @disabled($selectedRole->name === 'admin')
                                            class="flex items-center justify-between gap-2 rounded-ds-md border px-3 py-2 text-left text-xs transition-colors {{ $granted ? 'border-primary/40 bg-primary-light/40 text-ink' : 'border-line bg-surface text-ink-secondary hover:bg-subtle' }} {{ $selectedRole->name === 'admin' ? 'opacity-75 cursor-not-allowed' : '' }}">
                                            <span class="font-medium truncate">{{ $perm->label }}</span>
                                            <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $granted ? 'bg-primary text-ink-inverse' : 'border border-line-strong' }}">
                                                @if ($granted)
                                                    <x-icon name="check" size="xs" />
                                                @endif
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-ink-muted py-6 text-center">No permissions matched your filter.</p>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
