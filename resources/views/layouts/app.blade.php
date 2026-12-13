<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('images/LOGO.ico') }}">

    <!-- Set theme before first paint to avoid a flash of the wrong theme -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom"></script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
    @livewireStyles

    <style>
        [x-cloak] {
            display: none !important;
        }

        html,
        body {
            height: 100%;
        }

        .main-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex-grow: 1;
        }

        .footer {
            flex-shrink: 0;
        }

        /* Consistent, visible keyboard focus everywhere, in both themes */
        a:focus-visible,
        button:focus-visible {
            outline: 2px solid #10b981;
            outline-offset: 2px;
            border-radius: 0.375rem;
        }
    </style>
</head>

<body
    class="font-sans antialiased text-slate-700 bg-slate-50 dark:text-slate-200 dark:bg-slate-950 transition-colors duration-300">

    <x-loader />

    <!-- Skip link: first focusable element, only visible on keyboard focus -->
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-emerald-600 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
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
        class="h-screen bg-slate-50 dark:bg-slate-950 flex overflow-hidden font-sans text-slate-700 dark:text-slate-200 transition-colors duration-200">

        @auth
            <!-- Desktop Sidebar (Full Height, Collapsible) -->
            <aside :class="sidebarCollapsed ? 'w-20' : 'w-64'"
                class="hidden md:flex flex-col bg-white dark:bg-slate-900 border-r border-slate-200/80 dark:border-slate-800 transition-all duration-200 z-40 flex-shrink-0">
                <!-- Sidebar Header (Logo + Collapse Toggle) -->
                <div class="h-16 flex items-center justify-between px-4 border-b border-slate-200/80 dark:border-slate-800 flex-shrink-0 gap-2">
                    <a href="{{ route('dashboard') }}" class="block overflow-hidden transition-all" :class="sidebarCollapsed ? 'w-9' : 'flex-1'">
                        <x-logo />
                    </a>
                    <button type="button" @click="toggleCollapse()" :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'" aria-label="Toggle sidebar width"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors flex-shrink-0">
                        <i class="fas text-xs" :class="sidebarCollapsed ? 'fa-angles-right' : 'fa-angles-left'" aria-hidden="true"></i>
                    </button>
                </div>
                <!-- Navigation -->
                <nav aria-label="Primary" class="flex-1 overflow-y-auto px-2.5 py-4 custom-scrollbar" :class="sidebarCollapsed ? 'npss-sidebar-collapsed' : ''">
                    @include('layouts.app.navigation')
                </nav>
            </aside>

            <!-- Mobile Sidebar Backdrop & Drawer -->
            <div x-show="sidebarOpen" x-cloak class="md:hidden">
                <!-- Backdrop -->
                <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
                    class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-40"></div>

                <!-- Drawer -->
                <aside x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-300 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                    class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-900 shadow-2xl flex flex-col h-full">

                    <div
                        class="h-16 flex items-center justify-between px-6 border-b border-slate-200 dark:border-slate-800 flex-shrink-0">
                        <a href="{{ route('dashboard') }}" class="block">
                            <x-logo />

                        </a>
                        <button @click="sidebarOpen = false" aria-label="Close menu"
                            class="text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-400 p-2 -mr-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            <i class="fas fa-times text-xl" aria-hidden="true"></i>
                        </button>
                    </div>

                    <nav aria-label="Primary" class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                        @include('layouts.app.navigation')
                    </nav>
                </aside>
            </div>
        @endauth

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            @auth
                <!-- Top Navbar (Right Side Only) -->
                <header
                    class="sticky top-0 z-30 flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.03)] transition-colors duration-300 flex-shrink-0">
                    <!-- Left side: Mobile Toggle, Mobile Logo & Desktop Page Context -->
                    <div class="flex items-center gap-3 min-w-0">
                        <button @click="sidebarOpen = !sidebarOpen" aria-label="Open menu" :aria-expanded="sidebarOpen"
                            class="md:hidden text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 p-2 -ml-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                        </button>
                        <!-- Mobile Logo in Header when Drawer is closed -->
                        <a href="{{ route('dashboard') }}" class="md:hidden block w-36">
                            <x-logo />
                        </a>
                        <!-- Desktop Current Page Indicator -->
                        <div class="hidden md:flex items-center gap-2.5 min-w-0">
                            <span class="h-2 w-2 rounded-full bg-primary flex-shrink-0"></span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">
                                @hasSection('title')
                                    @yield('title')
                                @else
                                    National Pest Surveillance System
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Right side: Controls & Profile -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        <!-- Theme Toggle -->
                        <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                            class="text-slate-500 dark:text-slate-400
           hover:bg-slate-100 dark:hover:bg-slate-800
           hover:text-emerald-600 dark:hover:text-emerald-400
           rounded-lg text-sm p-2 transition-colors">

                            <i id="theme-toggle-icon" class="fas text-lg" aria-hidden="true"></i>
                        </button>

                        <script>
                            (function() {

                                const toggleBtn = document.getElementById('theme-toggle');
                                const toggleIcon = document.getElementById('theme-toggle-icon');
                                const root = document.documentElement;

                                function syncThemeIcon() {

                                    const isDark = root.classList.contains('dark');

                                    // Remove both icons
                                    toggleIcon.classList.remove('fa-sun', 'fa-moon');

                                    // Add icon according to current mode
                                    if (isDark) {
                                        toggleIcon.classList.add('fa-moon');
                                    } else {
                                        toggleIcon.classList.add('fa-sun');
                                    }

                                    toggleBtn.setAttribute(
                                        'aria-label',
                                        isDark ? 'Switch to light mode' : 'Switch to dark mode'
                                    );

                                    toggleBtn.setAttribute(
                                        'aria-pressed',
                                        String(isDark)
                                    );
                                }

                                toggleBtn.addEventListener('click', function() {

                                    const goingDark = !root.classList.contains('dark');

                                    root.classList.toggle('dark', goingDark);

                                    // Save theme
                                    localStorage.setItem(
                                        'color-theme',
                                        goingDark ? 'dark' : 'light'
                                    );

                                    // Change icon immediately
                                    syncThemeIcon();
                                });

                                // Set correct icon when page loads
                                syncThemeIcon();

                            })
                            ();
                        </script>


                        <livewire:admin.notifications-menu />
                        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-1 sm:mx-2 hidden sm:block"></div>
                        <livewire:admin.users.user-menu />
                    </div>
                </header>
            @endauth

            <!-- Scrollable Main Content -->
            <main id="main-content" tabindex="-1"
                class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-950 transition-colors duration-300 custom-scrollbar flex flex-col focus:outline-none">
                <!-- Page Content -->
                <div class="flex-1 w-full max-w-[1600px] mx-auto p-4 sm:p-6 lg:p-8">
                    {{ $slot ?? '' }}
                </div>

                <!-- Footer -->
                <footer
                    class="w-full mt-auto py-6 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 transition-colors duration-300 flex-shrink-0">
                    <div
                        class="w-full max-w-[1800px] mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 flex flex-col sm:flex-row justify-between items-center text-sm text-slate-500 dark:text-slate-400 gap-4">
                        <div class="text-center sm:text-left leading-relaxed">
                            &copy; {{ date('Y') }}
                            <span class="font-semibold text-emerald-700 dark:text-emerald-400">National Pest
                                Surveillance System</span>. {{ __('All rights reserved.') }}<br>
                            <span class="text-xs">National Plant Protection Service, Sri Lanka</span>
                        </div>
                        <div class="flex gap-4">

                            <a href="{{ route('help') }}"
                                class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Help
                                Center</a>
                        </div>
                    </div>
                </footer>
            </main>
        </div>
    </div>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

    <!-- Toast Notification System -->
    <x-ui.toast />

    @livewireScripts
    @stack('scripts')
</body>

</html>
