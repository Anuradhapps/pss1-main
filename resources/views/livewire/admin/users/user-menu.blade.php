@auth
    <div x-data="{ isOpen: false }" class="relative">
        <button type="button" @click="isOpen = !isOpen" :aria-expanded="isOpen"
            class="flex items-center gap-2.5 px-2.5 py-1.5 transition-colors duration-150 bg-subtle border border-line rounded-ds-md hover:border-line-strong">
            <div class="flex items-center justify-center w-7 h-7 rounded-ds-sm bg-primary text-ink-inverse font-semibold text-xs">
                {{ strtoupper(substr(user()->name, 0, 1)) }}
            </div>
            <span class="text-sm font-medium text-ink hidden md:block max-w-[140px] truncate">
                {{ user()->name }}
            </span>
            <x-icon name="chevron-down" size="xs" class="text-ink-muted transition-transform duration-150"
                x-bind:class="isOpen ? 'rotate-180' : ''" />
        </button>

        <div x-show="isOpen" @click.away="isOpen = false"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
            class="absolute right-0 z-50 w-56 mt-2 origin-top-right bg-surface border border-line rounded-ds-lg shadow-ds-md overflow-hidden"
            style="display: none;">

            <div class="p-1.5 space-y-0.5">
                <div class="px-3 py-2.5 mb-1 border-b border-line">
                    <p class="text-[11px] font-semibold text-ink-muted uppercase tracking-wider">Signed in as</p>
                    <p class="text-sm font-semibold text-ink truncate mt-0.5">{{ user()->email }}</p>
                </div>

                @if (can('view_users_profiles'))
                    <x-dropdown-link :href="route('admin.users.show', ['user' => user()->id])">
                        <x-icon name="user-circle" size="sm" class="text-ink-muted mr-2.5" />
                        <span>View Profile</span>
                    </x-dropdown-link>
                @endif

                @if (can('edit_own_account'))
                    <x-dropdown-link :href="route('admin.users.edit', ['user' => user()->id])">
                        <x-icon name="user-cog" size="sm" class="text-ink-muted mr-2.5" />
                        <span>Edit Account</span>
                    </x-dropdown-link>
                @endif

                <div class="pt-1 mt-1 border-t border-line">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="flex items-center w-full px-3 py-2 text-sm font-medium text-danger transition-colors duration-150 rounded-ds-md hover:bg-danger-light">
                        <x-icon name="log-out" size="sm" class="mr-2.5" />
                        <span>Log out</span>
                    </a>
                </div>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </div>
@endauth
