<?php

namespace App\Http\Controllers;

use App\Discipline;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        // Membatasi akses khusus operator
        abort_unless($request->user()?->isOperator(), 403);

        // Validasi data pemindaian
        $data = $request->validate([

            'token' => [
                'required',
                'string',
                'regex:/^GS-[a-f0-9]{40}$/'
            ],

            'direction' => [
                'required',
                Rule::in([
                    'Masuk',
                    'Keluar',
                    'Izin keluar',
                    'Kembali ke sekolah'
                ])
            ],

            'reason' => [
                'required_if:direction,Izin keluar',
                'nullable',
                'string',
                'max:250'
            ]

        ], [

            'token.required' => 'QR Code wajib dipindai.',
            'token.regex' => 'Format QR Code tidak valid.',

            'direction.required' => 'Pilih mode absensi.',
            'direction.in' => 'Mode absensi tidak sesuai.',

            'reason.required_if' => 'Alasan izin wajib diisi.',
            'reason.max' => 'Alasan maksimal 250 karakter.'

        ]);

        return DB::transaction(function () use ($data) {

            // Mencari siswa berdasarkan token QR
            $siswa = User::where('role', 'siswa')
                ->where('qr_token', $data['token'])
                ->lockForUpdate()
                ->first();

            if (!$siswa) {
                return $this->error(
                    'QR Code siswa tidak terdaftar.',
                    422
                );
            }

            $waktu = now('Asia/Makassar');

            $tanggal = $waktu->toDateString();

            $aktivitas = $data['direction'];

            // Mengambil catatan terakhir siswa hari ini
            $terakhir = DB::table('events')
                ->where('user_id', $siswa->id)
                ->whereDate('recorded_at', $tanggal)
                ->orderByDesc('id')
                ->first();

            // Memeriksa izin yang belum selesai
            $izinAktif = DB::table('exit_permits')
                ->where('user_id', $siswa->id)
                ->whereNull('return_id')
                ->first();

            // Menolak aktivitas lain selama izin aktif
            if (
                $izinAktif &&
                $aktivitas !== 'Kembali ke sekolah'
            ) {
                return $this->error(
                    'Siswa masih memiliki izin keluar aktif.'
                );
            }

            // Siswa harus mempunyai izin sebelum kembali
            if (
                !$izinAktif &&
                $aktivitas === 'Kembali ke sekolah'
            ) {
                return $this->error(
                    'Siswa tidak memiliki izin keluar aktif.'
                );
            }

            // Mencegah absensi masuk ganda
            if ($aktivitas === 'Masuk' && $terakhir) {

                return $this->error(
                    'Siswa sudah melakukan absensi masuk hari ini.'
                );
            }

            // Validasi absensi pulang dan izin keluar
            if (in_array($aktivitas, ['Keluar', 'Izin keluar'])) {

                if (!$terakhir) {

                    return $this->error(
                        'Siswa belum melakukan absensi masuk.'
                    );
                }

                if ($terakhir->direction === 'Keluar') {

                    return $this->error(
                        'Siswa sudah melakukan absensi pulang.'
                    );
                }
            }

            // Menentukan arah pergerakan siswa
            $arah = match ($aktivitas) {

                'Izin keluar' => 'Keluar',

                'Kembali ke sekolah' => 'Masuk',

                default => $aktivitas

            };

            // Menghitung batas waktu
            $deadline = Discipline::deadline(
                $aktivitas,
                $waktu
            );

            $terlambat = 0;

            $batasKembali = null;

            $status = '';

            // Mengambil batas waktu izin sebelum mencatat kembali
            if ($aktivitas === 'Kembali ke sekolah') {

                $keberangkatan = DB::table('events')
                    ->where('id', $izinAktif->departure_id)
                    ->where('user_id', $siswa->id)
                    ->first();

                if (!$keberangkatan || !$keberangkatan->deadline) {

                    return $this->error(
                        'Data batas waktu izin tidak ditemukan.'
                    );
                }

                $batasKembali = $keberangkatan->deadline;
            }

            // Menyimpan aktivitas siswa
            $eventId = DB::table('events')->insertGetId([

                'user_id' => $siswa->id,

                'direction' => $arah,

                'recorded_at' => $waktu->toDateTimeString(),

                'deadline' => $deadline

            ]);

            // Proses absensi masuk
            if ($aktivitas === 'Masuk') {

                $status = Discipline::attendanceStatus(
                    $waktu->toDateTimeString(),
                    $deadline
                );

                $terlambat = Discipline::lateMinutes(
                    $waktu->toDateTimeString(),
                    $deadline
                );
            }

            // Proses absensi pulang
            elseif ($aktivitas === 'Keluar') {

                $status = 'Pulang';
            }

            // Proses izin keluar sementara
            elseif ($aktivitas === 'Izin keluar') {

                DB::table('exit_permits')->insert([

                    'user_id' => $siswa->id,

                    'departure_id' => $eventId,

                    'return_id' => null,

                    'reason' => $data['reason']

                ]);

                $status = 'Sedang izin keluar';

                $batasKembali = $deadline;
            }

            // Proses siswa kembali ke sekolah
            elseif ($aktivitas === 'Kembali ke sekolah') {

                DB::table('exit_permits')
                    ->where('id', $izinAktif->id)
                    ->whereNull('return_id')
                    ->update([

                        'return_id' => $eventId

                    ]);

                $status = Discipline::permitStatus(
                    $waktu->toDateTimeString(),
                    $batasKembali
                );

                $terlambat = Discipline::lateMinutes(
                    $waktu->toDateTimeString(),
                    $batasKembali
                );
            }

            // Mengirim hasil pemindaian
            return response()->json([

                'success' => true,

                'message' => 'Aktivitas berhasil disimpan.',

                'siswa' => [

                    'nama' => $siswa->name,

                    'nis' => $siswa->username,

                    'kelas' => $siswa->class_name

                ],

                'waktu' => $waktu->format('H:i:s'),

                'tanggal' => $waktu->format('d-m-Y'),

                'status' => $status,

                'terlambat' => $terlambat,

                'direction' => $aktivitas,

                'batas_kembali' => $batasKembali,

                'alasan' => $aktivitas === 'Izin keluar'
                    ? $data['reason']
                    : ($izinAktif->reason ?? null)

            ])->header('Cache-Control', 'private, no-store');

        }, 3);
    }

    // Menampilkan pesan kesalahan
    private function error(string $message, int $code = 409)
    {
        return response()->json([

            'success' => false,

            'message' => $message

        ], $code);
    }
}