# Sistem Pendaftaran Beasiswa Berbasis Web

Sistem pendaftaran beasiswa ini dirancang menggunakan *framework* Laravel (PHP) untuk memenuhi tugas Uji Sertifikasi Kompetensi (Serkom). Sistem memfasilitasi mahasiswa dalam mengajukan beasiswa (Akademik & Non-Akademik) secara daring berdasarkan validasi berkas pendukung dan prasyarat Nilai Indeks Prestasi Kumulatif (IPK).

## Struktur/Hirarki Folder
Proyek ini mengadopsi standar arsitektur Model-View-Controller (MVC) bawaan Laravel, dengan susunan hierarki krusial sebagai berikut:

- `app/` : Menyimpan kode inti/bisnis (Logika Utama).
  - `app/Models/Pendaftaran.php` : Definisi tabel basis data pendaftaran.
  - `app/Http/Controllers/BeasiswaController.php` : Tempat mendefinisikan pengkondisian alur IPK, proses validasi form pendaftaran, dan unggah file.
- `database/migrations/` : Berisi *script* pembangunan skema tabel MySQL.
- `public/uploads/` : Menyimpan aset dinamis seperti file PDF, JPG, dan ZIP yang diunggah pelamar beasiswa melalui form web.
- `resources/` : Menyimpan seluruh aspek rancangan antarmuka pengguna *(View/UI)*.
  - `resources/views/layouts/app.blade.php` : Struktur kerangka HTML, pengaplikasian *Bootstrap 5* dan menu *Navbar*.
  - `resources/views/beasiswa/` : Konten per bagian untuk menu syarat, daftar, dan hasil pendaftaran.
- `routes/web.php` : Definisi pemetaan/rute navigasi (*routing URL*) agar tampilan antarmuka terkoneksi ke alur pemrograman Web.
- `.env` : Tempat mendefinisikan parameter konfigurasi pangkalan data (MySQL/Server).

## Sumber Daya Instalasi (*Pre-requisites*)
- PHP Interpreter (>= v8.1) terintegrasi pada program *Web Server* seperti XAMPP atau Laragon.
- Composer (Package Manager untuk PHP).
- Basis data MySQL / MariaDB lokal.

## Cara Menjalankan Eksekusi *Source Code*
1. Buat _database_ secara manual di phpMyAdmin dengan mengetik nama **`db_beasiswa`** (hanya namanya saja).
2. Lakukan *clone* atau salin folder proyek. Pastikan Terminal berada di direktori akar (*root*) folder.
3. Jalankan _command_ CLI berikut untuk membuat skema basis data mysql:
   ```bash
   php artisan migrate
   ```
4. Aktifkan *server* pengembangan menggunakan *command line*:
   ```bash
   php artisan serve
   ```
5. Akses aplikasi Anda dengan mesin peramban web pada *URL* `http://127.0.0.1:8000/`.