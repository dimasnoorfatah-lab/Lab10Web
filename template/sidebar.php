<<<<<<< HEAD
<aside class="sidebar"><div class="side-title">Navigasi</div><nav><?php if(Auth::check()): ?><a href="<?= h(url('dashboard/index')) ?>">Dashboard</a><a href="<?= h(url('artikel/index')) ?>">Daftar Artikel</a><a href="<?= h(url('artikel/tambah')) ?>">Tambah Artikel</a><a href="<?= h(url('auth/logout')) ?>">Logout</a><?php else: ?><a href="<?= h(url('auth/login')) ?>">Login</a><a href="<?= h(url('auth/register')) ?>">Registrasi</a><?php endif; ?></nav></aside><div class="content">
=======
<?php
// $module dan $page berasal dari router (index.php)
$aktif = ($module ?? "") . "/" . ($page ?? "");
function navClass($rute, $aktif) { return in_array($aktif, (array)$rute, true) ? ' class="active"' : ''; }
?>
<aside class="side">
    <a class="brand" href="<?= e(url("artikel/index")) ?>">Redaksi<small>Kelola artikel</small></a>
    <nav aria-label="Menu utama">
        <a href="<?= e(url("artikel/index")) ?>"<?= navClass(["artikel/index", "artikel/ubah"], $aktif) ?>>Daftar artikel</a>
        <a href="<?= e(url("artikel/tambah")) ?>"<?= navClass("artikel/tambah", $aktif) ?>>Tulis artikel</a>
        <span class="group">Praktikum</span>
        <a href="<?= e(BASE_URL . "/latihan/index.php") ?>">Latihan 1-3</a>
    </nav>
    <div class="side-foot">Pemrograman Web<br>Praktikum 10</div>
</aside>
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
