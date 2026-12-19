<?php
// Riwayat semua order milik pelanggan yang sedang login.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');

$daftar = (new Transaksi())->milikPelanggan($akun['id']);

$peran = 'pelanggan';
$menuAktif = 'order';
$judul = 'Order Saya';
$subjudul = 'Lihat riwayat dan status cucian milikmu.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="pn">
    <div class="ph2">
        <div>
            <h3>Semua order saya</h3><small>Klik nomor nota atau baris untuk melihat rincian.</small></div></div>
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
