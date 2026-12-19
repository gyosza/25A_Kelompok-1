<?php
// Daftar harga semua layanan, datanya diambil dari tabel layanan.
require __DIR__ . '/../../config/inti.php';
$daftarLayanan = (new Layanan())->untukHarga();
$adaTambahan = false;
$judul = 'Harga';
require __DIR__ . '/../layout/depan_atas.php';
?>
<div class="ph"><small>LAYANAN RIA LAUNDRY</small>
    <h1>Semua kebutuhan cucian,<br>dalam satu tempat.</h1>
    <p>Pilih layanan yang kamu butuhkan. Cek harga dan estimasinya sebelum membuat pesanan.</p></div>
<div style="padding:30px var(--px) 0">
    <h2 style="font-size:20px;font-weight:500;margin-bottom:6px">Daftar layanan &amp; harga</h2>
    <table class="tbl">
        <tr>
            <th>Layanan</th>
            <th>Estimasi selesai</th>
            <th>Harga</th></tr>
        <?php foreach($daftarLayanan as $lay): if($lay['konfirmasi']) $adaTambahan=true; ?>
            <tr>
                <td><?=e($lay['nama'])?></td>
                <td><?=$lay['konfirmasi']?'Konfirmasi karyawan':e($lay['estimasi'])?></td>
                <td><?=rp($lay['tarif'])?> / <?=e($lay['satuan'])?><?=$lay['konfirmasi']?'*':''?></td></tr><?php endforeach; ?></table>
    <?php if($adaTambahan): ?><p class="sub" style="margin-top:12px">*Harga layanan tambahan masih contoh sementara dan dapat diubah. Harga akhir serta estimasi dikonfirmasi sesuai ukuran dan bahan.</p><?php endif; ?></div>
<div class="cta">
    <div>
        <h3>Sudah tahu layanan yang kamu pilih?</h3>
        <p class="sub">Lanjutkan ke order antar jemput melalui akun pelanggan.</p></div><a class="btn" href="<?=BASE?>/view/pelanggan/buat_order.php">Mulai order →</a></div>
<?php require __DIR__ . '/../layout/depan_bawah.php';
