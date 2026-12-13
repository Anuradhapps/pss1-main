<div>
    <div class="flex h-full flex-col overflow-hidden rounded-ds-lg border border-line bg-surface shadow-ds-xs">
        <div class="flex items-center justify-between border-b border-line bg-subtle px-6 py-4">
            <h2 class="flex items-center gap-2.5 text-base font-semibold text-ink">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-ds-md bg-primary-light text-primary">
                    <x-icon name="user-circle" size="sm" />
                </span>
                <span>Profile Information</span>
            </h2>
            <span class="text-xs font-medium text-ink-muted">
                <span class="text-danger">*</span> Required
            </span>
        </div>

        <x-form wire:submit.prevent="update" method="put" class="flex flex-1 flex-col space-y-6 p-6">
            {{-- Avatar / Profile Picture Section --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 pb-6 border-b border-line">
                <div class="relative shrink-0">
                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" alt="New profile photo preview"
                            class="h-20 w-20 rounded-full object-cover border-2 border-primary shadow-ds-xs" />
                    @elseif (storage_exists($user->image))
                        <img src="{{ storage_url($user->image) }}" alt="{{ $user->name }}"
                            class="h-20 w-20 rounded-full object-cover border border-line-strong shadow-ds-xs" />
                    @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-primary text-ink-inverse text-2xl font-bold shadow-ds-xs">
                            {{ strtoupper(substr($user->name ?: 'U', 0, 1)) }}
                        </div>
                    @endif

                    <div wire:loading wire:target="image"
                        class="absolute inset-0 flex items-center justify-center rounded-full bg-secondary/60 text-white">
                        <x-icon name="loader-2" size="md" class="animate-spin" />
                    </div>
                </div>

                <div class="flex-1 min-w-0 space-y-2">
                    <div>
                        <p class="text-sm font-semibold text-ink">Profile Picture</p>
                        <p class="text-xs text-ink-secondary">PNG, JPG, WEBP or GIF up to 5 MB. Automatically cropped to a square avatar.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <label for="profile-image-input"
                            class="inline-flex items-center gap-2 h-9 px-3.5 text-xs font-medium rounded-ds-md bg-surface border border-line-strong text-ink hover:bg-subtle cursor-pointer transition-colors">
                            <x-icon name="download" size="xs" class="text-primary" />
                            <span>{{ $image || storage_exists($user->image) ? 'Change Photo' : 'Upload Photo' }}</span>
                            <input id="profile-image-input" wire:model="image" name="image" type="file"
                                accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" />
                        </label>

                        @if ($image)
                            <button type="button" wire:click="$set('image', null)"
                                class="inline-flex items-center gap-1.5 h-9 px-3 text-xs font-medium rounded-ds-md text-ink-secondary hover:text-ink hover:bg-subtle transition-colors">
                                <x-icon name="x" size="xs" />
                                <span>Cancel Selection</span>
                            </button>
                        @elseif (storage_exists($user->image))
                            <button type="button" wire:click="removeImage"
                                class="inline-flex items-center gap-1.5 h-9 px-3 text-xs font-medium rounded-ds-md text-danger hover:bg-danger-light transition-colors">
                                <x-icon name="trash-2" size="xs" />
                                <span>Remove Photo</span>
                            </button>
                        @endif
                    </div>

                    @error('image')
                        <p class="text-xs font-medium text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Profile Fields --}}
            <div class="flex-1 space-y-5">
                <x-form.input wire:model.defer="name" label="Display Name" name="name" placeholder="Enter your full name" required />

                @if (is_admin())
                    <x-form.input wire:model.defer="email" label="Email Address" name="email" type="email" required />

                    <x-form.select wire:model.defer="role" label="Role" name="role">
                        <option value="">Select Role</option>
                        @foreach ($roles as $roleItem)
                            <option value="{{ $roleItem->id }}">
                                {{ $roleItem->label ?: $roleItem->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                @else
                    <div>
                        <label for="readonly-email" class="ds-label">Email Address</label>
                        <input id="readonly-email" type="email" value="{{ $email }}" disabled class="ds-input" />
                        <p class="mt-1 text-xs text-ink-muted">Contact a system administrator to change your assigned email address.</p>
                    </div>
                @endif
            </div>

            <div class="mt-auto border-t border-line pt-5 flex items-center justify-end gap-3">
                <x-ui.button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="update,image">
                    <x-icon name="save" size="sm" />
                    <span>Save Changes</span>
                </x-ui.button>
            </div>

            @include('errors.messages')
        </x-form>
    </div>
</div>
