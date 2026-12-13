<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Users\Edit;

use App\Http\Livewire\Base;
use App\Models\Roles\Role;
use App\Models\Roles\RoleUser;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;
use Livewire\WithFileUploads;

use function add_user_log;
use function flash;
use function view;

class Profile extends Base
{
    use WithFileUploads;

    public User $user;
    public string $name = '';
    public string $email = '';
    public $image = null;
    public $roles = [];
    public $role = '';

    protected $listeners = ['refreshProfile' => 'mount'];

    public function mount(): void
    {
        parent::mount();

        $this->name = (string) $this->user->name;
        $this->email = (string) $this->user->email;

        if (is_admin()) {
            $this->roles = Role::orderBy('name')->get();
            $this->role = optional($this->user->roleUsers)->role_id;
        }
    }

    public function render(): View
    {
        return view('livewire.admin.users.edit.profile');
    }

    protected function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif', 'max:5120'],
        ];

        if (is_admin()) {
            $rules['email'] = ['required', 'email', 'max:255', 'unique:users,email,' . $this->user->id];
            $rules['role'] = ['nullable', 'exists:roles,id'];
        }

        return $rules;
    }

    protected array $messages = [
        'name.required' => 'Please enter your display name.',
        'image.image' => 'The uploaded file must be a valid image.',
        'image.mimes' => 'Profile picture must be a PNG, JPG, JPEG, WEBP, or GIF image.',
        'image.max' => 'Profile picture must not exceed 5 MB.',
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
            if (! empty($this->user->image) && Storage::disk('public')->exists($this->user->image)) {
                Storage::disk('public')->delete($this->user->image);
            }

            $filename = 'users/' . Str::uuid() . '.jpg';

            try {
                $img = Image::make($this->image->getRealPath())
                    ->fit(256, 256)
                    ->encode('jpg', 88);

                Storage::disk('public')->put($filename, (string) $img);
                $this->user->image = $filename;
            } catch (\Throwable $e) {
                $storedPath = $this->image->store('users', 'public');
                $this->user->image = $storedPath;
            }
        }

        $cleanName = trim($this->name);
        $this->user->name = $cleanName;
        $this->user->slug = Str::slug($cleanName) ?: $this->user->slug;

        if (is_admin()) {
            $this->user->email = strtolower(trim($this->email));
        }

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

        $this->user->refresh();
        $this->name = (string) $this->user->name;
        $this->email = (string) $this->user->email;
        $this->image = null;

        add_user_log([
            'title' => "updated {$this->user->name}'s profile",
            'reference_id' => $this->user->id,
            'link' => is_admin() ? route('admin.users.edit', ['user' => $this->user->id]) : route('profile.edit'),
            'section' => 'Users',
            'type' => 'Update',
        ]);

        flash('Profile updated successfully.')->success();
        $this->dispatchBrowserEvent('notify', [
            'message' => 'Profile updated successfully.',
            'type' => 'success',
        ]);

        $this->emit('refreshAdminSettings');
        $this->emit('refreshUserMenu');
    }

    public function removeImage(): void
    {
        abort_unless(is_admin() || auth()->id() === $this->user->id || can('edit_users'), 403);

        if (! empty($this->user->image) && Storage::disk('public')->exists($this->user->image)) {
            Storage::disk('public')->delete($this->user->image);
        }

        $this->user->image = null;
        $this->user->save();
        $this->user->refresh();
        $this->image = null;

        add_user_log([
            'title' => "removed {$this->user->name}'s profile picture",
            'reference_id' => $this->user->id,
            'link' => is_admin() ? route('admin.users.edit', ['user' => $this->user->id]) : route('profile.edit'),
            'section' => 'Users',
            'type' => 'Update',
        ]);

        $this->dispatchBrowserEvent('notify', [
            'message' => 'Profile picture removed.',
            'type' => 'info',
        ]);

        $this->emit('refreshUserMenu');
    }
}
