<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CommonDataCollect;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommonDataCollectPolicy
{
    use HandlesAuthorization;

    public function view(User $user, CommonDataCollect $commonData): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $commonData->user_id === $user->id
            || $commonData->collector?->user_id === $user->id;
    }

    public function update(User $user, CommonDataCollect $commonData): bool
    {
        return $this->view($user, $commonData);
    }

    public function delete(User $user, CommonDataCollect $commonData): bool
    {
        return $this->view($user, $commonData);
    }
}
