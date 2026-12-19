<?php
// Simpan layanan: kalau id_layanan terisi berarti ubah, kalau kosong berarti tambah baru.
require __DIR__ . '/../../config/inti.php';
(new Auth())->wajib('karyawan');
harusPost('view/karyawan/layanan.php');

$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'satuan' => $_POST['satuan'] ?? '',
    'tarif' => (int) ($_POST['tarif'] ?? 0),
    'estimasi' => trim($_POST['estimasi'] ?? ''),
    'deskripsi' => trim($_POST['deskripsi'] ?? ''),
    'konfirmasi' => isset($_POST['konfirmasi']) ? 1 : 0,
];

$layanan = new Layanan();
if ($data['nama'] === '' || $data['tarif'] <= 0 || !in_array($data['satuan'], Layanan::SATUAN)) {
    pesan('Nama, satuan, dan tarif (lebih dari 0) wajib diisi dengan benar.', 'galat');
} elseif (!empty($_POST['id_layanan'])) {
    $layanan->ubah((int) $_POST['id_layanan'], $data);
    pesan('Layanan diperbarui.');
} else {
    $layanan->tambah($data);
    pesan('Layanan ditambahkan.');
}
pindah('view/karyawan/layanan.php');
