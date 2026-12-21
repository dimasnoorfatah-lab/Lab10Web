<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$categories = (new Database())->all('SELECT id, nama FROM kategori ORDER BY nama');
?>
<section id="article-browser" class="article-browser" data-endpoint="<?= e(BASE_URL) ?>/api/artikel-list.php">
    <div class="article-heading">
        <div>
            <h2>Daftar Artikel</h2>
            <p>Cari artikel dan jelajahi data menggunakan pagination tanpa memuat ulang halaman.</p>
        </div>
        <?php if (Auth::check()): ?><a class="button" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a><?php endif; ?>
    </div>

    <div class="article-filters">
        <div class="article-search">
            <label for="article-keyword">Cari artikel</label>
            <input type="search" id="article-keyword" placeholder="Ketik judul atau isi artikel..." autocomplete="off">
        </div>
        <div>
            <label for="article-per-page">Data per halaman</label>
            <select id="article-per-page">
                <option value="5">5</option><option value="10" selected>10</option><option value="20">20</option>
            </select>
        </div>
        <div>
            <label for="article-sort">Urutkan</label>
            <select id="article-sort">
                <option value="terbaru">Terbaru</option><option value="terlama">Terlama</option>
            </select>
        </div>
    </div>
    <p id="article-status" class="article-status" role="status" aria-live="polite">Memuat data artikel…</p>
    <div id="article-list" class="article-list" aria-live="polite"></div>
    <nav id="article-pagination" class="article-pagination" aria-label="Navigasi halaman artikel"></nav>
</section>
<script src="<?= e(BASE_URL) ?>/assets/js/artikel-list.js" defer></script>
