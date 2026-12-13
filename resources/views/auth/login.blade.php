<x-guest-layout>
    @section('title', 'Login')

    <x-auth-card>
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-ink">Welcome back</h1>
            <p class="mt-1.5 text-sm text-ink-secondary">Sign in to access your NPSS dashboard</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800" role="alert">
                <div class="flex items-start gap-3">
                    <x-icon name="alert-circle" size="sm" class="text-danger mt-0.5" />
                    <div class="text-sm text-red-700 dark:text-red-300">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-ink-secondary mb-1.5">Email address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <x-icon name="mail" size="sm" class="text-slate-400" />
                    </div>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-subtle border border-line-strong rounded-xl text-ink placeholder-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-primary/30 focus:border-primary transition duration-200"
                        placeholder="you@domain.com" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-ink-secondary">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs font-medium text-primary hover:text-primary-hover transition-colors">
                            Forgot password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <x-icon name="lock" size="sm" class="text-slate-400" />
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="block w-full pl-10 pr-10 py-2.5 text-sm bg-subtle border border-line-strong rounded-xl text-ink placeholder-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-primary/30 focus:border-primary transition duration-200"
                        placeholder="••••••••" />
                    <button type="button" id="toggle-password"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-ink-muted hover:text-ink transition-colors focus:outline-none"
                        aria-label="Toggle password visibility">
                        <span id="eye-open-login"><x-icon name="eye" size="sm" /></span>
                        <span id="eye-closed-login" class="hidden"><x-icon name="eye-off" size="sm" /></span>
                    </button>
                </div>
            </div>

            <!-- Options -->
            <div class="flex items-center justify-between pt-0.5">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" name="remember" type="checkbox"
                        class="h-4 w-4 text-primary bg-subtle border-line-strong rounded focus:ring-primary/40">
                    <span class="ml-2 text-sm text-ink-secondary">Remember me</span>
                </label>

                <a href="{{ route('loginhelp') }}"
                    class="text-sm font-medium text-slate-500 hover:text-primary transition-colors">
                    Need help?
                </a>
            </div>

            <!-- Submit -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-3 px-4 border border-transparent rounded-xl shadow-sm hover:shadow-md text-sm font-semibold text-white bg-primary hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary dark:focus:ring-offset-slate-900 transition-all duration-200">
                    <span>Log in</span>
                    <x-icon name="arrow-right" size="xs" />
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="mt-6 pt-6 border-t border-line text-center">
                <p class="text-sm text-ink-secondary mb-3">New field officer or collector?</p>
                <a href="{{ route('register') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 border border-primary/30 rounded-xl text-sm font-semibold text-primary bg-primary/5 hover:bg-primary/10 hover:border-primary/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary/40 transition-all duration-200">
                    <x-icon name="user-plus" size="xs" />
                    <span>Create an Account</span>
                </a>
            </div>
        @endif
    </x-auth-card>

    <!-- Show/Hide Password Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open-login');
            const eyeClosed = document.getElementById('eye-closed-login');

            toggleBtn?.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeClosed.classList.toggle('hidden', !isPassword);
            });
        });
    </script>
</x-guest-layout>
