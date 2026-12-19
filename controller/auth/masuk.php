<?php
// Proses login: cek username dan password, lalu arahkan ke halaman sesuai peran.
require __DIR__ . '/../../config/inti.php';
harusPost('view/depan/login.php');

$auth = new Auth();
$hasil = $auth->masuk(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');

if (isset($hasil['galat'])) {
    pesan($hasil['galat'], 'galat');
    pindah('view/depan/login.php');
}
pindah($auth->halamanUtama($hasil['peran']));
