<?php

use App\Http\Livewire\Admin\AuditTrails;
use App\Models\AuditTrail;

use function Pest\Livewire\livewire;

test('can see user logs page', function () {
    $this->authenticate();

    $this->get(route('admin.settings.audit-trails.index'))
        ->assertOk();
});

test('is redirected when not authenticated', function () {
    $this->get(route('admin.settings.audit-trails.index'))
        ->assertRedirect();
});

test('can search user logs', function () {
    $this->authenticate();
    AuditTrail::factory()->create(['title' => 'created job']);

    livewire(AuditTrails::class)
        ->set('title', 'created job')
        ->assertSet('title', 'created job')
        ->assertSee('created job');
});

test('can set property', function () {
    $this->authenticate();

    livewire(AuditTrails::class)
        ->set('sortField', 'title')
        ->assertSet('sortField', 'title');
});

test('can sort user logs', function () {
    $this->authenticate();

    livewire(AuditTrails::class)
        ->call('sortBy', 'title')
        ->assertSet('sortField', 'title')
        ->call('userLogs')
        ->assertStatus(200);
});

test('can sort user logs by user', function () {
    $this->authenticate();

    livewire(AuditTrails::class)
        ->call('sortBy', 'user_id')
        ->assertSet('sortField', 'user_id')
        ->call('render')
        ->assertStatus(200);
});
