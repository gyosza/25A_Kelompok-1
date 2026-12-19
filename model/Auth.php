<?php
// Model untuk login, logout, dan pembatasan halaman berdasarkan peran (karyawan atau pelanggan).
class Auth extends Model {
    // Cari username di tabel karyawan dulu, kalau tidak ada baru di tabel pelanggan.
    // Hasilnya ['peran' => ...] kalau berhasil, atau ['galat' => 'pesan'] kalau gagal.
    public function masuk($username, $password) {
        $peran = 'karyawan';
        $akun = (new Karyawan())->cariUsername($username);
        if (!$akun) {
            $peran = 'pelanggan';
            $akun = (new Pelanggan())->cariUsername($username);
        }

        if (!$akun || $akun['password'] !== $password) {
            return ['galat' => 'Username atau password salah.'];
        }
        if ($peran === 'pelanggan' && $akun['status'] === 'menunggu') {
            return ['galat' => 'Akunmu masih menunggu verifikasi karyawan.'];
        }
        if ($peran === 'pelanggan' && $akun['status'] === 'ditolak') {
            return ['galat' => 'Pendaftaran akunmu ditolak. Hubungi karyawan Ria Laundry.'];
        }

        // login berhasil: simpan id dan peran di session
        $_SESSION['uid'] = $akun['id_' . $peran];
        $_SESSION['peran'] = $peran;
        return ['peran' => $peran];
    }

    // data akun yang sedang login, null kalau belum login
    public function akun() {
        if (empty($_SESSION['uid'])) {
            return null;
        }
        $peran = $_SESSION['peran'];
        $akun = ($peran === 'karyawan')
            ? (new Karyawan())->cari($_SESSION['uid'])
            : (new Pelanggan())->cari($_SESSION['uid']);
        if (!$akun) {
            return null;
        }
        $akun['peran'] = $peran;
        // id_karyawan atau id_pelanggan, disimpan juga sebagai 'id' supaya gampang dipakai
        $akun['id'] = $akun['id_' . $peran];
        return $akun;
    }

    // halaman utama sesuai peran
    public function halamanUtama($peran) {
        return $peran === 'karyawan' ? 'view/karyawan/beranda.php' : 'view/pelanggan/ringkasan.php';
    }

    // pasang di awal halaman yang butuh login dan peran tertentu
    public function wajib($peran) {
        $akun = $this->akun();
        if (!$akun) {
            pesan($peran === 'pelanggan' ? 'Silakan login untuk membuat order.' : 'Silakan login terlebih dahulu.');
            pindah('view/depan/login.php');
        }
        if ($akun['peran'] !== $peran) {
            pindah($this->halamanUtama($akun['peran']));
        }
        return $akun;
    }

    // untuk halaman yang boleh dibuka karyawan maupun pelanggan, asal sudah login
    public function wajibLogin() {
        $akun = $this->akun();
        if (!$akun) {
            pesan('Silakan login terlebih dahulu.');
            pindah('view/depan/login.php');
        }
        return $akun;
    }

    // username tidak boleh sama, baik di tabel karyawan maupun pelanggan
    public function usernameDipakai($username) {
        return (new Karyawan())->cariUsername($username) || (new Pelanggan())->cariUsername($username);
    }
}
