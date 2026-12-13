<div class="flex min-h-screen bg-canvas">

    <!-- Left Side: Deep Navy Brand Panel (Desktop) -->
    <div class="hidden lg:flex lg:w-1/2 relative items-center justify-center overflow-hidden bg-secondary">
        <div class="absolute inset-0 bg-gradient-to-br from-secondary via-secondary to-primary/40 opacity-95"></div>

        <div class="relative z-10 flex flex-col items-center justify-center text-center p-12 text-ink-inverse max-w-lg">
            <a href="/" class="flex flex-col items-center mb-8 group">
                <div class="bg-white/95 p-4 rounded-ds-lg border border-white/20 shadow-ds-md mb-6 transition-transform duration-200 group-hover:scale-[1.02]">
                    <img src="{{ asset('images/LOGO.webp') }}" alt="National Pest Surveillance System Logo"
                        class="h-24 w-24 object-contain" />
                </div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-sidebar-muted mb-2">
                    Department of Agriculture · Sri Lanka
                </span>
                <h1 class="text-3xl font-bold tracking-tight text-white leading-tight">
                    National Pest Surveillance System
                </h1>
            </a>

            <p class="text-sm text-sidebar-text leading-relaxed max-w-md">
                Empowering agricultural officers and public health analysts with standardized rice pest monitoring, outbreak risk alerting, and seasonal analytics nationwide.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/10 text-white border border-white/15">
                    <x-icon name="satellite" size="xs" class="text-emerald-300" /> Real-time Surveillance
                </span>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/10 text-white border border-white/15">
                    <x-icon name="bell" size="xs" class="text-emerald-300" /> Risk Alerts
                </span>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/10 text-white border border-white/15">
                    <x-icon name="trending-up" size="xs" class="text-emerald-300" /> Seasonal Analytics
                </span>
            </div>
        </div>
    </div>

    <!-- Right Side: Form Container -->
    <div class="flex-1 flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 py-12 bg-canvas relative">
        <div {{ $attributes->merge(['class' => 'w-full max-w-md p-8 sm:p-10 bg-surface border border-line rounded-ds-lg shadow-ds-md relative overflow-hidden']) }}>
            <div class="absolute top-0 left-0 w-full h-1 bg-primary"></div>

            <!-- Mobile Brand Header -->
            <div class="w-full mb-6 lg:hidden">
                <a href="/" class="flex items-center gap-4">
                    <div class="shrink-0 flex items-center justify-center h-14 w-14 rounded-ds-md bg-subtle border border-line">
                        <img src="{{ asset('images/LOGO.webp') }}" alt="NPSS Logo"
                            class="h-11 w-11 object-contain" />
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-lg font-bold tracking-tight leading-tight text-ink">
                            National Pest <span class="text-primary">Surveillance System</span>
                        </h1>
                        <p class="text-xs text-ink-secondary mt-0.5">National Plant Protection Service</p>
                    </div>
                </a>
            </div>

            {{ $slot }}
        </div>

        <div class="mt-8 text-center text-xs font-medium text-ink-secondary flex flex-col items-center gap-1">
            <span>&copy; {{ date('Y') }} National Plant Protection Service</span>
            <span class="text-ink-muted">Department of Agriculture, Sri Lanka</span>
        </div>
    </div>

</div>
