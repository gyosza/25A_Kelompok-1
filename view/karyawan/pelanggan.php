<?php
// Data pelanggan: cari, tambah, lihat, dan ubah.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$kata = trim($_GET['q'] ?? '');
$daftar = (new Pelanggan())->aktif($kata);

$peran = 'karyawan';
$menuAktif = 'pelanggan';
$judul = 'Pelanggan';
$subjudul = 'Kelola data pelanggan Ria Laundry.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<form class="tools"><input name="q" value="<?=e($kata)?>" placeholder="Cari nama, telepon, atau alamat..."><button type="button" class="btn" onclick="document.getElementById('fT').reset();om('mT')">Tambah Pelanggan</button></form>
<div class="pn">
    <table class="dt">
        <tr>
            <th>Nama</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            <th>Tanggal Daftar</th>
            <th>Aksi</th></tr>
        <?php foreach($daftar as $baris): $dataJson=e(json_encode(['id_pelanggan'=>$baris['id_pelanggan'],'nama'=>$baris['nama'],'telepon'=>$baris['telepon'],'alamat'=>$baris['alamat'],'username'=>$baris['username'],'daftar'=>tgl($baris['created_at']),'jml'=>$baris['jml'].' order','verifikator'=>$baris['verifikator'] ?? '-'])); ?>
            <tr>
                <td><b><?=e($baris['nama'])?></b></td>
                <td><?=e($baris['telepon'])?></td>
                <td><?=e($baris['alamat'])?></td>
                <td><?=tgl($baris['created_at'])?></td>
                <td class="acts" style="display:table-cell"><button class="btn w s" data-j="<?=$dataJson?>" onclick="fill('mL',this)">Lihat</button> <button class="btn w s" data-j="<?=$dataJson?>" onclick="fill('mU',this)">Ubah</button></td></tr><?php endforeach; ?>
        <?php if(!$daftar): ?><tr>
                <td colspan="5" style="text-align:center;color:var(--mut)">Pelanggan tidak ditemukan.</td></tr><?php endif; ?></table></div>
<dialog id="mT">
    <form method="post" id="fT" action="<?=BASE?>/controller/pelanggan/tambah.php">
        <h3>Tambah Pelanggan</h3>
        <label>Nama lengkap</label><input name="nama" required><label>Nomor telepon</label><input name="telepon" required><label>Alamat</label><input name="alamat" required>
        <label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" minlength="6" required>
        <div class="acts"><button type="button" class="btn w" onclick="this.closest('dialog').close()">Batal</button><button class="btn">Simpan</button></div></form></dialog>
<dialog id="mU">
    <form method="post" action="<?=BASE?>/controller/pelanggan/ubah.php">
        <h3>Ubah Pelanggan</h3><input type="hidden" name="id_pelanggan">
        <label>Nama lengkap</label><input name="nama" required><label>Nomor telepon</label><input name="telepon" required><label>Alamat</label><textarea name="alamat" required></textarea>
        <div class="acts"><button type="button" class="btn w" onclick="this.closest('dialog').close()">Batal</button><button class="btn">Simpan Perubahan</button></div></form></dialog>
<dialog id="mL">
    <h3 data-f="nama"></h3>
    <div class="k">Username</div>
    <p class="v" data-f="username"></p>
    <div class="k">No. Telepon</div>
    <p class="v" data-f="telepon"></p>
    <div class="k">Alamat</div>
    <p class="v" data-f="alamat"></p>
    <div class="k">Terdaftar</div>
    <p class="v" data-f="daftar"></p>
    <div class="k">Diverifikasi oleh</div>
    <p class="v" data-f="verifikator"></p>
    <div class="k">Jumlah order</div>
    <p class="v" data-f="jml"></p>
    <div class="acts"><button class="btn" onclick="this.closest('dialog').close()">Tutup</button></div></dialog>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
