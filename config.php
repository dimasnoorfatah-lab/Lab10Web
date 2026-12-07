<?php
<<<<<<< HEAD
// Sesuaikan dengan pengaturan MySQL XAMPP/Laragon Anda.
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'praktikum11');
// Kosong = otomatis mengikuti nama folder project (contoh /Lab10Web).
define('BASE_URL', '');
// false = tidak memerlukan mod_rewrite; URL memakai index.php?route=...
define('PRETTY_URLS', false);
=======
// Konfigurasi koneksi database - sesuaikan dengan MySQL lokal (XAMPP/Laragon).
$config = [
    "host"       => "localhost",
    "username"   => "root",
    "password"   => "",
    "db_name"    => "latihan_oop",
    // true  : URL bersih (/artikel/tambah) -> butuh .htaccess (Apache) atau router.php (php -S)
    // false : URL memakai index.php (/index.php/artikel/tambah) -> tanpa mod_rewrite
    "pretty_url" => true
];
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
