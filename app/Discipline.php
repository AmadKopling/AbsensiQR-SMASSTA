<?php

namespace App;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class Discipline
{
    // Mengambil pengaturan kedisiplinan sekolah
    public static function settings(): object
    {
        return DB::table('discipline_settings')
            ->where('id', 1)
            ->firstOrFail();
    }

    // Menentukan batas waktu berdasarkan aktivitas
    public static function deadline(
        string $activity,
        CarbonInterface $time
    ): ?string {

        $settings = self::settings();

        return match ($activity) {

            // Batas masuk sekolah
            'Masuk' => $time->toDateString()
                . ' ' . $settings->arrival . ':00',

            // Batas waktu kembali dari izin
            'Izin keluar' => $time->copy()
                ->addMinutes($settings->minutes)
                ->toDateTimeString(),

            // Aktivitas lainnya
            default => null,
        };
    }

    // Menghitung keterlambatan dalam menit
    public static function lateMinutes(
        string $actual,
        string $deadline
    ): int {

        $difference = strtotime($actual)
            - strtotime($deadline);

        return max(0, (int) ceil($difference / 60));
    }

    // Menentukan status kedatangan siswa
    public static function attendanceStatus(
        string $actual,
        string $deadline
    ): string {

        $late = self::lateMinutes($actual, $deadline);

        return $late > 0
            ? 'Terlambat masuk'
            : 'Masuk tepat waktu';
    }

    // Menentukan status siswa setelah izin keluar
    public static function permitStatus(
        string $actual,
        string $deadline
    ): string {

        $late = self::lateMinutes($actual, $deadline);

        return $late > 0
            ? 'Terlambat kembali'
            : 'Kembali tepat waktu';
    }
}