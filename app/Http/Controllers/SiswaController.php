<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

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

        // Menyimpan data ke database
        $siswa->save();

        // Kembali ke dashboard operator
        return redirect()
            ->route('operator.dashboard')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }
}