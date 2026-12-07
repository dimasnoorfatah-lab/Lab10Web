<<<<<<< HEAD
<?php $pesan=''; if($_SERVER['REQUEST_METHOD']==='POST') { $judul=trim($_POST['judul']??''); $isi=trim($_POST['isi']??''); if($judul===''||$isi==='') $pesan='Judul dan isi wajib diisi.'; else { try { (new Database())->createArticle($judul,$isi,(int)Auth::user()['id']); header('Location: '.url('artikel/index')); exit; } catch(Throwable $e) { error_log($e->getMessage()); $pesan='Artikel gagal disimpan.'; } } } ?><section class="card"><div class="eyebrow">ARTIKEL</div><h1>Tambah Artikel</h1><?php if($pesan): ?><div class="alert"><?= h($pesan) ?></div><?php endif; ?><form method="post" class="form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label for="judul">Judul</label><input id="judul" name="judul" maxlength="200" required value="<?= h($_POST['judul']??'') ?>"><label for="isi">Isi artikel</label><textarea id="isi" name="isi" rows="9" required><?= h($_POST['isi']??'') ?></textarea><button class="button">Simpan artikel</button></form></section>
=======
<?php
require_once __DIR__ . "/_form.php";

$errors = [];
$values = ["status" => "draft"];
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$d, $errors] = validasiArtikel($_POST, $OPSI_KATEGORI, $OPSI_STATUS, $OPSI_TAG);
    $values = $d;   // data input tidak hilang saat ada error
    if (!$errors) {
        try {
            $db = new Database();
            if ($db->insertArtikel($d["judul"], $d["kategori"], $d["status"], implode(",", $d["tag"]), $d["isi"])) {
                flash("Artikel berhasil ditambahkan.");
                redirect("artikel/index");
            }
            $pesanError = "Data gagal disimpan.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesanError = "Terjadi kesalahan: " . $ex->getMessage();
        }
    }
}

$form = buatFormArtikel(url("artikel/tambah"), "Simpan artikel", $OPSI_KATEGORI, $OPSI_STATUS, $OPSI_TAG);
$form->setValues($values);
$form->setErrors($errors);
$form->setCancel(url("artikel/index"), "Batal");
?>
<div class="page-head">
    <div>
        <h2>Tulis artikel</h2>
        <p>Isi data artikel, lalu simpan.</p>
    </div>
</div>
<?php if ($pesanError): ?><div class="msg err" role="alert"><?= e($pesanError) ?></div><?php endif; ?>
<div class="card"><?php $form->displayForm(); ?></div>
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
