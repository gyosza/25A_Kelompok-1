<?php
// Daftar transaksi: filter status, ubah status cucian, batalkan nota, dan buat transaksi.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$transaksi = new Transaksi();
$filter = $_GET['f'] ?? '';
$daftar = $transaksi->daftar($filter);
$daftarPelanggan = (new Pelanggan())->pilihanAktif();
$daftarLayanan = (new Layanan())->semuaAktif();

$peran = 'karyawan';
$menuAktif = 'transaksi';
$judul = 'Transaksi';
$subjudul = 'Kelola status cucian dan pembayaran setiap nota.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<form class="tools">
    <select name="f" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <?php foreach(['Diterima','Diproses','Selesai','Diambil','Belum Lunas','Lunas','Dibatalkan'] as $pilihan): ?><option <?=$filter===$pilihan?'selected':''?>><?=$pilihan?></option><?php endforeach; ?></select>
    <button type="button" class="btn" onclick="document.getElementById('fB').reset();om('mB')">Buat Transaksi</button></form>
<div class="pn">
    <table class="dt">
        <tr>
            <th>No. Nota / Tanggal</th>
            <th>Pelanggan</th>
            <th>Status Cucian</th>
            <th>Status Bayar</th>
            <th>Total</th>
            <th>Aksi</th></tr>
        <?php foreach($daftar as $baris): ?><tr>
                <td><a class="nt" href="<?=BASE?>/view/nota.php?id=<?=$baris['id_transaksi']?>"><?=e($baris['no_nota'])?></a><small><?=tgl($baris['tanggal'])?></small></td>
                <td><?=e($baris['nama'])?></td>
                <td><?php if($baris['dibatalkan']): echo badge_cuci($baris['status_cucian']); else: ?><form method="post" action="<?=BASE?>/controller/transaksi/status.php"><input type="hidden" name="id_transaksi" value="<?=$baris['id_transaksi']?>">
                            <select name="status" onchange="this.form.submit()"><?php foreach(['Diterima','Diproses','Selesai','Diambil'] as $pilihan): ?><option <?=$baris['status_cucian']===$pilihan?'selected':''?>><?=$pilihan?></option><?php endforeach; ?></select></form><?php endif; ?></td>
                <td><?=badge_bayar($baris)?></td>
                <td class="tt"><?=rp($baris['total'])?></td>
                <td><?php if($baris['dibatalkan']): ?><small>Nota dibatalkan</small><?php elseif($baris['status_bayar']==='Lunas'): ?><small>Dicatat: <?=e($baris['metode'])?></small>
                        <?php else: ?><form method="post" action="<?=BASE?>/controller/transaksi/batal.php"><input type="hidden" name="id_transaksi" value="<?=$baris['id_transaksi']?>"><button class="btn r s" onclick="return confirm('Batalkan nota ini?')">Batalkan Nota</button></form><?php endif; ?></td></tr><?php endforeach; ?>
        <?php if(!$daftar): ?><tr>
                <td colspan="6" style="text-align:center;color:var(--mut)">Belum ada transaksi.</td></tr><?php endif; ?></table></div>
<dialog id="mB">
    <form method="post" id="fB" action="<?=BASE?>/controller/transaksi/buat.php">
        <h3>Buat Transaksi</h3>
        <label>Pelanggan</label>
        <select name="id_pelanggan" required>
            <option value="">Pilih pelanggan</option><?php foreach($daftarPelanggan as $pel): ?><option value="<?=$pel['id_pelanggan']?>"><?=e($pel['nama'])?></option><?php endforeach; ?></select>
        <label>Jumlah per layanan (kosongkan jika tidak dipakai)</label>
        <?php foreach($daftarLayanan as $lay): ?><div class="opt" style="cursor:default"><?=e($lay['nama'])?> <span style="margin-right:8px"><?=rp($lay['tarif'])?>/<?=e($lay['satuan'])?></span><input type="number" step="0.1" min="0" name="jumlah[<?=$lay['id_layanan']?>]" style="width:80px;padding:6px 8px"></div><?php endforeach; ?>
        <label class="opt"><input type="checkbox" name="jemput" value="1">Antar Jemput</label>
        <div class="acts"><button type="button" class="btn w" onclick="this.closest('dialog').close()">Batal</button><button class="btn">Buat Nota</button></div></form></dialog>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
