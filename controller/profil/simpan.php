<?php
// Pelanggan menyimpan perubahan profilnya (nama, telepon, alamat).
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');
harusPost('view/pelanggan/profil.php');

$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nama === '' || $telepon === '' || $alamat === '') {
    pesan('Nama, nomor telepon, dan alamat wajib diisi.', 'galat');
} elseif (!preg_match('/^[0-9+]{8,16}$/', $telepon)) {
    pesan('Nomor telepon tidak valid.', 'galat');
} else {
    (new Pelanggan())->ubah($akun['id'], $nama, $telepon, $alamat);
    pesan('Profil berhasil disimpan.');
}
pindah('view/pelanggan/profil.php');
