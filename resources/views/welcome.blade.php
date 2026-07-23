<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="winter">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Aventio') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center bg-base-200 relative overflow-hidden px-4">
            <div class="absolute inset-0 bg-gradient-to-br from-info/10 via-base-200 to-primary/10"></div>
            <div class="absolute -top-16 -right-10 text-[12rem] opacity-10 select-none">❄️</div>
            <div class="absolute bottom-10 -left-10 text-9xl opacity-10 select-none">❄️</div>

            <div class="relative text-center animate-fade-in-up max-w-md">
                <span class="text-6xl">❄️</span>
                <h1 class="text-3xl font-bold mt-4 text-base-content">Aventio</h1>
                <p class="text-base-content/60 mt-2">Winter Console &mdash; kelola user, role, permission, dan menu sistem dari satu tempat.</p>

                <div class="flex items-center justify-center gap-3 mt-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-ghost">Daftar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>
