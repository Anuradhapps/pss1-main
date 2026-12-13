<x-app-layout>
    @section('title', 'Access Denied (401)')

    <div class="flex flex-col items-center justify-center min-h-[60vh] px-4 text-center">
        <div class="w-16 h-16 rounded-2xl bg-red-50 dark:bg-red-500/15 border border-red-200 dark:border-red-500/25 flex items-center justify-center text-red-600 dark:text-red-400 mb-5">
            <i class="fas fa-lock text-2xl"></i>
        </div>
        <p class="text-xs font-bold uppercase tracking-widest text-red-600 dark:text-red-400 mb-2">Error 401</p>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight mb-2">Permission required</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mb-4">
            {{ $message ?? 'You do not have the required permissions to access this section.' }}
        </p>

        @include('errors.messages')

        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary-hover rounded-xl shadow-sm transition-colors">
            <i class="fas fa-arrow-left text-xs"></i>
            <span>Return to Dashboard</span>
        </a>
    </div>
</x-app-layout>
