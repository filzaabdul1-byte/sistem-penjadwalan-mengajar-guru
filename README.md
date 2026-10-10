# Sistem Penjadwalan Mengajar Guru

Aplikasi web untuk mengelola jadwal mengajar guru: data guru, mata pelajaran, kelas, ruang, dan jadwal mengajar. Dilengkapi **deteksi bentrok jadwal** (guru, kelas, dan ruang), filter jadwal, serta tampilan jadwal mingguan.

Dibangun dengan **Laravel 13**, database **SQLite**, tampilan **Blade + Bootstrap 5 (CDN)** tanpa build npm. Seluruh pesan dan tampilan memakai bahasa Indonesia.

## Fitur

- Login manual (Auth bawaan Laravel, password di-hash) dengan role **admin** dan **guru**.
- Dashboard: admin melihat jumlah guru/mapel/kelas/ruang/jadwal; guru melihat jumlah jadwal miliknya.
- CRUD Guru, Mata Pelajaran, Kelas, Ruang (khusus admin) dengan validasi kolom wajib, kode unik, dan konfirmasi hapus.
- Saat menambah guru, akun login (email + password) ikut dibuat otomatis dan terhubung ke data guru.
- Data yang masih dipakai di jadwal tidak dapat dihapus (dicek lewat relasi).
- CRUD Jadwal dengan deteksi bentrok: jadwal disimpan hanya jika tidak bentrok. Jadwal berurutan (selesai 09:00, mulai 09:00) tidak dianggap bentrok.
- Daftar jadwal dengan filter guru, kelas, mapel, dan hari.
- Tampilan jadwal mingguan (Senin–Sabtu). Guru hanya melihat jadwal miliknya sendiri.

## Cara Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # di Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Aplikasi dapat diakses di http://127.0.0.1:8000

## Akun Demo

| Role  | Email               | Password    |
|-------|---------------------|-------------|
| Admin | admin@sekolah.test  | password123 |
| Guru  | guru1@sekolah.test  | password123 |
| Guru  | guru2@sekolah.test  | password123 |
| Guru  | guru3@sekolah.test  | password123 |

## Menjalankan Pengujian

```bash
php artisan test
```

Test memakai SQLite in-memory, aman dijalankan kapan saja tanpa mengubah data di `database/database.sqlite`.
