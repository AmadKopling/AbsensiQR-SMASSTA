<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class SiswaController extends Controller
{
    // Menyimpan akun siswa baru
    public function store(Request $request)
    {
        // Validasi data siswa
        $data = $request->validate([
            'name' => 'required|string|max:80',
            'nis' => 'required|digits_between:1,30|unique:users,username',
            'class_name' => 'required|string|max:30',
            'password' => 'required|string|min:8|max:64',
        ], [
            'name.required' => 'Nama siswa wajib diisi.',
            'name.string' => 'Nama siswa harus berupa teks.',
            'name.max' => 'Nama siswa maksimal 80 karakter.',

            'nis.required' => 'NIS wajib diisi.',
            'nis.digits_between' => 'NIS harus berupa angka dengan panjang 1–30 digit.',
            'nis.unique' => 'NIS sudah terdaftar.',

            'class_name.required' => 'Kelas wajib diisi.',
            'class_name.string' => 'Kelas harus berupa teks.',
            'class_name.max' => 'Nama kelas maksimal 30 karakter.',

            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi maksimal 64 karakter.',
        ]);

        // Membuat objek siswa
        $siswa = new User();

        $siswa->name = $data['name'];

        $siswa->username = $data['nis'];

        $siswa->email = $data['nis'].'@smassta.test';

        $siswa->class_name = strtoupper(
            $data['class_name']
        );

        $siswa->password = $data['password'];

        $siswa->role = 'siswa';

        // Membuat token QR unik untuk setiap siswa
        do {
            $qrToken = 'GS-' . bin2hex(random_bytes(20));
        } while (
            User::where('qr_token', $qrToken)->exists()
        );

        // Menyimpan token QR siswa
        $siswa->qr_token = $qrToken;

        // Membuat PIN keluarga 6 digit secara otomatis
        $familyPin = (string) random_int(100000, 999999);

        // Menyimpan PIN dalam bentuk hash untuk verifikasi
        $siswa->family_pin = Hash::make($familyPin);

        // Menyimpan PIN terenkripsi agar dapat dilihat operator
        $siswa->family_pin_encrypted = Crypt::encryptString($familyPin);

        // Menyimpan data ke database
        $siswa->save();

        // Kembali ke dashboard operator
        return redirect()
            ->route('operator.dashboard')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }
}