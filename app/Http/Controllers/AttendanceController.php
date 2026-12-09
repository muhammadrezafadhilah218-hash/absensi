<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public const BATAS_JAM_MASUK = '08:00:00';
    public const POIN_TEPAT_WAKTU = 10;
    public const POIN_TERLAMBAT = -5;
    public const TIMEZONE = 'Asia/Jakarta';

    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now(self::TIMEZONE);
        $today = $now->toDateString();
        $batasJamMasuk = self::BATAS_JAM_MASUK;

        if (strtolower((string) $user->role) === 'admin') {
            $employees = User::where('role', 'user')->with('attendances')->get();
            $totalKaryawan = $employees->count();

            $totalTepatWaktu = 0;
            $totalTerlambat = 0;
            $totalScore = 0;
            $tepatWaktuHariIni = 0;
            $terlambatHariIni = 0;
            $hadirHariIni = 0;

            foreach ($employees as $employee) {
                $summary = $this->summarizeAttendances($employee->attendances, $batasJamMasuk);
                $totalTepatWaktu += $summary['tepat_waktu'];
                $totalTerlambat += $summary['terlambat'];
                $totalScore += $summary['score'];

                $absenHariIni = $employee->attendances
                    ->whereNotNull('jam_masuk')
                    ->filter(fn (Attendance $item) => Carbon::parse($item->tanggal, self::TIMEZONE)->toDateString() === $today)
                    ->sortBy('jam_masuk')
                    ->first();

                if ($absenHariIni) {
                    $hadirHariIni++;
                    if ($this->isJamMasukTepatWaktu($absenHariIni->jam_masuk, $batasJamMasuk)) {
                        $tepatWaktuHariIni++;
                    } else {
                        $terlambatHariIni++;
                    }
                }
            }

            $totalKehadiran = $totalTepatWaktu + $totalTerlambat;
            $riwayatAbsensi = Attendance::with('user')->latest()->paginate(10);

            return view('admin.dashboard', compact(
                'totalKaryawan',
                'hadirHariIni',
                'totalTepatWaktu',
                'totalTerlambat',
                'totalKehadiran',
                'totalScore',
                'tepatWaktuHariIni',
                'terlambatHariIni',
                'batasJamMasuk',
                'riwayatAbsensi'
            ));
        }

        $absenHariIni = Attendance::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $userAllAttendances = Attendance::where('user_id', $user->id)->get();
        $userSummary = $this->summarizeAttendances($userAllAttendances, $batasJamMasuk);

        $totalTepatWaktuUser = $userSummary['tepat_waktu'];
        $totalTerlambatUser = $userSummary['terlambat'];
        $totalAbsenUser = $userSummary['total'];
        $scoreUser = $userSummary['score'];

        $riwayatUser = Attendance::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('user.dashboard', compact(
            'absenHariIni',
            'riwayatUser',
            'totalTepatWaktuUser',
            'totalTerlambatUser',
            'totalAbsenUser',
            'scoreUser',
            'batasJamMasuk'
        ));
    }

    public function checkIn()
    {
        $user = Auth::user();
        $now = Carbon::now(self::TIMEZONE);
        $today = $now->toDateString();

        $cek = Attendance::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        $batasMasuk = Carbon::createFromFormat('H:i:s', self::BATAS_JAM_MASUK, self::TIMEZONE)
            ->setDate($now->year, $now->month, $now->day);

        $isTerlambat = $now->gt($batasMasuk);
        $status = $isTerlambat ? 'Terlambat' : 'Hadir';
        $keterangan = $isTerlambat ? 'Masuk melewati batas jam 08:00' : 'Tepat waktu';

        Attendance::create([
            'user_id' => $user->id,
            'tanggal' => $today,
            'jam_masuk' => $now->toTimeString(),
            'status' => $status,
            'keterangan' => $keterangan,
        ]);

        return back()->with(
            'success',
            $isTerlambat
                ? 'Absen masuk tercatat (Status: Terlambat).'
                : 'Berhasil melakukan absen masuk (Tepat waktu)!'
        );
    }

    public function checkOut()
    {
        $user = Auth::user();
        $now = Carbon::now(self::TIMEZONE);
        $today = $now->toDateString();

        $absen = Attendance::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absen || !$absen->jam_masuk) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($absen->jam_pulang) {
            return back()->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        $absen->update([
            'jam_pulang' => $now->toTimeString(),
        ]);

        return back()->with('success', 'Berhasil melakukan absen pulang!');
    }

    private function summarizeAttendances($attendances, string $batasJamMasuk): array
    {
        $absenPerHari = collect($attendances)
            ->whereNotNull('jam_masuk')
            ->groupBy(fn (Attendance $item) => Carbon::parse($item->tanggal, self::TIMEZONE)->toDateString())
            ->map(fn ($recordsInDay) => $recordsInDay->sortBy('jam_masuk')->first());

        $tepatWaktu = 0;
        $terlambat = 0;

        foreach ($absenPerHari as $absen) {
            if ($this->isJamMasukTepatWaktu($absen->jam_masuk, $batasJamMasuk)) {
                $tepatWaktu++;
            } else {
                $terlambat++;
            }
        }

        $score = max(
            0,
            ($tepatWaktu * self::POIN_TEPAT_WAKTU) + ($terlambat * self::POIN_TERLAMBAT)
        );

        return [
            'tepat_waktu' => $tepatWaktu,
            'terlambat' => $terlambat,
            'total' => $tepatWaktu + $terlambat,
            'score' => $score,
        ];
    }

    private function isJamMasukTepatWaktu(?string $jamMasuk, string $batasJamMasuk): bool
    {
        if (empty($jamMasuk)) {
            return false;
        }

        return Carbon::parse($jamMasuk, self::TIMEZONE)->format('H:i:s') <= $batasJamMasuk;
    }
}