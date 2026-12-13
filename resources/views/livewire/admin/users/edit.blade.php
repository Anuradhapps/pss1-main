<div class="space-y-6">
    @section('title', $user->id === auth()->id() ? 'My Profile' : 'Edit User')

    <x-headings.basic_heading
        :title="$user->id === auth()->id() ? 'My Profile' : 'Edit User'"
        :description="$user->id === auth()->id() ? 'Update your display name, profile picture, and account password' : 'Manage account details and credentials for ' . $user->name"
        icon="user-cog">
        <x-slot name="breadcrumbs">
            @if (is_admin() && $user->id !== auth()->id())
                <a href="{{ route('admin.users.index') }}" class="hover:text-primary transition-colors">Users</a>
                <x-icon name="chevron-right" size="xs" />
                <span class="text-ink font-medium">{{ $user->name }}</span>
            @else
                <a href="{{ route('dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
                <x-icon name="chevron-right" size="xs" />
                <span class="text-ink font-medium">My Profile</span>
            @endif
        </x-slot>
    </x-headings.basic_heading>

    <!-- Profile & Security Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <livewire:admin.users.edit.profile :user="$user" />
        <livewire:admin.users.edit.change-password :user="$user" />
    </div>
</div>
