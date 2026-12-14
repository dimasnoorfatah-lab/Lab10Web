<?php
$loggedIn = Auth::check();
$user = Auth::user();
$csrf = $loggedIn ? csrf_token() : '';

$assetBase = BASE_URL !== ''
    ? rtrim(BASE_URL, '/')
    : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($assetBase === '/' || $assetBase === '.') {
    $assetBase = '';
}
$apiUrl = $assetBase . '/api/artikel.php';
?>
<section class="card">
    <div class="eyebrow">PRAKTIKUM 12 · REST API & FETCH</div>
    <h1>Daftar Artikel dari API</h1>
    <p class="muted">Data di bawah ini diambil secara asynchronous menggunakan Fetch API (<code><?= h($apiUrl) ?></code>) tanpa memuat ulang halaman.</p>

    <div id="daftar-artikel"
         class="article-list"
         aria-live="polite"
         data-api-url="<?= h($apiUrl) ?>"
         data-csrf="<?= h($csrf) ?>"
         data-user-id="<?= $loggedIn ? (int) $user['id'] : 0 ?>"
         data-user-role="<?= $loggedIn ? h($user['role']) : '' ?>">
        Memuat data...
    </div>
</section>

<section class="card">
    <?php if ($loggedIn): ?>
        <div class="eyebrow">KIRIM DATA VIA FETCH</div>
        <h2 id="form-title">Tambah Artikel (POST)</h2>
        <form id="form-artikel" class="form">
            <input type="hidden" id="edit-id" value="">
            <label for="judul">Judul</label>
            <input type="text" id="judul" maxlength="200" required>

            <label for="isi">Isi</label>
            <textarea id="isi" rows="6" required></textarea>

            <div class="actions" style="border-top:0;padding-top:0;margin-top:8px">
                <button type="submit" id="btn-submit" class="button">Simpan Artikel</button>
                <button type="button" id="btn-batal" class="link" hidden>Batal Edit</button>
            </div>
        </form>
        <p id="pesan-api" class="muted" aria-live="polite"></p>
    <?php else: ?>
        <p id="pesan-api" class="muted">
            Silakan <a href="<?= h(url('auth/login')) ?>">login</a> untuk menambah, mengubah, atau menghapus artikel melalui API.
        </p>
    <?php endif; ?>
</section>

<script src="<?= h($assetBase . '/assets/js/artikel-api.js') ?>" defer></script>
