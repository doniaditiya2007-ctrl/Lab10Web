# Lab10Web — PHP OOP dan Framework Modular

Project praktikum PHP OOP dengan class `Mobil`, `Mahasiswa`, `Form`, `Database`, database MySQL/MariaDB, CRUD artikel dan kategori, template, front controller, routing whitelist, dan `.htaccess`.

## Kebutuhan
- XAMPP atau Laragon (Apache, PHP 8+, MySQL/MariaDB)
- Visual Studio Code
- Browser
- Terminal/CMD Windows

## Instalasi tanpa phpMyAdmin
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka CMD, lalu jalankan:
   ```bat
   cd C:\xampp\mysql\bin
   mysql -u root
   ```
   Jika root memakai password: `mysql -u root -p`.
4. Pada prompt `MariaDB [(none)]>`, jalankan:
   ```sql
   source C:/xampp/htdocs/Lab10Web/database.sql;
   ```
5. Pastikan `config.php` sesuai username/password MySQL lokal. Default XAMPP umumnya root tanpa password.
6. Pastikan Apache mengaktifkan `mod_rewrite` dan `AllowOverride All`. XAMPP umumnya sudah mengaktifkan mod_rewrite; jika URL rewrite tidak bekerja, periksa `C:\xampp\apache\conf\httpd.conf`.
7. Buka `http://localhost/Lab10Web/` atau `http://localhost/Lab10Web/artikel/index`.

## Route
- `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1`, `/artikel/hapus?id=1`
- `/kategori/index`, `/kategori/tambah`, `/kategori/ubah?id=1`, `/kategori/hapus?id=1`
- `/latihan_mobil.php`, `/latihan_mahasiswa.php`, `/form_input.php`

## Struktur
- `class/`: class Mobil, Form, Database
- `module/`: fitur artikel dan kategori
- `template/`: header, sidebar, footer
- `config.php`: konfigurasi koneksi
- `index.php`: front controller/router
- `.htaccess`: URL rewrite
- `database.sql`: pembuatan database dan tabel

## Pengujian
1. Buka latihan Mobil dan Mahasiswa.
2. Uji semua jenis field pada Form Dinamis dan kirim data.
3. Tambah kategori, ubah, lalu hapus kategori yang tidak dipakai.
4. Tambah artikel, lihat daftar, ubah, dan hapus artikel.
5. Buka `/admin/rahasia`; halaman harus menampilkan 404.
6. Uji karakter khusus pada judul/isi, misalnya tanda kutip dan `<script>`; data harus ditampilkan sebagai teks, bukan dieksekusi.

## Catatan
Aplikasi latihan ini belum dilengkapi autentikasi/otorisasi pengguna dan proteksi CSRF. Hapus data menggunakan tautan GET hanya untuk kebutuhan demonstrasi praktikum; aplikasi produksi sebaiknya memakai POST + token CSRF.
