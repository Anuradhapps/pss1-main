<x-app-layout>
    @section('title', 'Page Not Found (404)')

    <div class="flex flex-col items-center justify-center min-h-[60vh] px-4 text-center">
        <div class="w-16 h-16 rounded-ds-lg bg-warning-light border border-warning/25 flex items-center justify-center text-warning mb-5">
            <x-icon name="compass" size="xl" />
        </div>
        <p class="text-xs font-semibold uppercase tracking-widest text-warning mb-2">Error 404</p>
        <h1 class="ds-page-title mb-2">Page Not Found</h1>
        <p class="text-sm text-ink-secondary max-w-md mb-6">
            The requested surveillance resource or page could not be found. It may have been moved or removed.
        </p>

        @include('errors.messages')

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 h-10 px-5 text-sm font-medium text-ink-inverse bg-primary hover:bg-primary-hover rounded-ds-md shadow-ds-xs transition-colors">
            <x-icon name="arrow-left" size="sm" />
            <span>Return to Dashboard</span>
        </a>
    </div>
</x-app-layout>
