<?php
// Model untuk tabel karyawan.
class Karyawan extends Model {
    public function cari($id) {
        return $this->ambilSatu('SELECT * FROM karyawan WHERE id_karyawan=?', [$id]);
    }

    public function cariUsername($username) {
        return $this->ambilSatu('SELECT * FROM karyawan WHERE username=?', [$username]);
    }
}
