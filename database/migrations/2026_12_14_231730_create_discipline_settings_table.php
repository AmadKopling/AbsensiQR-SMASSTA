<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel pengaturan kedisiplinan
        Schema::create('discipline_settings', function (Blueprint $table) {

            $table->integer('id')->primary();

            // Batas waktu kedatangan siswa
            $table->string('arrival', 5);

            // Durasi maksimal izin keluar
            $table->unsignedInteger('minutes');

        });

        // Pengaturan awal sekolah
        DB::table('discipline_settings')->insert([

            'id' => 1,

            'arrival' => '07:30',

            'minutes' => 30,

        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('discipline_settings');
    }
};