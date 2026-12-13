<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PestPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Pest $pest): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Pest $pest): bool
    {
        return $user->hasRole('admin');
    }
}
