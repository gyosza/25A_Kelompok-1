<?php
// Karyawan menerima atau menolak pendaftaran akun pelanggan.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
harusPost('view/karyawan/verifikasi.php');

$setuju = ($_POST['aksi'] ?? '') === 'verifikasi';
(new Pelanggan())->verifikasi((int) $_POST['id_pelanggan'], $akun['id'], $setuju);

pesan($setuju ? 'Akun pelanggan diverifikasi.' : 'Pendaftaran pelanggan ditolak.');
pindah('view/karyawan/verifikasi.php');
