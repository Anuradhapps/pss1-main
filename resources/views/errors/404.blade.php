<x-app-layout>
    @section('title', 'Page Not Found (404)')

    <div class="flex flex-col items-center justify-center min-h-[60vh] px-4 text-center">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/25 flex items-center justify-center text-amber-600 dark:text-amber-400 mb-5">
            <i class="fas fa-compass text-2xl"></i>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400 mb-2">Error 404</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight mb-2">Page not found</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mb-6">
            The requested surveillance resource or page could not be found. It may have been moved or removed.
        </p>

        @include('errors.messages')

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-sm transition-colors">
            <i class="fas fa-arrow-left text-xs"></i>
            <span>Return to Dashboard</span>
        </a>
    </div>
</x-app-layout>
