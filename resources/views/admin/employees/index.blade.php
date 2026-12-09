<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="glassy-badge-sky text-[11px] sm:text-xs">
                        <span class="stat-pulse-dot bg-sky-500"></span>
                        Manajemen Karyawan
                    </span>
                </div>
                <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight">
                    Data Anak Magang &amp; Statistik Absensi
                </h2>
            </div>

            <a href="{{ route('admin.employees.create') }}"
               class="glassy-btn-primary w-full sm:w-auto justify-center text-xs sm:text-sm whitespace-nowrap shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Anak Magang</span>
            </a>
        </div>
    </x-slot>

    <div class="py-5 sm:py-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">
            @if(session('success'))
                <div class="glassy-alert-success animate-glass-in text-xs sm:text-sm">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Animated Liquid Glass Summation Panel -->
            <div id="employee-stats-panel" class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 animate-glass-in space-y-4 sm:space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                            Statistik Penjumlahan Total Tepat Waktu &amp; Terlambat
                        </h3>
                        <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                            Akumulasi seluruh {{ $summaryStats['totalKaryawan'] ?? 0 }} anak magang (Batas jam masuk: <span class="font-bold text-sky-700">{{ $batasJamMasuk ?? '08:00:00' }}</span>)
                        </p>
                    </div>
                    <button
                        type="button"
                        onclick="window.replayGlassyStats(document.getElementById('employee-stats-section'))"
                        class="glassy-btn-ghost w-full sm:w-auto justify-center !py-2 !px-3.5 text-xs whitespace-nowrap shrink-0"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Putar Ulang Animasi</span>
                    </button>
                </div>

                <div id="employee-stats-section" class="space-y-4 sm:space-y-5">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4">
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500">Total Magang</span>
                            <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums"
                                 data-countup data-target="{{ $summaryStats['totalKaryawan'] ?? 0 }}">0</div>
                            <p class="mt-1 text-[11px] sm:text-xs text-slate-500">Karyawan aktif</p>
                        </div>

                        <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 border-emerald-300/60">
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-emerald-700">Tepat Waktu</span>
                            <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums"
                                 data-countup data-target="{{ $summaryStats['totalTepatWaktu'] ?? 0 }}" data-suffix=" hari">0 hari</div>
                            <p class="mt-1 text-[11px] sm:text-xs text-emerald-800/75">+10 pts ({{ $summaryStats['persenTepatWaktu'] ?? 0 }}%)</p>
                        </div>

                        <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 border-rose-300/60">
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-700">Terlambat</span>
                            <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-rose-700 tabular-nums"
                                 data-countup data-target="{{ $summaryStats['totalTerlambat'] ?? 0 }}" data-suffix=" hari">0 hari</div>
                            <p class="mt-1 text-[11px] sm:text-xs text-rose-800/75">-5 pts ({{ $summaryStats['persenTerlambat'] ?? 0 }}%)</p>
                        </div>

                        <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4 border-sky-300/70">
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-sky-800">Total Kehadiran</span>
                            <div class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-extrabold text-sky-800 tabular-nums"
                                 data-countup data-target="{{ $summaryStats['totalKehadiran'] ?? 0 }}" data-suffix=" hari">0 hari</div>
                            <p class="mt-1 text-[11px] sm:text-xs text-slate-600">
                                Skor: <span class="font-bold text-indigo-700 tabular-nums" data-countup data-target="{{ $summaryStats['totalScore'] ?? 0 }}">0</span> pts
                            </p>
                        </div>
                    </div>

                    <!-- Dual Stream Liquid Comparison Bar -->
                    <div class="glassy-subcard rounded-2xl p-3.5 sm:p-4">
                        <div class="flex flex-wrap items-center justify-between gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-bold mb-2">
                            <span class="text-emerald-700">
                                Tepat Waktu: {{ $summaryStats['totalTepatWaktu'] ?? 0 }} ({{ $summaryStats['persenTepatWaktu'] ?? 0 }}%)
                            </span>
                            <span class="text-slate-600 order-last sm:order-none w-full sm:w-auto text-center">
                                {{ $summaryStats['totalTepatWaktu'] ?? 0 }} + {{ $summaryStats['totalTerlambat'] ?? 0 }} = {{ $summaryStats['totalKehadiran'] ?? 0 }} Hari
                            </span>
                            <span class="text-rose-700">
                                Terlambat: {{ $summaryStats['totalTerlambat'] ?? 0 }} ({{ $summaryStats['persenTerlambat'] ?? 0 }}%)
                            </span>
                        </div>
                        <div class="liquid-progress-track h-3.5 sm:h-4 p-0.5 flex gap-0.5">
                            <div
                                class="liquid-bar-fill liquid-bar-emerald rounded-l-full {{ ($summaryStats['persenTerlambat'] ?? 0) == 0 ? 'rounded-r-full' : '' }}"
                                data-liquid-width="{{ $summaryStats['persenTepatWaktu'] ?? 0 }}%"
                            ></div>
                            <div
                                class="liquid-bar-fill liquid-bar-rose rounded-r-full {{ ($summaryStats['persenTepatWaktu'] ?? 0) == 0 ? 'rounded-l-full' : '' }}"
                                data-liquid-width="{{ $summaryStats['persenTerlambat'] ?? 0 }}%"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employee List Card -->
            <div class="glassy-card rounded-2xl sm:rounded-3xl p-4 sm:p-7 text-slate-800 animate-glass-in animate-glass-delay-2">
                <p class="text-[11px] sm:text-xs text-slate-600 mb-3 sm:mb-4 leading-relaxed">
                    Batas jam masuk: <span class="font-bold text-sky-700">{{ $batasJamMasuk ?? '08:00:00' }}</span>
                    — Dihitung per hari (<span class="text-emerald-700 font-semibold">+10 poin</span> tepat waktu, <span class="text-rose-700 font-semibold">-5 poin</span> terlambat, min. 0)
                </p>

                <!-- Mobile Android Card View -->
                <div class="md:hidden space-y-3">
                    @forelse($employees as $employee)
                        <div class="glassy-subcard rounded-2xl p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white text-xs font-bold flex items-center justify-center shadow-sm">
                                        {{ strtoupper(mb_substr($employee->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 truncate">{{ $employee->name }}</div>
                                        <div class="text-[11px] text-slate-500 truncate">{{ $employee->email }}</div>
                                    </div>
                                </div>
                                <span class="glassy-badge-indigo !text-[10px] !px-2.5 !py-0.5 shrink-0">{{ $employee->jabatan ?? '-' }}</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-xl bg-emerald-500/12 border border-emerald-400/25 px-2 py-2">
                                    <span class="block text-[10px] font-bold uppercase text-emerald-700">Tepat</span>
                                    <span class="text-xs font-extrabold text-emerald-800 tabular-nums" data-countup data-target="{{ $employee->tepat_waktu_hari ?? 0 }}" data-suffix=" hr" data-duration="900">
                                        {{ $employee->tepat_waktu_hari ?? 0 }} hr
                                    </span>
                                </div>
                                <div class="rounded-xl bg-rose-500/12 border border-rose-400/25 px-2 py-2">
                                    <span class="block text-[10px] font-bold uppercase text-rose-700">Telat</span>
                                    <span class="text-xs font-extrabold text-rose-800 tabular-nums" data-countup data-target="{{ $employee->terlambat_hari ?? 0 }}" data-suffix=" hr" data-duration="900">
                                        {{ $employee->terlambat_hari ?? 0 }} hr
                                    </span>
                                </div>
                                <div class="rounded-xl bg-sky-500/12 border border-sky-400/25 px-2 py-2">
                                    <span class="block text-[10px] font-bold uppercase text-sky-800">Score</span>
                                    <span class="text-xs font-extrabold text-sky-900 tabular-nums" data-countup data-target="{{ $employee->score ?? 0 }}" data-duration="950">
                                        {{ $employee->score ?? 0 }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <a href="{{ route('admin.employees.edit', $employee) }}"
                                   class="glassy-btn-ghost !min-h-[40px] !py-1.5 !text-xs text-sky-800 w-full justify-center">
                                    Edit
                                </a>
                                <form action="{{ route('admin.employees.destroy', $employee) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus data karyawan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full min-h-[40px] px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-400/35 text-rose-800 text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="glassy-subcard rounded-2xl p-6 text-center text-xs text-slate-500">
                            Belum ada data Anak Magang.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table View -->
                <div class="hidden md:block glassy-table-wrap overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="glassy-table-head">
                            <tr class="text-slate-600 uppercase text-xs tracking-wider">
                                <th class="px-5 py-3.5 text-left font-bold whitespace-nowrap">Nama</th>
                                <th class="px-5 py-3.5 text-left font-bold whitespace-nowrap">Email</th>
                                <th class="px-5 py-3.5 text-left font-bold whitespace-nowrap">Jabatan</th>
                                <th class="px-5 py-3.5 text-center font-bold whitespace-nowrap">Tepat Waktu</th>
                                <th class="px-5 py-3.5 text-center font-bold whitespace-nowrap">Terlambat</th>
                                <th class="px-5 py-3.5 text-center font-bold whitespace-nowrap">Score</th>
                                <th class="px-5 py-3.5 text-right font-bold whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/50">
                            @forelse($employees as $employee)
                                <tr class="glassy-table-row">
                                    <td class="px-5 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 shrink-0 rounded-xl bg-gradient-to-br from-sky-500 to-indigo-600 text-white text-xs font-bold flex items-center justify-center shadow-sm">
                                                {{ strtoupper(mb_substr($employee->name, 0, 1)) }}
                                            </span>
                                            <span>{{ $employee->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-slate-700 whitespace-nowrap">{{ $employee->email }}</td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="glassy-badge-indigo">{{ $employee->jabatan ?? '-' }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <span class="glassy-badge-emerald tabular-nums" data-countup data-target="{{ $employee->tepat_waktu_hari ?? 0 }}" data-suffix=" hari" data-duration="900">
                                            {{ $employee->tepat_waktu_hari ?? 0 }} hari
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <span class="glassy-badge-rose tabular-nums" data-countup data-target="{{ $employee->terlambat_hari ?? 0 }}" data-suffix=" hari" data-duration="900">
                                            {{ $employee->terlambat_hari ?? 0 }} hari
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <span class="glassy-badge-sky font-extrabold tabular-nums" data-countup data-target="{{ $employee->score ?? 0 }}" data-duration="950">
                                            {{ $employee->score ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.employees.edit', $employee) }}"
                                               class="glassy-btn-ghost !min-h-[36px] !px-3 !py-1.5 !text-xs text-sky-800">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.employees.destroy', $employee) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Hapus data karyawan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-400/35 text-rose-800 text-xs font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                        Belum ada data Anak Magang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 sm:mt-5 glassy-pagination">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
