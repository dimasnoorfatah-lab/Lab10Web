<?php
<<<<<<< HEAD
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>$secure]);
    session_start();
}
require_once __DIR__.'/config.php';
function url(string $route=''): string {
    $base = BASE_URL !== '' ? rtrim(BASE_URL,'/') : rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/');
    if ($base === '/' || $base === '.') $base='';
    if (!PRETTY_URLS) {
        $parts = explode('?', $route, 2);
        $target = $base.'/index.php?route='.rawurlencode(ltrim($parts[0],'/'));
        return isset($parts[1]) ? $target.'&'.$parts[1] : $target;
    }
    return $base.'/'.ltrim($route,'/');
}
function h($value): string { return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8'); }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '',$_POST['csrf'] ?? '')) { http_response_code(400); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
require_once __DIR__.'/class/Database.php'; require_once __DIR__.'/class/Form.php'; require_once __DIR__.'/class/Auth.php';
$path=parse_url($_SERVER['REQUEST_URI'] ?? '/',PHP_URL_PATH) ?: '/';
$base=BASE_URL !== '' ? rtrim(BASE_URL,'/') : rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '')),'/');
if($base && str_starts_with($path,$base)) $path=substr($path,strlen($base));
$pathInfo=$_SERVER['PATH_INFO'] ?? '';
$route=trim($_GET['route'] ?? ($pathInfo ?: $path),'/');
if($route==='' || $route==='index.php') $route='artikel/index';
$route=str_replace('index.php/','',$route);
$routes=[
 'artikel/index'=>__DIR__.'/module/artikel/index.php','artikel/tambah'=>__DIR__.'/module/artikel/tambah.php',
 'artikel/ubah'=>__DIR__.'/module/artikel/ubah.php','artikel/hapus'=>__DIR__.'/module/artikel/hapus.php',
 'auth/register'=>__DIR__.'/module/auth/register.php','auth/login'=>__DIR__.'/module/auth/login.php',
 'auth/logout'=>__DIR__.'/module/auth/logout.php','dashboard/index'=>__DIR__.'/module/dashboard/index.php'
];
$protected=['dashboard/index','artikel/index','artikel/tambah','artikel/ubah','artikel/hapus'];
if(in_array($route,$protected,true)) Auth::requireLogin();
if($route==='auth/login' && Auth::check()) { header('Location: '.url('dashboard/index')); exit; }
if(isset($routes[$route]) && in_array($route,['artikel/tambah','artikel/ubah','artikel/hapus'],true)) csrf_check();
require __DIR__.'/template/header.php'; require __DIR__.'/template/sidebar.php';
if(isset($routes[$route])) require $routes[$route]; else { http_response_code(404); echo '<section class="card"><h2>404 — Halaman tidak ditemukan</h2><p>Route tidak tersedia.</p></section>'; }
require __DIR__.'/template/footer.php';
=======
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
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
