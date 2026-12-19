<?php
// Karyawan membatalkan nota yang belum lunas.
require __DIR__ . '/../../config/inti.php';
(new Auth())->wajib('karyawan');
harusPost('view/karyawan/transaksi.php');

(new Transaksi())->batalkan((int) $_POST['id_transaksi']);
pesan('Nota dibatalkan.');
pindah('view/karyawan/transaksi.php');
