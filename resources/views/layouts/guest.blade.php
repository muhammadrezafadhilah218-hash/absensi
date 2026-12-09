<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ebf3ff">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Absensi Magang</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased selection:bg-sky-400/30">
        <div class="liquid-stage flex flex-col justify-center items-center px-3.5 py-6 sm:px-4 sm:py-12">
            <!-- Ambient Liquid Glass Orbs -->
            <div class="liquid-orbs" aria-hidden="true">
                <div class="liquid-orb liquid-orb-1"></div>
                <div class="liquid-orb liquid-orb-2"></div>
                <div class="liquid-orb liquid-orb-3"></div>
                <div class="liquid-orb liquid-orb-4"></div>
            </div>
            <div class="liquid-grid-overlay" aria-hidden="true"></div>

            <div class="relative z-10 w-full sm:max-w-md flex flex-col items-center animate-glass-in">
                <a href="/" class="group flex flex-col items-center gap-2.5 mb-6">
                    <div class="glassy-card w-16 h-16 rounded-2xl flex items-center justify-center group-hover:scale-105 transition-transform duration-300">
                        <x-application-logo class="w-10 h-10" />
                    </div>
                    <div class="text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold tracking-wider uppercase bg-white/60 border border-white/80 text-sky-800 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                            Portal Kehadiran
                        </span>
                        <h1 class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900">
                            Absensi Magang
                        </h1>
                    </div>
                </a>

                <div class="w-full glassy-card-strong rounded-3xl px-6 py-7 sm:px-8 sm:py-8 overflow-hidden">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>