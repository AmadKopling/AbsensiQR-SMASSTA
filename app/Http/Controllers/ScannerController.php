<?php

namespace App\Http\Controllers;

use App\Discipline;
use App\Models\User;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    // Menampilkan halaman scanner
    public function index(Request $request)
    {
        // Membatasi akses khusus operator
        abort_unless($request->user()?->isOperator(), 403);

        // Mengambil pengaturan kedisiplinan
        $settings = Discipline::settings();

        return view('operator.scanner', [
            'settings' => $settings
        ]);
    }

    // Memeriksa keaslian token QR siswa
    public function verify(Request $request)
    {
        // Memastikan pengguna adalah operator
        abort_unless($request->user()?->isOperator(), 403);

        // Validasi token QR
        $data = $request->validate([
            'token' => [
                'required',
                'string',
                'max:100',
                'regex:/^GS-[a-f0-9]{40}$/'
            ]
        ], [
            'token.required' => 'QR Code wajib dipindai.',
            'token.string' => 'Token QR tidak valid.',
            'token.max' => 'Token QR terlalu panjang.',
            'token.regex' => 'Format QR Code tidak sesuai.'
        ]);

        // Mencari siswa berdasarkan token
        $siswa = User::where('role', 'siswa')
            ->where('qr_token', $data['token'])
            ->first();

        // Jika QR tidak terdaftar
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code siswa tidak terdaftar.'
            ], 422);
        }

        // Mengembalikan identitas siswa
        return response()->json([
            'success' => true,
            'message' => 'QR Code berhasil dikenali.',

            'siswa' => [
                'id' => $siswa->id,
                'nama' => $siswa->name,
                'nis' => $siswa->username,
                'kelas' => $siswa->class_name
            ],

            'waktu' => now()->format('H:i:s'),
            'tanggal' => now()->format('d-m-Y'),
            'zona_waktu' => 'WITA'

        ])->header('Cache-Control', 'private, no-store');
    }
}