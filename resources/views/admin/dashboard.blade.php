<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="glassy-badge-sky text-[11px] sm:text-xs">
                        <span class="stat-pulse-dot bg-sky-500"></span>
                        Live Monitoring
                    </span>
                </div>
                <h2 class="font-extrabold text-xl sm:text-2xl tracking-tight text-slate-900 leading-tight">
                    Admin Dashboard — Monitoring Kehadiran
                </h2>
            </div>

            <a href="{{ route('admin.employees.index') }}" class="glassy-btn-primary w-full sm:w-auto justify-center text-xs sm:text-sm shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Kelola Anak Magang</span>
            </a>
        </div>
    </x-slot>

    <div class="py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">

            <!-- KPI Cards (2x2 on Android Mobile, 4 cols on Desktop) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                <div class="glassy-card glassy-card-interactive rounded-2xl sm:rounded-3xl p-4 sm:p-6 animate-glass-in">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 leading-tight">Total Anak Magang</span>
                        <span class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl sm:rounded-2xl bg-sky-500/15 border border-sky-400/35 text-sky-700 flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums" data-countup data-target="{{ $totalKaryawan }}">0</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Terdaftar aktif</p>
                </div>

                <div class="glassy-card glassy-card-interactive rounded-2xl sm:rounded-3xl p-4 sm:p-6 animate-glass-in animate-glass-delay-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 leading-tight">Hadir Hari Ini</span>
                        <span class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl sm:rounded-2xl bg-indigo-500/15 border border-indigo-400/35 text-indigo-700 flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-extrabold text-indigo-700 tabular-nums" data-countup data-target="{{ $hadirHariIni }}">0</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">
                        Dari {{ $totalKaryawan }} karyawan
                    </p>
                </div>

                <div class="glassy-card glassy-card-interactive rounded-2xl sm:rounded-3xl p-4 sm:p-6 animate-glass-in animate-glass-delay-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-emerald-700 leading-tight">Total Tepat Waktu</span>
                        <span class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl sm:rounded-2xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-700 flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums" data-countup data-target="{{ $totalTepatWaktu }}" data-suffix=" hari">0 hari</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Masuk &le; {{ $batasJamMasuk ?? '08:00:00' }}</p>
                </div>

                <div class="glassy-card glassy-card-interactive rounded-2xl sm:rounded-3xl p-4 sm:p-6 animate-glass-in animate-glass-delay-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-700 leading-tight">Total Terlambat</span>
                        <span class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl sm:rounded-2xl bg-rose-500/20 border border-rose-400/40 text-rose-700 flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-extrabold text-rose-700 tabular-nums" data-countup data-target="{{ $totalTerlambat }}" data-suffix=" hari">0 hari</div>
                    <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Masuk &gt; {{ $batasJamMasuk ?? '08:00:00' }}</p>
                </div>
            </div>

            <!-- Interactive Liquid Glass Summation Statistics -->
            <div
                x-data="liquidStatsWidget({
                    initialMode: 'all',
                    all: {
                        onTime: {{ (int) $totalTepatWaktu }},
                        late: {{ (int) $totalTerlambat }},
                        total: {{ (int) $totalKehadiran }},
                        score: {{ (int) $totalScore }},
                    },
                    today: {
                        onTime: {{ (int) $tepatWaktuHariIni }},
                        late: {{ (int) $terlambatHariIni }},
                        total: {{ (int) $hadirHariIni }},
                        score: {{ (int) max(0, ($tepatWaktuHariIni * 10) - ($terlambatHariIni * 5)) }},
                    }
                })"
                class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-8 animate-glass-in animate-glass-delay-2"
            >
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5 sm:gap-4 mb-5 sm:mb-6">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="glassy-badge-indigo text-[11px] sm:text-xs">Akumulasi Statistik Kehadiran</span>
                        </div>
                        <h3 class="text-base sm:text-xl font-extrabold text-slate-900 leading-snug">
                            Penjumlahan Total Tepat Waktu &amp; Terlambat Karyawan
                        </h3>
                        <p class="text-[11px] sm:text-sm text-slate-600 mt-0.5">
                            Kalkulasi otomatis per hari kerja (batas masuk <span class="font-semibold text-sky-700">{{ $batasJamMasuk ?? '08:00:00' }}</span>).
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex-1 sm:flex-none grid grid-cols-2 sm:inline-flex p-1 rounded-2xl bg-white/55 border border-white/80 backdrop-blur-md shadow-inner">
                            <button
                                type="button"
                                @click="switchMode('all')"
                                :class="mode === 'all' ? 'bg-gradient-to-r from-sky-500 to-indigo-600 text-white shadow-md' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3 sm:px-3.5 py-2 sm:py-1.5 rounded-xl text-xs font-bold transition-all duration-200"
                            >
                                Keseluruhan
                            </button>
                            <button
                                type="button"
                                @click="switchMode('today')"
                                :class="mode === 'today' ? 'bg-gradient-to-r from-sky-500 to-indigo-600 text-white shadow-md' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3 sm:px-3.5 py-2 sm:py-1.5 rounded-xl text-xs font-bold transition-all duration-200"
                            >
                                Hari Ini
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="replay()"
                            class="glassy-btn-ghost !py-2 !px-3.5 text-xs w-full sm:w-auto"
                            title="Putar ulang animasi perhitungan"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Hitung Ulang</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-center">
                    <!-- Left: Animated Equation Breakdown -->
                    <div class="lg:col-span-8 space-y-4 sm:space-y-5">
                        <div class="grid grid-cols-12 sm:grid-cols-11 gap-2 sm:gap-3 items-center">
                            <!-- On Time Box -->
                            <div class="col-span-5 sm:col-span-3 glassy-subcard rounded-2xl p-3 sm:p-4 border-emerald-300/60">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-emerald-700">Tepat Waktu</span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                </div>
                                <div class="text-xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums" x-text="displayOnTime.toLocaleString('id-ID')">0</div>
                                <div class="mt-0.5 sm:mt-1 text-[11px] sm:text-xs font-semibold text-emerald-800/80" x-text="onTimePct + '%'">0%</div>
                            </div>

                            <!-- Plus Operator -->
                            <div class="col-span-2 sm:col-span-1 flex justify-center">
                                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full glassy-subcard flex items-center justify-center text-sm sm:text-base font-extrabold text-slate-700">
                                    +
                                </span>
                            </div>

                            <!-- Late Box -->
                            <div class="col-span-5 sm:col-span-3 glassy-subcard rounded-2xl p-3 sm:p-4 border-rose-300/60">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-rose-700">Terlambat</span>
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                </div>
                                <div class="text-xl sm:text-3xl font-extrabold text-rose-700 tabular-nums" x-text="displayLate.toLocaleString('id-ID')">0</div>
                                <div class="mt-0.5 sm:mt-1 text-[11px] sm:text-xs font-semibold text-rose-800/80" x-text="latePct + '%'">0%</div>
                            </div>

                            <!-- Equals Operator -->
                            <div class="col-span-2 sm:col-span-1 flex justify-center">
                                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full glassy-subcard flex items-center justify-center text-sm sm:text-base font-extrabold text-slate-700">
                                    =
                                </span>
                            </div>

                            <!-- Sum Total Box -->
                            <div class="col-span-10 sm:col-span-3 glassy-subcard rounded-2xl p-3.5 sm:p-4 border-sky-300/70 bg-gradient-to-br from-sky-50/70 to-indigo-50/60 flex sm:block items-center justify-between">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-0.5 sm:mb-1">
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-sky-800">Total Absen</span>
                                        <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                    </div>
                                    <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums" x-text="displayTotal.toLocaleString('id-ID')">0</div>
                                </div>
                                <div class="sm:mt-1 text-xs font-semibold text-sky-800/80 text-right sm:text-left">
                                    Skor: <span class="font-bold text-indigo-700" x-text="displayScore.toLocaleString('id-ID')">0</span> pts
                                </div>
                            </div>
                        </div>

                        <!-- Dual Liquid Progress Capsule -->
                        <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 space-y-2.5 sm:space-y-3">
                            <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs font-bold">
                                <span class="inline-flex items-center gap-1.5 text-emerald-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-sm"></span>
                                    Tepat Waktu (<span x-text="onTimePct + '%'">0%</span>)
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-rose-700">
                                    Terlambat (<span x-text="latePct + '%'">0%</span>)
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shadow-sm"></span>
                                </span>
                            </div>

                            <div class="liquid-progress-track h-4 sm:h-5 p-0.5 flex gap-0.5">
                                <div
                                    class="liquid-bar-fill liquid-bar-emerald rounded-l-full"
                                    :class="latePct === 0 ? 'rounded-r-full' : ''"
                                    :style="`width: ${onTimePct}%`"
                                ></div>
                                <div
                                    class="liquid-bar-fill liquid-bar-rose rounded-r-full"
                                    :class="onTimePct === 0 ? 'rounded-l-full' : ''"
                                    :style="`width: ${latePct}%`"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Animated Liquid SVG Donut Ring -->
                    <div class="lg:col-span-4 flex flex-row lg:flex-col items-center justify-center gap-4 lg:gap-0 glassy-subcard rounded-2xl sm:rounded-3xl p-4 sm:p-6">
                        <div class="relative w-28 h-28 sm:w-40 sm:h-40 shrink-0 flex items-center justify-center">
                            <svg class="w-28 h-28 sm:w-40 sm:h-40 -rotate-90" viewBox="0 0 110 110">
                                <defs>
                                    <linearGradient id="emeraldRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#10b981"/>
                                        <stop offset="100%" stop-color="#2dd4bf"/>
                                    </linearGradient>
                                    <linearGradient id="roseRingGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#f43f5e"/>
                                        <stop offset="100%" stop-color="#fb7185"/>
                                    </linearGradient>
                                </defs>
                                <circle cx="55" cy="55" r="45" fill="none" stroke="rgba(148,163,184,0.22)" stroke-width="11"/>
                                <circle
                                    cx="55" cy="55" r="45"
                                    fill="none"
                                    stroke="url(#roseRingGrad)"
                                    stroke-width="11"
                                    stroke-linecap="round"
                                    stroke-dasharray="282.74"
                                    :stroke-dashoffset="displayTotal > 0 ? 0 : 282.74"
                                    class="liquid-ring-arc"
                                />
                                <circle
                                    cx="55" cy="55" r="45"
                                    fill="none"
                                    stroke="url(#emeraldRingGrad)"
                                    stroke-width="11"
                                    stroke-linecap="round"
                                    stroke-dasharray="282.74"
                                    :stroke-dashoffset="ringOffset(282.74)"
                                    class="liquid-ring-arc"
                                />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-lg sm:text-2xl font-extrabold text-slate-900 tabular-nums" x-text="onTimePct + '%'">0%</span>
                                <span class="text-[9px] sm:text-[11px] font-bold uppercase tracking-wider text-emerald-700">Tepat Waktu</span>
                            </div>
                        </div>
                        <p class="lg:mt-3 text-xs text-left lg:text-center text-slate-600 leading-relaxed">
                            Rasio ketepatan waktu dari total <span class="font-bold text-slate-900" x-text="displayTotal">0</span> catatan masuk.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Attendance History -->
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 animate-glass-in animate-glass-delay-3">
                <div class="flex items-center justify-between gap-2 mb-4 sm:mb-5">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Log Kehadiran Anak Magang</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500">Rekam waktu absensi masuk dan pulang terbaru</p>
                    </div>
                    <span class="glassy-badge-sky shrink-0">
                        {{ $riwayatAbsensi->total() }} Log
                    </span>
                </div>

                <!-- Mobile Android Card View -->
                <div class="md:hidden space-y-3">
                    @forelse($riwayatAbsensi as $data)
                        <div class="glassy-subcard rounded-2xl p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 shrink-0 rounded-xl bg-gradient-to-br from-sky-500/85 to-indigo-600/85 text-white text-xs font-bold flex items-center justify-center shadow-sm">
                                        {{ strtoupper(mb_substr($data->user?->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 truncate">{{ $data->user?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d M Y') }}</div>
                                    </div>
                                </div>

                                @if($data->status === 'Hadir')
                                    <span class="glassy-badge-emerald shrink-0 !text-[11px]">{{ $data->status }}</span>
                                @else
                                    <span class="glassy-badge-rose shrink-0 !text-[11px]">{{ $data->status }}</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/50 text-xs">
                                <div class="rounded-xl bg-white/50 px-2.5 py-1.5">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Masuk</span>
                                    <span class="font-mono font-semibold text-slate-800">{{ $data->jam_masuk ?? '-' }}</span>
                                </div>
                                <div class="rounded-xl bg-white/50 px-2.5 py-1.5">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Pulang</span>
                                    <span class="font-mono font-semibold text-slate-800">{{ $data->jam_pulang ?? 'Belum Pulang' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="glassy-subcard rounded-2xl p-6 text-center text-xs text-slate-500">
                            Belum ada data kehadiran karyawan.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table View -->
                <div class="hidden md:block glassy-table-wrap">
                    <table class="min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="glassy-table-head">
                            <tr class="text-slate-600 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3.5 text-left font-bold">Nama Karyawan</th>
                                <th class="px-6 py-3.5 text-left font-bold">Tanggal</th>
                                <th class="px-6 py-3.5 text-left font-bold">Jam Masuk</th>
                                <th class="px-6 py-3.5 text-left font-bold">Jam Pulang</th>
                                <th class="px-6 py-3.5 text-left font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/50">
                            @forelse($riwayatAbsensi as $data)
                                <tr class="glassy-table-row">
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-sky-500/80 to-indigo-600/80 text-white text-xs font-bold flex items-center justify-center shadow-sm">
                                                {{ strtoupper(mb_substr($data->user?->name ?? 'U', 0, 1)) }}
                                            </span>
                                            <span>{{ $data->user?->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-800">{{ $data->jam_masuk ?? '-' }}</td>
                                    <td class="px-6 py-4 font-mono text-xs text-slate-700">
                                        @if($data->jam_pulang)
                                            {{ $data->jam_pulang }}
                                        @else
                                            <span class="glassy-badge-amber">Belum Pulang</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($data->status === 'Hadir')
                                            <span class="glassy-badge-emerald">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                {{ $data->status }}
                                            </span>
                                        @else
                                            <span class="glassy-badge-rose">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                {{ $data->status }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada data kehadiran karyawan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 sm:mt-5 glassy-pagination">
                    {{ $riwayatAbsensi->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
