<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Roles;

use App\Http\Livewire\Base;
use App\Models\Roles\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

use function view;

class Roles extends Base
{
    use WithPagination;

    public $paginate  = '';
    public $query     = '';
    public $sortField = 'name';
    public $sortAsc   = true;

    public function render(): View
    {
        return view('livewire.admin.roles.index');
    }

    public function builder()
    {
        $allowedSortFields = ['name', 'label', 'created_at'];
        $sortField = in_array($this->sortField, $allowedSortFields, true) ? $this->sortField : 'name';

        return Role::orderBy($sortField, $this->sortAsc ? 'asc' : 'desc');
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function roles(): object
    {
        $query = $this->builder();

        if ($this->query) {
            $query->where('name', 'like', '%' . $this->query . '%');
        }

        return $query->paginate($this->paginate);
    }

    public function deleteRole($id): void
    {
        abort_if_cannot('delete_roles');

        $role = $this->builder()->findOrFail($id);

        if ($role->name === 'admin') {
            abort(403, 'Cannot delete the admin role.');
        }

        DB::transaction(function () use ($role): void {
            $role->permissions()->detach();
            DB::table('role_user')->where('role_id', $role->id)->delete();
            $role->forceDelete();
        });

        $this->dispatchBrowserEvent('close-modal');
    }
}
