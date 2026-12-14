<?php

namespace App;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class Discipline
{
    // Mengambil pengaturan kedisiplinan sekolah
    public static function todayStats(): array
    {
        $tanggal = now()->toDateString();

        $sekarang = now()->toDateTimeString();

        // Menghitung seluruh siswa
        $totalSiswa = DB::table('users')
            ->where('role', 'siswa')
            ->count();

        // Mengambil kedatangan pertama setiap siswa
        $masuk = DB::table('events')
            ->where('direction', 'Masuk')
            ->whereDate('recorded_at', $tanggal)
            ->whereNotNull('deadline')
            ->orderBy('id')
            ->get()
            ->unique('user_id');

        // Menghitung siswa tepat waktu
        $tepatWaktu = $masuk->filter(function ($item) {

            return $item->recorded_at <= $item->deadline;

        })->count();

        // Menghitung siswa terlambat
        $terlambat = $masuk->filter(function ($item) {

            return $item->recorded_at > $item->deadline;

        })->count();

        // Mengambil izin keluar yang masih aktif
        $izin = DB::table('exit_permits as p')
            ->join('events as e', 'e.id', '=', 'p.departure_id')
            ->whereNull('p.return_id')
            ->select('e.deadline')
            ->get();

        // Menghitung izin melewati batas
        $lewatBatas = $izin->filter(function ($item) use ($sekarang) {

            return $item->deadline < $sekarang;

        })->count();

        // Menampilkan hasil statistik
        return [

            'tepat_waktu' => $tepatWaktu,

            'terlambat' => $terlambat,

            'sedang_izin' => $izin->count() - $lewatBatas,

            'lewat_batas' => $lewatBatas,

            'belum_masuk' => max(
                0,
                $totalSiswa - $masuk->count()
            )

        ];
    }

    // Mengambil riwayat aktivitas terbaru
    public static function recentActivities()
    {
        return DB::table('events as e')

            ->join('users as u', 'u.id', '=', 'e.user_id')

            ->leftJoin(
                'exit_permits as p',
                'p.departure_id',
                '=',
                'e.id'
            )

            ->leftJoin(
                'exit_permits as r',
                'r.return_id',
                '=',
                'e.id'
            )

            ->whereDate('e.recorded_at', now()->toDateString())

            ->select(
                'u.name',
                'u.username',
                'u.class_name',
                'e.recorded_at'
            )

            ->selectRaw("
                CASE
                    WHEN p.id IS NOT NULL THEN 'Izin keluar'
                    WHEN r.id IS NOT NULL THEN 'Kembali ke sekolah'
                    WHEN e.direction = 'Keluar' THEN 'Pulang'
                    ELSE 'Masuk'
                END as activity
            ")

            ->orderByDesc('e.id')

            ->limit(10)

            ->get();
    }

    // Mengambil pengaturan sekolah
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