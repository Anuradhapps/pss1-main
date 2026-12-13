<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Users;

use App\Http\Livewire\Base;
use App\Models\User;
use Illuminate\Contracts\View\View;

use function abort;
use function auth;
use function cannot;
use function view;

class EditUser extends Base
{
    public User $user;

    public function mount($user = null): void
    {
        parent::mount();

        if ($user instanceof User && $user->exists) {
            $this->user = $user;
        } elseif (is_string($user) && $user !== '') {
            $this->user = User::findOrFail($user);
        } else {
            $this->user = auth()->user();
        }

        if ($this->user->id !== auth()->id() && cannot('edit_users')) {
            abort(403, "You cannot edit other people's accounts");
        }
    }

    public function render(): View
    {
        return view('livewire.admin.users.edit');
    }
}
