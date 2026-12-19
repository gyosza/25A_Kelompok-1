<?php
// Karyawan mengubah jumlah aktual (hasil timbang) pada rincian nota.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
$idNota = (int) ($_POST['id_transaksi'] ?? 0);
harusPost('view/nota.php?id=' . $idNota);

$jumlahBaru = [];
foreach ($_POST['jumlah'] ?? [] as $idDetail => $jumlah) {
    $jumlahBaru[(int) $idDetail] = angka($jumlah);
}

if ($jumlahBaru && (new Transaksi())->ubahJumlah($idNota, $jumlahBaru, $akun['id'])) {
    pesan('Jumlah aktual diperbarui.');
} else {
    pesan('Jumlah tidak bisa diubah. Semua jumlah harus lebih dari 0, dan nota belum boleh lunas atau dibatalkan.', 'galat');
}
pindah('view/nota.php?id=' . $idNota);
