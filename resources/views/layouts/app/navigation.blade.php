<div class="w-full text-sidebar-text flex flex-col gap-5 select-none">

    <!-- Section: Overview -->
    <div>
        <div class="sidebar-section-title text-[11px] font-semibold text-sidebar-muted uppercase tracking-wider px-3 mb-2">
            Overview
        </div>

        <div class="space-y-1">
            <x-nav.link route="dashboard" icon="layout-dashboard">
                Dashboard
            </x-nav.link>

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
        <div class="border-t border-sidebar-border pt-4">
            <div class="sidebar-section-title text-[11px] font-semibold text-sidebar-muted uppercase tracking-wider px-3 mb-2">
                Management
            </div>

            <div class="space-y-1">
                <x-nav.link route="admin.users.index" icon="users">
                    Users
                </x-nav.link>

                <x-nav.link route="admin.collector.records" icon="clipboard-list">
                    Collectors
                </x-nav.link>

                <x-nav.link route="report.index" icon="file-text">
                    Reports
                </x-nav.link>

                <x-nav.link route="chart.index" icon="bar-chart-3">
                    Analytics
                </x-nav.link>

                <x-nav.link route="all-details" icon="network">
                    Data Hierarchy
                </x-nav.link>

                <x-nav.link route="admin.conducted-programs" icon="calendar-check">
                    Programs
                </x-nav.link>

                <x-nav.group label="System Settings" route="admin.settings" icon="settings"
                    activeRoutes="admin.settings.*|location.settings">

                    <x-nav.group-item route="admin.settings.audit-trails.index" icon="history">
                        Audit Trails
                    </x-nav.group-item>

                    <x-nav.group-item route="admin.settings.roles.index" icon="shield-check">
                        Roles
                    </x-nav.group-item>

                    <x-nav.group-item route="admin.settings.permissions.index" icon="lock">
                        Permissions
                    </x-nav.group-item>

                    <x-nav.group-item route="location.settings" icon="map-pin">
                        Locations
                    </x-nav.group-item>
                </x-nav.group>
            </div>
        </div>
    @endif

</div>
