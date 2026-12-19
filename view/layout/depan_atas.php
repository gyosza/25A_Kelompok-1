<?php
// Bagian atas halaman depan: kepala HTML dan navbar. Variabel yang dipakai: $judul
$auth = new Auth();
$akunLogin = $auth->akun();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($judul)?> · Ria Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?=BASE?>/assets/style.css"></head><body>
<nav class="nav"><a href="<?=BASE?>/index.php"><img src="<?=BASE?>/assets/logo.png" alt="Ria Laundry"></a>
    <div class="m"><a href="<?=BASE?>/index.php">Beranda</a><a href="<?=BASE?>/index.php#layanan">Harga</a><a href="<?=BASE?>/index.php#order">Order</a><a href="<?=BASE?>/index.php#kontak">Kontak</a>
        <a class="btn l" href="<?=BASE?>/<?=$akunLogin ? $auth->halamanUtama($akunLogin['peran']) : 'view/depan/login.php'?>"><?=$akunLogin ? 'Dashboard' : 'Login'?></a></div></nav>
