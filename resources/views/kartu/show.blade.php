<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Kartu Siswa - GerbangSiswa</title>

    <link rel="stylesheet" href="{{ asset('css/kartu.css') }}">
</head>

<body>

    <main class="container">

        <!-- Navigasi -->
        <div class="navigation">
            <a href="{{ route('dashboard') }}" class="back">
                ← Kembali ke Dashboard
            </a>
        </div>

        <!-- Kartu identitas siswa -->
        <section class="student-card" id="studentCard">

            <header class="card-header">

                <div class="school-icon">GS</div>

                <div>
                    <h1>GerbangSiswa</h1>
                    <p>SMA Negeri 1 Sungai Tabuk</p>
                </div>

            </header>

            <div class="card-body">

                <span class="card-label">
                    KARTU ABSENSI SISWA
                </span>

                <h2>{{ $siswa->name }}</h2>

                <div class="identity">

                    <div>
                        <span>NIS</span>
                        <strong>{{ $siswa->username }}</strong>
                    </div>

                    <div>
                        <span>Kelas</span>
                        <strong>{{ $siswa->class_name }}</strong>
                    </div>

                </div>

                <!-- Tempat QR Code -->
                <div class="qr-wrapper">

                    <canvas id="qrcode"
                            role="img"
                            aria-label="QR Code absensi siswa"
                            hidden>
                    </canvas>

                    <p id="qrMessage">
                        Membuat QR Code...
                    </p>

                </div>

                <p class="instruction">
                    Tunjukkan QR Code kepada petugas
                    saat masuk dan keluar sekolah.
                </p>

            </div>

            <footer class="card-footer">
                Sistem Absensi Digital SMASSTA
            </footer>

        </section>

        <!-- Tombol download QR Code -->

<div class="download-section">

    <button type="button"
            id="downloadQR"
            class="btn-download"
            disabled>

        ↓ Download QR Code

    </button>

</div>

<!-- Informasi khusus operator -->
        @if ($isOperator)

            <section class="pin-box">

                <h3>PIN Keluarga</h3>

                <p>
                    PIN digunakan orang tua untuk
                    memantau kehadiran siswa.
                </p>

                <details>
                    <summary>Lihat PIN Keluarga</summary>

                    <div class="pin-number">
                        {{ $familyPin ?? 'Belum tersedia' }}
                    </div>

                </details>

                <small>
                    Berikan PIN hanya kepada orang tua
                    atau wali siswa.
                </small>

            </section>

        @endif

    </main>

    <!-- Library QR Code -->
    <script src="{{ asset('assets/qrcode.js') }}"></script>

    <!-- Generator QR Code -->

<script>
    const token = @json($siswa->qr_token);

    const canvas = document.getElementById('qrcode');
    const message = document.getElementById('qrMessage');

    try {
        const qr = qrcode(0, 'M');

        qr.addData(token);
        qr.make();

        const jumlahKotak = qr.getModuleCount();
        const ukuranKotak = 6;
        const margin = 4;

        const ukuran = (jumlahKotak + margin * 2) * ukuranKotak;

        canvas.width = ukuran;
        canvas.height = ukuran;

        const context = canvas.getContext('2d');

        context.fillStyle = '#ffffff';
        context.fillRect(0, 0, ukuran, ukuran);

        context.fillStyle = '#000000';

        for (let baris = 0; baris < jumlahKotak; baris++) {
            for (let kolom = 0; kolom < jumlahKotak; kolom++) {

                if (qr.isDark(baris, kolom)) {
                    context.fillRect(
                        (kolom + margin) * ukuranKotak,
                        (baris + margin) * ukuranKotak,
                        ukuranKotak,
                        ukuranKotak
                    );
                }
            }
        }

        canvas.hidden = false;
        message.hidden = true;

        // Mengaktifkan tombol download QR
        const downloadButton = document.getElementById('downloadQR');

        downloadButton.disabled = false;

        // Proses download gambar PNG
        downloadButton.addEventListener('click', function () {

            const link = document.createElement('a');

            const nis = @json($siswa->username);

            link.download = 'QR-GerbangSiswa-' + nis + '.png';

            link.href = canvas.toDataURL('image/png');

            document.body.appendChild(link);

            link.click();

            link.remove();

        });

    } catch (error) {
        message.textContent = 'QR Code gagal dibuat.';
        console.error(error);
    }
</script>
</body>
</html>