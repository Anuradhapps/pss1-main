<div class="h-full">
    <div class="bg-surface rounded-ds-lg shadow-sm border border-line overflow-hidden h-full flex flex-col">
        <!-- Header -->
        <div class="p-6 border-b border-line flex flex-col gap-2 bg-subtle">
            <h3 class="text-lg font-bold text-ink flex items-center gap-2">
                <x-icon name="lock" size="sm" class="text-primary" /> Change Password
            </h3>
            <p class="text-xs text-ink-secondary">
                Secure your account with a strong, unique password. We recommend using a password manager.
            </p>
        </div>

        <div class="flex-1 flex flex-col">
            @if ($message)
                <div class="m-6 mb-0 p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-primary rounded-xl flex items-center shadow-sm">
                    <x-icon name="check-circle-2" size="lg" class="mr-3" />
                    <span class="text-sm font-medium">{{ $message }}</span>
                </div>
            @endif

            <form wire:submit.prevent="update" class="p-6 space-y-6 flex-1 flex flex-col">
                
                <div class="space-y-6 flex-1">
                    <!-- Password Requirements Box -->
                    <div class="p-4 bg-subtle border border-line/60 rounded-xl">
                        <h4 class="text-xs font-bold text-ink-secondary mb-3 flex items-center uppercase tracking-wider">
                            <x-icon name="shield-check" size="sm" class="mr-2 text-primary" /> Password Requirements
                        </h4>
                        <ul class="text-sm text-ink-secondary space-y-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <li class="flex items-center gap-2">
                                <x-icon name="check-circle-2" size="sm" class="text-primary text-[10px]" /> Minimum 8 characters
                            </li>
                            <li class="flex items-center gap-2">
                                <x-icon name="check-circle-2" size="sm" class="text-primary text-[10px]" /> At least one uppercase
                            </li>
                            <li class="flex items-center gap-2">
                                <x-icon name="check-circle-2" size="sm" class="text-primary text-[10px]" /> At least one lowercase
                            </li>
                            <li class="flex items-center gap-2">
                                <x-icon name="check-circle-2" size="sm" class="text-primary text-[10px]" /> At least one number
                            </li>
                        </ul>
                    </div>

                    <!-- New Password Input -->
                    <div>
                        <label class="block text-sm font-medium text-ink-secondary mb-1.5 flex items-center gap-2">
                            New Password
                        </label>
                        <div class="relative">
                            <x-icon name="key" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="password" wire:model="newPassword"
                                class="w-full pl-10 pr-10 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                required autocomplete="new-password" placeholder="Enter new password">
                            <x-icon name="eye-off" size="sm" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 cursor-pointer transition-colors" />
                        </div>
                        @error('newPassword')
                            <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                <x-icon name="alert-circle" size="sm" /> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password Input -->
                    <div>
                        <label class="block text-sm font-medium text-ink-secondary mb-1.5 flex items-center gap-2">
                            Confirm Password
                        </label>
                        <div class="relative">
                            <x-icon name="lock" size="sm" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                            <input type="password" wire:model="confirmPassword"
                                class="w-full pl-10 pr-10 py-2.5 bg-subtle border border-line rounded-lg text-sm text-ink focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                required autocomplete="new-password" placeholder="Confirm new password">
                            <x-icon name="eye-off" size="sm" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 cursor-pointer transition-colors" />
                        </div>
                        @error('confirmPassword')
                            <p class="mt-1.5 text-xs text-rose-500 flex items-center gap-1">
                                <x-icon name="alert-circle" size="sm" /> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-line mt-auto">
                    <x-ui.button type="submit" variant="primary" class="w-full sm:w-auto">
                        <x-icon name="key" size="sm" />
                        <span>Update Password</span>
                    </x-ui.button>
                </div>
            </form>
        </div>
    </div>
</div>
