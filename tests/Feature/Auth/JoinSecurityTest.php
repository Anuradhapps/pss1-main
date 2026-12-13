<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

test('join update rejects missing or invalid invite token with 403', function () {
    $user = User::factory()->create([
        'invite_token' => 'valid-secret-token-12345',
        'joined_at' => null,
        'is_active' => 0,
    ]);

    $this->put(route('join.update', $user->id), [
        'name' => 'Attacker Name',
        'invite_token' => 'wrong-token',
        'newPassword' => 'StrongPass123!',
        'confirmPassword' => 'StrongPass123!',
    ])->assertForbidden();

    $user->refresh();
    expect($user->joined_at)->toBeNull();
    expect($user->invite_token)->toBe('valid-secret-token-12345');
});

test('join update succeeds with valid invite token and clears token', function () {
    Http::fake([
        'api.pwnedpasswords.com/*' => Http::response('', 200),
    ]);

    $user = User::factory()->create([
        'invite_token' => 'valid-secret-token-67890',
        'joined_at' => null,
        'is_active' => 0,
    ]);

    $this->put(route('join.update', $user->id), [
        'name' => 'Verified Field Officer',
        'invite_token' => 'valid-secret-token-67890',
        'newPassword' => 'StrongPass123!',
        'confirmPassword' => 'StrongPass123!',
    ])->assertRedirect(route('dashboard'));

    $user->refresh();
    expect($user->name)->toBe('Verified Field Officer');
    expect($user->joined_at)->not->toBeNull();
    expect($user->invite_token)->toBeNull();
    expect(Hash::check('StrongPass123!', $user->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});
