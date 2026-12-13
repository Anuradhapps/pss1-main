<?php

declare(strict_types=1);

use App\Http\Livewire\Admin\Users\Edit\Profile;
use App\Http\Livewire\Admin\Users\UserMenu;
use App\Models\Roles\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('can see profile')
    ->authenticate()
    ->get(fn () => route('admin.users.show', User::factory()->create()))
    ->assertOk();

test('any authenticated user can access their own profile page', function () {
    $collector = prepareUser('collector');

    $this->actingAs($collector)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Profile Information')
        ->assertSeeLivewire('admin.users.edit.profile');
});

test('user can update their profile name and upload and remove profile picture', function () {
    Storage::fake('public');

    $collector = prepareUser('collector');
    $originalEmail = $collector->email;
    $this->actingAs($collector);

    $avatar = UploadedFile::fake()->image('avatar.png', 400, 400);

    Livewire::test(Profile::class, ['user' => $collector])
        ->set('name', 'Nuwan Perera')
        ->set('image', $avatar)
        ->call('update')
        ->assertHasNoErrors()
        ->assertEmitted('refreshUserMenu');

    $collector->refresh();
    expect($collector->name)->toBe('Nuwan Perera');
    expect($collector->email)->toBe($originalEmail);
    expect($collector->image)->not->toBeNull();
    Storage::disk('public')->assertExists($collector->image);

    // Topbar UserMenu reflects updated name and profile image
    Livewire::test(UserMenu::class)
        ->assertSee('Nuwan Perera')
        ->assertSee(storage_url($collector->image));

    // User can remove their profile picture
    $oldImagePath = $collector->image;
    Livewire::test(Profile::class, ['user' => $collector])
        ->call('removeImage')
        ->assertEmitted('refreshUserMenu');

    $collector->refresh();
    expect($collector->image)->toBeNull();
    Storage::disk('public')->assertMissing($oldImagePath);
});

test('non-admin user cannot escalate role or change email via profile update', function () {
    $collector = prepareUser('collector');
    $originalEmail = $collector->email;
    $adminRole = Role::firstOrCreate(['name' => 'admin'], ['label' => 'Admin']);

    $this->actingAs($collector);

    Livewire::test(Profile::class, ['user' => $collector])
        ->set('name', 'Collector Renamed')
        ->set('email', 'hijacked@example.com')
        ->set('role', $adminRole->id)
        ->call('update');

    $collector->refresh();
    expect($collector->name)->toBe('Collector Renamed');
    expect($collector->email)->toBe($originalEmail);
    expect($collector->hasRole('admin'))->toBeFalse();
});

test('user cannot update another users profile', function () {
    $collector = prepareUser('collector');
    $otherUser = User::factory()->create(['name' => 'Other User']);

    $this->actingAs($collector);

    Livewire::test(Profile::class, ['user' => $otherUser])
        ->set('name', 'Tampered')
        ->call('update')
        ->assertForbidden();

    expect($otherUser->fresh()->name)->toBe('Other User');
});
