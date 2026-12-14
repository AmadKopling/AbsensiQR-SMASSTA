<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya digunakan untuk simulasi lokal
        if (!app()->environment('local')) {
            return;
        }

        DB::transaction(function () {

            // Membuat akun operator
            $operator = User::firstOrNew([
                'username' => 'operator'
            ]);

            if (!$operator->exists) {
                $operator->name = 'Operator Sekolah';
                $operator->email = 'operator@smassta.test';
                $operator->password = 'Operator123!';
                $operator->role = 'operator';
                $operator->save();
            }

            // Data siswa demo
            $siswa = [
                [
                    'nis' => '26001',
                    'nama' => 'Alya Putri',
                    'kelas' => 'X-A',
                    'pin' => '482615'
                ],
                [
                    'nis' => '26002',
                    'nama' => 'Bima Pratama',
                    'kelas' => 'X-B',
                    'pin' => '571926'
                ],
                [
                    'nis' => '26003',
                    'nama' => 'Nadia Safira',
                    'kelas' => 'XI-A',
                    'pin' => '631852'
                ]
            ];

            // Menyimpan akun siswa
            foreach ($siswa as $data) {

                $user = User::firstOrNew([
                    'username' => $data['nis']
                ]);

                if ($user->exists) {
                    continue;
                }

                $user->name = $data['nama'];
                $user->email = $data['nis'].'@smassta.test';
                $user->password = 'Siswa123!';
                $user->role = 'siswa';
                $user->class_name = $data['kelas'];

                // Membuat token QR unik
                $user->qr_token = 'GS-'.bin2hex(
                    random_bytes(20)
                );

                // Mengamankan PIN orang tua
                $user->family_pin = Hash::make(
                    $data['pin']
                );

                $user->family_pin_encrypted =
                    Crypt::encryptString($data['pin']);

                $user->save();
            }
        });
    }
}