<?php
// Konfigurasi bersama untuk form tambah & ubah artikel (dipakai tambah.php dan ubah.php)
$OPSI_KATEGORI = ["Teknologi" => "Teknologi", "Tutorial" => "Tutorial", "Berita" => "Berita"];
$OPSI_STATUS   = ["draft" => "Draft", "publish" => "Publish"];
$OPSI_TAG      = ["PHP" => "PHP", "OOP" => "OOP", "Routing" => "Routing", "MySQL" => "MySQL"];

if (!function_exists("validasiArtikel")) {
    function validasiArtikel(array $post, array $kategori, array $status, array $tag)
    {
        $d = [
            "judul"    => trim($post["judul"] ?? ""),
            "kategori" => $post["kategori"] ?? "",
            "status"   => $post["status"] ?? "",
            "tag"      => is_array($post["tag"] ?? null) ? $post["tag"] : [],
            "isi"      => trim($post["isi"] ?? "")
        ];
        $err = [];
        if ($d["judul"] === "") $err["judul"] = "Judul wajib diisi.";
        elseif (mb_strlen($d["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";
        if (!isset($kategori[$d["kategori"]])) $err["kategori"] = "Kategori tidak valid.";
        if (!isset($status[$d["status"]])) $err["status"] = "Status tidak valid.";
        $d["tag"] = array_values(array_intersect($d["tag"], array_keys($tag)));
        if ($d["isi"] === "") $err["isi"] = "Isi artikel wajib diisi.";
        return [$d, $err];
    }

    function buatFormArtikel($action, $label, array $kategori, array $status, array $tag)
    {
        $form = new Form($action, $label);
        $form->addField("judul", "Judul", "text", [], ["required" => true]);
        $form->addField("kategori", "Kategori", "select", $kategori);
        $form->addField("status", "Status", "radio", $status, ["value" => "draft"]);
        $form->addField("tag", "Tag", "checkbox", $tag);
        $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
        return $form;
    }
}
