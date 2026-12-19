<?php
// Model untuk tabel pelanggan.
class Pelanggan extends Model {
    public function cari($id) {
        return $this->ambilSatu('SELECT * FROM pelanggan WHERE id_pelanggan=?', [$id]);
    }

    public function cariUsername($username) {
        return $this->ambilSatu('SELECT * FROM pelanggan WHERE username=?', [$username]);
    }

    // pelanggan aktif beserta karyawan yang memverifikasi dan jumlah ordernya, bisa dicari dengan $kata
    public function aktif($kata = '') {
        $cari = '%' . $kata . '%';
        return $this->ambilSemua(
            "SELECT p.*, k.nama AS verifikator,
                    (SELECT COUNT(*) FROM transaksi WHERE id_pelanggan = p.id_pelanggan) AS jml
             FROM pelanggan p
             LEFT JOIN karyawan k ON k.id_karyawan = p.id_karyawan
             WHERE p.status = 'aktif' AND (p.nama LIKE ? OR p.telepon LIKE ? OR p.alamat LIKE ?)
             ORDER BY p.id_pelanggan",
            [$cari, $cari, $cari]
        );
    }

    // id dan nama pelanggan aktif, untuk pilihan di form buat transaksi
    public function pilihanAktif() {
        return $this->ambilSemua("SELECT id_pelanggan, nama FROM pelanggan WHERE status='aktif' ORDER BY nama");
    }

    public function adaAktif($id) {
        return $this->ambilNilai("SELECT COUNT(*) FROM pelanggan WHERE id_pelanggan=? AND status='aktif'", [$id]) > 0;
    }

    // akun yang menunggu diverifikasi karyawan
    public function menunggu() {
        return $this->ambilSemua("SELECT * FROM pelanggan WHERE status='menunggu' ORDER BY created_at, id_pelanggan");
    }

    public function jumlahMenunggu() {
        return $this->ambilNilai("SELECT COUNT(*) FROM pelanggan WHERE status='menunggu'");
    }

    // Kalau $idKaryawan diisi (karyawan yang menambahkan), akun langsung aktif.
    // Kalau kosong (daftar sendiri), akun menunggu verifikasi.
    // Password disimpan apa adanya karena ini aplikasi latihan. Untuk aplikasi sungguhan pakai password_hash().
    public function tambah($username, $password, $nama, $telepon, $alamat, $idKaryawan = null) {
        $status = $idKaryawan ? 'aktif' : 'menunggu';
        $this->jalankan(
            'INSERT INTO pelanggan (username, password, nama, telepon, alamat, status, created_at, id_karyawan)
             VALUES (?, ?, ?, ?, ?, ?, CURDATE(), ?)',
            [$username, $password, $nama, $telepon, $alamat, $status, $idKaryawan]
        );
    }

    public function ubah($id, $nama, $telepon, $alamat) {
        $this->jalankan(
            'UPDATE pelanggan SET nama=?, telepon=?, alamat=? WHERE id_pelanggan=?',
            [$nama, $telepon, $alamat, $id]
        );
    }

    // karyawan menerima ($setuju = true) atau menolak pendaftaran, dan dicatat sebagai verifikatornya
    public function verifikasi($id, $idKaryawan, $setuju) {
        $this->jalankan(
            "UPDATE pelanggan SET status=?, id_karyawan=? WHERE id_pelanggan=? AND status='menunggu'",
            [$setuju ? 'aktif' : 'ditolak', $idKaryawan, $id]
        );
    }

    // pelanggan baru boleh memesan kalau nama, telepon, dan alamatnya sudah terisi
    public function profilLengkap($pelanggan) {
        return trim($pelanggan['nama']) !== ''
            && trim($pelanggan['telepon']) !== ''
            && trim($pelanggan['alamat']) !== '';
    }
}
