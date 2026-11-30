<?php
require_once __DIR__ . '/../class/Form.php';
require __DIR__ . "/_layout_top.php";

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["value" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Cikarang, Bekasi"]);

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
    unset($hasil["pass"]); // password tidak ditampilkan ulang
    $form->setValues($_POST);
}

latihan_head("Form Mahasiswa");
?>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
<?php if ($hasil !== null): ?>
    <h3>Data yang dikirim (di-escape)</h3>
    <table>
    <?php foreach ($hasil as $k => $v): ?>
        <tr><td><?= htmlspecialchars($k, ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars(is_array($v) ? implode(", ", $v) : $v, ENT_QUOTES, "UTF-8") ?></td></tr>
    <?php endforeach; ?>
    </table>
<?php endif; ?>
</body></html>
