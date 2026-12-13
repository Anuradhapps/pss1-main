<div x-data="{ isOpen: false }" class="relative">
    <!-- Notification Trigger -->
    <button type="button" @click="isOpen = !isOpen" wire:click="markAsRead" aria-label="Notifications"
        class="relative inline-flex items-center justify-center w-9 h-9 text-ink-secondary hover:text-primary hover:bg-subtle rounded-ds-md transition-colors">
        <x-icon name="bell" size="md" />
        @if ($unseenCount > 0)
            <span
                class="absolute top-1 right-1 min-w-[16px] h-4 px-1 text-[10px] font-bold text-white bg-danger rounded-full flex items-center justify-center ring-2 ring-surface">
                {{ $unseenCount }}
            </span>
        @endif
    </button>

    <!-- Backdrop -->
    <div x-show="isOpen"
        x-transition:enter="transition-opacity ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        @click="isOpen = false"
        class="fixed inset-0 z-40 bg-secondary/50 backdrop-blur-xs" style="display: none;">
    </div>

    <!-- Slide-Over Panel -->
    <div x-show="isOpen"
        x-transition:enter="transform transition ease-out duration-200"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in duration-150"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 flex flex-col w-full max-w-sm h-full bg-surface shadow-ds-md border-l border-line"
        style="display: none;">

        <div class="flex items-center justify-between px-6 py-4 border-b border-line bg-subtle">
            <h2 class="flex items-center gap-2 text-base font-semibold text-ink">
                <x-icon name="bell" size="md" class="text-primary" />
                <span>Notifications</span>
            </h2>
            <button type="button" @click="isOpen = false" aria-label="Close notifications"
                class="p-1.5 text-ink-secondary hover:text-ink rounded-ds-md hover:bg-surface transition-colors">
                <x-icon name="x" size="md" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-line">
            @forelse ($notifications as $notification)
                <div class="relative px-5 py-4 transition-colors duration-150 hover:bg-canvas group">
                    @if (!empty($notification->link))
                        <a href="{{ $notification->link }}" class="absolute inset-0 z-20"></a>
                    @endif

                    <div class="relative z-10 flex items-start gap-3">
                        <div class="w-9 h-9 rounded-ds-md bg-primary-light text-primary flex items-center justify-center flex-shrink-0">
                            <x-icon name="alert-triangle" size="sm" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-ink group-hover:text-primary transition-colors">
                                {{ $notification->title }}
                            </p>
                            <p class="text-xs text-ink-muted flex items-center gap-1 mt-1">
                                <x-icon name="clock" size="xs" />
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @if (!$notification->viewed)
                            <span class="flex-shrink-0 w-2 h-2 mt-2 bg-danger rounded-full"></span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center h-56 text-center p-6">
                    <div class="w-12 h-12 mb-3 rounded-ds-lg bg-subtle flex items-center justify-center text-ink-muted">
                        <x-icon name="bell-off" size="lg" />
                    </div>
                    <p class="text-sm font-medium text-ink">You're all caught up</p>
                    <p class="text-xs text-ink-muted mt-1">No new surveillance alerts right now.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
