<?php
// Beranda (tampilan depan): hero, 4 layanan utama, banner antar jemput, dan kontak.
require __DIR__ . '/../../config/inti.php';
$daftarLayanan = (new Layanan())->untukBeranda();
$ikon = ['shirt', 'washer', 'iron', 'bed'];
$judul = 'Beranda';
require __DIR__ . '/../layout/depan_atas.php';
?>
<section class="hero">
    <svg class="blob" viewBox="0 0 143 470" preserveAspectRatio="xMinYMin meet"><path d="M0 0H130C132 95 92 150 62 225C34 292 42 400 0 458Z" fill="#3B76F6"/></svg>
    <img class="br" src="<?=BASE?>/assets/hero_r.png" alt="">
    <div class="ht">
        <h1>Cucian beres,<br>hari makin <span>nyaman.</span></h1>
        <h3>Ria Laundry</h3>
        <p>Tempat laundry yang sudah beroperasi dari 2010. Mengutamakan kebersihan dan layanan yang ramah, bersama dengan harga yang murah. Dan juga kami menyediakan Orderan antar jemput.</p>
        <a class="btn" href="<?=BASE?>/view/pelanggan/buat_order.php" style="font-size:15px;font-weight:500">Order sekarang <?=icon('out')?></a></div></section>
<section class="sec" id="layanan"><img class="dc t" src="<?=BASE?>/assets/bub_tr.png" alt=""><img class="dc l" src="<?=BASE?>/assets/bub_bl.png" alt=""><img class="dc r" src="<?=BASE?>/assets/bub_br.png" alt="">
    <div class="in">
        <h2>Layanan yang tersedia</h2>
        <p>Silahkan memilih layanan yang tersedia, yang menyesuaikan kebutuhan anda. Sisanya biar kami yang urus.</p>
        <div class="g"><?php foreach($daftarLayanan as $i=>$lay): ?>
                <div class="cd">
                    <div class="ico"><?=icon($ikon[$i%4])?></div>
                    <h3><?=e($lay['nama'])?></h3>
                    <p><?=e($lay['deskripsi'])?></p>
                    <div class="pr"><b><?=rp($lay['tarif'])?></b> <em>/ <?=e($lay['satuan'])?></em>
                        <div class="es"><?=icon('clock')?><?=e($lay['estimasi'])?></div></div></div><?php endforeach; ?></div>
        <div class="ctr"><a class="btn" href="<?=BASE?>/view/depan/harga.php">Lihat semua layanan <?=icon('out')?></a></div>
        <div class="jmp" id="order">
            <div><span class="tag"><?=icon('car')?>KAMI YANG DATANG</span>
                <h3>Kamu di rumah.<br>Cucian kami jemput.</h3>
                <p style="font-size:12px;margin-bottom:18px;max-width:380px;line-height:1.7">Lagi sibuk atau mager keluar? Pilih layanan Antar Jemput dan biarkan kami mengurus cucianmu dari depan pintu.</p>
                <a class="btn s" style="border-radius:99px;padding:10px 20px" href="<?=BASE?>/view/pelanggan/buat_order.php">Order Antar Jemput <?=icon('out')?></a></div><img src="<?=BASE?>/assets/jemput.png" alt=""></div></div></section>
<section class="kontak" id="kontak">
    <h2>Silahkan hubungi kami</h2>
    <div><span><img src="<?=BASE?>/assets/wa.png" alt="">08xx-xxxx-xxxx</span><span><img src="<?=BASE?>/assets/ig.png" alt="">@_ria_laundry</span></div></section>
<?php require __DIR__ . '/../layout/depan_bawah.php';
