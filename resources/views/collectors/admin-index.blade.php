<x-app-layout>
    @section('title', 'Collector Records — ' . $user->name)

    <div class="space-y-5">
        @if (session('success'))
            <div class="flex items-center gap-3 p-4 text-sm font-medium text-emerald-800 dark:text-emerald-200 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl"
                role="alert">
                <i class="fas fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Breadcrumb + Page Header -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl px-5 py-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">
                <a href="{{ route('admin.users.index') }}" class="hover:text-primary transition-colors">Users</a>
                <i class="fas fa-chevron-right text-[9px] opacity-60"></i>
                <span class="text-slate-800 dark:text-slate-200">{{ $user->name }}</span>
            </nav>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-400 border border-primary/15 flex items-center justify-center">
                        <i class="fas fa-clipboard-user text-base"></i>
                    </div>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $user->name }}</h1>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">{{ $collectors->count() }} seasonal surveillance {{ \Illuminate\Support\Str::plural('record', $collectors->count()) }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Back to Users</span>
                </a>
            </div>
        </div>

        <!-- Collector Cards -->
        @if ($collectors->isEmpty())
            <x-data.empty-state icon="fas fa-clipboard-list" title="No Collector Records"
                description="This user has no seasonal collector profiles registered yet." />
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($collectors as $collector)
                    <div
                        class="flex flex-col justify-between bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] hover:shadow-md transition-all duration-200">
                        <div>
                            <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100 dark:border-slate-800">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-400 text-xs font-bold tabular-nums">
                                        {{ $collectors->count() - $loop->index }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white truncate">
                                        {{ $collector->riceSeason?->name ?? 'Unknown' }} Season
                                    </span>
                                </div>

                                <form action="{{ route('admin.collector.destroy', $collector->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this collector?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Delete collector"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Location Hierarchy -->
                            <div class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300 mb-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">{{ $collector->getDistrict?->name ?? 'N/A' }}</span>
                                <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">{{ $collector->getAsCenter?->name ?? 'N/A' }}</span>
                                <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                                <span class="px-2 py-0.5 rounded bg-primary/10 text-primary dark:bg-emerald-500/15 dark:text-emerald-300">{{ $collector->getAiRange?->name ?? 'N/A' }}</span>
                            </div>

                            <!-- Metadata -->
                            <dl class="space-y-1.5 text-xs text-slate-500 dark:text-slate-400 mb-5">
                                <div class="flex justify-between gap-2">
                                    <dt class="font-medium">Rice Variety</dt>
                                    <dd class="font-semibold text-slate-800 dark:text-slate-200">{{ $collector->rice_variety ?? 'N/A' }}</dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-medium">Established Date</dt>
                                    <dd class="font-semibold text-slate-800 dark:text-slate-200 tabular-nums">{{ $collector->date_establish ?? 'N/A' }}</dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-medium">Method</dt>
                                    <dd class="font-semibold text-slate-800 dark:text-slate-200">{{ $collector->established_method ?: 'N/A' }}</dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-medium">Pest Datasets</dt>
                                    <dd class="font-bold text-primary dark:text-emerald-400 tabular-nums">{{ $collector->commonDataCollect->count() }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-slate-100 dark:border-slate-800">
                            <a href="{{ route('admin.collector.edit', $collector->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors">
                                <i class="fas fa-pen text-[11px]"></i>
                                <span>Edit</span>
                            </a>
                            <a href="{{ route('admin.collector.pest.view', $collector->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-white bg-primary hover:bg-primary-hover rounded-lg shadow-sm transition-colors">
                                <i class="fas fa-bug text-[11px]"></i>
                                <span>Pest Data</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
