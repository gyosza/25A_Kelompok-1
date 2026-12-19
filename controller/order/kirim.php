<?php
// Pelanggan mengirim order baru dari form Buat Order.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');
harusPost('view/pelanggan/buat_order.php');

if (!(new Pelanggan())->profilLengkap($akun)) {
    pesan('Lengkapi profilmu dulu sebelum membuat order.', 'galat');
    pindah('view/pelanggan/profil.php');
}

// layanan yang dicentang beserta jumlahnya masing-masing
$items = [];
foreach ($_POST['layanan'] ?? [] as $idLayanan) {
    $items[(int) $idLayanan] = angka($_POST['jumlah'][$idLayanan] ?? 0);
}

$antarJemput = ($_POST['jemput'] ?? '0') === '1' ? 1 : 0;
$idNota = (new Transaksi())->buat($akun['id'], $items, $antarJemput);

if ($idNota) {
    pesan('Order berhasil dikirim! Total akhir dihitung sesuai berat/jumlah aktual.');
    pindah('view/nota.php?id=' . $idNota);
}
pesan('Pilih minimal satu layanan dan isi jumlah lebih dari 0.', 'galat');
pindah('view/pelanggan/buat_order.php');
