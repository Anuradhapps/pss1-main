@section('title', 'Roles')

<div class="space-y-6">
    <x-headings.basic_heading title="Roles & Access Levels"
        description="Manage roles, permissions, and access levels across the system."
        icon="shield-check">
        <x-slot name="actions">
            <livewire:admin.roles.create />
        </x-slot>
    </x-headings.basic_heading>

    <div class="space-y-4">
        <div class="rounded-ds-lg border border-line bg-surface px-5 py-4 shadow-ds-xs">
            <p class="text-sm text-ink-secondary">
                By default, only <span class="font-semibold text-ink">Admin</span> roles have full permissions.
                Additional roles require permission assignments via editing below.
            </p>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-4 shadow-ds-xs">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted">
                        <x-icon name="search" size="sm" />
                    </span>
                    <x-form.input type="search" id="roles" name="query" wire:model="query" label="none"
                        placeholder="Search roles..." class="pl-9">
                        {{ old('query', request('query')) }}
                    </x-form.input>
                </div>
            </div>
        </div>
    </div>

    <div class="ds-table-wrapper">
        <table class="ds-table">
            <thead>
                <tr>
                    <th>
                        <button type="button" wire:click.prevent="sortBy('name')"
                            class="inline-flex items-center gap-1.5 text-left uppercase tracking-wider hover:text-primary transition-colors">
                            <span>Name</span>
                            <x-icon name="arrow-up-down" size="xs" />
                        </button>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($this->roles() as $role)
                    <tr>
                        <td class="font-medium text-ink">{{ $role->label }}</td>
                        <td>
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('admin.settings.roles.edit', ['role' => $role->id]) }}"
                                    class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-primary-hover transition-colors">
                                    <x-icon name="pencil" size="xs" /> Edit
                                </a>

                                @if ($role->label !== 'App' && $role->name !== 'admin')
                                    <x-modal>
                                        <x-slot name="trigger">
                                            <button
                                                class="rounded font-medium text-red-500 transition hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                @click="on = true" aria-haspopup="dialog" aria-expanded="false"
                                                aria-controls="modal-title">
                                                Delete
                                            </button>
                                        </x-slot>

                                        <x-slot name="title"
                                            class="text-xl font-semibold text-ink">
                                            Confirm Delete
                                        </x-slot>

                                        <x-slot name="content">
                                            <p class="text-center text-ink-secondary">
                                                Are you sure you want to delete role:
                                                <span
                                                    class="font-semibold text-ink">{{ $role->name }}</span>?
                                            </p>
                                        </x-slot>

                                        <x-slot name="footer" class="flex flex-wrap justify-center gap-3">
                                            <button type="button"
                                                class="rounded bg-slate-100 px-4 py-2 text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-slate-500 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                @click="on = false">
                                                Cancel
                                            </button>
                                            <button type="button"
                                                class="rounded bg-red-600 px-4 py-2 font-semibold text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-red-600"
                                                wire:click="deleteRole('{{ $role->id }}')" @click="on = false">
                                                Delete Role
                                            </button>
                                        </x-slot>
                                    </x-modal>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-6 text-center text-ink-secondary">No roles
                            found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $this->roles()->links('vendor.pagination.tailwind') }}
    </div>
</div>
