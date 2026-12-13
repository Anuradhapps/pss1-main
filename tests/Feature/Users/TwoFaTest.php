<?php

use App\Http\Livewire\Admin\Users\Edit\TwoFactorAuthentication;
use App\Models\User;
use Livewire\Livewire;

test('can render two factor authentication component and setup route', function () {
    $this->authenticate();

    $this->get(route('2fa-setup'))
        ->assertOk();

    $user = User::factory()->create();

    Livewire::test(TwoFactorAuthentication::class, ['user' => $user])
        ->assertStatus(200);
});