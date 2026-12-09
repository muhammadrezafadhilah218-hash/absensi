<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ebf3ff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Absensi Glassy v24') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-sky-400/30 selection:text-sky-950">
        <div class="liquid-stage flex flex-col">
            <!-- Ambient Liquid Glass Orbs -->
            <div class="liquid-orbs" aria-hidden="true">
                <div class="liquid-orb liquid-orb-1"></div>
                <div class="liquid-orb liquid-orb-2"></div>
                <div class="liquid-orb liquid-orb-3"></div>
                <div class="liquid-orb liquid-orb-4"></div>
            </div>
            <div class="liquid-grid-overlay" aria-hidden="true"></div>

            <div class="relative z-10 flex-1 flex flex-col">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="glassy-header">
                        <div class="max-w-7xl mx-auto py-4 sm:py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
