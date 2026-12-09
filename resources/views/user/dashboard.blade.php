<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <span class="glassy-badge-sky text-[11px] sm:text-xs mb-1">
                    <span class="stat-pulse-dot bg-sky-500"></span>
                    Portal Kehadiran
                </span>
                <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight">
                    Dashboard Absensi Anak Magang
                </h2>
            </div>
            <span class="glassy-badge-indigo self-start sm:self-auto text-[11px] sm:text-xs">
                Batas Masuk: {{ $batasJamMasuk ?? '08:00:00' }}
            </span>
        </div>
    </x-slot>

    <div class="py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">

            <!-- Notifikasi -->
            @if(session('success'))
                <div class="glassy-alert-success animate-glass-in text-xs sm:text-sm">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="glassy-alert-error animate-glass-in text-xs sm:text-sm">
                    <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Hero Check-in / Check-out Card -->
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-8 animate-glass-in"
                 x-data="{
                    nowTime: '',
                    init() {
                        const update = () => {
                            const d = new Date();
                            this.nowTime = d.toLocaleTimeString('id-ID', { hour12: false });
                        };
                        update();
                        setInterval(update, 1000);
                    }
                 }">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-6">
                    <div>
                        <p class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sky-700 mb-0.5 sm:mb-1">Kehadiran Hari Ini</p>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">Halo, {{ Auth::user()->name }}!</h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5 sm:mt-1">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </p>

                        <div class="mt-3 sm:mt-4 flex flex-wrap items-center gap-2">
                            @if($absenHariIni)
                                <span class="glassy-badge-emerald !text-[11px] sm:!text-xs">
                                    Masuk: {{ $absenHariIni->jam_masuk }}
                                </span>
                                <span class="{{ $absenHariIni->status === 'Hadir' ? 'glassy-badge-sky' : 'glassy-badge-rose' }} !text-[11px] sm:!text-xs">
                                    Status: {{ $absenHariIni->status }}
                                </span>
                                @if($absenHariIni->jam_pulang)
                                    <span class="glassy-badge-indigo !text-[11px] sm:!text-xs">
                                        Pulang: {{ $absenHariIni->jam_pulang }}
                                    </span>
                                @endif
                            @else
                                <span class="glassy-badge-amber !text-[11px] sm:!text-xs">
                                    Belum melakukan absen masuk hari ini
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                        <div class="glassy-subcard rounded-2xl px-4 py-2.5 sm:px-5 sm:py-3 flex sm:block items-center justify-between text-center">
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-500">Waktu Sekarang</span>
                            <span class="font-mono text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums" x-text="nowTime">--:--:--</span>
                        </div>

                        <div class="grid grid-cols-2 sm:flex gap-2.5 sm:gap-3">
                            <form action="{{ route('absen.masuk') }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit"
                                    class="glassy-btn-emerald w-full sm:w-auto !px-3.5 sm:!px-5 !py-3 text-xs sm:text-sm"
                                    {{ $absenHariIni ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Absen Masuk</span>
                                </button>
                            </form>

                            <form action="{{ route('absen.pulang') }}" method="POST" class="w-full sm:w-auto">
                                @csrf
                                <button type="submit"
                                    class="glassy-btn-rose w-full sm:w-auto !px-3.5 sm:!px-5 !py-3 text-xs sm:text-sm"
                                    {{ (!$absenHariIni || $absenHariIni->jam_pulang) ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Absen Pulang</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personal Animated Punctuality Summation -->
            @php
                $totalUser = (int) ($totalAbsenUser ?? 0);
                $onTimeUser = (int) ($totalTepatWaktuUser ?? 0);
                $lateUser = (int) ($totalTerlambatUser ?? 0);
                $pctOnTime = $totalUser > 0 ? round(($onTimeUser / $totalUser) * 100, 1) : 0;
                $pctLate = $totalUser > 0 ? round(($lateUser / $totalUser) * 100, 1) : 0;
            @endphp
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 animate-glass-in animate-glass-delay-1 space-y-4 sm:space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Statistik Kedisiplinan Anda</h3>
                        <p class="text-[11px] sm:text-xs text-slate-600">Penjumlahan total kehadiran tepat waktu &amp; terlambat Anda</p>
                    </div>
                    <span class="glassy-badge-sky self-start sm:self-auto text-xs">
                        Skor Disiplin: <strong class="ms-1 tabular-nums" data-countup data-target="{{ $scoreUser ?? 0 }}">0</strong> pts
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                    <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 border-emerald-300/60">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-emerald-700">Tepat Waktu</span>
                        <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums"
                             data-countup data-target="{{ $onTimeUser }}" data-suffix=" hari">0 hari</div>
                        <p class="mt-1 text-[11px] sm:text-xs text-emerald-800/75">{{ $pctOnTime }}%</p>
                    </div>

                    <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 border-rose-300/60">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-700">Terlambat</span>
                        <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-rose-700 tabular-nums"
                             data-countup data-target="{{ $lateUser }}" data-suffix=" hari">0 hari</div>
                        <p class="mt-1 text-[11px] sm:text-xs text-rose-800/75">{{ $pctLate }}%</p>
                    </div>

                    <div class="col-span-2 sm:col-span-1 glassy-subcard rounded-2xl p-3.5 sm:p-4 border-sky-300/70 flex sm:block items-center justify-between">
                        <div>
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-sky-800">Total Hadir (Penjumlahan)</span>
                            <div class="mt-1 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums"
                                 data-countup data-target="{{ $totalUser }}" data-suffix=" hari">0 hari</div>
                        </div>
                        <p class="sm:mt-1 text-[11px] sm:text-xs text-slate-600 font-semibold">{{ $onTimeUser }} + {{ $lateUser }} = {{ $totalUser }} hari</p>
                    </div>
                </div>

                <div class="liquid-progress-track h-3.5 sm:h-4 p-0.5 flex gap-0.5">
                    <div class="liquid-bar-fill liquid-bar-emerald rounded-l-full {{ $pctLate == 0 ? 'rounded-r-full' : '' }}"
                         data-liquid-width="{{ $pctOnTime }}%"></div>
                    <div class="liquid-bar-fill liquid-bar-rose rounded-r-full {{ $pctOnTime == 0 ? 'rounded-l-full' : '' }}"
                         data-liquid-width="{{ $pctLate }}%"></div>
                </div>
            </div>

            <!-- Riwayat Absensi User -->
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 animate-glass-in animate-glass-delay-2">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 mb-3 sm:mb-4">Riwayat Kehadiran Anda</h3>

                <!-- Mobile Android Card List -->
                <div class="md:hidden space-y-2.5">
                    @forelse($riwayatUser as $absen)
                        <div class="glassy-subcard rounded-2xl p-3.5 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-slate-900">
                                    {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                </span>
                                @if($absen->status === 'Hadir')
                                    <span class="glassy-badge-emerald !text-[11px]">{{ $absen->status }}</span>
                                @else
                                    <span class="glassy-badge-rose !text-[11px]">{{ $absen->status }}</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-1.5 border-t border-slate-200/50 text-xs">
                                <div class="rounded-xl bg-white/50 px-2.5 py-1.5">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Masuk</span>
                                    <span class="font-mono font-semibold text-slate-800">{{ $absen->jam_masuk ?? '-' }}</span>
                                </div>
                                <div class="rounded-xl bg-white/50 px-2.5 py-1.5">
                                    <span class="block text-[10px] font-bold uppercase text-slate-500">Pulang</span>
                                    <span class="font-mono font-semibold text-slate-800">{{ $absen->jam_pulang ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="glassy-subcard rounded-2xl p-6 text-center text-xs text-slate-500">
                            Belum ada riwayat kehadiran.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table -->
                <div class="hidden md:block glassy-table-wrap">
                    <table class="min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="glassy-table-head">
                            <tr class="text-slate-600 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3.5 text-left font-bold">Tanggal</th>
                                <th class="px-6 py-3.5 text-left font-bold">Jam Masuk</th>
                                <th class="px-6 py-3.5 text-left font-bold">Jam Pulang</th>
                                <th class="px-6 py-3.5 text-left font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/50">
                            @forelse($riwayatUser as $absen)
                                <tr class="glassy-table-row">
                                    <td class="px-6 py-4 font-medium text-slate-900">
                                        {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-800">{{ $absen->jam_masuk ?? '-' }}</td>
                                    <td class="px-6 py-4 font-mono text-xs text-slate-700">{{ $absen->jam_pulang ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        @if($absen->status === 'Hadir')
                                            <span class="glassy-badge-emerald">{{ $absen->status }}</span>
                                        @else
                                            <span class="glassy-badge-rose">{{ $absen->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada riwayat kehadiran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 sm:mt-5 glassy-pagination">
                    {{ $riwayatUser->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
