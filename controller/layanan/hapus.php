<?php
// Hapus layanan. Datanya tidak dibuang, hanya dinonaktifkan supaya nota lama tetap utuh.
require __DIR__ . '/../../config/inti.php';
(new Auth())->wajib('karyawan');
harusPost('view/karyawan/layanan.php');

(new Layanan())->hapus((int) $_POST['id_layanan']);
pesan('Layanan dihapus.');
pindah('view/karyawan/layanan.php');
