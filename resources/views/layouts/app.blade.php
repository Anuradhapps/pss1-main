<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'NPSS') }}</title>
    <link rel="icon" href="{{ asset('images/LOGO.ico') }}">

    <!-- Apply saved theme before first paint -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom" defer></script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles
</head>

<body class="font-sans antialiased text-ink bg-canvas transition-colors duration-200">

    <x-loader />

    <!-- Skip link for keyboard navigation -->
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-ds-md focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-ink-inverse shadow-ds-md">
        Skip to main content
    </a>

    <div x-data="{
            sidebarOpen: false,
            sidebarCollapsed: localStorage.getItem('npss-sidebar-collapsed') === 'true',
            toggleCollapse() {
                this.sidebarCollapsed = !this.sidebarCollapsed;
                localStorage.setItem('npss-sidebar-collapsed', String(this.sidebarCollapsed));
            }
        }" x-cloak
        class="h-screen bg-canvas flex overflow-hidden font-sans text-ink">

        @auth
            <!-- Desktop Sidebar (Deep Navy #172B3A, Full Height, Collapsible) -->
            <aside :class="sidebarCollapsed ? 'w-[72px]' : 'w-64'"
                class="hidden md:flex flex-col bg-sidebar text-sidebar-text border-r border-sidebar-border transition-all duration-200 z-40 flex-shrink-0">
                <!-- Sidebar Header -->
                <div class="h-16 flex items-center justify-between px-4 border-b border-sidebar-border flex-shrink-0 gap-2">
                    <a href="{{ is_admin() ? route('admin.dashboard') : route('dashboard') }}" class="block overflow-hidden transition-all" :class="sidebarCollapsed ? 'w-9' : 'flex-1'">
                        <x-logo variant="dark" />
                    </a>
                    <button type="button" @click="toggleCollapse()"
                        :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                        aria-label="Toggle sidebar width"
                        class="p-1.5 rounded-ds-md text-sidebar-muted hover:text-white hover:bg-sidebar-hover transition-colors flex-shrink-0">
                        <span x-show="!sidebarCollapsed"><x-icon name="chevrons-left" size="sm" /></span>
                        <span x-show="sidebarCollapsed" style="display: none;"><x-icon name="chevrons-right" size="sm" /></span>
                    </button>
                </div>

                <!-- Primary Navigation -->
                <nav aria-label="Primary" class="flex-1 overflow-y-auto px-3 py-4 sidebar-scrollbar"
                    :class="sidebarCollapsed ? 'npss-sidebar-collapsed' : ''">
                    @include('layouts.app.navigation')
                </nav>

                <!-- Sidebar Footer Meta -->
                <div class="px-4 py-3 border-t border-sidebar-border text-[11px] text-sidebar-muted flex items-center justify-between"
                    x-show="!sidebarCollapsed">
                    <span class="truncate">DOA · NPPS Sri Lanka</span>
                    <span class="inline-flex items-center gap-1.5 text-emerald-300 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Live
                    </span>
                </div>
            </aside>

            <!-- Mobile Sidebar Backdrop & Deep Navy Drawer -->
            <div x-show="sidebarOpen" x-cloak class="md:hidden">
                <div x-show="sidebarOpen"
                    x-transition:enter="transition-opacity ease-linear duration-200"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-150"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    @click="sidebarOpen = false"
                    class="fixed inset-0 bg-secondary/70 backdrop-blur-xs z-40"></div>

                <aside x-show="sidebarOpen"
                    x-transition:enter="transition ease-out duration-200 transform"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-150 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                    class="fixed inset-y-0 left-0 z-50 w-72 bg-sidebar text-sidebar-text shadow-ds-md flex flex-col h-full">

                    <div class="h-16 flex items-center justify-between px-5 border-b border-sidebar-border flex-shrink-0">
                        <a href="{{ is_admin() ? route('admin.dashboard') : route('dashboard') }}" class="block flex-1 min-w-0">
                            <x-logo variant="dark" />
                        </a>
                        <button type="button" @click="sidebarOpen = false" aria-label="Close navigation menu"
                            class="text-sidebar-muted hover:text-white p-2 -mr-2 rounded-ds-md hover:bg-sidebar-hover transition-colors">
                            <x-icon name="x" size="lg" />
                        </button>
                    </div>

                    <nav aria-label="Primary" class="flex-1 overflow-y-auto px-3 py-4 sidebar-scrollbar">
                        @include('layouts.app.navigation')
                    </nav>
                </aside>
            </div>
        @endauth

        <!-- Main Content Column -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            @auth
                <!-- Sticky Top Navigation Bar (64px height, Pure White surface) -->
                <header
                    class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8 bg-surface border-b border-line shadow-ds-xs flex-shrink-0">
                    <!-- Left: Mobile Trigger, Mobile Logo & Desktop Page Context -->
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="sidebarOpen = !sidebarOpen" aria-label="Open menu"
                            :aria-expanded="sidebarOpen"
                            class="md:hidden text-ink-secondary hover:text-primary p-2 -ml-2 rounded-ds-md hover:bg-subtle transition-colors">
                            <x-icon name="menu" size="lg" />
                        </button>

                        <a href="{{ is_admin() ? route('admin.dashboard') : route('dashboard') }}" class="md:hidden block max-w-[160px]">
                            <x-logo variant="light" />
                        </a>

                        <div class="hidden md:flex items-center gap-2 text-sm min-w-0">
                            <a href="{{ route('dashboard') }}" class="text-ink-muted hover:text-primary transition-colors">
                                NPSS
                            </a>
                            <x-icon name="chevron-right" size="xs" class="text-ink-muted" />
                            <span class="font-semibold text-ink truncate">
                                @hasSection('title')
                                    @yield('title')
                                @else
                                    Dashboard
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Right: Theme Toggle, Notifications & User Menu -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                            class="inline-flex items-center justify-center w-9 h-9 text-ink-secondary hover:bg-subtle hover:text-primary rounded-ds-md transition-colors">
                            <span id="theme-icon-sun" class="hidden"><x-icon name="sun" size="md" /></span>
                            <span id="theme-icon-moon" class="hidden"><x-icon name="moon" size="md" /></span>
                        </button>

                        <script>
                            (function() {
                                const toggleBtn = document.getElementById('theme-toggle');
                                const sunIcon = document.getElementById('theme-icon-sun');
                                const moonIcon = document.getElementById('theme-icon-moon');
                                const root = document.documentElement;

                                function syncThemeIcon() {
                                    const isDark = root.classList.contains('dark');
                                    sunIcon.classList.toggle('hidden', isDark);
                                    moonIcon.classList.toggle('hidden', !isDark);
                                    toggleBtn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                                    toggleBtn.setAttribute('aria-pressed', String(isDark));
                                }

                                toggleBtn.addEventListener('click', function() {
                                    const goingDark = !root.classList.contains('dark');
                                    root.classList.toggle('dark', goingDark);
                                    localStorage.setItem('color-theme', goingDark ? 'dark' : 'light');
                                    syncThemeIcon();
                                });

                                syncThemeIcon();
                            })();
                        </script>

                        <livewire:admin.notifications-menu />
                        <div class="h-6 w-px bg-line hidden sm:block"></div>
                        <livewire:admin.users.user-menu />
                    </div>
                </header>
            @endauth

            <!-- Scrollable Warm-Neutral Main Canvas -->
            <main id="main-content" tabindex="-1"
                class="flex-1 overflow-y-auto overflow-x-hidden bg-canvas custom-scrollbar flex flex-col focus:outline-none">
                <div class="flex-1 w-full max-w-[1440px] mx-auto px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    {{ $slot ?? '' }}
                </div>

                <!-- Footer -->
                <footer class="w-full mt-auto py-5 border-t border-line bg-surface flex-shrink-0">
                    <div
                        class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-[13px] text-ink-secondary gap-3">
                        <div class="text-center sm:text-left">
                            &copy; {{ date('Y') }}
                            <span class="font-semibold text-primary">National Pest Surveillance System</span>
                            <span class="hidden sm:inline text-ink-muted mx-1.5">&middot;</span>
                            <span class="block sm:inline text-xs text-ink-muted">National Plant Protection Service, Sri Lanka</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-medium">
                            <a href="{{ route('help') }}" class="text-ink-secondary hover:text-primary transition-colors">
                                Help Center
                            </a>
                        </div>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js" defer></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" defer></script>

    <!-- Toast Notification System -->
    <x-ui.toast />

    @livewireScripts
    @stack('scripts')
</body>

</html>
