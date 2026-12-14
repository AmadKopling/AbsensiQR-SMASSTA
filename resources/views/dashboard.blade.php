<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard GerbangSiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #edf5f1;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        h1 {
            color: #166534;
        }

        button {
            background: #dc2626;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
            /* Kartu absensi digital */

        .qr-section {
            background: #f0f8f3;
            border: 1px solid #d1e7d9;
            border-radius: 14px;
            padding: 24px;
            margin: 25px 0;
        }

        .qr-section h3 {
            color: #166534;
            margin-top: 0;
        }

        .qr-section p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .btn-qr {
            display: inline-block;
            background: #166534;
            color: white;
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-qr:hover {
            background: #14532d;
            transform: translateY(-2px);
        }

        .qr-section .qr-warning {
            color: #b45309;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 20px;
                margin: 20px auto;
            }

            .btn-qr {
                display: block;
                text-align: center;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <h1>GerbangSiswa</h1>

    <h2>Selamat datang, {{ $user->name }}</h2>

    @if ($user->isOperator())

        <h3>Dashboard Operator</h3>

        <p>Anda masuk sebagai operator sekolah.</p>

    @elseif ($user->isSiswa())

        <h3>Dashboard Siswa</h3>

        <p>NIS : {{ $user->username }}</p>

        <p>Kelas : {{ $user->class_name }}</p>

        <!-- Kartu absensi digital -->
        <div class="qr-section">

            <h3>Kartu Absensi Digital</h3>

            <p>
                Gunakan QR Code untuk melakukan absensi
                masuk dan keluar sekolah.
            </p>

            @if ($user->qr_token)

                <a href="{{ route('siswa.kartu') }}"
                   class="btn-qr">
                    Lihat Kartu QR Saya
                </a>

            @else

                <p class="qr-warning">
                    QR Code belum tersedia.
                    Silakan hubungi operator sekolah.
                </p>

            @endif

        </div>

    @endif

    <form action="{{ route('logout') }}"
          method="POST">

        @csrf

        <button type="submit">
            Keluar
        </button>

    </form>

</div>

</body>
</html>