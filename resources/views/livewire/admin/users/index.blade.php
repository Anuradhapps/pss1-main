@section('title', 'Users Management')

<div x-data="{ deleteModalOpen: false, userToDelete: null, userName: '' }" class="space-y-3">

    {{-- Header --}}
    <x-headings.basic_heading title="Users Management" icon="fas fa-users" />

    {{-- Filter Toolbar --}}
    <div x-data="{ showFilters: {{ $openFilter || request('openFilter') ? 'true' : 'false' }} }">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <button @click="showFilters = !showFilters"
                class="inline-flex items-center justify-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-ink bg-surface border border-line rounded-xl shadow-sm hover:border-primary/40 hover:bg-primary/5 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all w-full sm:w-auto group">
                <div
                    class="w-7 h-7 rounded-lg bg-primary/10 flex items-center justify-center text-primary transition-colors">
                    <x-icon name="sliders-horizontal" size="xs" />
                </div>
                <span x-text="showFilters ? 'Hide Filters' : 'Filter Users'"></span>
                @if ($name || $email || $joined)
                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                @endif
                <x-icon name="chevron-down" size="xs" class="text-ink-muted transition-transform duration-200"
                    x-bind:class="{ 'rotate-180': showFilters }" />
            </button>

            <p class="text-sm text-ink-secondary sm:ml-auto">
                <span class="font-semibold text-ink-secondary">{{ $users->total() }}</span>
                {{ Str::plural('user', $users->total()) }} found
            </p>
        </div>

        {{-- Expandable Filter Panel --}}
        <div x-show="showFilters" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="mt-3 bg-surface border border-line rounded-xl shadow-sm overflow-hidden"
            style="display: none;">

            <div class="p-5 flex flex-col gap-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    {{-- Name Filter --}}
                    <div class="flex flex-col">
                        <label
                            class="text-xs font-bold text-ink-secondary uppercase tracking-wider mb-2">
                            Search Name
                        </label>
                        <div class="relative">
                            <x-icon name="search" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="search" wire:model.live.debounce.300ms="name" placeholder="Search by name..."
                                class="w-full pl-10 pr-4 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                        </div>
                    </div>

                    {{-- Email Filter --}}
                    <div class="flex flex-col">
                        <label
                            class="text-xs font-bold text-ink-secondary uppercase tracking-wider mb-2">
                            Search Email
                        </label>
                        <div class="relative">
                            <x-icon name="mail" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="email" wire:model.live.debounce.300ms="email"
                                placeholder="Search by email..."
                                class="w-full pl-10 pr-4 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
                        </div>
                    </div>

                    {{-- Date range component --}}
                    <div class="flex flex-col">
                        <x-form.daterange id="joined" name="joined" label="Joined Date Range"
                            wire:model.lazy="joined" />
                    </div>
                </div>

                {{-- Actions --}}
                <div
                    class="flex flex-col sm:flex-row gap-3 justify-end items-center pt-5 mt-1 border-t border-slate-100 dark:border-slate-700/50">
                    <button type="button" wire:click="resetFilters" @click="showFilters = false"
                        class="w-full sm:w-auto inline-flex justify-center items-center gap-2 text-sm font-semibold text-ink-secondary hover:text-rose-600 dark:hover:text-rose-400 py-2 px-4 rounded-lg transition-colors focus:outline-none">
                        <x-icon name="rotate-ccw" size="xs" class="opacity-70" /> Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    @if ($users->isEmpty())
        <x-data.empty-state icon="fas fa-users-slash" title="No Users Found"
            description="We couldn't find any users matching your search criteria." />
    @else
        <x-data.table>
            <x-slot name="header">
                <th scope="col" class="px-6 py-2 font-bold text-xs uppercase tracking-wide">User Details</th>
                <th scope="col" class="px-6 py-2 font-bold text-xs uppercase tracking-wide hidden md:table-cell">
                    Role</th>
                <th scope="col" class="px-6 py-2 font-bold text-xs uppercase tracking-wide hidden lg:table-cell">
                    Joined Date</th>
                <th scope="col" class="px-6 py-2 font-bold text-xs uppercase tracking-wide text-center">Actions
                </th>
            </x-slot>

            @foreach ($users as $user)
                <tr class="hover:bg-slate-200 dark:hover:bg-slate-800/50 transition-colors group bg-gray-50">
                    <td class="px-6 py-0">
                        <div class="flex items-center gap-3.5">
                            @php
                                $firstRole = $user->roles->first();
                                $roleKey = $firstRole ? strtolower($firstRole->label) : null;

                                $roleStyles = [
                                    'collector' => [
                                        'avatar' => 'from-emerald-400 to-teal-500 text-white',
                                        'ring' => 'ring-emerald-200 dark:ring-emerald-800',
                                        'variant' => 'success',
                                    ],
                                    'deputy director' => [
                                        'avatar' => 'from-amber-400 to-orange-500 text-white',
                                        'ring' => 'ring-amber-200 dark:ring-amber-800',
                                        'variant' => 'warning',
                                    ],
                                    'admin' => [
                                        'avatar' => 'from-rose-400 to-red-500 text-white',
                                        'ring' => 'ring-rose-200 dark:ring-rose-800',
                                        'variant' => 'danger',
                                    ],
                                ];

                                $style = $roleStyles[$roleKey] ?? [
                                    'avatar' =>
                                        'from-slate-300 to-slate-400 text-slate-800 dark:from-slate-600 dark:to-slate-700 dark:text-slate-100',
                                    'ring' => 'ring-slate-200 dark:ring-slate-700',
                                    'variant' => 'gray',
                                ];
                            @endphp

                            <div
                                class="w-10 h-10 flex shrink-0 items-center justify-center rounded-xl font-bold text-sm bg-gradient-to-br {{ $style['avatar'] }} ring-2 {{ $style['ring'] }} shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>

                            <div class="flex flex-col min-w-0">
                                <h3
                                    class="text-sm font-bold my-0 py-0 text-ink group-hover:text-primary transition-colors truncate">
                                    {{ $user->name }}
                                </h3>
                                <p class="text-sm text-ink-secondary my-0 py-0 truncate">
                                    {{ $user->email }}
                                </p>

                                {{-- Mobile Only Role & Date --}}
                                <div class="md:hidden flex flex-wrap items-center gap-2 mt-2">
                                    <x-ui.badge variant="{{ $style['variant'] }}" class="text-xs px-2 py-0.5">
                                        {{ $firstRole->label ?? 'No Role' }}
                                    </x-ui.badge>
                                    <span class="inline-flex items-center gap-1 text-xs text-slate-400">
                                        <x-icon name="clock" size="sm" />
                                        {{ $user->created_at ? $user->created_at->format('j M Y') : '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-3.5 hidden md:table-cell">
                        <x-ui.badge variant="{{ $style['variant'] }}">
                            {{ $firstRole->label ?? 'No Role' }}
                        </x-ui.badge>
                    </td>

                    <td
                        class="px-6 py-3.5 hidden lg:table-cell text-sm font-medium text-ink-secondary whitespace-nowrap">
                        <x-icon name="calendar" size="sm" class="text-slate-400 mr-1.5" />
                        {{ $user->created_at ? $user->created_at->format('jS M Y') : '-' }}
                    </td>

                    <td class="px-6 py-3.5">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                                class="flex items-center justify-center w-9 h-9 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-primary dark:hover:bg-primary transition-all border border-line hover:border-primary shadow-sm"
                                title="View Profile">
                                <x-icon name="user-circle" size="sm" />
                            </a>

                            @if ($user->hasRole('collector') && $user->collector_count > 0)
                                <a href="{{ route('admin.collectors.view', $user->id) }}"
                                    class="flex items-center justify-center w-9 h-9 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-emerald-600 dark:hover:bg-emerald-500 transition-all border border-line hover:border-emerald-600 shadow-sm"
                                    title="View Collector Data">
                                    <x-icon name="clipboard-list" size="sm" />
                                </a>
                            @endif

                            @if (auth()->id() !== $user->id)
                                <button type="button"
                                    @click="deleteModalOpen = true; userToDelete = '{{ $user->id }}'; userName = '{{ addslashes($user->name) }}'"
                                    class="flex items-center justify-center w-9 h-9 rounded-lg bg-subtle text-slate-500 hover:text-white hover:bg-rose-600 dark:hover:bg-rose-500 transition-all border border-line hover:border-rose-600 shadow-sm"
                                    title="Delete User">
                                    <x-icon name="trash-2" size="sm" />
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="footer">
                <div class="w-full">
                    {{ $users->withQueryString()->links() }}
                </div>
            </x-slot>
        </x-data.table>
    @endif

    {{-- AlpineJS Delete Confirmation Modal --}}
    <div x-show="deleteModalOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog"
        aria-modal="true" x-cloak>
        <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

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
                    <div class="px-5 pb-4 pt-6 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-rose-100 dark:bg-rose-900/30 sm:mx-0">
                                <x-icon name="alert-triangle" size="sm" class="text-rose-600 dark:text-rose-500" />
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-ink"
                                    id="modal-title">
                                    Delete User
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-ink-secondary">
                                        Are you sure you want to permanently delete
                                        <strong x-text="userName" class="text-ink"></strong>?
                                        All of their data will be permanently removed. This action cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-subtle px-5 py-3.5 sm:flex sm:flex-row-reverse sm:px-6 border-t border-line">
                        <button type="button"
                            @click="@this.call('deleteUser', userToDelete); deleteModalOpen = false"
                            class="inline-flex w-full justify-center items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-500 sm:ml-3 sm:w-auto transition-colors">
                            <x-icon name="trash-2" size="xs" /> Yes, Delete User
                        </button>
                        <button type="button" @click="deleteModalOpen = false"
                            class="mt-2 sm:mt-0 inline-flex w-full justify-center rounded-xl bg-surface px-4 py-2.5 text-sm font-semibold text-slate-900 dark:text-slate-300 shadow-sm ring-1 ring-inset ring-slate-300 dark:ring-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 sm:w-auto transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
