<?php
// Proses registrasi pelanggan baru. Akun baru berstatus "menunggu" sampai diverifikasi karyawan.
require __DIR__ . '/../../config/inti.php';
harusPost('view/depan/login.php?tab=daftar');

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

$galat = '';
if ($nama === '' || $telepon === '' || $alamat === '' || $username === '') {
    $galat = 'Semua kolom wajib diisi.';
} elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    $galat = 'Username 3–30 karakter (huruf, angka, garis bawah).';
} elseif (!preg_match('/^[0-9+]{8,16}$/', $telepon)) {
    $galat = 'Nomor telepon tidak valid.';
} elseif (strlen($password) < 6) {
    $galat = 'Password minimal 6 karakter.';
} elseif ((new Auth())->usernameDipakai($username)) {
    $galat = 'Username sudah dipakai.';
}

if ($galat !== '') {
    pesan($galat, 'galat');
    pindah('view/depan/login.php?tab=daftar');
}

(new Pelanggan())->tambah($username, $password, $nama, $telepon, $alamat);
pesan('Pendaftaran berhasil! Tunggu karyawan memverifikasi akunmu, lalu kamu bisa login.');
pindah('view/depan/login.php');
