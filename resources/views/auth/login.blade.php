<x-guest-layout>
    @section('title', 'Login')

    <x-auth-card>
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Welcome back</h1>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">Sign in to access your NPSS dashboard</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800" role="alert">
                <div class="flex items-start gap-3">
                    <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400 mt-0.5"></i>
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
                <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Email address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-slate-400 text-sm"></i>
                    </div>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username"
                        class="block w-full pl-10 pr-3.5 py-2.5 text-sm bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-primary/30 focus:border-primary transition duration-200"
                        placeholder="you@domain.com" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-xs font-medium text-primary hover:text-primary-hover transition-colors">
                            Forgot password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-slate-400 text-sm"></i>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="block w-full pl-10 pr-10 py-2.5 text-sm bg-slate-50 dark:bg-slate-800/60 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-primary/30 focus:border-primary transition duration-200"
                        placeholder="••••••••" />
                    <button type="button" id="toggle-password"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors focus:outline-none"
                        aria-label="Toggle password visibility">
                        <i class="fas fa-eye text-sm" id="toggle-password-icon"></i>
                    </button>
                </div>
            </div>

            <!-- Options -->
            <div class="flex items-center justify-between pt-0.5">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" name="remember" type="checkbox"
                        class="h-4 w-4 text-primary bg-slate-50 dark:bg-slate-800 border-slate-300 dark:border-slate-700 rounded focus:ring-primary/40">
                    <span class="ml-2 text-sm text-slate-600 dark:text-slate-300">Remember me</span>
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
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="mt-6 pt-6 border-t border-slate-200/80 dark:border-slate-800 text-center">
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-3">New field officer or collector?</p>
                <a href="{{ route('register') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 border border-primary/30 rounded-xl text-sm font-semibold text-primary bg-primary/5 hover:bg-primary/10 hover:border-primary/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary/40 transition-all duration-200">
                    <i class="fas fa-user-plus text-xs"></i>
                    <span>Create an Account</span>
                </a>
            </div>
        @endif
    </x-auth-card>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- Show/Hide Password Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('toggle-password-icon');

            toggleBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
        });
    </script>
</x-guest-layout>
