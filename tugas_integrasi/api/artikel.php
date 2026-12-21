<?php
// API REST artikel: GET publik; POST/PUT/PATCH/DELETE wajib login + CSRF.
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function respond($status, $payload) { http_response_code($status); echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); exit; }
function body_json() { $raw=file_get_contents('php://input'); $data=json_decode($raw,true); if (!is_array($data)) respond(400,['success'=>false,'message'=>'Body harus berupa JSON yang valid.']); return $data; }
$method=$_SERVER['REQUEST_METHOD'] ?? 'GET';
$allowed=['GET','POST','PUT','PATCH','DELETE'];
if (!in_array($method,$allowed,true)) { header('Allow: GET, POST, PUT, PATCH, DELETE'); respond(405,['success'=>false,'message'=>'HTTP method tidak didukung.']); }
try {
 require_once __DIR__.'/../class/Database.php';
 $db=new Database();
 if ($method==='GET') {
   $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
   if (isset($_GET['id']) && (!$id || $id<1)) respond(400,['success'=>false,'message'=>'ID artikel tidak valid.']);
   if ($id) { $item=$db->one('SELECT id,kategori_id,judul,isi,status,tag,created_at FROM artikel WHERE id=?','i',[$id]); if (!$item) respond(404,['success'=>false,'message'=>'Artikel tidak ditemukan.']); respond(200,['success'=>true,'data'=>$item]); }
   $items=$db->all('SELECT id,kategori_id,judul,isi,status,tag,created_at FROM artikel ORDER BY id DESC');
   respond(200,['success'=>true,'data'=>$items]);
 }
 if (empty($_SESSION['user'])) respond(401,['success'=>false,'message'=>'Silakan login terlebih dahulu.']);
 $sentToken=$_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
 $sessionToken=$_SESSION['csrf_token'] ?? '';
 if (!$sessionToken || !$sentToken || !hash_equals($sessionToken,$sentToken)) respond(403,['success'=>false,'message'=>'Token CSRF tidak valid. Muat ulang halaman dan coba lagi.']);
 if ($method==='POST') {
   $d=body_json(); $judul=trim($d['judul']??''); $isi=trim($d['isi']??''); $kategori=isset($d['kategori_id']) && $d['kategori_id']!=='' ? (int)$d['kategori_id'] : null; $status=$d['status']??'draft'; $tag=trim($d['tag']??'');
   if ($judul==='' || $isi==='') respond(400,['success'=>false,'message'=>'Judul dan isi artikel wajib diisi.']);
   if (mb_strlen($judul)>180) respond(400,['success'=>false,'message'=>'Judul maksimal 180 karakter.']);
   if (!in_array($status,['draft','publikasi'],true)) respond(400,['success'=>false,'message'=>'Status artikel tidak valid.']);
   if ($kategori!==null && !$db->one('SELECT id FROM kategori WHERE id=?','i',[$kategori])) respond(400,['success'=>false,'message'=>'Kategori tidak ditemukan.']);
   $db->execute('INSERT INTO artikel (kategori_id,judul,isi,status,tag) VALUES (?,?,?,?,?)','issss',[$kategori,$judul,$isi,$status,$tag]);
   $id=$db->lastInsertId(); $item=$db->one('SELECT id,kategori_id,judul,isi,status,tag,created_at FROM artikel WHERE id=?','i',[$id]); respond(201,['success'=>true,'message'=>'Artikel berhasil ditambahkan.','data'=>$item]);
 }
 $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if (!$id || $id<1) respond(400,['success'=>false,'message'=>'Parameter ID artikel wajib dan harus berupa angka positif.']);
 if (!$db->one('SELECT id FROM artikel WHERE id=?','i',[$id])) respond(404,['success'=>false,'message'=>'Artikel tidak ditemukan.']);
 if ($method==='DELETE') { $db->execute('DELETE FROM artikel WHERE id=?','i',[$id]); respond(200,['success'=>true,'message'=>'Artikel berhasil dihapus.']); }
 $d=body_json();
 if ($method==='PUT') { $judul=trim($d['judul']??''); $isi=trim($d['isi']??''); if($judul===''||$isi==='') respond(400,['success'=>false,'message'=>'Judul dan isi wajib diisi untuk PUT.']); }
 else { $old=$db->one('SELECT kategori_id,judul,isi,status,tag FROM artikel WHERE id=?','i',[$id]); $judul=array_key_exists('judul',$d)?trim($d['judul']):$old['judul']; $isi=array_key_exists('isi',$d)?trim($d['isi']):$old['isi']; if($judul===''||$isi==='') respond(400,['success'=>false,'message'=>'Judul dan isi tidak boleh kosong.']); }
 $kategori=array_key_exists('kategori_id',$d) ? (($d['kategori_id']===''||$d['kategori_id']===null)?null:(int)$d['kategori_id']) : ($old['kategori_id']??null);
 $status=$d['status']??($old['status']??'draft'); $tag=trim($d['tag']??($old['tag']??''));
 if(mb_strlen($judul)>180 || !in_array($status,['draft','publikasi'],true)) respond(400,['success'=>false,'message'=>'Data artikel tidak valid.']);
 if($kategori!==null && !$db->one('SELECT id FROM kategori WHERE id=?','i',[$kategori])) respond(400,['success'=>false,'message'=>'Kategori tidak ditemukan.']);
 $db->execute('UPDATE artikel SET kategori_id=?,judul=?,isi=?,status=?,tag=? WHERE id=?','issssi',[$kategori,$judul,$isi,$status,$tag,$id]);
 $item=$db->one('SELECT id,kategori_id,judul,isi,status,tag,created_at FROM artikel WHERE id=?','i',[$id]); respond(200,['success'=>true,'message'=>'Artikel berhasil diperbarui.','data'=>$item]);
} catch (Throwable $e) { error_log('API artikel: '.$e->getMessage()); respond(500,['success'=>false,'message'=>'Terjadi kesalahan pada server atau database.']); }
