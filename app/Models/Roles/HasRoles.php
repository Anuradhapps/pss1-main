<?php

namespace App\Models\Roles;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function assignRole($role): Model
    {
        $roleModel = Role::whereName($role)->firstOrFail();
        $this->roles()->syncWithoutDetaching([$roleModel->id]);

        return $roleModel;
    }

    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }

        if (is_array($role)) {
            return $this->roles->whereIn('name', $role)->isNotEmpty();
        }

        return !!$role->intersect($this->roles)->count();
    }

    public function hasPermission(Permission $permission): bool
    {
        return $this->hasRole($permission->roles);
    }
}
