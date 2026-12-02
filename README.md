# Project 8 - Laravel 12 dan Fortify
Riski Amanda                                                
NIM : 0702243150                                                                
Dosen : Suhendri, M.Kom MataKuliah : Programan Berbasis Web Lanjutan                                        
Project ini adalah pengembangan Sistem Akademik dari MVC sederhana menjadi
aplikasi menggunakan Framework Laravel 12.

## Materi

- Routing dan middleware.
- Controller dan resource controller.
- Eloquent Model.
- Migration dan seeder.
- Blade template.
- Validasi request.
- Authentication menggunakan Laravel Fortify.
- CRUD Mahasiswa.

CRUD Dosen dan Matakuliah.

## Menjalankan project

1. Jalankan `composer install` jika folder `vendor` belum tersedia.
2. Salin `.env.example` ke `.env`, lalu jalankan `php artisan key:generate`.
3. Sesuaikan koneksi database pada `.env`. Konfigurasi contoh menggunakan SQLite;
   untuk MySQL, buat database `dbakademik8` dan atur `DB_CONNECTION=mysql` serta
   `DB_DATABASE=dbakademik8`.
4. Jalankan `php artisan migrate --seed`.
5. Buka `http://localhost/project8/public`.

## Akun awal

- Email: `admin@mail.com`
- Password: `admin`

## Route utama

- `/` - halaman guest.
- `/login` - halaman login Fortify.
- `/dashboard` - dashboard setelah login.
- `/mahasiswa` - CRUD Mahasiswa.
- `/dosen` - CRUD Dosen (NIDN, nama, dan alamat).
- `/matakuliah` - CRUD Matakuliah (kode, nama, dan 1-6 SKS).

Jalankan `php artisan migrate --seed` setelah menarik perubahan untuk membuat
tabel Dosen dan Matakuliah. Jalankan `php artisan test` untuk memverifikasi
aplikasi.
