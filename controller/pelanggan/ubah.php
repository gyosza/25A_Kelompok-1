<?php
// Karyawan mengubah data pelanggan.
require __DIR__ . '/../../config/inti.php';
(new Auth())->wajib('karyawan');
harusPost('view/karyawan/pelanggan.php');

$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nama === '' || $telepon === '' || $alamat === '') {
    pesan('Nama, telepon, dan alamat wajib diisi.', 'galat');
} else {
    (new Pelanggan())->ubah((int) $_POST['id_pelanggan'], $nama, $telepon, $alamat);
    pesan('Data pelanggan diperbarui.');
}
pindah('view/karyawan/pelanggan.php');
