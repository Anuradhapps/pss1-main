<div class="w-full text-sidebar-text flex flex-col gap-5 select-none">

    <!-- Section: Overview -->
    <div>
        <div class="sidebar-section-title text-[11px] font-semibold text-sidebar-muted uppercase tracking-wider px-3 mb-2">
            Overview
        </div>

        <div class="space-y-1">
            @if (is_admin())
                <x-nav.link :href="route('admin.dashboard')"
                    :active="Route::is('admin.dashboard') && request()->query('tab', 'overview') === 'overview'"
                    icon="shield-check">
                    Admin Dashboard
                </x-nav.link>

                <x-nav.link route="dashboard" icon="layout-dashboard">
                    Surveillance Overview
                </x-nav.link>
            @else
                <x-nav.link route="dashboard" icon="layout-dashboard">
                    Dashboard
                </x-nav.link>
            @endif

            @if (has_role('deputyDirector'))
                <x-nav.link route="deputy.dashboard" icon="pie-chart">
                    Deputy Overview
                </x-nav.link>
            @endif

            @if (has_role('pda'))
                <x-nav.link route="pda.dashboard" icon="clipboard-check">
                    PDA Dashboard
                </x-nav.link>
            @endif

            @if (has_role('extensionAndTrainingDirector'))
                <x-nav.link route="extensionAndTrainingDirector.dashboard" icon="graduation-cap">
                    Extension &amp; Training
                </x-nav.link>
            @endif

            <x-nav.link route="notifications.index" icon="bell" :badge="$unreadNotificationsCount ?? 0">
                Notifications
            </x-nav.link>
        </div>
    </div>

    <!-- Section: Field Collection -->
    @if (has_role('collector'))
        <div class="border-t border-sidebar-border pt-4">
            <div class="sidebar-section-title text-[11px] font-semibold text-sidebar-muted uppercase tracking-wider px-3 mb-2">
                Field Operations
            </div>

            <div class="space-y-1">
                <x-nav.link route="collector.index" icon="bug">
                    Rice Pest Data
                </x-nav.link>

                <x-nav.link route="help" icon="help-circle">
                    Help &amp; Support
                </x-nav.link>
            </div>
        </div>
    @endif

    <!-- Section: Administration -->
    @if (is_admin())
        @php
            $currentAdminTab = Route::is('admin.dashboard') ? request()->query('tab', 'overview') : '';
        @endphp
        <div class="border-t border-sidebar-border pt-4">
            <div class="sidebar-section-title text-[11px] font-semibold text-sidebar-muted uppercase tracking-wider px-3 mb-2">
                Admin Workspaces
            </div>

            <div class="space-y-1">
                <x-nav.link :href="route('admin.dashboard', ['tab' => 'users'])"
                    :active="$currentAdminTab === 'users'"
                    icon="users">
                    Users &amp; Access
                </x-nav.link>

                <x-nav.link :href="route('admin.dashboard', ['tab' => 'collectors'])"
                    :active="$currentAdminTab === 'collectors'"
                    icon="network">
                    Collectors &amp; Hierarchy
                </x-nav.link>

                <x-nav.link :href="route('admin.dashboard', ['tab' => 'seasons'])"
                    :active="$currentAdminTab === 'seasons'"
                    icon="bar-chart-3">
                    Yala &amp; Maha Analytics
                </x-nav.link>

                <x-nav.link :href="route('admin.dashboard', ['tab' => 'reports'])"
                    :active="$currentAdminTab === 'reports'"
                    icon="file-text">
                    Reports &amp; Other Info
                </x-nav.link>

                <x-nav.link :href="route('admin.dashboard', ['tab' => 'programs'])"
                    :active="$currentAdminTab === 'programs'"
                    icon="calendar-check">
                    Training Programs
                </x-nav.link>

                <x-nav.link :href="route('admin.dashboard', ['tab' => 'system'])"
                    :active="$currentAdminTab === 'system'"
                    icon="settings">
                    Locations &amp; System
                </x-nav.link>
            </div>
        </div>
    @endif

</div>
