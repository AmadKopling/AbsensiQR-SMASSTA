<?php

namespace App\Http\Controllers;

use App\Discipline;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // Menyimpan absensi siswa
    public function store(Request $request)
    {
        // Memastikan pengguna adalah operator
        abort_unless($request->user()?->isOperator(), 403);

        // Validasi data pemindaian
        $data = $request->validate([
            'token' => [
                'required',
                'string',
                'regex:/^GS-[a-f0-9]{40}$/'
            ],

            'direction' => 'required|in:Masuk,Keluar'

        ], [
            'token.required' => 'QR Code wajib dipindai.',
            'token.regex' => 'Format QR Code tidak valid.',
            'direction.required' => 'Pilih mode absensi.',
            'direction.in' => 'Mode absensi tidak sesuai.'
        ]);

        return DB::transaction(function () use ($data) {

            // Mencari siswa berdasarkan QR Code
            $siswa = User::where('role', 'siswa')
                ->where('qr_token', $data['token'])
                ->lockForUpdate()
                ->first();

            if (!$siswa) {

                return response()->json([
                    'success' => false,
                    'message' => 'QR Code siswa tidak terdaftar.'
                ], 422);
            }

            // Mengambil waktu WITA
            $waktu = now('Asia/Makassar');

            $tanggal = $waktu->toDateString();

            $arah = $data['direction'];

            // Memeriksa izin keluar yang masih aktif
            $izinAktif = DB::table('exit_permits')
                ->where('user_id', $siswa->id)
                ->whereNull('return_id')
                ->exists();

            if ($izinAktif) {

                return response()->json([
                    'success' => false,
                    'message' => 'Siswa masih memiliki izin keluar aktif.'
                ], 409);
            }

            // Mengambil absensi terakhir hari ini
            $terakhir = DB::table('events')
                ->where('user_id', $siswa->id)
                ->whereDate('recorded_at', $tanggal)
                ->orderByDesc('id')
                ->first();

            // Mencegah absensi masuk berulang
            if ($arah === 'Masuk' && $terakhir) {

                return response()->json([
                    'success' => false,
                    'message' => 'Siswa sudah melakukan absensi masuk hari ini.'
                ], 409);
            }

            // Siswa harus masuk sebelum pulang
            if ($arah === 'Keluar' && !$terakhir) {

                return response()->json([
                    'success' => false,
                    'message' => 'Siswa belum melakukan absensi masuk.'
                ], 409);
            }

            // Mencegah absensi pulang berulang
            if (
                $arah === 'Keluar' &&
                $terakhir->direction === 'Keluar'
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Siswa sudah melakukan absensi pulang.'
                ], 409);
            }

            // Menentukan batas waktu kedatangan
            $deadline = Discipline::deadline(
                $arah,
                $waktu
            );

            // Menyimpan absensi ke database
            DB::table('events')->insert([

                'user_id' => $siswa->id,

                'direction' => $arah,

                'recorded_at' => $waktu->toDateTimeString(),

                'deadline' => $deadline

            ]);

            // Menentukan status kehadiran
            $terlambat = 0;

            if ($arah === 'Masuk') {

                $status = Discipline::attendanceStatus(
                    $waktu->toDateTimeString(),
                    $deadline
                );

                $terlambat = Discipline::lateMinutes(
                    $waktu->toDateTimeString(),
                    $deadline
                );

            } else {

                $status = 'Pulang';
            }

            // Menampilkan hasil absensi
            return response()->json([

                'success' => true,

                'message' => 'Absensi berhasil disimpan.',

                'siswa' => [
                    'nama' => $siswa->name,
                    'nis' => $siswa->username,
                    'kelas' => $siswa->class_name
                ],

                'waktu' => $waktu->format('H:i:s'),

                'tanggal' => $waktu->format('d-m-Y'),

                'status' => $status,

                'terlambat' => $terlambat,

                'direction' => $arah

            ])->header('Cache-Control', 'private, no-store');

        }, 3);
    }
}