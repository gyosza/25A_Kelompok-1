<?php
// Karyawan mencatat pembayaran sebuah nota menjadi Lunas.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
$idNota = (int) ($_POST['id_transaksi'] ?? 0);
harusPost('view/nota.php?id=' . $idNota);

if ((new Transaksi())->catatBayar($idNota, $_POST['metode'] ?? '', $akun['id'])) {
    pesan('Pembayaran dicatat.');
} else {
    pesan('Pembayaran tidak bisa dicatat. Nota sudah lunas, dibatalkan, atau metode tidak valid.', 'galat');
}
pindah('view/nota.php?id=' . $idNota);
