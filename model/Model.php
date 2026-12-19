<?php
// Kelas induk semua model: menyimpan koneksi database dan fungsi bantu untuk menjalankan query.
class Model {
    protected $db;

    public function __construct() {
        $this->db = Database::koneksi();
    }

    // jalankan query dengan data yang aman (prepared statement), hasilnya statement-nya
    protected function jalankan($sql, $data = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return $stmt;
    }

    // ambil banyak baris
    protected function ambilSemua($sql, $data = []) {
        return $this->jalankan($sql, $data)->fetchAll();
    }

    // ambil satu baris, hasilnya false kalau tidak ada
    protected function ambilSatu($sql, $data = []) {
        return $this->jalankan($sql, $data)->fetch();
    }

    // ambil satu nilai saja, misalnya hasil COUNT(*)
    protected function ambilNilai($sql, $data = []) {
        return $this->jalankan($sql, $data)->fetchColumn();
    }
}
