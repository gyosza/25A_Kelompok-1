<?php
// Beranda pelanggan: jumlah order dan 5 order terbaru.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');

$transaksi = new Transaksi();
$ringkas = $transaksi->ringkasanPelanggan($akun['id']);
$daftar = $transaksi->milikPelanggan($akun['id'], 5);

$peran = 'pelanggan';
$menuAktif = 'ringkasan';
$judul = 'Ringkasan';
$subjudul = 'Semua kabar cucianmu, dalam satu tempat.';
$aksiHeader = '<a class="btn" href="buat_order.php">Buat Order →</a>';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="st three">
    <?php foreach([['Order Berjalan',$ringkas['berjalan'],'Sedang kami rawat','washer'],['Belum Lunas',$ringkas['belumLunas'],'Order menunggu pelunasan','clock'],['Selesai',$ringkas['selesai'],'Termasuk order sudah diambil','shirt']] as $kartu): ?>
        <div class="sc">
            <div class="t"><?=$kartu[0]?><span class="ico"><?=icon($kartu[3])?></span></div><b><?=(int)$kartu[1]?> <small style="font-size:13px;font-weight:400">order</small></b><small><?=$kartu[2]?></small></div><?php endforeach; ?></div>
<div class="pn">
    <div class="ph2">
        <div>
            <h3><?=count($daftar)?> order terbaru</h3><small>Klik nomor nota atau baris untuk melihat rincian.</small></div><a href="order.php" style="color:#1D4FD8;font-weight:600;font-size:12px">Lihat semua →</a></div>
    <table class="dt">
        <tr>
            <th>No. Nota</th>
            <th>Tanggal Masuk</th>
            <th>Layanan</th>
            <th>Status Cucian</th>
            <th>Status Bayar</th>
            <th>Total</th></tr>
        <?php foreach($daftar as $baris): ?><tr class="cl" onclick="location='<?=BASE?>/view/nota.php?id=<?=$baris['id_transaksi']?>'">
                <td><a class="nt" href="<?=BASE?>/view/nota.php?id=<?=$baris['id_transaksi']?>"><?=e($baris['no_nota'])?></a></td>
                <td><?=tgl($baris['tanggal'])?></td>
                <td><?=e($baris['lay'])?></td>
                <td><?=badge_cuci($baris['status_cucian'])?></td>
                <td><?=badge_bayar($baris)?></td>
                <td class="tt"><?=rp($baris['total'])?></td></tr><?php endforeach; ?>
        <?php if(!$daftar): ?><tr>
                <td colspan="6" style="text-align:center;color:var(--mut)">Belum ada order.</td></tr><?php endif; ?></table>
</div>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
