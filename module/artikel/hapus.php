<<<<<<< HEAD
<?php if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Metode tidak diizinkan.'); } $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $db=new Database(); $item=$id?$db->article($id):null; if(!$item) { http_response_code(404); exit('Artikel tidak ditemukan.'); } if((int)$item['user_id']!==(int)Auth::user()['id'] && Auth::user()['role']!=='admin') { http_response_code(403); exit('403 - Anda hanya dapat menghapus artikel sendiri.'); } $db->deleteArticle((int)$id); header('Location: '.url('artikel/index')); exit;
=======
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
>>>>>>> c3654fcfd50d5088f8752c47305084b40e1d08e6
