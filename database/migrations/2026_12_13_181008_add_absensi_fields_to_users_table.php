<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Username operator atau NIS siswa
            $table->string('username', 30)
                  ->nullable()
                  ->unique();

            // Hak akses pengguna
            $table->enum('role', ['operator', 'siswa'])
                  ->default('siswa');

            // Kelas siswa
            $table->string('class_name', 30)
                  ->nullable();

            // Token unik QR Code
            $table->string('qr_token', 100)
                  ->nullable()
                  ->unique();

            // PIN pemantauan orang tua
            $table->string('family_pin')
                  ->nullable();

            // PIN terenkripsi untuk operator
            $table->text('family_pin_encrypted')
                  ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['username']);
            $table->dropUnique(['qr_token']);

            $table->dropColumn([
                'username',
                'role',
                'class_name',
                'qr_token',
                'family_pin',
                'family_pin_encrypted'
            ]);

        });
    }
};