# GerbangSiswa - AbsensiQR SMASSTA

Sistem Informasi Absensi Masuk dan Keluar Siswa Berbasis QR Code
SMA Negeri 1 Sungai Tabuk.

## Deskripsi Proyek

GerbangSiswa merupakan aplikasi berbasis website yang dikembangkan
untuk membantu proses pencatatan kehadiran siswa menggunakan
teknologi QR Code.

Aplikasi ini dirancang untuk mempermudah pengelolaan data siswa,
pencatatan waktu kedatangan dan kepulangan, serta pemantauan
kehadiran siswa oleh orang tua.

## Anggota Kelompok

| No | Nama | Tanggung Jawab |
|---|---|---|
| 1 | Erik Bastian | Database, autentikasi, dashboard operator, pengelolaan siswa dan QR Code |
| 2 | Said Alwi | Pemindai QR Code, absensi masuk dan keluar serta perizinan siswa |
| 3 | Rafi Nur Pratama | Pemantauan orang tua, riwayat absensi dan laporan kehadiran |

## Fitur Aplikasi

### Manajemen Pengguna

- Login dan logout.
- Hak akses berdasarkan peran pengguna.
- Pendaftaran akun siswa.
- Validasi NIS.
- Pencarian siswa.
- Filter berdasarkan kelas.
- Statistik data siswa.

### Kartu QR Code

- Pembuatan token QR unik secara otomatis.
- Pembuatan PIN keluarga.
- Kartu identitas digital siswa.
- Download QR Code dalam format PNG.
- Pembatasan akses kartu berdasarkan pengguna.

### Fitur dalam Pengembangan

- Pemindaian QR Code menggunakan kamera.
- Pencatatan absensi masuk dan pulang.
- Pencatatan izin keluar sementara.
- Pemantauan kehadiran oleh orang tua.
- Riwayat absensi siswa.
- Rekapitulasi kehadiran.
- Ekspor laporan ke Excel.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel 12 | Framework backend |
| PHP | Bahasa pemrograman backend |
| SQLite | Database |
| Blade | Template halaman |
| HTML | Struktur halaman |
| CSS | Desain antarmuka |
| JavaScript | Interaksi halaman |
| QRCode Generator | Pembuatan QR Code |
| Git dan GitHub | Pengelolaan versi dan kolaborasi |

## Persyaratan Sistem

- PHP 8.5 sesuai lingkungan pengembangan
- Composer
- Git
- Ekstensi PDO SQLite
- Visual Studio Code
- Web browser

## Panduan Instalasi

Panduan berikut digunakan untuk instalasi baru melalui PowerShell.

### 1. Clone repository

```bash
git clone https://github.com/bastianerik429/AbsensiQR-SMASSTA.git
```

### 2. Masuk ke folder project

```bash
cd AbsensiQR-SMASSTA
```

### 3. Instal dependency Laravel

```bash
composer install
```

### 4. Membuat file environment

```powershell
Copy-Item .env.example .env
```

### 5. Membuat application key

```bash
php artisan key:generate
```

### 6. Konfigurasi database

Pastikan file .env menggunakan konfigurasi berikut.

```env
DB_CONNECTION=sqlite
```

Buat database SQLite apabila belum tersedia.

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

### 7. Menjalankan migration dan seeder

```bash
php artisan migrate --seed
```

### 8. Menjalankan aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser.

http://127.0.0.1:8000

## Keamanan Data

- Kata sandi pengguna disimpan menggunakan hashing.
- PIN keluarga menggunakan hashing dan enkripsi.
- Token QR dibuat secara acak untuk setiap siswa.
- Hak akses halaman dibatasi menggunakan middleware.
- File environment dan database lokal tidak disertakan
  dalam repository.

## Pembagian Branch

| Branch | Pengembangan |
|---|---|
| main | Versi utama aplikasi |
| fitur/operator | Pengelolaan operator dan siswa |
| fitur/absensi | Rencana pengembangan absensi QR |
| fitur/monitoring | Rencana pengembangan monitoring dan laporan |

## Tujuan Pengembangan

- Mempermudah pencatatan kehadiran siswa.
- Mengurangi penggunaan absensi manual.
- Membantu sekolah mengelola data kehadiran.
- Mempermudah orang tua memantau kehadiran anak.
- Meningkatkan efisiensi pengelolaan administrasi sekolah.

## Status Proyek

Dalam tahap pengembangan untuk keperluan simulasi tugas
proyek akhir mata kuliah.