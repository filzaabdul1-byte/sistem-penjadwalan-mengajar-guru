Bangun aplikasi web "Sistem Penjadwalan Mengajar Guru" dengan LARAVEL (versi stabil terbaru) di folder kerja saat ini. Mulai dari nol. Jangan bertanya balik, ambil keputusan teknis sendiri, dan kerjakan sampai selesai. Buat sederhana: fokus pada fitur yang berjalan, tanpa over-engineering. Semua teks antarmuka dan pesan memakai BAHASA INDONESIA.

TEKNOLOGI
- Database SQLite (database/database.sqlite), Blade + Bootstrap 5 via CDN (tanpa npm build), responsif.
- Login manual dengan Auth bawaan Laravel (tanpa Breeze/Jetstream). Password di-hash.
- Satu layout (layouts/app.blade.php) dengan navbar sesuai role. Flash message sukses/gagal dan error validasi per kolom.

DATABASE (migration + model + relasi + foreign key)
- users: name, email (unique), password, role (admin/guru), teacher_id (nullable, FK teachers)
- teachers: kode_guru (unique), nama_lengkap, status (aktif/nonaktif)
- subjects: kode_mapel (unique), nama_mapel
- classes (model Kelas): nama_kelas (unique), tingkat
- rooms: kode_ruang (unique), nama_ruang, status (tersedia/tidak tersedia)
- schedules: teacher_id, subject_id, class_id, room_id (FK semua), hari (Senin-Sabtu), jam_mulai, jam_selesai

SEEDER
- Admin: admin@sekolah.test / password123
- 3 guru + akun (guru1@sekolah.test ... guru3@sekolah.test / password123, role guru, terhubung ke data guru)
- 4 mapel, 4 kelas, 4 ruang, 6 jadwal contoh yang tidak bentrok.

FITUR
1. Login/logout. Tamu diarahkan ke login. Middleware role: halaman admin diakses Guru = 403.
2. Dashboard: Admin melihat jumlah guru, mapel, kelas, ruang, jadwal. Guru melihat jumlah jadwal miliknya.
3. CRUD (khusus Admin): Guru, Mata Pelajaran, Kelas, Ruang. Ada daftar, tambah, ubah, hapus dengan konfirmasi. Validasi kolom wajib dan kode unik (saat ubah abaikan ID sendiri). Saat tambah guru, sekaligus buat akun login (email + password) yang terhubung. Data yang masih dipakai di jadwal TIDAK boleh dihapus, tampilkan pesan jelas (cek relasi sebelum hapus).
4. CRUD Jadwal (Admin): pilih guru, mapel, kelas, hari, jam mulai, jam selesai, ruang. Validasi semua wajib dan jam_selesai harus setelah jam_mulai.
5. Deteksi bentrok (inti sistem): buat app/Services/ScheduleConflictService.php. Bentrok jika hari sama DAN mulai_baru < selesai_lama DAN selesai_baru > mulai_lama (jadwal berurutan 08:00-09:00 lalu 09:00-10:00 TIDAK bentrok). Cek 3 jenis: guru sama, kelas sama, ruang sama. Saat edit, abaikan jadwal itu sendiri. Jika bentrok: jangan simpan, kembali ke form dengan input terisi, tampilkan pesan spesifik (contoh: "Bentrok: Guru Budi sudah mengajar kelas X-1 pada Senin 07:00-08:30"). Berlaku untuk tambah dan ubah.
6. Daftar jadwal dengan filter guru, kelas, mapel, hari + tombol Terapkan dan Reset. Jika kosong tampilkan "Jadwal belum tersedia." Gunakan eager loading.
7. Tampilan jadwal mingguan: tabel per hari (Senin-Sabtu) berisi guru, mapel, kelas, waktu, ruang, urut jam mulai. Tabel scrollable horizontal di layar kecil. Guru hanya melihat jadwal miliknya sendiri.

PENGUJIAN (feature test, jalankan sampai semua lulus)
- Login valid berhasil dan login salah ditolak
- Guru mengakses halaman admin = 403, tamu diarahkan ke login
- Jadwal valid tersimpan
- Bentrok guru, kelas, dan ruang masing-masing ditolak
- Jadwal berurutan tepat (09:00 setelah 09:00) diterima
- Jam selesai <= jam mulai ditolak
- Hapus data master yang dipakai jadwal ditolak
- Guru hanya melihat jadwal miliknya

PENUTUP
- Buat README.md singkat berbahasa Indonesia: deskripsi, cara instal (composer install, copy .env.example ke .env, php artisan key:generate, buat database/database.sqlite, php artisan migrate --seed, php artisan serve), akun demo, cara menjalankan test.
- Pastikan .gitignore benar, lalu git init dan commit (jangan push).
- Di akhir jalankan php artisan migrate:fresh --seed dan php artisan test, lalu tampilkan ringkasan singkat.

Mulai sekarang dan lanjutkan sampai selesai tanpa menunggu konfirmasi.