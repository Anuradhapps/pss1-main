<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/LOGO.ico') }}" />
    <title>@yield('title', 'Welcome') - {{ config('app.name', 'NPSS') }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">

    <script>
        // Force light mode for auth pages as requested
        document.documentElement.classList.remove('dark');
    </script>

    <!-- Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-800 bg-slate-50 font-sans antialiased transition-colors duration-300">

    <div class="font-sans antialiased">
        {{ $slot }}
    </div>
</body>

</html>
