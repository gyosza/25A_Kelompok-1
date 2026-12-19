<?php
// Karyawan mengubah status cucian sebuah nota (Diterima, Diproses, Selesai, Diambil).
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
harusPost('view/karyawan/transaksi.php');

(new Transaksi())->ubahStatus((int) $_POST['id_transaksi'], $_POST['status'] ?? '', $akun['id']);
pesan('Status cucian diperbarui.');
pindah('view/karyawan/transaksi.php');
