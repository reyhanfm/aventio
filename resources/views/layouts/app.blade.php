<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="winter">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Aventio') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-base-200">
        <x-toast />
        <x-confirm-modal />

        <div class="drawer lg:drawer-open">
            <input id="app-drawer" type="checkbox" class="drawer-toggle" />

            <div class="drawer-content flex flex-col min-h-screen">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <div class="bg-base-100/70 backdrop-blur border-b border-base-300/60">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="max-w-7xl mx-auto animate-fade-in-up">
                        {{ $slot }}
                    </div>
                </main>
            </div>

            <div class="drawer-side z-40">
                <label for="app-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

                <aside class="w-72 min-h-full bg-base-100 border-r border-base-300/60 flex flex-col">
                    <!-- Brand -->
                    <div class="p-5 flex items-center gap-3 border-b border-base-300/60 bg-gradient-to-br from-info/15 to-transparent">
                        <span class="text-3xl leading-none">❄️</span>
                        <div>
                            <p class="font-bold text-lg leading-none tracking-tight">Aventio</p>
                            <p class="text-xs text-base-content/50 mt-1">Winter Console</p>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4">
                        <x-dynamic-sidebar />
                    </div>

                    <div class="p-4 border-t border-base-300/60 text-xs text-base-content/40 flex items-center justify-between">
                        <span>© {{ date('Y') }} Aventio</span>
                        <span>❄</span>
                    </div>
                </aside>
            </div>
        </div>
    </body>
</html>
