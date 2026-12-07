<?php
$pesan=''; $sukses=false;
if($_SERVER['REQUEST_METHOD']==='POST') {
 $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??''; $konfirmasi=$_POST['konfirmasi']??'';
 if($nama==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $pesan='Nama dan email yang valid wajib diisi.';
 elseif(strlen($password)<8) $pesan='Password minimal 8 karakter.';
 elseif($password!==$konfirmasi) $pesan='Konfirmasi password tidak sama.';
 else { try { $db=new Database(); if($db->findUserByEmail($email)) $pesan='Email sudah terdaftar.'; else { $sukses=$db->registerUser($nama,$email,password_hash($password,PASSWORD_DEFAULT)); $pesan=$sukses?'Registrasi berhasil. Silakan login.':'Registrasi gagal.'; } } catch(Throwable $e) { error_log($e->getMessage()); $pesan='Terjadi kesalahan pada proses registrasi. Pastikan database sudah diimpor.'; } }
}
?><section class="card narrow"><div class="eyebrow">BUAT AKUN BARU</div><h1>Registrasi</h1><p class="muted">Daftarkan akun untuk mengakses dashboard dan modul artikel.</p><?php if($pesan!==''): ?><div class="alert <?= $sukses?'success':'' ?>"><?= h($pesan) ?></div><?php endif; ?><form method="post" class="form"><?= Form::input('Nama','nama','text',['required'=>'required','maxlength'=>100,'autocomplete'=>'name']); ?><?= Form::input('Email','email','email',['required'=>'required','maxlength'=>190,'autocomplete'=>'email']); ?><?= Form::input('Password (minimal 8 karakter)','password','password',['required'=>'required','minlength'=>8,'autocomplete'=>'new-password']); ?><?= Form::input('Konfirmasi password','konfirmasi','password',['required'=>'required','minlength'=>8,'autocomplete'=>'new-password']); ?><button class="button" type="submit">Daftar</button></form><p class="muted center">Sudah memiliki akun? <a href="<?= h(url('auth/login')) ?>">Login</a></p></section>
