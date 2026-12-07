<?php
// Dipakai HANYA untuk PHP built-in server:
//   php -S localhost:8000 router.php
// Berperan seperti .htaccess: file/folder nyata dilayani langsung, selain itu ke index.php.
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== "/" && is_file($file)) {
    return false; // layani file statis / file latihan apa adanya
}
$_SERVER["SCRIPT_NAME"] = "/index.php";
$_SERVER["SCRIPT_FILENAME"] = __DIR__ . "/index.php";
require __DIR__ . "/index.php";
