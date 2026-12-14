<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Scanner QR - GerbangSiswa</title>

    <link rel="stylesheet"
          href="{{ asset('css/scanner.css') }}">
</head>

<body>

<header>

    <div>
        <h2>GerbangSiswa</h2>
        <small>SMA Negeri 1 Sungai Tabuk</small>
    </div>

    <a href="{{ route('operator.dashboard') }}"
       class="back">
        ← Kembali ke Dashboard
    </a>

</header>

<main>

    <!-- Banner scanner -->

    <section class="banner">

        <small>GERBANG SEKOLAH</small>

        <h1>Scanner Kehadiran Siswa</h1>

        <p>
            Pindai QR Code siswa menggunakan kamera
            atau unggah gambar QR Code.
        </p>

    </section>

    <!-- Informasi pengaturan sekolah -->

    <div class="stats">

        <div class="card">
            <span>Batas Masuk</span>

            <h2>
                {{ $settings->arrival }} WITA
            </h2>
        </div>

        <div class="card">
            <span>Durasi Izin</span>

            <h2>
                {{ $settings->minutes }} Menit
            </h2>
        </div>

        <div class="card">
            <span>Waktu Sekarang</span>

            <h2 id="clock">00:00:00</h2>
        </div>

    </div>

    <!-- Pilihan mode absensi -->

<section class="panel mode-panel">

    <h2>Mode Absensi</h2>

    <p>
        Pilih jenis absensi sebelum melakukan pemindaian.
    </p>

    <div class="mode-options">

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Masuk"
                   checked>

            Absensi Masuk

        </label>

        <label class="mode-option">

            <input type="radio"
                   name="direction"
                   value="Keluar">

            Absensi Pulang

        </label>

    </div>

</section>

<div class="scanner-grid">

        <!-- Scanner kamera -->

        <section class="panel">

            <h2>Pemindaian Kamera</h2>

            <p>
                Arahkan QR Code siswa ke kamera.
            </p>

            <div class="camera-box">

                <video id="video"
                       autoplay
                       muted
                       playsinline
                       hidden>
                </video>

                <div id="cameraPlaceholder">
                    Kamera belum diaktifkan
                </div>

            </div>

            <div class="buttons">

                <button id="startCamera"
                        class="btn-green">
                    Aktifkan Kamera
                </button>

                <button id="stopCamera"
                        class="btn-red"
                        disabled>
                    Matikan Kamera
                </button>

            </div>

        </section>

        <!-- Upload QR Code -->

        <section class="panel">

            <h2>Upload QR Code</h2>

            <p>
                Pilih gambar QR Code yang sudah
                diunduh dari kartu siswa.
            </p>

            <div class="upload-box">

                <label for="qrFile">
                    Pilih Gambar QR Code
                </label>

                <input type="file"
                       id="qrFile"
                       accept="image/png,image/jpeg">

                <small>
                    Format PNG atau JPG
                </small>

            </div>

            <!-- Status pembacaan -->

            <div id="status"
                 class="status"
                 role="status">

                Scanner siap digunakan.

            </div>

            <!-- Hasil pemindaian -->

            <div id="result"
                 class="result"
                 hidden>

                <h3>Identitas Siswa</h3>

                <div class="identity">
                    <span>Nama</span>
                    <strong id="studentName"></strong>
                </div>

                <div class="identity">
                    <span>NIS</span>
                    <strong id="studentNis"></strong>
                </div>

                <div class="identity">
                    <span>Kelas</span>
                    <strong id="studentClass"></strong>
                </div>

                <div class="identity">
                    <span>Waktu Scan</span>
                    <strong id="scanTime"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

                <div class="identity">
                    <span>Status Absensi</span>
                    <strong id="attendanceStatus"></strong>
                </div>

                <div class="identity">
                    <span>Keterlambatan</span>
                    <strong id="lateMinutes"></strong>
                </div>

            </div>

        </section>

    </div>

</main>

<canvas id="canvas" hidden></canvas>

<script src="{{ asset('assets/jsQR.js') }}"></script>

<script src="{{ asset('assets/scanner.js') }}"></script>

</body>
</html>