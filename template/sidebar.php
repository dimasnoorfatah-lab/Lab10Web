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
