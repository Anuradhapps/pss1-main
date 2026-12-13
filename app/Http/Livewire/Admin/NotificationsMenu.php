<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin;

use App\Models\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationsMenu extends Component
{
    public $notifications;
    public int $unseenCount = 0;
    public string $filter = 'all'; // 'all' | 'unread'

    protected $listeners = ['refreshNotifications' => 'loadNotifications'];

    public function mount(): void
    {
        $this->loadNotifications();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['all', 'unread'], true) ? $filter : 'all';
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

        $this->unseenCount = Notification::forUser((string) $userId)
            ->unread()
            ->count();

        $query = Notification::select(['id', 'title', 'link', 'viewed', 'viewed_at', 'created_at'])
            ->forUser((string) $userId)
            ->latest();

        if ($this->filter === 'unread') {
            $query->unread();
        }

        $this->notifications = $query->take(20)->get();
    }

    public function markOneAsRead(string $notificationId): void
    {
        $userId = Auth::id();
        if (! $userId) {
            return;
        }

        Notification::forUser((string) $userId)
            ->where('id', $notificationId)
            ->update([
                'viewed' => true,
                'viewed_at' => now(),
            ]);

        $this->loadNotifications();
    }

    public function markAsRead(): void
    {
        $userId = Auth::id();
        if (! $userId) {
            return;
        }

        Notification::forUser((string) $userId)
            ->unread()
            ->update([
                'viewed' => true,
                'viewed_at' => now(),
            ]);

        $this->loadNotifications();
        $this->dispatchBrowserEvent('notify', [
            'message' => 'All notifications marked as read.',
            'type' => 'success',
        ]);
    }

    public function deleteNotification(string $notificationId): void
    {
        $userId = Auth::id();
        if (! $userId) {
            return;
        }

        Notification::forUser((string) $userId)
            ->where('id', $notificationId)
            ->delete();

        $this->loadNotifications();
    }

    public function render(): View
    {
        return view('livewire.admin.notifications-menu');
    }
}
