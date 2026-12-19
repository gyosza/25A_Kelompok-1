<?php
// Kelola layanan: tambah, ubah, hapus. Perubahan tampil di beranda dan halaman harga.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$daftar = (new Layanan())->semuaAktif();

$peran = 'karyawan';
$menuAktif = 'layanan';
$judul = 'Layanan';
$subjudul = 'Kelola jenis layanan, tarif, dan estimasi. Perubahan tampil di halaman depan.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="tools"><button class="btn" onclick="document.getElementById('fL').reset();om('mL')">Tambah Layanan</button></div>
<div class="pn">
    <table class="dt">
        <tr>
            <th>Nama Layanan</th>
            <th>Satuan</th>
            <th>Tarif</th>
            <th>Estimasi Hari</th>
            <th>Aksi</th></tr>
        <?php foreach($daftar as $baris): ?><tr>
                <td><b><?=e($baris['nama'])?></b></td>
                <td><?=e($baris['satuan'])?></td>
                <td><?=rp($baris['tarif'])?></td>
                <td><?=$baris['konfirmasi']?'Konfirmasi karyawan':e($baris['estimasi'])?></td>
                <td>
                    <form method="post" class="acts" action="<?=BASE?>/controller/layanan/hapus.php"><input type="hidden" name="id_layanan" value="<?=$baris['id_layanan']?>"><button type="button" class="btn w s" data-j="<?=e(json_encode($baris))?>" onclick="fill('mL',this)">Ubah</button>
                        <button class="btn r s" onclick="return confirm('Hapus layanan ini?')">Hapus</button></form></td></tr><?php endforeach; ?></table></div>
<dialog id="mL">
    <form method="post" id="fL" action="<?=BASE?>/controller/layanan/simpan.php">
        <h3>Data Layanan</h3><input type="hidden" name="id_layanan" value="">
        <label>Nama layanan</label><input name="nama" required>
        <div class="two">
            <div><label>Satuan</label>
                <select name="satuan"><?php foreach (Layanan::SATUAN as $satuan): ?><option><?=$satuan?></option><?php endforeach; ?></select></div>
            <div><label>Tarif (Rp)</label><input type="number" name="tarif" min="1" required></div></div>
        <label>Estimasi hari</label><input name="estimasi" placeholder="contoh: 2–3 hari"><label>Deskripsi singkat (tampil di beranda)</label><input name="deskripsi" maxlength="120">
        <label class="opt"><input type="checkbox" name="konfirmasi">Harga &amp; estimasi perlu konfirmasi karyawan (layanan tambahan)</label>
        <div class="acts"><button type="button" class="btn w" onclick="this.closest('dialog').close()">Batal</button><button class="btn">Simpan</button></div></form></dialog>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
