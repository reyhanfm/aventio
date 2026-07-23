<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="winter">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Aventio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <x-toast />

        <div class="min-h-screen flex flex-col items-center justify-center bg-base-200 relative overflow-hidden px-4 py-10">
            <!-- Decorative background -->
            <div class="absolute inset-0 bg-gradient-to-br from-info/10 via-base-200 to-primary/10"></div>
            <div class="absolute -top-16 -right-10 text-[10rem] opacity-10 select-none">❄️</div>
            <div class="absolute bottom-10 -left-10 text-8xl opacity-10 select-none">❄️</div>

            <div class="relative w-full sm:max-w-md animate-fade-in-up">
                <div class="flex flex-col items-center gap-2 mb-6">
                    <span class="text-4xl">❄️</span>
                    <span class="font-bold text-xl tracking-tight text-base-content">Aventio</span>
                    <span class="text-xs text-base-content/50">Winter Console</span>
                </div>

                <div class="bg-base-100 border border-base-300/60 shadow-xl rounded-2xl px-6 py-8 sm:px-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
