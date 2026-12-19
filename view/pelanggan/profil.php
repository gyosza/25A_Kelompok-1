<?php
// Pelanggan mengubah nama, nomor telepon, dan alamatnya.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');

$peran = 'pelanggan';
$menuAktif = 'profil';
$judul = 'Profil';
$subjudul = 'Pastikan informasi dan alamat jemputmu sudah benar.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<form method="post" class="fc" action="<?=BASE?>/controller/profil/simpan.php">
    <h3>Informasi pribadi</h3>
    <label>Nama lengkap</label><input name="nama" value="<?=e($akun['nama'])?>" required>
    <label>Nomor telepon</label><input name="telepon" value="<?=e($akun['telepon'])?>" required>
    <label>Alamat</label><textarea name="alamat" required><?=e($akun['alamat'])?></textarea>
    <div style="margin-top:18px"><button class="btn">Simpan Perubahan →</button></div></form>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
