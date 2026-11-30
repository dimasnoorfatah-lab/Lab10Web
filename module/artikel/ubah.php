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
