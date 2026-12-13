<x-guest-layout>
    @section('title', 'Register')

    <x-auth-card>
        <!-- Header -->
        <div class="mb-4 text-center">
            <h1 class="text-2xl font-bold tracking-tight text-ink">Create an account</h1>
            <p class="pt-0 text-sm text-ink-secondary">
                Please fill in your details to register for a new account.
            </p>
        </div>

        {{-- ✅ Show All Validation Errors (Top Alert Box) --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <x-icon name="alert-circle" size="sm" class="text-danger" />
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Please fix the following errors
                        </h3>
                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
            @csrf
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-ink-secondary mb-1.5">Full
                    Name</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icon name="user" size="sm" class="text-slate-400 group-focus-within:text-primary transition-colors" />
                    </div>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        class="block w-full pl-10 pr-3 py-2.5 text-sm bg-subtle border border-line-strong rounded-lg text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition duration-300"
                        placeholder="John Doe" />
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-ink-secondary mb-1.5">Email
                    address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icon name="mail" size="sm" class="text-slate-400 group-focus-within:text-primary transition-colors" />
                    </div>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        class="block w-full pl-10 pr-3 py-2.5 text-sm bg-subtle border border-line-strong rounded-lg text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition duration-300"
                        placeholder="you@example.com" />
                </div>
            </div>

            <!-- Password Tips -->
            <div
                class="p-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 flex items-start">
                <x-icon name="info" size="sm" class="mt-0.5 text-info mr-2" />
                <p class="text-xs font-medium text-blue-800 dark:text-blue-200">Password must be at least 5 characters
                    long.</p>
            </div>

            <!-- Password -->
            <div>
                <label for="password"
                    class="block text-sm font-medium text-ink-secondary mb-1.5">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icon name="lock" size="sm" class="text-slate-400 group-focus-within:text-primary transition-colors" />
                    </div>
                    <input id="password" name="password" type="password" required
                        class="block w-full pl-10 pr-10 py-2.5 text-sm bg-subtle border border-line-strong rounded-lg text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition duration-300"
                        placeholder="Create a password" />
                    <button type="button"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-muted hover:text-ink transition-colors focus:outline-none toggle-password"
                        data-target="password" aria-label="Toggle password visibility">
                        <span class="eye-open"><x-icon name="eye" size="sm" /></span>
                        <span class="eye-closed hidden"><x-icon name="eye-off" size="sm" /></span>
                    </button>
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="confirmPassword"
                    class="block text-sm font-medium text-ink-secondary mb-1.5">Confirm Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icon name="shield-check" size="sm" class="text-slate-400 group-focus-within:text-primary transition-colors" />
                    </div>
                    <input id="confirmPassword" name="confirmPassword" type="password" required
                        class="block w-full pl-10 pr-10 py-2.5 text-sm bg-subtle border border-line-strong rounded-lg text-ink placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition duration-300"
                        placeholder="Confirm your password" />
                    <button type="button"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-muted hover:text-ink transition-colors focus:outline-none toggle-password"
                        data-target="confirmPassword" aria-label="Toggle confirm password visibility">
                        <span class="eye-open"><x-icon name="eye" size="sm" /></span>
                        <span class="eye-closed hidden"><x-icon name="eye-off" size="sm" /></span>
                    </button>
                </div>
            </div>

            <!-- Submit & Login -->
            <div class="space-y-4 pt-2">
                <button type="submit"
                    class="w-full flex justify-center items-center h-11 px-4 rounded-ds-md shadow-ds-xs text-sm font-semibold text-ink-inverse bg-primary hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-primary/40 transition-colors duration-150">
                    Create Account
                </button>

                <div class="relative py-2">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-line"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-4 bg-surface text-ink-secondary">Already have an account?</span>
                    </div>
                </div>

                <a href="{{ route('login') }}"
                    class="w-full flex justify-center items-center h-10 px-4 border border-line-strong rounded-ds-md text-sm font-semibold text-ink bg-surface hover:bg-subtle transition-colors duration-150">
                    Back to Sign In
                </a>
            </div>
        </form>
    </x-auth-card>

    <!-- Show/Hide Password Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-password').forEach(button => {
                const inputId = button.getAttribute('data-target');
                const input = document.getElementById(inputId);
                const eyeOpen = button.querySelector('.eye-open');
                const eyeClosed = button.querySelector('.eye-closed');

                button.addEventListener('click', () => {
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeOpen.classList.toggle('hidden', isPassword);
                    eyeClosed.classList.toggle('hidden', !isPassword);
                });
            });
        });
    </script>
</x-guest-layout>
