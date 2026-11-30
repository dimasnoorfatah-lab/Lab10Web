<?php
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
