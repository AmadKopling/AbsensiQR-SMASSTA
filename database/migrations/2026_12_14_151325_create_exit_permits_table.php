<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exit_permits', function (Blueprint $table) {

            // ID perizinan siswa
            $table->id();

            // Relasi dengan akun siswa
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Relasi dengan pencatatan waktu keluar
            $table->foreignId('departure_id')
                ->unique()
                ->constrained('events')
                ->restrictOnDelete();

            // Relasi dengan pencatatan waktu kembali
            $table->foreignId('return_id')
                ->nullable()
                ->unique()
                ->constrained('events')
                ->restrictOnDelete();

            // Alasan siswa keluar sekolah
            $table->string('reason', 250);

        });

        // Mencegah satu siswa memiliki dua izin aktif
        DB::statement(
            'CREATE UNIQUE INDEX one_open_permit
             ON exit_permits(user_id)
             WHERE return_id IS NULL'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('exit_permits');
    }
};