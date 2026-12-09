<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ebf3ff">

        <title>{{ config('app.name', 'Sistem Absensi Glassy v24') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-900 selection:bg-sky-400/30">
        <div class="liquid-stage flex flex-col justify-between p-4 sm:p-6 lg:p-10">
            <div class="liquid-orbs" aria-hidden="true">
                <div class="liquid-orb liquid-orb-1"></div>
                <div class="liquid-orb liquid-orb-2"></div>
                <div class="liquid-orb liquid-orb-3"></div>
                <div class="liquid-orb liquid-orb-4"></div>
            </div>
            <div class="liquid-grid-overlay" aria-hidden="true"></div>

            <header class="relative z-10 max-w-6xl w-full mx-auto flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <div class="glassy-card w-11 h-11 rounded-2xl flex items-center justify-center">
                        <x-application-logo class="w-7 h-7" />
                    </div>
                    <div>
                        <span class="block text-base font-extrabold text-slate-900 leading-none">{{ config('app.name', 'Absensi') }}</span>
                    </div>
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="glassy-btn-primary">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="glassy-btn-ghost">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="glassy-btn-primary">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="relative z-10 max-w-6xl w-full mx-auto my-8 sm:my-12 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
                <div class="lg:col-span-7 space-y-4 sm:space-y-6 animate-glass-in">
                    <span class="glassy-badge-sky text-[11px] sm:text-xs">
                        <span class="stat-pulse-dot bg-sky-500"></span>
                        Next-Gen Attendance Experience
                    </span>

                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.14]">
                        Monitoring Absensi Modern dengan Sentuhan
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 max-w-xl leading-relaxed">
                        Pantau kehadiran harian anak magang dan karyawan, hitung akumulasi tepat waktu &amp; keterlambatan secara otomatis, dan nikmati statistik animasi real-time yang jernih.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="glassy-btn-primary w-full sm:w-auto !px-6 !py-3">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="glassy-btn-primary w-full sm:w-auto !px-6 !py-3">
                                Masuk Sekarang
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="glassy-btn-ghost w-full sm:w-auto !px-6 !py-3">
                                    Daftar Akun
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <div class="lg:col-span-5 animate-glass-in animate-glass-delay-2">
                    <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 space-y-4 sm:space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Preview Statistik Live</span>
                            <span class="glassy-badge-emerald">Real-time</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="glassy-subcard rounded-2xl p-4">
                                <span class="text-[11px] font-bold uppercase text-emerald-700">Tepat Waktu</span>
                                <div class="mt-1 text-2xl font-extrabold text-emerald-700 tabular-nums" data-countup data-target="92" data-suffix="%">0%</div>
                            </div>
                            <div class="glassy-subcard rounded-2xl p-4">
                                <span class="text-[11px] font-bold uppercase text-rose-700">Terlambat</span>
                                <div class="mt-1 text-2xl font-extrabold text-rose-700 tabular-nums" data-countup data-target="8" data-suffix="%">0%</div>
                            </div>
                        </div>

                        <div class="liquid-progress-track h-4 p-0.5 flex gap-0.5">
                            <div class="liquid-bar-fill liquid-bar-emerald rounded-l-full" data-liquid-width="92%"></div>
                            <div class="liquid-bar-fill liquid-bar-rose rounded-r-full" data-liquid-width="8%"></div>
                        </div>

                        <p class="text-xs text-slate-600">
                            Penjumlahan otomatis poin kedisiplinan (<span class="font-semibold text-emerald-700">+10 tepat waktu</span>, <span class="font-semibold text-rose-700">-5 terlambat</span>).
                        </p>
                    </div>
                </div>
            </main>

            <footer class="relative z-10 max-w-6xl w-full mx-auto text-center sm:text-left text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'Sistem Absensi') }}
            </footer>
        </div>
    </body>
</html>
