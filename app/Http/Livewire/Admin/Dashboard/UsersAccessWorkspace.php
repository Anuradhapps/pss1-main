<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\Roles\Permission;
use App\Models\Roles\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UsersAccessWorkspace extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $subTab = 'directory'; // directory | roles

    // User Directory Filters
    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = 'all'; // all | active | inactive

    // Create User Modal State
    public bool $showCreateUserModal = false;
    public string $newName = '';
    public string $newEmail = '';
    public string $newPassword = '';
    public array $newRoleIds = [];
    public bool $newIsActive = true;

    // Inline Role Editor Modal State
    public ?string $editingUserId = null;
    public string $editingUserName = '';
    public array $editingUserRoleIds = [];

    // Roles & Permissions State
    public string $newRoleLabel = '';
    public string $selectedRoleId = '';
    public string $permissionSearch = '';

    public ?string $feedback = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        abort_unless(is_admin(), 403);
        $firstRole = Role::orderBy('name')->first();
        if ($firstRole) {
            $this->selectedRoleId = (string) $firstRole->id;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage('usersPage');
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage('usersPage');
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage('usersPage');
    }

    public function setSubTab(string $tab): void
    {
        if (in_array($tab, ['directory', 'roles'], true)) {
            $this->subTab = $tab;
            $this->feedback = null;
        }
    }

    public function openCreateUser(): void
    {
        abort_unless(is_admin(), 403);
        $this->resetErrorBag();
        $this->newName = '';
        $this->newEmail = '';
        $this->newPassword = '';
        $this->newIsActive = true;
        $collectorRole = Role::where('name', 'collector')->first();
        $this->newRoleIds = $collectorRole ? [(string) $collectorRole->id] : [];
        $this->showCreateUserModal = true;
    }

    public function createUser(): void
    {
        abort_unless(is_admin(), 403);

        $this->validate([
            'newName' => ['required', 'string', 'min:2', 'max:255'],
            'newEmail' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->whereNull('deleted_at')],
            'newPassword' => ['required', 'string', 'min:8'],
            'newRoleIds' => ['required', 'array', 'min:1'],
            'newRoleIds.*' => ['exists:roles,id'],
        ]);

        $user = User::create([
            'name' => trim($this->newName),
            'slug' => Str::slug($this->newName) . '-' . Str::lower(Str::random(4)),
            'email' => strtolower(trim($this->newEmail)),
            'password' => Hash::make($this->newPassword),
            'is_active' => $this->newIsActive ? 1 : 0,
            'is_office_login_only' => 0,
            'joined_at' => now(),
        ]);

        $user->roles()->sync($this->newRoleIds);

        if (function_exists('add_user_log')) {
            add_user_log([
                'title' => "Created user account: {$user->name}",
                'link' => route('admin.users.edit', $user->id),
                'reference_id' => $user->id,
                'section' => 'Users',
                'type' => 'Create',
            ]);
        }

        $this->showCreateUserModal = false;
        $this->setFeedback("User \"{$user->name}\" created successfully.", 'success');
    }

    public function toggleUserStatus(string $userId): void
    {
        abort_unless(is_admin(), 403);

        $user = User::with('roles')->findOrFail($userId);

        // Protect the last active admin from lockout
        if ($user->is_active && $user->hasRole('admin')) {
            $activeAdmins = User::where('is_active', 1)
                ->whereHas('roles', fn ($q) => $q->where('name', 'admin'))
                ->count();

            if ($activeAdmins <= 1) {
                $this->setFeedback('Cannot deactivate the last active Administrator account.', 'error');
                return;
            }
        }

        $user->is_active = $user->is_active ? 0 : 1;
        $user->save();

        $stateLabel = $user->is_active ? 'activated' : 'suspended';
        if (function_exists('add_user_log')) {
            add_user_log([
                'title' => "Account {$stateLabel}: {$user->name}",
                'link' => route('admin.users.edit', $user->id),
                'reference_id' => $user->id,
                'section' => 'Users',
                'type' => 'Update',
            ]);
        }

        $this->setFeedback("Account for \"{$user->name}\" {$stateLabel}.", 'success');
    }

    public function openRoleEditor(string $userId): void
    {
        abort_unless(is_admin(), 403);

        $user = User::with('roles')->findOrFail($userId);
        $this->editingUserId = $user->id;
        $this->editingUserName = $user->name;
        $this->editingUserRoleIds = $user->roles->pluck('id')->map(fn ($id) => (string) $id)->all();
    }

    public function saveUserRoles(): void
    {
        abort_unless(is_admin(), 403);

        if (! $this->editingUserId) {
            return;
        }

        $this->validate([
            'editingUserRoleIds' => ['required', 'array', 'min:1'],
            'editingUserRoleIds.*' => ['exists:roles,id'],
        ]);

        $user = User::with('roles')->findOrFail($this->editingUserId);
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole && $user->hasRole('admin') && ! in_array((string) $adminRole->id, $this->editingUserRoleIds, true)) {
            $activeAdmins = User::where('is_active', 1)
                ->whereHas('roles', fn ($q) => $q->where('name', 'admin'))
                ->count();

            if ($activeAdmins <= 1) {
                $this->setFeedback('Cannot remove the Admin role from the last active Administrator.', 'error');
                return;
            }
        }

        $user->roles()->sync($this->editingUserRoleIds);

        if (function_exists('add_user_log')) {
            add_user_log([
                'title' => "Updated role assignments for {$user->name}",
                'link' => route('admin.users.edit', $user->id),
                'reference_id' => $user->id,
                'section' => 'Roles',
                'type' => 'Update',
            ]);
        }

        $this->editingUserId = null;
        $this->setFeedback("Roles updated for \"{$user->name}\".", 'success');
    }

    public function createRole(): void
    {
        abort_unless(is_admin(), 403);

        $this->validate([
            'newRoleLabel' => ['required', 'string', 'min:2', 'max:80'],
        ]);

        $slug = Str::camel(trim($this->newRoleLabel));
        if (Role::where('name', $slug)->exists()) {
            $this->addError('newRoleLabel', 'A role with this identifier already exists.');
            return;
        }

        $role = Role::create([
            'name' => $slug,
            'label' => trim($this->newRoleLabel),
        ]);

        $this->newRoleLabel = '';
        $this->selectedRoleId = (string) $role->id;
        $this->setFeedback("Role \"{$role->label}\" created.", 'success');
    }

    public function togglePermission(string $permissionId): void
    {
        abort_unless(is_admin(), 403);

        $role = Role::with('permissions')->findOrFail($this->selectedRoleId);
        if ($role->name === 'admin') {
            $this->setFeedback('Administrator role retains full system permissions by default.', 'error');
            return;
        }

        $permission = Permission::findOrFail($permissionId);
        if ($role->permissions->contains('id', $permission->id)) {
            $role->permissions()->detach($permission->id);
            $this->setFeedback("Revoked \"{$permission->label}\" from {$role->label}.", 'success');
        } else {
            $role->permissions()->syncWithoutDetaching([$permission->id]);
            $this->setFeedback("Granted \"{$permission->label}\" to {$role->label}.", 'success');
        }
    }

    public function deleteRole(string $roleId): void
    {
        abort_unless(is_admin(), 403);

        $role = Role::findOrFail($roleId);
        if (in_array($role->name, ['admin', 'collector', 'user'], true)) {
            $this->setFeedback("Core system role \"{$role->label}\" cannot be deleted.", 'error');
            return;
        }

        DB::transaction(function () use ($role): void {
            $role->permissions()->detach();
            DB::table('role_user')->where('role_id', $role->id)->delete();
            $role->forceDelete();
        });

        $fallback = Role::orderBy('name')->first();
        $this->selectedRoleId = $fallback ? (string) $fallback->id : '';
        $this->setFeedback("Role \"{$role->label}\" removed.", 'success');
    }

    protected function setFeedback(string $message, string $type = 'success'): void
    {
        $this->feedback = $message;
        $this->feedbackType = $type;
    }

    public function render(): View
    {
        abort_unless(is_admin(), 403);

        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();

        $usersQuery = User::with('roles')
            ->withCount('commonDataCollect')
            ->orderByDesc('created_at');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $usersQuery->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)->orWhere('email', 'like', $term);
            });
        }

        if ($this->roleFilter !== '') {
            $usersQuery->whereHas('roles', fn ($q) => $q->where('roles.id', $this->roleFilter));
        }

        if ($this->statusFilter === 'active') {
            $usersQuery->where('is_active', 1);
        } elseif ($this->statusFilter === 'inactive') {
            $usersQuery->where('is_active', 0);
        }

        $users = $usersQuery->paginate(10, ['*'], 'usersPage');

        $selectedRole = $this->selectedRoleId
            ? Role::with('permissions:id')->find($this->selectedRoleId)
            : $roles->first();

        $selectedRolePermissionIds = $selectedRole
            ? $selectedRole->permissions->pluck('id')->all()
            : [];

        $permissionsQuery = Permission::orderBy('module')->orderBy('label');
        if ($this->permissionSearch !== '') {
            $pTerm = '%' . trim($this->permissionSearch) . '%';
            $permissionsQuery->where(function ($q) use ($pTerm) {
                $q->where('label', 'like', $pTerm)
                    ->orWhere('name', 'like', $pTerm)
                    ->orWhere('module', 'like', $pTerm);
            });
        }
        $groupedPermissions = $permissionsQuery->get()->groupBy(fn ($p) => $p->module ?: 'General');

        return view('livewire.admin.dashboard.users-access-workspace', [
            'roles' => $roles,
            'users' => $users,
            'selectedRole' => $selectedRole,
            'selectedRolePermissionIds' => $selectedRolePermissionIds,
            'groupedPermissions' => $groupedPermissions,
        ]);
    }
}
