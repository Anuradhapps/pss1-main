<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Users\Edit;

use App\Http\Livewire\Base;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;
use Livewire\WithFileUploads;
use App\Models\Roles\Role;
use App\Models\Roles\RoleUser;
use function add_user_log;
use function flash;
use function view;

class Profile extends Base
{
    use WithFileUploads;

    public User $user;
    public      $name      = '';
    public      $email     = '';
    public      $image     = '';
    protected   $listeners = ['refreshProfile' => 'mount'];
    public $roles = [];
    public $role = '';

    public function mount(): void
    {
        parent::mount();

        $this->name  = $this->user->name;
        $this->email = $this->user->email;

        $this->roles = Role::orderBy('name')->get();

        $this->role = optional($this->user->roleUsers)->role_id;
    }

    public function render(): View
    {
        return view('livewire.admin.users.edit.profile');
    }

    protected function rules(): array
    {
        return [
            'name'  => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,gif|max:5120',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'role'  => 'nullable|exists:roles,id',
        ];
    }

    protected array $messages = [
        'name.required' => 'Name is required'
    ];

    /**
     * @throws ValidationException
     */
    public function updated($propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function update(): void
    {
        abort_unless(is_admin() || auth()->id() === $this->user->id || can('edit_users'), 403);

        $this->validate();

        if (! empty($this->image)) {
            if (! empty($this->user->image)) {
                Storage::disk('public')->delete($this->user->image);
            }

            $token = md5(random_int(1, 10) . microtime());
            $name  = $token . '.jpg';
            $img   = Image::make($this->image)->encode('jpg')->resize(100, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->stream();

            Storage::disk('public')->put('users/' . $name, $img);

            $this->user->image = 'users/' . $name;
        }

        $this->user->name  = $this->name;
        $this->user->slug  = Str::slug($this->name);
        $this->user->email = $this->email;
        $this->user->save();

        if (is_admin() && ! empty($this->role)) {
            if ($this->user->roleUsers) {
                $this->user->roleUsers->update([
                    'role_id' => $this->role,
                ]);
            } else {
                RoleUser::create([
                    'user_id' => $this->user->id,
                    'role_id' => $this->role,
                ]);
            }
        }

        add_user_log([
            'title'        => "updated " . $this->name . "'s profile",
            'reference_id' => $this->user->id,
            'link'         => route('admin.users.edit', ['user' => $this->user->id]),
            'section'      => 'Users',
            'type'         => 'Update'
        ]);

        flash('Profile Updated!')->success();

        $this->emit('refreshAdminSettings');
        $this->emit('refreshUserMenu');
    }
}
