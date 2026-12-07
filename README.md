<<<<<<< HEAD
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
=======
# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: konsep OOP pada PHP (class, object, visibility), class library
(`Form` dan `Database`), serta kerangka aplikasi modular dengan front controller, routing whitelist,
template, dan URL rewrite (`.htaccess`).

Aplikasi utamanya adalah **Redaksi**, CRUD artikel yang dibangun dengan struktur modular.
Latihan class dan object ada di folder `latihan/`.

## Daftar Isi
1. [Kebutuhan Perangkat](#kebutuhan-perangkat)
2. [Instalasi](#instalasi)
3. [Konfigurasi Database](#konfigurasi-database)
4. [Struktur Folder](#struktur-folder)
5. [Daftar Route](#daftar-route)
6. [Hasil Output](#hasil-output)
7. [Langkah Pengujian](#langkah-pengujian)
8. [Kendala dan Solusi](#kendala-dan-solusi)

## Kebutuhan Perangkat
- PHP 8.0 atau lebih baru (ekstensi `mysqli` aktif)
- Apache (XAMPP/Laragon) dengan `mod_rewrite`
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Import `database.sql` lewat phpMyAdmin (tab **Impor**).
4. Buka `http://localhost/lab10_php_oop/artikel/index`.

Alternatif tanpa Apache, jalankan di dalam folder project:

```
php -S localhost:8000 router.php
```

lalu buka `http://localhost:8000/`.

## Konfigurasi Database
Atur koneksi di `config.php`:

```php
$config = [
    "host"       => "localhost",
    "username"   => "root",
    "password"   => "",
    "db_name"    => "latihan_oop",
    "pretty_url" => true
];
```

| Pengaturan | Keterangan |
|------------|------------|
| `db_name` | Nama database. Dibuat otomatis oleh `database.sql`. |
| `pretty_url` | `true` untuk URL bersih (`/artikel/index`). Ubah ke `false` jika `mod_rewrite` tidak aktif (URL menjadi `/index.php/artikel/index`). |

`database.sql` membuat tabel `users` (Latihan 3) dan `artikel` (CRUD), beserta data contoh.
Jika database `latihan_oop` sudah punya tabel `artikel` dengan kolom berbeda, hapus tabel itu
(`DROP TABLE IF EXISTS artikel;`) lalu import ulang.

Jika folder project bukan `lab10_php_oop`, sesuaikan `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess          # URL rewrite (Apache)
├── router.php         # pengganti .htaccess untuk php -S
├── config.php         # konfigurasi database
├── database.sql       # skema + data contoh
├── index.php          # front controller / router (whitelist)
├── assets/
│   └── style.css      # tampilan
├── class/
│   ├── Form.php       # class Form dinamis
│   └── Database.php   # class Database (MySQLi + prepared statement)
├── module/
│   └── artikel/       # index, tambah, ubah, hapus
├── template/          # header, sidebar, footer
├── latihan/           # Mobil, Mahasiswa, Form, Database, Produk
└── docs/screenshots/  # tangkapan layar untuk laporan
```

| Bagian | Tanggung jawab |
|--------|----------------|
| `index.php` | Gerbang utama aplikasi dan pengelola routing. |
| `config.php` | Konfigurasi koneksi database. |
| `class/` | Class library yang dipakai ulang (Form dan Database). |
| `module/` | Halaman/fitur yang dikelompokkan per modul. |
| `template/` | Komponen layout bersama. |
| `.htaccess` | Aturan URL rewrite pada Apache. |

## Daftar Route
| URL | Fungsi |
|-----|--------|
| `/artikel/index` | Daftar artikel |
| `/artikel/tambah` | Form tulis artikel |
| `/artikel/ubah?id=1` | Form ubah artikel |
| `/artikel/hapus` (POST) | Hapus artikel |
| selain itu | Halaman 404 |

Halaman latihan dibuka langsung lewat `/latihan/index.php`.

## Hasil Output

### 1. Daftar artikel (`/artikel/index`)
Daftar artikel dari database, lengkap dengan kategori, status, tag, tanggal, dan tombol Ubah/Hapus.

![Daftar artikel](docs/screenshots/01-daftar-artikel.png)

### 2. Tulis artikel (`/artikel/tambah`)
Form dibuat dengan class `Form`: field text, select, radio, checkbox, dan textarea.

![Tulis artikel](docs/screenshots/02-tulis-artikel.png)

### 3. Menu latihan (`/latihan/index.php`)
Daftar seluruh latihan praktikum.

![Menu latihan](docs/screenshots/03-menu-latihan.png)

### 4. Class dan object: Mobil (`/latihan/mobil.php`)
`$mobilA` dan `$mobilB` adalah dua object berbeda. Mengganti warna `$mobilA` tidak mengubah `$mobilB`.

![Class Mobil](docs/screenshots/04-class-mobil.png)

### 5. Latihan 1: Class Mahasiswa (`/latihan/mahasiswa.php`)
Tiga object dengan data berbeda. Setelah `ubahProgramStudi()` dipanggil pada `$m2`, hanya object kedua yang berubah.

![Class Mahasiswa](docs/screenshots/05-class-mahasiswa.png)

### 6. Latihan 2: Class Form dinamis (`/latihan/form_input.php`)
Form dengan field text, email, password, date, radio, select, checkbox, dan textarea (nilai default, atribut `required`).

![Form dinamis](docs/screenshots/06-form-dinamis.png)

### 7. Latihan 3: Class Database (`/latihan/test_koneksi.php`)
Koneksi berhasil, data user dibaca dari database, serta ada uji insert dan delete memakai prepared statement.

![Class Database](docs/screenshots/07-class-database.png)

### 8. Integrasi Form dan Database (`/latihan/form_user.php`)
Form dibuat oleh class `Form`, sedangkan penyimpanan dilakukan oleh class `Database`.

![Form user](docs/screenshots/08-form-user.png)

### 9. Latihan pengayaan A: Class Produk (`/latihan/produk.php`)
Harga dan stok berubah lewat method `ubahHarga()` dan `tambahStok()` (property bersifat private).

![Class Produk](docs/screenshots/09-class-produk.png)

## Langkah Pengujian
1. Buka `/artikel/index`: daftar artikel tampil.
2. Buka `/artikel/tambah`, kosongkan judul lalu simpan: pesan error muncul dan isian lain tidak hilang.
3. Isi form dengan benar lalu simpan: artikel baru muncul di daftar.
4. Klik **Ubah**, ganti data, lalu simpan.
5. Klik **Hapus** dan konfirmasi: artikel terhapus.
6. Buka `/admin/rahasia`: tampil halaman 404 (route tidak ada di whitelist).
7. Uji input berisi tanda kutip (`'`, `"`) dan `<b>`: tersimpan dan tampil aman.
8. Buka `/latihan/index.php` dan jalankan setiap latihan.

## Kendala dan Solusi
| Kendala | Solusi |
|---------|--------|
| Import `database.sql` gagal dengan error `Unknown column 'kategori'` karena tabel `artikel` lama sudah ada | Hapus tabel lama (`DROP TABLE IF EXISTS artikel;`) lalu import ulang `database.sql`. |
| URL bersih tidak terbaca | Pastikan `mod_rewrite` aktif, `AllowOverride All`, dan `RewriteBase` sesuai nama folder. Atau set `pretty_url` ke `false`. |
| Koneksi database gagal | Periksa `config.php` dan pastikan MySQL di XAMPP berjalan. |
| Tampilan tidak berubah setelah update | Tekan Ctrl+F5 agar cache CSS diperbarui. |

## Catatan Keamanan
- Semua query yang menerima input memakai **prepared statement** (mencegah SQL injection).
- Semua nilai yang dicetak di-escape dengan `htmlspecialchars` (mencegah XSS).
- Router memakai **whitelist route**, sehingga path file tidak dibentuk langsung dari input URL.
- Penghapusan hanya diterima lewat metode POST.
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
