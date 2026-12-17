# SIAM – Sistem Informasi Kehadiran Siswa

Aplikasi berbasis **Laravel 10** untuk mengelola data siswa, kelas, absensi harian, rekapitulasi, dan laporan kehadiran.

## Fitur

- Dashboard ringkasan kehadiran
- Pengelolaan data siswa (tambah, lihat, ubah, hapus)
- Pengelolaan kelas dan wali kelas
- Pencatatan absensi siswa per kelas dan tanggal
- Rekapitulasi harian, mingguan, dan bulanan
- Laporan dengan fitur cetak dan ekspor
- Pengaturan profil pengelola dan identitas sekolah

## Persyaratan

- PHP 8.1 atau lebih baru
- Composer
- MySQL / MariaDB
- Node.js dan npm (jika ingin membangun ulang aset frontend)

## Instalasi lokal

1. Clone repository ini atau unduh ZIP proyek.
2. Masuk ke folder proyek:
   ```bash
   cd siam
   ```
3. Pasang dependensi PHP:
   ```bash
   composer install
   ```
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   ```
   Di Windows, file `.env.example` dapat disalin dan dinamai `.env` melalui File Explorer.
5. Buat database kosong, misalnya bernama `siam`, di MySQL/phpMyAdmin.
6. Buat application key dan jalankan migrasi:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
7. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
8. Buka `http://127.0.0.1:8000` di browser.

### Aset frontend (opsional)

Jika perlu membangun ulang aset frontend:

```bash
npm install
npm run build
```

## Halaman aplikasi

| URL | Fungsi |
|---|---|
| `/` | Halaman pembuka |
| `/dashboard` | Ringkasan kehadiran dan grafik |
| `/siswa` | Pengelolaan data siswa |
| `/kelas` | Pengelolaan kelas dan wali kelas |
| `/absensi` | Pencatatan absensi |
| `/rekapitulasi` | Rekap harian, mingguan, dan bulanan |
| `/laporan` | Laporan kehadiran |
| `/pengaturan` | Pengaturan profil dan identitas sekolah |

## Catatan keamanan

- Jangan unggah file `.env` ke repository publik. File tersebut berisi konfigurasi lokal dan kemungkinan kredensial.
- Gunakan `.env.example` sebagai templat konfigurasi.
- Folder `vendor/` dan `node_modules/` tidak disertakan; keduanya dapat dibuat ulang dengan Composer dan npm.
- Proyek ini merupakan prototipe dan README sumber menyatakan bahwa autentikasi/login belum tersedia.

## Lisensi

Periksa dan tentukan lisensi proyek sebelum penggunaan atau distribusi publik.
