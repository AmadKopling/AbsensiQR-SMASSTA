<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {

            // ID pencatatan absensi
            $table->id();

            // Relasi dengan akun siswa
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Arah pergerakan siswa
            $table->enum('direction', [
                'Masuk',
                'Keluar'
            ]);

            // Waktu pemindaian QR Code
            $table->dateTime('recorded_at');

            // Batas waktu kedatangan atau izin
            $table->dateTime('deadline')->nullable();

            // Mempercepat pencarian riwayat absensi
            $table->index('recorded_at');

            $table->index([
                'user_id',
                'recorded_at'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};