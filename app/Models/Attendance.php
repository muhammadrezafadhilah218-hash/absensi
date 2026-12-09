<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Attendance extends Model
{
    public const BATAS_JAM_MASUK = '09:00:00';
    public const POIN_TEPAT_WAKTU = 10;
    public const POIN_TERLAMBAT = -5;
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mengecek apakah jam masuk tepat waktu berdasarkan batas jam masuk (format H:i:s).
     */
    public function isOnTime(string $batasJamMasuk = '08:00:00'): bool
    {
        if (empty($this->jam_masuk)) {
            return false;
        }

        $jamMasuk = Carbon::parse($this->jam_masuk)->format('H:i:s');

        return $jamMasuk <= $batasJamMasuk;
    }

    /**
     * Mengembalikan label status harian: 'tepat_waktu', 'terlambat', atau 'belum_absen'.
     */
    public function dailyPunctuality(string $batasJamMasuk = '08:00:00'): string
    {
        if (empty($this->jam_masuk)) {
            return 'belum_absen';
        }

        return $this->isOnTime($batasJamMasuk) ? 'tepat_waktu' : 'terlambat';
    }

    /**
     * Menghitung ringkasan ketepatan waktu per hari dari koleksi absensi seorang user.
     *
     * @param  Collection<int, Attendance>  $attendances
     * @return array{tepat_waktu: int, terlambat: int, total: int, score: int}
     */
    public static function summarizeDailyPunctuality(
        Collection $attendances,
        string $batasJamMasuk = self::BATAS_JAM_MASUK
    ): array {
        $absenPerHari = $attendances
            ->whereNotNull('jam_masuk')
            ->groupBy(function (Attendance $item): string {
                return Carbon::parse($item->tanggal)->toDateString();
            })
            ->map(function (Collection $recordsInDay): Attendance {
                return $recordsInDay->sortBy('jam_masuk')->first();
            });

        $tepatWaktu = 0;
        $terlambat = 0;

        foreach ($absenPerHari as $absen) {
            if ($absen->isOnTime($batasJamMasuk)) {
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
}