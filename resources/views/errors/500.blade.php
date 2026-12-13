<x-app-layout>
    @section('title', 'Server Error (500)')

    <div class="flex flex-col items-center justify-center min-h-[60vh] px-4 text-center">
        <div class="w-16 h-16 rounded-2xl bg-red-50 dark:bg-red-500/15 border border-red-200 dark:border-red-500/25 flex items-center justify-center text-red-600 dark:text-red-400 mb-5">
            <i class="fas fa-triangle-exclamation text-2xl"></i>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-red-600 dark:text-red-400 mb-2">Error 500</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight mb-2">Internal server error</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mb-4">
            An unexpected error occurred while processing your request. Please try again or contact the system administrator.
        </p>
        @if (!empty($message))
            <p class="text-xs font-mono text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-1.5 rounded-lg mb-6">{{ $message }}</p>
        @endif

        @include('errors.messages')

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-sm transition-colors">
            <i class="fas fa-arrow-left text-xs"></i>
            <span>Return to Dashboard</span>
        </a>
    </div>
</x-app-layout>
