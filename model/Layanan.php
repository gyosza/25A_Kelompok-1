<?php
// Model untuk tabel layanan.
class Layanan extends Model {
    // pilihan satuan, sama dengan ENUM di tabel layanan
    const SATUAN = ['Kg', 'Pcs', 'm²'];

    // empat layanan utama untuk kartu di beranda
    public function untukBeranda() {
        return $this->ambilSemua('SELECT * FROM layanan WHERE aktif=1 AND konfirmasi=0 ORDER BY id_layanan LIMIT 4');
    }

    // semua layanan aktif untuk halaman harga, layanan yang perlu konfirmasi ditaruh di bawah
    public function untukHarga() {
        return $this->ambilSemua('SELECT * FROM layanan WHERE aktif=1 ORDER BY konfirmasi, id_layanan');
    }

    // layanan yang boleh dipilih pelanggan di form order
    public function untukOrder() {
        return $this->ambilSemua('SELECT * FROM layanan WHERE aktif=1 AND konfirmasi=0 ORDER BY id_layanan');
    }

    // semua layanan aktif, dipakai halaman karyawan
    public function semuaAktif() {
        return $this->ambilSemua('SELECT * FROM layanan WHERE aktif=1 ORDER BY id_layanan');
    }

    public function cariAktif($id) {
        return $this->ambilSatu('SELECT * FROM layanan WHERE id_layanan=? AND aktif=1', [$id]);
    }

    // $data berisi: nama, satuan, tarif, estimasi, deskripsi, konfirmasi
    public function tambah($data) {
        $this->jalankan(
            'INSERT INTO layanan (nama, satuan, tarif, estimasi, deskripsi, konfirmasi) VALUES (?, ?, ?, ?, ?, ?)',
            [$data['nama'], $data['satuan'], $data['tarif'], $data['estimasi'], $data['deskripsi'], $data['konfirmasi']]
        );
    }

    public function ubah($id, $data) {
        $this->jalankan(
            'UPDATE layanan SET nama=?, satuan=?, tarif=?, estimasi=?, deskripsi=?, konfirmasi=? WHERE id_layanan=?',
            [$data['nama'], $data['satuan'], $data['tarif'], $data['estimasi'], $data['deskripsi'], $data['konfirmasi'], $id]
        );
    }

    // layanan tidak benar-benar dihapus, hanya dinonaktifkan supaya nota lama tetap utuh
    public function hapus($id) {
        $this->jalankan('UPDATE layanan SET aktif=0 WHERE id_layanan=?', [$id]);
    }
}
