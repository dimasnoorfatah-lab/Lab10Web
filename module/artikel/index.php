<<<<<<< HEAD
<?php try { $items=(new Database())->allArticles(); } catch(Throwable $e) { error_log($e->getMessage()); $items=[]; $dbError=true; } ?><div class="page-head"><div><div class="eyebrow">KONTEN</div><h1>Daftar Artikel</h1><p class="muted">Contoh CRUD modular yang dilindungi autentikasi.</p></div><a class="button" href="<?= h(url('artikel/tambah')) ?>">+ Artikel baru</a></div><?php if(!empty($dbError)): ?><div class="alert">Belum dapat membaca artikel. Pastikan SQL sudah diimpor.</div><?php elseif(!$items): ?><section class="card empty"><h2>Belum ada artikel</h2><p class="muted">Buat artikel pertama Anda.</p></section><?php else: ?><div class="article-list"><?php foreach($items as $a): ?><article class="card article"><div class="eyebrow">OLEH <?= h($a['penulis']) ?> · <?= h($a['created_at']) ?></div><h2><?= h($a['judul']) ?></h2><p><?= nl2br(h(mb_strimwidth($a['isi'],0,260,'…'))) ?></p><?php if((int)$a['user_id']===(int)Auth::user()['id'] || Auth::user()['role']==='admin'): ?><div class="actions"><a href="<?= h(url('artikel/ubah?id='.(int)$a['id'])) ?>">Ubah</a><form method="post" action="<?= h(url('artikel/hapus?id='.(int)$a['id'])) ?>" onsubmit="return confirm('Hapus artikel ini?')"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><button class="link danger" type="submit">Hapus</button></form></div><?php endif; ?></article><?php endforeach; ?></div><?php endif; ?>
=======
<?php
$pesan = flash();
$error = "";
$data  = [];
try {
    $db   = new Database();
    $data = $db->getAllArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $error = $ex->getMessage();
}
?>
<div class="page-head">
    <div>
        <h2>Daftar artikel</h2>
        <p><?= count($data) ?> artikel tersimpan</p>
    </div>
    <a class="btn" href="<?= e(url("artikel/tambah")) ?>">Tulis artikel</a>
</div>

<?php if ($pesan): ?><div class="msg" role="status"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($error): ?><div class="msg err" role="alert"><?= e($error) ?></div><?php endif; ?>

<div class="table-wrap">
<table>
    <thead>
        <tr><th>Artikel</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$data): ?>
        <tr><td colspan="6" class="empty">
            <strong>Belum ada artikel</strong>
            Mulai dengan menulis artikel pertama Anda.
        </td></tr>
    <?php endif; ?>
    <?php foreach ($data as $row): ?>
        <tr>
            <td>
                <span class="t-title"><?= e($row["judul"]) ?></span>
                <span class="t-excerpt"><?= e(mb_strimwidth($row["isi"], 0, 90, "...", "UTF-8")) ?></span>
            </td>
            <td><?= e($row["kategori"]) ?></td>
            <td><span class="chip chip-<?= $row["status"] === "publish" ? "publish" : "draft" ?>"><?= $row["status"] === "publish" ? "Publish" : "Draft" ?></span></td>
            <td>
                <?php foreach (array_filter(explode(",", $row["tag"])) as $t): ?>
                    <span class="tag"><?= e($t) ?></span>
                <?php endforeach; ?>
            </td>
            <td class="muted"><?= e(date("d/m/Y", strtotime($row["created_at"]))) ?></td>
            <td>
                <div class="actions">
                    <a class="btn btn-ghost btn-sm" href="<?= e(url("artikel/ubah") . "?id=" . (int)$row["id"]) ?>">Ubah</a>
                    <form method="post" action="<?= e(url("artikel/hapus")) ?>"
                          onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak bisa dibatalkan.')">
                        <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
