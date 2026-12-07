<?php
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';
require __DIR__ . "/_layout_top.php";

$pesan = "";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Email harus valid.";
    if (!$errors) {
        try {
            $db = new Database();
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan." : "Data gagal disimpan (email mungkin sudah terdaftar).";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->setValues($_POST);
$form->setErrors($errors);

latihan_head("Tambah Pengguna");
?>
<h2>Form Input User (OOP)</h2>
<?php if ($pesan): ?><div class="msg"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="test_koneksi.php">Lihat daftar user</a></p>
</body></html>
