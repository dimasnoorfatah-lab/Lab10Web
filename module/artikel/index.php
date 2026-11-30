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
