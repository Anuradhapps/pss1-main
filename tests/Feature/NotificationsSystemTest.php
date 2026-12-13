<?php

declare(strict_types=1);

use App\Http\Livewire\Admin\NotificationsCenter;
use App\Http\Livewire\Admin\NotificationsMenu;
use App\Models\Notification;
use App\Models\User;
use Livewire\Livewire;

test('notifications menu counts both false and null viewed notifications as unread', function () {
    $user = prepareUser('admin');
    $this->actingAs($user);

    Notification::factory()->create([
        'assigned_to_user_id' => $user->id,
        'title' => 'Pest risk alert: BPH+WBPH reached code 9 for Farmer A',
        'viewed' => false,
    ]);

    Notification::factory()->create([
        'assigned_to_user_id' => $user->id,
        'title' => 'Legacy notification with null viewed flag',
        'viewed' => null,
    ]);

    Notification::factory()->create([
        'assigned_to_user_id' => $user->id,
        'title' => 'Already read notification',
        'viewed' => true,
    ]);

    Livewire::test(NotificationsMenu::class)
        ->assertSet('unseenCount', 2)
        ->assertSee('Pest risk alert: BPH+WBPH reached code 9 for Farmer A')
        ->call('setFilter', 'unread')
        ->assertDontSee('Already read notification')
        ->assertSee('Legacy notification with null viewed flag');
});

test('user can mark one read, mark all read, and delete only their own notifications', function () {
    $user = prepareUser('deputyDirector');
    $otherUser = User::factory()->create();
    $this->actingAs($user);

    $ownFirst = Notification::factory()->create([
        'assigned_to_user_id' => $user->id,
        'title' => 'Pest risk alert: Gall Midge reached code 7',
        'viewed' => false,
    ]);

    $ownSecond = Notification::factory()->create([
        'assigned_to_user_id' => $user->id,
        'title' => 'Weekly summary available',
        'viewed' => false,
    ]);

    $otherNotification = Notification::factory()->create([
        'assigned_to_user_id' => $otherUser->id,
        'title' => 'Private alert for another officer',
        'viewed' => false,
    ]);

    Livewire::test(NotificationsMenu::class)
        ->assertSet('unseenCount', 2)
        ->call('markOneAsRead', $ownFirst->id)
        ->assertSet('unseenCount', 1)
        ->call('markAsRead')
        ->assertSet('unseenCount', 0)
        ->call('deleteNotification', $ownSecond->id)
        ->call('deleteNotification', $otherNotification->id);

    expect($ownFirst->fresh()->viewed)->toBeTrue();
    expect(Notification::find($ownSecond->id))->toBeNull();
    expect(Notification::find($otherNotification->id))->not->toBeNull();
    expect($otherNotification->fresh()->viewed)->toBeFalse();
});

test('any authenticated user can access the notification center and filter or clear read', function () {
    $collector = prepareUser('collector');
    $this->actingAs($collector);

    $unread = Notification::factory()->create([
        'assigned_to_user_id' => $collector->id,
        'title' => 'Pest risk alert: Thrips reached code 9',
        'viewed' => false,
    ]);

    $read = Notification::factory()->create([
        'assigned_to_user_id' => $collector->id,
        'title' => 'Routine schedule reminder',
        'viewed' => true,
    ]);

    $this->get(route('notifications.index'))
        ->assertOk()
        ->assertSee('Notification Center')
        ->assertSee($unread->title);

    Livewire::test(NotificationsCenter::class)
        ->call('setFilter', 'alerts')
        ->assertSee($unread->title)
        ->assertDontSee($read->title)
        ->call('setFilter', 'all')
        ->call('clearRead');

    expect(Notification::find($read->id))->toBeNull();
    expect(Notification::find($unread->id))->not->toBeNull();
});
