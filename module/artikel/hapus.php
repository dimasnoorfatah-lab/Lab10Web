<?php
// Hapus hanya lewat POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
try {
    if ($id) {
        $db = new Database();
        flash($db->deleteArtikel($id) ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.");
    } else {
        flash("ID tidak valid.");
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    flash("Terjadi kesalahan: " . $ex->getMessage());
}
redirect("artikel/index");
