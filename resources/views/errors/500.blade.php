<x-app-layout>
    @section('title', 'Server Error (500)')

    <div class="flex flex-col items-center justify-center min-h-[60vh] px-4 text-center">
        <div class="w-16 h-16 rounded-ds-lg bg-danger-light border border-danger/25 flex items-center justify-center text-danger mb-5">
            <x-icon name="alert-triangle" size="xl" />
        </div>
        <p class="text-xs font-semibold uppercase tracking-widest text-danger mb-2">Error 500</p>
        <h1 class="ds-page-title mb-2">Something Went Wrong</h1>
        <p class="text-sm text-ink-secondary max-w-md mb-6">
            An unexpected server error occurred while processing your request. Please try again or contact the NPSS technical team.
        </p>

        @include('errors.messages')

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 h-10 px-5 text-sm font-medium text-ink-inverse bg-primary hover:bg-primary-hover rounded-ds-md shadow-ds-xs transition-colors">
            <x-icon name="arrow-left" size="sm" />
            <span>Return to Dashboard</span>
        </a>
    </div>
</x-app-layout>
