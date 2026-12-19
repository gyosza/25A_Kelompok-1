<?php
// Rincian satu nota. Karyawan bisa mengubah jumlah aktual dan mencatat pembayaran, pelanggan hanya melihat.
require __DIR__ . '/../config/inti.php';
$auth = new Auth();
$akun = $auth->wajibLogin();
$karyawanLogin = $akun['peran'] === 'karyawan';

$transaksi = new Transaksi();
$nota = $transaksi->cari((int) ($_GET['id'] ?? 0));
// pelanggan hanya boleh membuka nota miliknya sendiri
if (!$nota || (!$karyawanLogin && $nota['id_pelanggan'] != $akun['id'])) {
    pesan('Nota tidak ditemukan.', 'galat');
    pindah($auth->halamanUtama($akun['peran']));
}
$daftarRincian = $transaksi->rincian($nota['id_transaksi']);
$bisaUbah = $karyawanLogin && !$nota['dibatalkan'] && $nota['status_bayar'] !== 'Lunas';

$peran = $akun['peran'];
$menuAktif = $karyawanLogin ? 'transaksi' : 'order';
$judul = 'Nota ' . $nota['no_nota'];
$subjudul = 'Dibuat ' . tgl($nota['tanggal']) . ' · ' . ($nota['antar_jemput'] ? 'Antar Jemput' : 'Antar Sendiri');
$aksiHeader = '<a class="btn w" href="' . BASE . '/view/' . ($karyawanLogin ? 'karyawan/transaksi.php' : 'pelanggan/order.php') . '">← Kembali</a>';
require __DIR__ . '/layout/dashboard_atas.php';
?>
<div class="pn">
    <div class="ph2">
        <div>
            <h3><?=e($nota['nama'])?></h3><small><?=e($nota['telepon'])?> · <?=e($nota['alamat'])?></small>
            <small>Ditangani oleh: <?=e($nota['nama_karyawan'] ?? 'belum ada')?></small></div>
        <div><?=badge_cuci($nota['status_cucian'])?> <?=badge_bayar($nota)?></div></div>
    <form method="post" action="<?=BASE?>/controller/nota/jumlah.php"><input type="hidden" name="id_transaksi" value="<?=$nota['id_transaksi']?>">
        <table class="dt">
            <tr>
                <th>Layanan</th>
                <th>Tarif</th>
                <th>Jumlah</th>
                <th>Subtotal</th></tr>
            <?php foreach($daftarRincian as $rincian): ?><tr>
                    <td><?=e($rincian['nama'])?></td>
                    <td><?=rp($rincian['tarif'])?>/<?=e($rincian['satuan'])?></td>
                    <td><?php if($bisaUbah): ?><input style="width:90px;padding:6px 8px" type="number" step="0.1" min="0.1" name="jumlah[<?=$rincian['id_detail']?>]" value="<?=qty($rincian['jumlah'])?>"> <?=e($rincian['satuan'])?><?php else: ?><?=qty($rincian['jumlah'])?> <?=e($rincian['satuan'])?><?php endif; ?></td>
                    <td class="tt"><?=rp($rincian['subtotal'])?></td></tr><?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align:right">Total</td>
                <td class="tt" style="color:var(--b);font-size:15px"><?=rp($nota['total'])?></td></tr></table>
        <?php if($bisaUbah): ?><div class="ph2"><small>Ubah jumlah sesuai berat/jumlah aktual, lalu simpan.</small><button class="btn s w">Simpan jumlah aktual</button></div><?php endif; ?></form></div>
<?php if($nota['status_bayar']==='Lunas'): ?><p class="foo">Lunas pada <?=tgl($nota['tgl_bayar'])?> · Dicatat: <?=e($nota['metode'])?></p>
    <?php elseif($bisaUbah): ?><form method="post" action="<?=BASE?>/controller/nota/bayar.php" class="tools" style="margin-top:16px"><input type="hidden" name="id_transaksi" value="<?=$nota['id_transaksi']?>">
        <select name="metode" style="max-width:160px">
            <option>Tunai</option>
            <option>Transfer</option>
            <option>QRIS</option></select><button class="btn">Catat Pembayaran Lunas</button></form>
    <?php elseif(!$karyawanLogin && !$nota['dibatalkan']): ?><p class="foo">Pembayaran dilakukan langsung ke laundry dan dicatat oleh karyawan.</p><?php endif;
require __DIR__ . '/layout/dashboard_bawah.php';
