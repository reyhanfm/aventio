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
        {{-- All create/edit modals from every page render here via @push('modals'),
             as direct siblings of body — not nested inside the drawer/header/sidebar
             structure. This guarantees the modal overlay covers the *entire* viewport
             (header + sidebar included), not just the main content area. --}}
        @stack('modals')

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
                    {{-- IMPORTANT: keep this wrapper's entrance animation transform-free.
                         Any `transform` here (even a no-op left behind by
                         animation-fill-mode:both) turns this div into a CSS containing
                         block for descendant `position: fixed` elements — which breaks
                         every modal on the page (they'd render clipped to this content
                         area instead of covering the full viewport). Use animate-fade-in
                         (opacity only), never animate-fade-in-up, on this element. --}}
                    <div class="max-w-7xl mx-auto animate-fade-in">
                        {{ $slot }}
                    </div>
                </main>
            </div>

            <div class="drawer-side z-40">
                <label for="app-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

                <aside class="w-72 min-h-full bg-slate-900 text-slate-300 flex flex-col">
                    <!-- Brand -->
                    <div class="h-16 px-5 flex items-center gap-3 border-b border-white/10 shrink-0">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-info flex items-center justify-center text-lg shadow-lg shadow-primary/30 shrink-0">❄️</span>
                        <div class="min-w-0">
                            <p class="font-bold text-base leading-none tracking-tight text-white">Aventio</p>
                            <p class="text-[11px] text-slate-400 mt-1.5">Winter Console</p>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto px-3 py-4">
                        <x-dynamic-sidebar />
                    </div>

                    <div class="p-4 border-t border-white/10 text-[11px] text-slate-500 flex items-center justify-between shrink-0">
                        <span>© {{ date('Y') }} Aventio</span>
                        <span>❄</span>
                    </div>
                </aside>
            </div>
        </div>
    </body>
</html>
