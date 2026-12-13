@section('title', 'Notifications')

<div class="space-y-6">
    <x-headings.basic_heading
        title="Notification Center"
        description="Monitor high-risk pest outbreak alerts and system notifications"
        icon="bell">
        <x-slot name="actions">
            @if ($unreadCount > 0)
                <x-ui.button variant="primary" size="sm" wire:click="markAllAsRead">
                    <x-icon name="check-circle-2" size="sm" />
                    <span>Mark All Read</span>
                </x-ui.button>
            @endif
            @if ($totalCount > $unreadCount)
                <x-ui.button variant="outline" size="sm" wire:click="clearRead">
                    <x-icon name="trash-2" size="sm" />
                    <span>Clear Read</span>
                </x-ui.button>
            @endif
        </x-slot>
    </x-headings.basic_heading>

    <!-- Filter & Search Bar -->
    <div class="bg-surface border border-line rounded-ds-lg p-4 shadow-ds-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        <div class="inline-flex flex-wrap items-center gap-1.5">
            <button type="button" wire:click="setFilter('all')"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 text-xs font-semibold rounded-ds-md transition-colors {{ $filter === 'all' ? 'bg-primary text-ink-inverse' : 'bg-subtle text-ink-secondary hover:text-ink' }}">
                <span>All</span>
                <span class="px-1.5 py-0.5 text-[11px] rounded-full {{ $filter === 'all' ? 'bg-white/20 text-white' : 'bg-surface text-ink-secondary' }}">
                    {{ $totalCount }}
                </span>
            </button>

            <button type="button" wire:click="setFilter('unread')"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 text-xs font-semibold rounded-ds-md transition-colors {{ $filter === 'unread' ? 'bg-primary text-ink-inverse' : 'bg-subtle text-ink-secondary hover:text-ink' }}">
                <span>Unread</span>
                <span class="px-1.5 py-0.5 text-[11px] rounded-full {{ $filter === 'unread' ? 'bg-white/20 text-white' : 'bg-danger-light text-danger' }}">
                    {{ $unreadCount }}
                </span>
            </button>

            <button type="button" wire:click="setFilter('alerts')"
                class="inline-flex items-center gap-1.5 h-9 px-3.5 text-xs font-semibold rounded-ds-md transition-colors {{ $filter === 'alerts' ? 'bg-primary text-ink-inverse' : 'bg-subtle text-ink-secondary hover:text-ink' }}">
                <x-icon name="alert-triangle" size="xs" />
                <span>Pest Alerts</span>
                <span class="px-1.5 py-0.5 text-[11px] rounded-full {{ $filter === 'alerts' ? 'bg-white/20 text-white' : 'bg-warning-light text-warning' }}">
                    {{ $alertsCount }}
                </span>
            </button>
        </div>

        <div class="relative w-full md:w-72">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted">
                <x-icon name="search" size="sm" />
            </span>
            <input type="search" wire:model.debounce.300ms="search"
                placeholder="Search alerts, districts, pests..."
                class="ds-input pl-9" />
        </div>
    </div>

    <!-- Notifications List -->
    <div class="bg-surface border border-line rounded-ds-lg shadow-ds-xs overflow-hidden divide-y divide-line">
        @forelse ($notifications as $notification)
            @php
                $isUnread = ! $notification->viewed;
                $severity = $notification->severity;
                $iconBox = match ($severity) {
                    'critical' => 'bg-danger-light text-danger',
                    'warning' => 'bg-warning-light text-warning',
                    default => 'bg-info-light text-info',
                };
                $iconName = match ($severity) {
                    'critical' => 'shield-alert',
                    'warning' => 'alert-triangle',
                    default => 'info',
                };
            @endphp

            <div wire:key="notif-page-{{ $notification->id }}"
                class="p-5 transition-colors hover:bg-canvas {{ $isUnread ? 'bg-primary-light/25 border-l-4 border-l-primary' : '' }}">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex items-start gap-4 min-w-0 flex-1">
                        <div class="w-10 h-10 rounded-ds-md {{ $iconBox }} flex items-center justify-center shrink-0">
                            <x-icon :name="$iconName" size="md" />
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                @if ($severity === 'critical')
                                    <x-ui.badge variant="critical" dot>Critical Risk</x-ui.badge>
                                @elseif ($severity === 'warning')
                                    <x-ui.badge variant="warning" dot>High Risk Alert</x-ui.badge>
                                @else
                                    <x-ui.badge variant="info">System Update</x-ui.badge>
                                @endif

                                @if ($isUnread)
                                    <x-ui.badge variant="primary">Unread</x-ui.badge>
                                @endif

                                <span class="text-xs text-ink-muted flex items-center gap-1">
                                    <x-icon name="clock" size="xs" />
                                    {{ $notification->created_at?->format('M d, Y · H:i') }}
                                    ({{ $notification->created_at?->diffForHumans() }})
                                </span>
                            </div>

                            @if (!empty($notification->link))
                                <a href="{{ $notification->link }}"
                                    wire:click="markOneAsRead('{{ $notification->id }}')"
                                    class="block text-sm leading-relaxed {{ $isUnread ? 'font-semibold text-ink' : 'text-ink-secondary' }} hover:text-primary transition-colors">
                                    {{ $notification->title }}
                                </a>
                            @else
                                <p class="text-sm leading-relaxed {{ $isUnread ? 'font-semibold text-ink' : 'text-ink-secondary' }}">
                                    {{ $notification->title }}
                                </p>
                            @endif

                            @if ($notification->assignedFrom)
                                <p class="mt-1.5 text-xs text-ink-muted">
                                    Triggered by <span class="font-medium text-ink-secondary">{{ $notification->assignedFrom->name }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-start">
                        @if ($isUnread)
                            <x-ui.button variant="outline" size="sm" wire:click="markOneAsRead('{{ $notification->id }}')">
                                <x-icon name="check" size="xs" />
                                <span>Mark Read</span>
                            </x-ui.button>
                        @endif
                        <x-ui.button variant="ghost" size="sm" wire:click="deleteNotification('{{ $notification->id }}')"
                            class="text-ink-muted hover:text-danger hover:bg-danger-light">
                            <x-icon name="trash-2" size="xs" />
                            <span>Dismiss</span>
                        </x-ui.button>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8">
                <x-data.empty-state
                    icon="bell-off"
                    title="No Notifications Found"
                    description="No surveillance alerts or system notifications match your current filter." />
            </div>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <div class="pt-2">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
