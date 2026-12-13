<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Operator - GerbangSiswa</title>

    <link rel="stylesheet"
          href="{{ asset('css/operator.css') }}">
</head>

<body>

<header>

    <div class="brand">
        <h2>GerbangSiswa</h2>
        <small>SMA Negeri 1 Sungai Tabuk</small>
    </div>

    <div class="profile">

        <span>{{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="logout" type="submit">
                Keluar
            </button>

        </form>

    </div>

</header>

<main>

    <section class="banner">

        <small>RUANG OPERATOR</small>

        <h1>Dashboard Absensi</h1>

        <p>
            Selamat datang, {{ auth()->user()->name }}.
        </p>

        <p>
            {{ now('Asia/Makassar')->locale('id')
                ->translatedFormat('l, d F Y') }}
        </p>

    </section>

    <!-- Statistik -->

    <div class="stats">

        <div class="card">

            <p>Total Siswa</p>

            <h2>{{ $totalSiswa }}</h2>

            <small>Siswa terdaftar</small>

        </div>

        <div class="card">

            <p>Total Kelas</p>

            <h2>{{ $totalKelas }}</h2>

            <small>Kelas terdaftar</small>

        </div>

        <div class="card">

            <p>Token QR</p>

            <h2>{{ $totalQR }}</h2>

            <small>Siswa dengan token QR</small>

        </div>

    </div>

    <!-- Daftar siswa -->

    <section class="content">

        <h2>Daftar Siswa</h2>

        <p class="description">
            Cari siswa berdasarkan nama, NIS atau kelas.
        </p>

        @if ($errors->any())

            <p role="alert">
                {{ $errors->first() }}
            </p>

        @endif

        <!-- Pencarian dan filter -->

        <form action="{{ route('operator.dashboard') }}"
              method="GET"
              class="filter">

            <input
                type="search"
                name="search"
                placeholder="Cari nama atau NIS..."
                aria-label="Cari nama atau NIS"
                value="{{ request('search') }}"
            >

            <select name="kelas" aria-label="Filter kelas">

                <option value="">Semua Kelas</option>

                @foreach ($kelas as $item)

                    <option
                        value="{{ $item }}"
                        @selected(request('kelas') == $item)>

                        {{ $item }}

                    </option>

                @endforeach

            </select>

            <button type="submit" class="btn">
                Cari
            </button>

            <a href="{{ route('operator.dashboard') }}"
               class="reset">
                Reset
            </a>

        </form>

        <!-- Tabel siswa -->

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status QR</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($siswa as $item)

                        <tr>

                            <td>
                                {{ $siswa->firstItem() + $loop->index }}
                            </td>

                            <td>{{ $item->username }}</td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->class_name }}</td>

                            <td>

                                @if ($item->qr_token)

                                    <span class="active">
                                        Tersedia
                                    </span>

                                @else

                                    <span class="inactive">
                                        Belum tersedia
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Data siswa tidak ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">

            <p>{{ $siswa->total() }} siswa ditemukan</p>

            <div>

                @if ($siswa->previousPageUrl())

                    <a href="{{ $siswa->previousPageUrl() }}">
                        Sebelumnya
                    </a>

                @endif

                @if ($siswa->nextPageUrl())

                    <a href="{{ $siswa->nextPageUrl() }}">
                        Selanjutnya
                    </a>

                @endif

            </div>

        </div>

    </section>

</main>

</body>
</html>