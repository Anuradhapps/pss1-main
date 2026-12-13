@section('title', 'Collector Management')

<div x-data="{ deleteModalOpen: false, collectorToDelete: null, collectorName: '' }" class="space-y-5">
    <!-- Header -->
    <x-headings.basic_heading title="Collector Management" description="Search, filter, and manage registered field collectors" icon="fas fa-clipboard-user" />
    <!-- Filter Toolbar -->
    <div x-data="{ showFilters: {{ request('openFilter') ? 'true' : 'false' }} }">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
            <button @click="showFilters = !showFilters"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-bold text-ink bg-surface border border-line rounded-xl shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all w-full sm:w-auto group">
                <div
                    class="w-6 h-6 rounded-ds-sm border border-line bg-subtle flex items-center justify-center text-ink-secondary group-hover:text-primary transition-colors">
                    <x-icon name="sliders-horizontal" size="xs" x-bind:class="{ 'text-primary': showFilters }" />
                </div>
                <span x-text="showFilters ? 'Hide Filters' : 'Filter Collectors'"></span>
                <x-icon name="chevron-down" size="xs" class="text-ink-muted ml-1 transition-transform duration-200"
                    x-bind:class="{ 'rotate-180': showFilters }" />
            </button>
        </div>

        <!-- Expandable Filter Panel -->
        <div x-show="showFilters" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="mt-3 bg-surface border border-line rounded-xl shadow-sm overflow-hidden"
            style="display: none;">

            <div class="p-5 flex flex-col gap-5">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <!-- Global Search Filter -->
                    <div class="flex flex-col">
                        <label
                            class="text-[11px] font-bold text-ink-secondary uppercase tracking-wider mb-2">Global
                            Search</label>
                        <div class="relative">
                            <x-icon name="search" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="search" wire:model.debounce.300ms="query"
                                placeholder="Search by name, district or AI range..."
                                class="w-full pl-10 pr-4 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                        </div>
                    </div>

                    <!-- Name Search Filter -->
                    <div class="flex flex-col">
                        <label
                            class="text-[11px] font-bold text-ink-secondary uppercase tracking-wider mb-2">Specific
                            Name Search</label>
                        <div class="relative">
                            <x-icon name="user" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="text" wire:model.debounce.300ms="nameSearch"
                                placeholder="Filter precisely by name..."
                                class="w-full pl-10 pr-4 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                        </div>
                    </div>

                    <!-- District Multi-Select -->
                    <div class="flex flex-col">
                        <label
                            class="text-[11px] font-bold text-ink-secondary uppercase tracking-wider mb-2">Filter
                            by Districts</label>
                        <select wire:model="selectedDistricts" multiple
                            class="w-full px-3 py-2 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors custom-scrollbar"
                            style="min-height: 100px;">
                            @if (isset($allDistricts))
                                @foreach ($allDistricts as $district)
                                    <option value="{{ $district->id }}"
                                        class="py-1 px-2 hover:bg-subtle rounded">
                                        {{ $district->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        <span class="text-[10px] text-slate-400 mt-1"><x-icon name="info" size="sm" class="mr-1" />Hold
                            Ctrl/Cmd to select multiple</span>
                    </div>
                </div>

                <!-- Actions -->
                <div
                    class="flex flex-col sm:flex-row gap-3 justify-end items-center pt-5 mt-2 border-t border-slate-100 dark:border-slate-700/50">
                    <button type="button"
                        wire:click="resetAllFilters"
                        @click="showFilters = false"
                        class="w-full sm:w-auto inline-flex justify-center items-center gap-2 text-sm font-semibold text-ink-secondary hover:text-slate-900 dark:hover:text-white py-2 px-4 rounded-lg transition-colors focus:outline-none">
                        <x-icon name="rotate-ccw" size="xs" class="opacity-70" /> Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    @php $collectorsList = $this->collectors(); @endphp
    @if ($collectorsList->isEmpty())
        <x-data.empty-state icon="fas fa-users-slash" title="No Collectors Found"
            description="We couldn't find any collectors matching your search criteria." />
    @else
        <x-data.table>
            <x-slot name="header">
                <th scope="col"
                    class="px-6 py-2 cursor-pointer hover:bg-subtle/50 transition-colors"
                    wire:click.prevent="sortBy('name')">
                    <div class="flex items-center gap-2">
                        <span>Collector Details</span>
                        <x-icon name="arrow-up-down" size="sm" class="text-slate-400 text-[10px]" />
                    </div>
                </th>
                <th scope="col"
                    class="px-6 py-1 cursor-pointer hover:bg-subtle/50 transition-colors hidden md:table-cell"
                    wire:click.prevent="sortBy('districts.name')">
                    <div class="flex items-center gap-2">
                        <span>District & ASC</span>
                        <x-icon name="arrow-up-down" size="sm" class="text-slate-400 text-[10px]" />
                    </div>
                </th>
                <th scope="col"
                    class="px-6 py-1 cursor-pointer hover:bg-subtle/50 transition-colors hidden lg:table-cell"
                    wire:click.prevent="sortBy('ai_ranges.name')">
                    <div class="flex items-center gap-2">
                        <span>AI Range</span>
                        <x-icon name="arrow-up-down" size="sm" class="text-slate-400 text-[10px]" />
                    </div>
                </th>
                <th scope="col" class="px-6 py-1 text-center">Actions</th>
            </x-slot>

            @foreach ($collectorsList as $collector)
                <tr class="hover:bg-slate-200 dark:hover:bg-slate-800/50 transition-colors group bg-gray-50">
                    <td class="px-6 py-1">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-10 h-10 flex shrink-0 items-center justify-center rounded-ds-lg font-black bg-gradient-to-br from-emerald-100 to-emerald-200 text-emerald-800 dark:from-emerald-900/50 dark:to-emerald-800/50 dark:text-emerald-400 ring-1 ring-emerald-300 dark:ring-emerald-700 shadow-sm">
                                {{ strtoupper(substr($collector->name, 0, 2)) }}
                            </div>

                            <div class="flex flex-col">
                                <h3
                                    class="my-0 py-0 text-sm font-bold text-ink group-hover:text-primary transition-colors">
                                    {{ $collector->name }}</h3>
                                <div class="text-[13px] text-ink-secondary my-0">
                                    {{ $collector->regionName }} &bull; {{ $collector->riceSeasonName }}
                                </div>

                                <!-- Mobile extra details -->
                                <div
                                    class="md:hidden flex flex-col gap-1 mt-2 text-[11px] text-ink-secondary">
                                    <span class="flex items-center gap-1.5"><x-icon name="map-pin" size="sm" class="text-slate-400" /> {{ $collector->dname }}
                                        &bull; {{ $collector->asname }}</span>
                                    <span class="flex items-center gap-1.5"><x-icon name="hexagon" size="sm" class="text-slate-400" />
                                        {{ $collector->ainame }}</span>
                                </div>
                            </div>

                            @php $count = $collector->common_data_collect_count ?? $collector->commonDataCollect->count(); @endphp
                            <div class="ml-auto flex shrink-0">
                                <x-ui.badge
                                    variant="{{ $count == 0 ? 'danger' : ($count >= 7 ? 'success' : 'warning') }}"
                                    class="text-[10px] px-2 py-0 shadow-sm">
                                    {{ $count }} Records
                                </x-ui.badge>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-0 hidden md:table-cell">
                        <div class="text-sm font-semibold text-slate-900 dark:text-slate-200">{{ $collector->dname }}
                        </div>
                        <div class="text-[13px] text-ink-secondary mt-0.5">{{ $collector->asname }}
                        </div>
                    </td>

                    <td class="px-6 py-0 hidden lg:table-cell text-sm font-medium text-ink-secondary">
                        {{ $collector->ainame }}
                    </td>

                    <td class="px-6 py-0">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.collector.edit', $collector->id) }}"
                                class="flex items-center justify-center w-8 h-8 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-primary dark:hover:bg-primary transition-all border border-line hover:border-primary shadow-sm"
                                title="Edit Collector">
                                <x-icon name="pencil" size="sm" class="text-[13px]" />
                            </a>

                            <a href="{{ route('admin.users.edit', ['user' => $collector->user_id]) }}"
                                class="flex items-center justify-center w-8 h-8 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-secondary dark:hover:bg-secondary transition-all border border-line hover:border-secondary shadow-sm"
                                title="Edit User Account">
                                <x-icon name="user-cog" size="sm" class="text-[13px]" />
                            </a>

                            @php $hasCommonData = ($collector->common_data_collect_count ?? $collector->commonDataCollect->count()) > 0; @endphp
                            @if ($hasCommonData)
                                <a href="{{ route('chart.ai.show', [$collector->id, 'yes']) }}"
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-info dark:hover:bg-info transition-all border border-line hover:border-info shadow-sm"
                                    title="View Pest Data">
                                    <x-icon name="trending-up" size="sm" class="text-[13px]" />
                                </a>
                            @else
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-lg bg-subtle/50 text-slate-300 dark:text-slate-600 border border-line cursor-not-allowed"
                                    title="No Data Available">
                                    <x-icon name="trending-up" size="sm" class="text-[13px]" />
                                </span>
                            @endif

                            <button type="button"
                                @click="deleteModalOpen = true; collectorToDelete = '{{ $collector->id }}'; collectorName = '{{ addslashes($collector->name) }}'"
                                class="flex items-center justify-center w-8 h-8 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-rose-600 dark:hover:bg-rose-500 transition-all border border-line hover:border-rose-600 shadow-sm"
                                title="Delete Collector">
                                <x-icon name="trash-2" size="sm" class="text-[13px]" />
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="footer">
                <div class="w-full">
                    {{ $collectorsList->links() }}
                </div>
            </x-slot>
        </x-data.table>
    @endif

    <!-- AlpineJS Delete Confirmation Modal -->
    <div x-show="deleteModalOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog"
        aria-modal="true" x-cloak>
        <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModalOpen" @click.away="deleteModalOpen = false"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-ds-lg bg-surface text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-line">
                    <div class="bg-surface px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-rose-100 dark:bg-rose-900/30 sm:mx-0 sm:h-10 sm:w-10">
                                <x-icon name="alert-triangle" size="sm" class="text-rose-600 dark:text-rose-500" />
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-ink"
                                    id="modal-title">Delete Collector</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-ink-secondary">
                                        Are you sure you want to permanently delete collector <strong
                                            x-text="collectorName" class="text-ink"></strong>?
                                        All of their data will be permanently removed. This action cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-subtle px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-line">
                        <form x-bind:action="`/admin/collector/${collectorToDelete}/destroy`" method="POST"
                            class="inline-block m-0 p-0 w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex w-full justify-center rounded-xl bg-rose-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-500 sm:ml-3 sm:w-auto transition-colors">Yes,
                                Delete</button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false"
                            class="mt-3 inline-flex w-full justify-center rounded-xl bg-surface px-3 py-2 text-sm font-semibold text-slate-900 dark:text-slate-300 shadow-sm ring-1 ring-inset ring-slate-300 dark:ring-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <x-ui.card padding="p-0"
        class="mt-8 border border-line shadow-sm overflow-hidden rounded-ds-lg">
        <div class="p-5 border-b border-line bg-surface">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-lg bg-primary-light flex items-center justify-center text-primary">
                    <x-icon name="map-pin" size="lg" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-ink">Geographic Distribution</h3>
                    <p class="text-xs text-ink-secondary mt-0.5">Map view of all collector assigned
                        regions.</p>
                </div>
            </div>
        </div>
        <div class="w-full relative z-0">
            <livewire:map-view :collectors="$mapCollectors" height="600px" width="100%" />
        </div>
    </x-ui.card>
</div>
