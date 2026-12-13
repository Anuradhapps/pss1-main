<div x-data="{ isOpen: false }"
     @keydown.escape.window="isOpen = false"
     wire:poll.60s="loadNotifications"
     class="relative">

    <!-- Notification Bell Trigger -->
    <button type="button"
        @click="isOpen = !isOpen"
        aria-label="Open notifications"
        :aria-expanded="isOpen"
        class="relative inline-flex items-center justify-center w-9 h-9 text-ink-secondary hover:text-primary hover:bg-subtle rounded-ds-md transition-colors">
        <x-icon name="bell" size="md" />
        @if ($unseenCount > 0)
            <span
                class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-danger rounded-full flex items-center justify-center ring-2 ring-surface tabular-nums">
                {{ $unseenCount > 99 ? '99+' : $unseenCount }}
            </span>
        @endif
    </button>

    <!-- Full-Viewport Backdrop -->
    <div x-show="isOpen"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        @click="isOpen = false"
        class="fixed inset-0 z-50 bg-secondary/50"
        style="display: none;">
    </div>

    <!-- Full-Height Slide-Over Notification Drawer -->
    <div x-show="isOpen"
        x-transition:enter="transform transition ease-out duration-200"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-150"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        role="dialog" aria-label="Notifications" aria-modal="true"
        class="fixed top-0 right-0 bottom-0 z-[60] flex flex-col w-full max-w-md h-screen bg-surface shadow-ds-md border-l border-line"
        style="display: none;">

        <!-- Drawer Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-line bg-surface shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-ds-md bg-primary-light text-primary shrink-0">
                    <x-icon name="bell" size="sm" />
                </span>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-semibold text-ink truncate">Notifications</h2>
                        @if ($unseenCount > 0)
                            <x-ui.badge variant="critical">{{ $unseenCount }} new</x-ui.badge>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                @if ($unseenCount > 0)
                    <button type="button" wire:click="markAsRead"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-primary hover:bg-primary-light rounded-ds-sm transition-colors">
                        <x-icon name="check" size="xs" />
                        <span>Mark all read</span>
                    </button>
                @endif
                <button type="button" @click="isOpen = false" aria-label="Close notifications"
                    class="p-1.5 text-ink-muted hover:text-ink rounded-ds-md hover:bg-subtle transition-colors">
                    <x-icon name="x" size="md" />
                </button>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex items-center justify-between px-5 py-2.5 border-b border-line bg-subtle shrink-0">
            <div class="inline-flex rounded-ds-md bg-surface border border-line p-0.5">
                <button type="button" wire:click="setFilter('all')"
                    class="px-3 py-1 text-xs font-medium rounded-ds-sm transition-colors {{ $filter === 'all' ? 'bg-primary text-ink-inverse' : 'text-ink-secondary hover:text-ink' }}">
                    All
                </button>
                <button type="button" wire:click="setFilter('unread')"
                    class="px-3 py-1 text-xs font-medium rounded-ds-sm transition-colors {{ $filter === 'unread' ? 'bg-primary text-ink-inverse' : 'text-ink-secondary hover:text-ink' }}">
                    Unread @if($unseenCount > 0)({{ $unseenCount }})@endif
                </button>
            </div>

            <button type="button" wire:click="loadNotifications" title="Refresh notifications" aria-label="Refresh notifications"
                class="p-1.5 text-ink-muted hover:text-primary rounded-ds-sm hover:bg-surface transition-colors">
                <x-icon name="refresh-cw" size="xs" wire:loading.class="animate-spin" wire:target="loadNotifications" />
            </button>
        </div>

        <!-- Notification Items -->
        <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-line">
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

                <div wire:key="notif-drawer-{{ $notification->id }}"
                    class="px-5 py-4 transition-colors duration-150 hover:bg-canvas {{ $isUnread ? 'bg-primary-light/30 border-l-2 border-l-primary' : 'bg-surface' }}">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-ds-md {{ $iconBox }} flex items-center justify-center shrink-0 mt-0.5">
                            <x-icon :name="$iconName" size="sm" />
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                @if ($severity === 'critical')
                                    <x-ui.badge variant="critical" dot>Critical</x-ui.badge>
                                @elseif ($severity === 'warning')
                                    <x-ui.badge variant="warning" dot>High Risk</x-ui.badge>
                                @else
                                    <x-ui.badge variant="info">Update</x-ui.badge>
                                @endif
                                <span class="text-[11px] text-ink-muted">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </span>
                            </div>

                            @if (!empty($notification->link))
                                <a href="{{ $notification->link }}"
                                    wire:click="markOneAsRead('{{ $notification->id }}')"
                                    class="block text-sm leading-snug {{ $isUnread ? 'font-semibold text-ink' : 'font-normal text-ink-secondary' }} hover:text-primary transition-colors">
                                    {{ $notification->title }}
                                </a>
                            @else
                                <p class="text-sm leading-snug {{ $isUnread ? 'font-semibold text-ink' : 'font-normal text-ink-secondary' }}">
                                    {{ $notification->title }}
                                </p>
                            @endif

                            <div class="mt-2 flex items-center gap-3">
                                @if ($isUnread)
                                    <button type="button" wire:click="markOneAsRead('{{ $notification->id }}')"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:text-primary-hover transition-colors">
                                        <x-icon name="check" size="xs" /> Mark read
                                    </button>
                                @endif
                                <button type="button" wire:click="deleteNotification('{{ $notification->id }}')"
                                    class="inline-flex items-center gap-1 text-xs font-medium text-ink-muted hover:text-danger transition-colors">
                                    <x-icon name="trash-2" size="xs" /> Dismiss
                                </button>
                            </div>
                        </div>

                        @if ($isUnread)
                            <span class="w-2 h-2 mt-2 bg-primary rounded-full shrink-0" title="Unread"></span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center h-64 text-center px-6">
                    <div class="w-12 h-12 mb-3 rounded-ds-lg bg-subtle flex items-center justify-center text-ink-muted">
                        <x-icon name="bell-off" size="lg" />
                    </div>
                    <p class="text-sm font-semibold text-ink">
                        {{ $filter === 'unread' ? 'No unread notifications' : "You're all caught up" }}
                    </p>
                    <p class="text-xs text-ink-secondary mt-1 max-w-xs">
                        {{ $filter === 'unread' ? 'Every alert in your inbox has been reviewed.' : 'High-risk pest outbreak alerts and system updates will appear here.' }}
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Drawer Footer -->
        <div class="px-5 py-3.5 border-t border-line bg-subtle shrink-0">
            <a href="{{ route('notifications.index') }}" @click="isOpen = false"
                class="flex items-center justify-center gap-2 w-full h-9 text-xs font-semibold text-primary bg-surface border border-line-strong hover:bg-primary-light hover:border-primary/30 rounded-ds-md transition-colors">
                <span>View All Notifications</span>
                <x-icon name="arrow-right" size="xs" />
            </a>
        </div>
    </div>
</div>
