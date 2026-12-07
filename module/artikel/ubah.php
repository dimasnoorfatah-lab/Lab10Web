<<<<<<< HEAD
<?php $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $db=new Database(); $item=$id?$db->article($id):null; if(!$item) { http_response_code(404); echo '<section class="card"><h2>Artikel tidak ditemukan.</h2></section>'; return; } if((int)$item['user_id']!==(int)Auth::user()['id'] && Auth::user()['role']!=='admin') { http_response_code(403); echo '<section class="card"><h2>403 — Anda hanya dapat mengubah artikel sendiri.</h2></section>'; return; } $pesan=''; if($_SERVER['REQUEST_METHOD']==='POST') { $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); if($judul===''||$isi==='') $pesan='Judul dan isi wajib diisi.'; else { $db->updateArticle((int)$id,$judul,$isi); header('Location: '.url('artikel/index')); exit; } } ?><section class="card"><div class="eyebrow">ARTIKEL</div><h1>Ubah Artikel</h1><?php if($pesan): ?><div class="alert"><?= h($pesan) ?></div><?php endif; ?><form method="post" class="form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label for="judul">Judul</label><input id="judul" name="judul" maxlength="200" required value="<?= h($_POST['judul']??$item['judul']) ?>"><label for="isi">Isi artikel</label><textarea id="isi" name="isi" rows="9" required><?= h($_POST['isi']??$item['isi']) ?></textarea><button class="button">Simpan perubahan</button></form></section>
=======
<?php
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    echo '<div class="page-head"><h2>404 - Artikel tidak ditemukan</h2></div><a class="btn" href="' . e(url("artikel/index")) . '">Kembali ke daftar artikel</a>';
    return;
}

$errors = [];
$pesanError = "";
$values = null;

try {
    $db = new Database();
    $artikel = $db->getArtikel($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo '<div class="msg err">' . e($ex->getMessage()) . '</div>';
    return;
}

if (!$artikel) {
    http_response_code(404);
    echo '<div class="page-head"><h2>404 - Artikel tidak ditemukan</h2></div><a class="btn" href="' . e(url("artikel/index")) . '">Kembali ke daftar artikel</a>';
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$d, $errors] = validasiArtikel($_POST, $OPSI_KATEGORI, $OPSI_STATUS, $OPSI_TAG);
    $values = $d;
    if (!$errors) {
        if ($db->updateArtikel($id, $d["judul"], $d["kategori"], $d["status"], implode(",", $d["tag"]), $d["isi"])) {
            flash("Artikel berhasil diubah.");
            redirect("artikel/index");
        }
        $pesanError = "Data gagal diubah.";
    }
} else {
    $artikel["tag"] = $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]);
    $values = $artikel;
}

$form = buatFormArtikel(url("artikel/ubah") . "?id=" . $id, "Simpan perubahan", $OPSI_KATEGORI, $OPSI_STATUS, $OPSI_TAG);
$form->setValues($values);
$form->setErrors($errors);
$form->setCancel(url("artikel/index"), "Batal");
?>
<div class="page-head">
    <div>
        <h2>Ubah artikel</h2>
        <p>Perbarui data artikel, lalu simpan perubahan.</p>
    </div>
</div>
<?php if ($pesanError): ?><div class="msg err" role="alert"><?= e($pesanError) ?></div><?php endif; ?>
<div class="card"><?php $form->displayForm(); ?></div>
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
