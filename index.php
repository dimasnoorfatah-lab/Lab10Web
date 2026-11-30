<?php
// Front Controller + Router (whitelist)
ob_start();          // agar header() redirect tetap bisa dipakai setelah template dimuat
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require __DIR__ . "/config.php";   // memberi variabel $config (pretty_url)

/* ---------- helper ---------- */
$base = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
define("BASE_URL", $base);
define("PRETTY_URL", !empty($config["pretty_url"]));

function url($path = "")
{
    $prefix = BASE_URL . (PRETTY_URL ? "" : "/index.php");
    return $prefix . "/" . ltrim($path, "/");
}
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function redirect($path)
{
    header("Location: " . url($path));
    exit;
}
function flash($msg = null)
{
    if ($msg !== null) { $_SESSION["flash"] = $msg; return null; }
    $m = $_SESSION["flash"] ?? "";
    unset($_SESSION["flash"]);
    return $m;
}

/* ---------- baca path dari URL ---------- */
$uri  = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
$path = (BASE_URL !== "" && strpos($uri, BASE_URL) === 0) ? substr($uri, strlen(BASE_URL)) : $uri;
if (strpos($path, "/index.php") === 0) {
    $path = substr($path, strlen("/index.php"));
}
if (!empty($_SERVER["PATH_INFO"]) && trim($path, "/") === "") {
    $path = $_SERVER["PATH_INFO"];
}
$path = trim($path, "/");
if ($path === "") $path = "artikel/index";

$segments = array_values(array_filter(explode("/", $path)));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

/* ---------- whitelist route ---------- */
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="page-head"><div><h2>404 - Halaman tidak ditemukan</h2>'
       . '<p>Modul atau halaman yang Anda buka tidak terdaftar.</p></div></div>';
    echo '<a class="btn" href="' . e(url("artikel/index")) . '">Kembali ke daftar artikel</a>';
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
