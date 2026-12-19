<?php
// Bagian atas halaman karyawan dan pelanggan: kepala HTML, sidebar, dan judul halaman.
// Variabel yang harus diisi halaman: $peran, $menuAktif, $judul, $subjudul, $akun, $aksiHeader
$menu = ($peran === 'karyawan')
    ? [
        'beranda' => ['Beranda', 'menu'],
        'verifikasi' => ['Verifikasi User', 'shirt'],
        'pelanggan' => ['Pelanggan', 'phone'],
        'layanan' => ['Layanan', 'washer'],
        'transaksi' => ['Transaksi', 'bed'],
        'laporan' => ['Laporan', 'menu'],
    ]
    : [
        'ringkasan' => ['Ringkasan', 'menu'],
        'order' => ['Order Saya', 'washer'],
        'buat_order' => ['Buat Order', 'shirt'],
        'profil' => ['Profil', 'pin'],
    ];
$jumlahMenunggu = ($peran === 'karyawan') ? (new Pelanggan())->jumlahMenunggu() : 0;
$pesan = ambilPesan();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($judul)?> · Ria Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE?>/assets/style.css"></head><body class="app">
    <aside class="side"><img src="<?=BASE?>/assets/logo.png" alt="Ria Laundry">
        <?php if($peran==='pelanggan'): ?><div class="ml">MENU PELANGGAN</div><?php endif; ?>
        <nav><?php foreach($menu as $k=>$v): ?><a href="<?=BASE?>/view/<?=$peran?>/<?=$k?>.php" class="<?=$k===$menuAktif?'on':''?>"><?=icon($v[1])?><?=$v[0]?>
            <?php if($k==='verifikasi' && $jumlahMenunggu): ?><span class="cnt"><?=$jumlahMenunggu?></span><?php endif; ?></a><?php endforeach; ?></nav>
    <div class="sbot"><?php if($peran==='pelanggan'): ?><p>Bersih cuciannya,<br>ringan harinya.</p><?php endif; ?><a href="<?=BASE?>/controller/auth/keluar.php"><?=icon('out')?>Keluar</a></div></aside>
<main>
<header class="top">
    <div><small>Selamat datang kembali,</small><b><?=e($akun['nama'])?></b></div>
    <?php if($peran==='karyawan'): ?><span class="pill">Karyawan</span><?php else: ?><span class="pill gr">Akun terverifikasi</span><span class="av"><?=e(strtoupper(mb_substr($akun['nama'],0,1)))?></span><?php endif; ?></header>
<section class="c">
    <div class="eb"><?=$peran==='karyawan'?'RUANG KARYAWAN':'RUANG PELANGGAN'?></div>
    <div class="hd">
        <div>
            <h1><?=e($judul)?></h1>
            <p class="sub"><?=e($subjudul)?></p></div>
        <div><?=$aksiHeader?></div></div>
    <?php if($pesan): ?><div class="note <?=$pesan['jenis']==='galat' ? 'err' : ''?>"><?=e($pesan['teks'])?></div><?php endif; ?>
    