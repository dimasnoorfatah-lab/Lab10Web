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
