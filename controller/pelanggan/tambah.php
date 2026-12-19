<?php
// Karyawan menambahkan pelanggan baru. Akunnya langsung aktif.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('karyawan');
harusPost('view/karyawan/pelanggan.php');

$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($nama === '' || $telepon === '' || $alamat === '') {
    pesan('Nama, telepon, dan alamat wajib diisi.', 'galat');
} elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username) || strlen($password) < 6) {
    pesan('Username 3–30 karakter dan password minimal 6 karakter.', 'galat');
} elseif ((new Auth())->usernameDipakai($username)) {
    pesan('Username sudah dipakai.', 'galat');
} else {
    (new Pelanggan())->tambah($username, $password, $nama, $telepon, $alamat, $akun['id']);
    pesan('Pelanggan ditambahkan.');
}
pindah('view/karyawan/pelanggan.php');
