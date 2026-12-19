<?php
// Beranda karyawan: ringkasan angka bulan ini dan 5 transaksi terbaru.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$transaksi = new Transaksi();
$periode = $_GET['periode'] ?? '';
if (!preg_match('/^\d{4}-\d{2}$/', $periode)) {
    $periode = $transaksi->bulanAcuan();
}
$jumlahBulanIni = $transaksi->jumlahBulan($periode);
$belumLunas = $transaksi->belumLunas();
$pendapatan = $transaksi->pendapatanBulan($periode);
$menunggu = (new Pelanggan())->jumlahMenunggu();
$daftar = $transaksi->terbaru(5);
$labelBulan = bulan(substr($periode, 5)) . ' ' . substr($periode, 0, 4);

$peran = 'karyawan';
$menuAktif = 'beranda';
$judul = 'Semua beres, bisnis lebih tenang.';
$subjudul = 'Pantau aktivitas dan perkembangan Ria Laundry hari ini.';
$aksiHeader = '<form style="display:flex;align-items:center;gap:6px;font-size:12px">Periode '
    . '<input type="month" name="periode" value="' . e($periode) . '" onchange="this.form.submit()" style="width:160px"></form>';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="st">
    <div class="sc">
        <div class="t">Transaksi Bulan Ini<span class="ico"><?=icon('washer')?></span></div><b><?=$jumlahBulanIni?></b><small><?=$labelBulan?></small></div>
    <div class="sc">
        <div class="t">Belum Lunas<span class="ico"><?=icon('clock')?></span></div><b><?=$belumLunas['jumlah']?></b><small><?=rp($belumLunas['total'])?> belum dibayar</small></div>
    <div class="promo"><span class="ico"><?=icon('shirt')?></span>
        <h3>Pelayanan ramah,<br>pengelolaan mudah.</h3>
        <p>Ada <?=$menunggu?> akun yang menunggu verifikasi. Bantu pelanggan mulai merawat cucianmu.</p>
        <div><a class="btn w" href="verifikasi.php">Periksa Akun →</a></div></div>
    <div class="sc">
        <div class="t">Pendapatan Bulan Ini<span class="ico"><?=icon('bed')?></span></div><b><?=rp($pendapatan)?></b><small>Pembayaran tercatat pada periode ini</small></div>
    <div class="sc">
        <div class="t">Akun Menunggu Verifikasi<span class="ico"><?=icon('shirt')?></span></div><b><?=$menunggu?></b><small>Pelanggan menunggu persetujuan</small></div></div>
<div class="bar" style="margin-top:0">
    <h2 style="font-size:15px"><?=count($daftar)?> transaksi terbaru</h2><a class="btn w s" href="transaksi.php">Lihat Semua</a></div>
<div class="pn">
    <table class="dt">
        <tr>
            <th>No. Nota / Tanggal</th>
            <th>Pelanggan</th>
            <th>Status Cucian</th>
            <th>Status Bayar</th>
            <th>Total</th></tr>
        <?php foreach($daftar as $baris): ?><tr>
                <td><a class="nt" href="<?=BASE?>/view/nota.php?id=<?=$baris['id_transaksi']?>"><?=e($baris['no_nota'])?></a><small><?=tgl($baris['tanggal'])?></small></td>
                <td><?=e($baris['nama'])?></td>
                <td><?=badge_cuci($baris['status_cucian'])?></td>
                <td><?=badge_bayar($baris)?></td>
                <td class="tt"><?=rp($baris['total'])?></td></tr><?php endforeach; ?></table></div>
<p class="foo">Pesanan dari pelanggan otomatis muncul di sini dengan status Diterima.</p>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
