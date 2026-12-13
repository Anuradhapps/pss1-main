<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin;

use App\Http\Livewire\Base;
use App\Models\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class NotificationsCenter extends Base
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $filter = 'all'; // 'all' | 'unread' | 'alerts'
    public string $search = '';

    protected $queryString = [
        'filter' => ['except' => 'all'],
        'search' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['all', 'unread', 'alerts'], true) ? $filter : 'all';
        $this->resetPage();
    }

    public function markOneAsRead(string $notificationId): void
    {
        Notification::forUser((string) Auth::id())
            ->where('id', $notificationId)
            ->update([
                'viewed' => true,
                'viewed_at' => now(),
            ]);

        $this->emit('refreshNotifications');
    }

    public function markAllAsRead(): void
    {
        Notification::forUser((string) Auth::id())
            ->unread()
            ->update([
                'viewed' => true,
                'viewed_at' => now(),
            ]);

        $this->emit('refreshNotifications');
        $this->dispatchBrowserEvent('notify', [
            'message' => 'All notifications marked as read.',
            'type' => 'success',
        ]);
    }

    public function deleteNotification(string $notificationId): void
    {
        Notification::forUser((string) Auth::id())
            ->where('id', $notificationId)
            ->delete();

        $this->emit('refreshNotifications');
        $this->dispatchBrowserEvent('notify', [
            'message' => 'Notification dismissed.',
            'type' => 'info',
        ]);
    }

    public function clearRead(): void
    {
        Notification::forUser((string) Auth::id())
            ->where('viewed', true)
            ->delete();

        $this->emit('refreshNotifications');
        $this->dispatchBrowserEvent('notify', [
            'message' => 'Cleared all read notifications.',
            'type' => 'info',
        ]);
    }

    public function render(): View
    {
        $userId = (string) Auth::id();

        $totalCount = Notification::forUser($userId)->count();
        $unreadCount = Notification::forUser($userId)->unread()->count();
        $alertsCount = Notification::forUser($userId)
            ->where(function ($q) {
                $q->where('title', 'like', '%Pest risk alert%')
                    ->orWhere('title', 'like', '%code 7%')
                    ->orWhere('title', 'like', '%code 9%');
            })
            ->count();

        $query = Notification::forUser($userId)
            ->with('assignedFrom:id,name')
            ->latest();

        if ($this->filter === 'unread') {
            $query->unread();
        } elseif ($this->filter === 'alerts') {
            $query->where(function ($q) {
                $q->where('title', 'like', '%Pest risk alert%')
                    ->orWhere('title', 'like', '%code 7%')
                    ->orWhere('title', 'like', '%code 9%');
            });
        }

        if (trim($this->search) !== '') {
            $query->where('title', 'like', '%' . trim($this->search) . '%');
        }

        return view('livewire.admin.notifications-center', [
            'notifications' => $query->paginate(15),
            'totalCount' => $totalCount,
            'unreadCount' => $unreadCount,
            'alertsCount' => $alertsCount,
        ]);
    }
}
