<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationsMenu extends Component
{
    public $notifications;
    public $unseenCount = 0;

    protected $listeners = ['refreshNotifications' => '$refresh'];

    public function mount(): void
    {
        $this->loadNotifications();
    }

    public function loadNotifications(): void
    {
        $userId = Auth::id();
        if (! $userId) {
            $this->notifications = collect();
            $this->unseenCount = 0;
            return;
        }

        $this->notifications = Notification::select(['id', 'title', 'link', 'viewed', 'created_at'])
            ->where('assigned_to_user_id', $userId)
            ->latest()
            ->take(20)
            ->get();

        $this->unseenCount = $this->notifications->isEmpty()
            ? 0
            : Notification::where('assigned_to_user_id', $userId)
                ->where('viewed', false)
                ->count();
    }

    public function markAsRead(): void
    {
        Notification::where('assigned_to_user_id', Auth::id())
            ->where('viewed', false)
            ->update([
                'viewed' => true,
                'viewed_at' => now(),
            ]);

        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.admin.notifications-menu');
    }
}
