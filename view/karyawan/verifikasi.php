<?php
// Karyawan menerima atau menolak akun pelanggan yang baru mendaftar.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$daftar = (new Pelanggan())->menunggu();

$peran = 'karyawan';
$menuAktif = 'verifikasi';
$judul = 'Verifikasi User';
$subjudul = 'Terima atau tolak pendaftaran akun pelanggan baru.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="pn">
    <table class="dt">
        <tr>
            <th>Nama</th>
            <th>No. Telepon</th>
            <th>Tanggal Daftar</th>
            <th>Status</th>
            <th>Aksi</th></tr>
        <?php foreach($daftar as $baris): ?><tr>
                <td><b><?=e($baris['nama'])?></b></td>
                <td><?=e($baris['telepon'])?></td>
                <td><?=tgl($baris['created_at'])?></td>
                <td><span class="bd bl">Menunggu</span></td>
                <td>
                    <form method="post" class="acts" action="<?=BASE?>/controller/verifikasi/proses.php"><input type="hidden" name="id_pelanggan" value="<?=$baris['id_pelanggan']?>"><button name="aksi" value="verifikasi" class="btn w s">Verifikasi</button><button name="aksi" value="tolak" class="btn r s" onclick="return confirm('Tolak pendaftaran ini?')">Tolak</button></form></td></tr><?php endforeach; ?>
        <?php if(!$daftar): ?><tr>
                <td colspan="5" style="text-align:center;color:var(--mut)">Tidak ada akun yang menunggu verifikasi.</td></tr><?php endif; ?></table></div>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
