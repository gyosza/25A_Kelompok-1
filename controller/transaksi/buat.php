<?php
// Karyawan membuat nota untuk pelanggan (misalnya pelanggan yang datang langsung).
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
harusPost('view/karyawan/transaksi.php');

$idPelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
$items = [];
foreach ($_POST['jumlah'] ?? [] as $idLayanan => $jumlah) {
    $items[(int) $idLayanan] = angka($jumlah);
}

$idNota = null;
if ((new Pelanggan())->adaAktif($idPelanggan)) {
    $antarJemput = isset($_POST['jemput']) ? 1 : 0;
    $idNota = (new Transaksi())->buat($idPelanggan, $items, $antarJemput, $akun['id']);
}

if ($idNota) {
    pesan('Transaksi dibuat.');
    pindah('view/nota.php?id=' . $idNota);
}
pesan('Pilih pelanggan dan isi jumlah (lebih dari 0) minimal satu layanan.', 'galat');
pindah('view/karyawan/transaksi.php');
