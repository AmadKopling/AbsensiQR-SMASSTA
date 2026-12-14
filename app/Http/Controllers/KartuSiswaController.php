<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class KartuSiswaController extends Controller
{
    // Menampilkan kartu siswa melalui akun operator
    public function show(Request $request, $id)
    {
        // Memastikan pengguna adalah operator
        abort_unless($request->user()?->isOperator(), 403);

        // Mengambil data siswa berdasarkan ID
        $siswa = User::where('role', 'siswa')
            ->findOrFail($id);

        // Memastikan token QR tersedia
        abort_if(
            blank($siswa->qr_token),
            404,
            'Token QR siswa belum tersedia.'
        );

        // Membuka PIN keluarga khusus operator
        $familyPin = null;

        if ($siswa->family_pin_encrypted) {
            $familyPin = Crypt::decryptString(
                $siswa->family_pin_encrypted
            );
        }

        // Menampilkan halaman kartu siswa
        return response()
            ->view('kartu.show', [
                'siswa' => $siswa,
                'familyPin' => $familyPin,
                'isOperator' => true,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    // Menampilkan kartu milik siswa yang sedang login
    public function myCard(Request $request)
    {
        $siswa = $request->user();

        // Memastikan pengguna adalah siswa
        abort_unless($siswa?->isSiswa(), 403);

        // Memastikan token QR tersedia
        abort_if(
            blank($siswa->qr_token),
            404,
            'Token QR belum tersedia.'
        );

        // Siswa hanya dapat melihat kartu miliknya sendiri
        return response()
            ->view('kartu.show', [
                'siswa' => $siswa,
                'familyPin' => null,
                'isOperator' => false,
            ])
            ->header('Cache-Control', 'private, no-store');
    }
}