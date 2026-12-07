# Lab10Web — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Aplikasi PHP modular untuk XAMPP/Laragon dengan MySQL/MariaDB. Fitur: registrasi dengan `password_hash`, login dengan `password_verify`, session dan regenerasi ID, logout, otorisasi server-side, role, serta CRUD artikel dasar dengan prepared statements dan token CSRF.

> Modul mengasumsikan base project Praktikum 10 tersedia. Karena base project tidak dilampirkan bersama tugas, ZIP ini menyertakan kerangka kompatibel `class/`, `module/`, `template/`, front controller, dan CRUD artikel agar dapat langsung dicoba. Jika Anda sudah punya project Praktikum 10, pindahkan integrasi auth ini ke project tersebut dan pertahankan CRUD lama.

## Menjalankan lewat XAMPP dan phpMyAdmin
1. Ekstrak folder `Lab10Web` ke `C:\xampp\htdocs\Lab10Web` (Windows) atau direktori document root Apache/Laragon Anda.
2. Jalankan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql` dari folder ini, lalu klik **Import/Go**. Skrip membuat database `praktikum11` dan tabel `users` serta `articles`.
4. Buka `class/../config.php` (file `config.php`) dan sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME`. Default XAMPP adalah root tanpa password.
5. Buka `http://localhost/Lab10Web/index.php?route=auth%2Fregister`, buat akun, lalu login.
6. Dashboard, daftar artikel, tambah, ubah, dan hapus memerlukan login. Pengguna hanya bisa mengubah/menghapus artikel miliknya; admin dapat mengelola semua artikel.
7. Untuk role admin: daftar akun seperti biasa, lalu jalankan di tab SQL phpMyAdmin: `UPDATE users SET role='admin' WHERE email='email-anda@example.com';` lalu login ulang.

## Konfigurasi URL
Mode default tidak memakai `mod_rewrite`, jadi tidak perlu mengubah konfigurasi Apache. URL aplikasi memakai format `index.php?route=auth%2Flogin`; semua tautan internal dibuat otomatis. Bila ingin URL pendek, ubah `PRETTY_URLS` ke `true` di `config.php` dan aktifkan `mod_rewrite` serta `AllowOverride All`. Router mendeteksi nama folder otomatis. Untuk root domain/virtual host, sesuaikan `BASE_URL` bila deteksi otomatis tidak cocok.

## Route
- `index.php?route=auth%2Fregister`, `index.php?route=auth%2Flogin`, `index.php?route=auth%2Flogout`
- `index.php?route=dashboard%2Findex`
- `index.php?route=artikel%2Findex`, `index.php?route=artikel%2Ftambah`, `index.php?route=artikel%2Fubah&id=ID`, `index.php?route=artikel%2Fhapus&id=ID` (hapus melalui POST)
- Route lain ditolak dengan 404; dashboard dan seluruh route artikel dilindungi di server.

## Pengujian singkat
- Registrasi menolak email invalid, password kurang dari 8 karakter, konfirmasi tidak cocok, dan email duplikat.
- Password di database berupa hash, bukan teks biasa.
- Login salah menampilkan pesan umum; login benar menetapkan session.
- Akses dashboard tanpa login diarahkan ke login; refresh mempertahankan session.
- Logout menghapus session/cookie; akses dashboard berikutnya meminta login.
- URL yang tak terdaftar mengembalikan 404. Route edit/hapus memeriksa kepemilikan artikel; role admin dapat mengelola lintas pengguna.

## Catatan
Dibutuhkan PHP 8+ (fitur tipe dan `str_starts_with`), ekstensi `mysqli`, MySQL/MariaDB, serta mysqlnd untuk `get_result()`. Logout memakai GET mengikuti demonstrasi modul; aplikasi produksi sebaiknya menggunakan POST+CSRF. Jangan unggah kredensial database produksi ke repositori publik.
