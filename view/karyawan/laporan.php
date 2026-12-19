<?php
// Laporan pendapatan 1 atau 6 bulan terakhir, beserta rekap nota yang belum lunas.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');

$transaksi = new Transaksi();
$jumlahBulan = ($_GET['r'] ?? '1') === '6' ? 6 : 1;
$daftarBulan = $transaksi->daftarBulan($jumlahBulan);
$bulanAcuan = $daftarBulan[0];
$rekap = $transaksi->rekapBulanan($daftarBulan);
$jumlahPerBulan = $rekap['jumlah'];
$pendapatanPerBulan = $rekap['pendapatan'];
$daftarBelumLunas = $transaksi->belumLunasBulan($daftarBulan);
$totalBelumLunas = array_sum(array_column($daftarBelumLunas, 'total'));

$peran = 'karyawan';
$menuAktif = 'laporan';
$judul = 'Laporan';
$subjudul = 'Rekap penghasilan Ria Laundry per bulan.';
$aksiHeader = '<form style="display:flex;align-items:center;gap:6px;font-size:12px">Periode '
    . '<select name="r" onchange="this.form.submit()" style="width:170px"><option value="1">1 Bulan Terakhir</option>'
    . '<option value="6" ' . ($jumlahBulan == 6 ? 'selected' : '') . '>6 Bulan Terakhir</option></select></form>';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<div class="bar" style="margin-top:0">
    <h2>Rekap bulanan</h2></div>
<div class="pn">
    <table class="dt">
        <tr>
            <th>Bulan</th>
            <th>Jumlah Transaksi</th>
            <th>Total Pendapatan</th></tr>
        <?php foreach($daftarBulan as $kodeBulan): ?><tr>
                <td><?=bulan(substr($kodeBulan,5)).' '.substr($kodeBulan,0,4)?></td>
                <td><?=(int)($jumlahPerBulan[$kodeBulan]??0)?> transaksi</td>
                <td class="tt"><?=rp($pendapatanPerBulan[$kodeBulan]??0)?></td></tr><?php endforeach; ?></table></div>
<p class="sub" style="margin-top:10px">Pendapatan dihitung dari tanggal pembayaran tercatat. Nota dibatalkan tidak disertakan.</p>
<div class="bar">
    <h2>Rekap belum lunas · <?=$jumlahBulan==1?bulan(substr($bulanAcuan,5)).' '.substr($bulanAcuan,0,4):'6 bulan terakhir'?></h2><b><?=rp($totalBelumLunas)?></b></div>
<div class="pn">
    <table class="dt">
        <tr>
            <th>No. Nota / Tanggal</th>
            <th>Pelanggan</th>
            <th>Status Cucian</th>
            <th>Status Bayar</th>
            <th>Total</th></tr>
        <?php foreach($daftarBelumLunas as $baris): ?><tr>
                <td><a class="nt" href="<?=BASE?>/view/nota.php?id=<?=$baris['id_transaksi']?>"><?=e($baris['no_nota'])?></a><small><?=tgl($baris['tanggal'])?></small></td>
                <td><?=e($baris['nama'])?></td>
                <td><?=badge_cuci($baris['status_cucian'])?></td>
                <td><?=badge_bayar($baris)?></td>
                <td class="tt"><?=rp($baris['total'])?></td></tr><?php endforeach; ?>
        <?php if(!$daftarBelumLunas): ?><tr>
                <td colspan="5" style="text-align:center;color:var(--mut)">Semua nota sudah lunas.</td></tr><?php endif; ?></table></div>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
