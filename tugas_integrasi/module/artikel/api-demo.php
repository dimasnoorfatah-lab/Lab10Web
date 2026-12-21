<?php
if (!Auth::check()) { Auth::requireLogin(); }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_token'];
$categories=(new Database())->all('SELECT id,nama FROM kategori ORDER BY nama');
$pageTitle='Demo API Artikel';
?>
<h2>Demo API Artikel (Fetch)</h2>
<p>Halaman ini mengambil data dari endpoint REST API dan mengirim perubahan tanpa memuat ulang halaman.</p>
<div id="api-demo" data-endpoint="<?= htmlspecialchars(BASE_URL.'/api/artikel.php',ENT_QUOTES,'UTF-8') ?>" data-csrf-token="<?= htmlspecialchars($csrf,ENT_QUOTES,'UTF-8') ?>">
  <div class="actions"><button type="button" id="reload-articles">Muat Ulang Data</button><span id="article-count" aria-live="polite"></span></div>
  <div id="api-message" class="notice" role="status" aria-live="polite">Memuat data artikel...</div>
  <section><h3>Tambah Artikel melalui API (POST)</h3>
    <form id="api-article-form">
      <div class="form-group"><label for="api-judul">Judul</label><input id="api-judul" name="judul" maxlength="180" required></div>
      <div class="form-group"><label for="api-isi">Isi Artikel</label><textarea id="api-isi" name="isi" required></textarea></div>
      <div class="form-group"><label for="api-kategori">Kategori</label><select id="api-kategori" name="kategori_id"><option value="">Tanpa kategori</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nama'],ENT_QUOTES,'UTF-8') ?></option><?php endforeach; ?></select></div>
      <div class="form-group"><label for="api-status">Status</label><select id="api-status" name="status"><option value="draft">Draft</option><option value="publikasi">Publikasi</option></select></div>
      <div class="form-group"><label for="api-tag">Tag</label><input id="api-tag" name="tag" maxlength="255"></div>
      <button type="submit" id="api-submit">Simpan melalui Fetch</button>
    </form>
  </section>
  <h3>Daftar Artikel dari API</h3><div id="article-list" class="api-list"></div>
</div>
<script src="<?= htmlspecialchars(BASE_URL.'/assets/js/artikel-api.js',ENT_QUOTES,'UTF-8') ?>" defer></script>
