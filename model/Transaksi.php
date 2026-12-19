<?php
// Model untuk tabel transaksi (kepala nota) dan detail_transaksi (rincian layanan di dalam nota).
class Transaksi extends Model {
    const STATUS_CUCIAN = ['Diterima', 'Diproses', 'Selesai', 'Diambil'];
    const METODE_BAYAR = ['Tunai', 'Transfer', 'QRIS'];

    // ---------- membuat dan membaca nota ----------

    // nomor nota berikutnya, contoh LE-2610-006 (LE-tahunbulan-urutan)
    private function nomorBaru() {
        $awal = 'LE-' . date('ym') . '-';
        $jumlah = $this->ambilNilai('SELECT COUNT(*) FROM transaksi WHERE no_nota LIKE ?', [$awal . '%']);
        return $awal . str_pad($jumlah + 1, 3, '0', STR_PAD_LEFT);
    }

    // Simpan nota baru beserta rinciannya. $items = [id_layanan => jumlah].
    // Jumlah harus lebih dari 0, yang nol atau negatif dilewati.
    // $idKaryawan diisi kalau karyawan yang membuat nota, dan karyawan boleh memilih layanan yang perlu konfirmasi.
    // Hasilnya id nota baru, atau null kalau tidak ada rincian yang sah.
    public function buat($idPelanggan, $items, $antarJemput, $idKaryawan = null) {
        $layanan = new Layanan();
        $rincian = [];
        $total = 0;
        foreach ($items as $idLayanan => $jumlah) {
            $lay = $layanan->cariAktif($idLayanan);
            if (!$lay || $jumlah <= 0) {
                continue;
            }
            if ($lay['konfirmasi'] && $idKaryawan === null) {
                continue;
            }
            $subtotal = (int) round($lay['tarif'] * $jumlah);
            $total += $subtotal;
            $rincian[] = [$idLayanan, $jumlah, $subtotal];
        }
        if (!$rincian) {
            return null;
        }

        $this->db->beginTransaction();
        $this->jalankan(
            'INSERT INTO transaksi (no_nota, id_pelanggan, id_karyawan, tanggal, antar_jemput, total)
             VALUES (?, ?, ?, CURDATE(), ?, ?)',
            [$this->nomorBaru(), $idPelanggan, $idKaryawan, $antarJemput, $total]
        );
        $idNota = $this->db->lastInsertId();
        foreach ($rincian as $baris) {
            $this->jalankan(
                'INSERT INTO detail_transaksi (id_transaksi, id_layanan, jumlah, subtotal) VALUES (?, ?, ?, ?)',
                [$idNota, $baris[0], $baris[1], $baris[2]]
            );
        }
        $this->db->commit();
        return $idNota;
    }

    // satu nota beserta data pelanggan dan karyawan yang menangani
    public function cari($id) {
        return $this->ambilSatu(
            'SELECT t.*, p.nama, p.telepon, p.alamat, k.nama AS nama_karyawan
             FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             LEFT JOIN karyawan k ON k.id_karyawan = t.id_karyawan
             WHERE t.id_transaksi = ?',
            [$id]
        );
    }

    // rincian layanan di dalam satu nota
    public function rincian($id) {
        return $this->ambilSemua(
            'SELECT d.*, l.nama, l.satuan, l.tarif
             FROM detail_transaksi d
             JOIN layanan l ON l.id_layanan = d.id_layanan
             WHERE d.id_transaksi = ?',
            [$id]
        );
    }

    // daftar nota untuk halaman karyawan, $filter boleh status cucian, status bayar, atau 'Dibatalkan'
    public function daftar($filter = '') {
        $kondisi = '1';
        $data = [];
        if (in_array($filter, self::STATUS_CUCIAN)) {
            $kondisi = 't.dibatalkan=0 AND t.status_cucian=?';
            $data = [$filter];
        } elseif (in_array($filter, ['Belum Lunas', 'Lunas'])) {
            $kondisi = 't.dibatalkan=0 AND t.status_bayar=?';
            $data = [$filter];
        } elseif ($filter === 'Dibatalkan') {
            $kondisi = 't.dibatalkan=1';
        }
        return $this->ambilSemua(
            "SELECT t.*, p.nama FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             WHERE $kondisi
             ORDER BY t.tanggal DESC, t.id_transaksi DESC",
            $data
        );
    }

    // nota terbaru dari semua pelanggan
    public function terbaru($batas) {
        return $this->ambilSemua(
            'SELECT t.*, p.nama FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             ORDER BY t.tanggal DESC, t.id_transaksi DESC LIMIT ' . (int) $batas
        );
    }

    // nota milik satu pelanggan beserta nama layanannya, $batas untuk membatasi jumlah baris
    public function milikPelanggan($idPelanggan, $batas = null) {
        $sql = "SELECT t.*,
                    (SELECT GROUP_CONCAT(l.nama SEPARATOR ', ')
                     FROM detail_transaksi d JOIN layanan l ON l.id_layanan = d.id_layanan
                     WHERE d.id_transaksi = t.id_transaksi) AS lay
                FROM transaksi t
                WHERE t.id_pelanggan = ?
                ORDER BY t.tanggal DESC, t.id_transaksi DESC";
        if ($batas) {
            $sql .= ' LIMIT ' . (int) $batas;
        }
        return $this->ambilSemua($sql, [$idPelanggan]);
    }

    // tiga angka di halaman ringkasan pelanggan
    public function ringkasanPelanggan($idPelanggan) {
        $hasil = $this->ambilSatu(
            "SELECT SUM(status_cucian IN ('Diterima','Diproses')) AS berjalan,
                    SUM(status_bayar = 'Belum Lunas') AS belumLunas,
                    SUM(status_cucian IN ('Selesai','Diambil')) AS selesai
             FROM transaksi WHERE id_pelanggan = ? AND dibatalkan = 0",
            [$idPelanggan]
        );
        return [
            'berjalan' => (int) $hasil['berjalan'],
            'belumLunas' => (int) $hasil['belumLunas'],
            'selesai' => (int) $hasil['selesai'],
        ];
    }

    // ---------- mengubah nota ----------

    // Karyawan yang pertama kali memproses nota dicatat sebagai penangannya (IFNULL menjaga yang sudah ada).
    public function ubahStatus($id, $status, $idKaryawan) {
        if (!in_array($status, self::STATUS_CUCIAN)) {
            return;
        }
        $this->jalankan(
            'UPDATE transaksi SET status_cucian=?, id_karyawan=IFNULL(id_karyawan, ?)
             WHERE id_transaksi=? AND dibatalkan=0',
            [$status, $idKaryawan, $id]
        );
    }

    // nota yang sudah lunas tidak boleh dibatalkan
    public function batalkan($id) {
        $this->jalankan("UPDATE transaksi SET dibatalkan=1 WHERE id_transaksi=? AND status_bayar='Belum Lunas'", [$id]);
    }

    public function catatBayar($id, $metode, $idKaryawan) {
        if (!in_array($metode, self::METODE_BAYAR)) {
            return false;
        }
        $stmt = $this->jalankan(
            "UPDATE transaksi SET status_bayar='Lunas', metode=?, tgl_bayar=CURDATE(), id_karyawan=IFNULL(id_karyawan, ?)
             WHERE id_transaksi=? AND status_bayar='Belum Lunas' AND dibatalkan=0",
            [$metode, $idKaryawan, $id]
        );
        return $stmt->rowCount() > 0;
    }

    // Ubah jumlah aktual (hasil timbang). $jumlahBaru = [id_detail => jumlah], semuanya harus lebih dari 0.
    // Subtotal dan total nota dihitung ulang dari tarif sekarang.
    public function ubahJumlah($id, $jumlahBaru, $idKaryawan) {
        $nota = $this->cari($id);
        if (!$nota || $nota['dibatalkan'] || $nota['status_bayar'] === 'Lunas') {
            return false;
        }
        foreach ($jumlahBaru as $jumlah) {
            if ($jumlah <= 0) {
                return false;
            }
        }

        $total = 0;
        $this->db->beginTransaction();
        foreach ($jumlahBaru as $idDetail => $jumlah) {
            $detail = $this->ambilSatu(
                'SELECT l.tarif FROM detail_transaksi d
                 JOIN layanan l ON l.id_layanan = d.id_layanan
                 WHERE d.id_detail = ? AND d.id_transaksi = ?',
                [$idDetail, $id]
            );
            if (!$detail) {
                continue;
            }
            $subtotal = (int) round($detail['tarif'] * $jumlah);
            $total += $subtotal;
            $this->jalankan('UPDATE detail_transaksi SET jumlah=?, subtotal=? WHERE id_detail=?', [$jumlah, $subtotal, $idDetail]);
        }
        $this->jalankan(
            'UPDATE transaksi SET total=?, id_karyawan=IFNULL(id_karyawan, ?) WHERE id_transaksi=?',
            [$total, $idKaryawan, $id]
        );
        $this->db->commit();
        return true;
    }

    // ---------- angka untuk beranda karyawan dan laporan ----------

    // bulan acuan (format 2026-10): bulan nota terbaru, atau bulan ini kalau belum ada nota
    public function bulanAcuan() {
        $bulan = $this->ambilNilai("SELECT DATE_FORMAT(MAX(tanggal), '%Y-%m') FROM transaksi");
        return $bulan ?: date('Y-m');
    }

    // daftar bulan mundur dari bulan acuan, contoh ['2026-10', '2026-09']
    public function daftarBulan($jumlah) {
        $tanggal = new DateTime($this->bulanAcuan() . '-01');
        $daftar = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $daftar[] = $tanggal->format('Y-m');
            $tanggal->modify('-1 month');
        }
        return $daftar;
    }

    public function jumlahBulan($bulan) {
        return $this->ambilNilai(
            "SELECT COUNT(*) FROM transaksi WHERE dibatalkan=0 AND DATE_FORMAT(tanggal, '%Y-%m') = ?",
            [$bulan]
        );
    }

    // jumlah nota dan total rupiah yang belum dibayar
    public function belumLunas() {
        $hasil = $this->ambilSatu(
            "SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS total
             FROM transaksi WHERE dibatalkan=0 AND status_bayar='Belum Lunas'"
        );
        return ['jumlah' => $hasil['jumlah'], 'total' => $hasil['total']];
    }

    // pendapatan dihitung dari tanggal bayar, bukan tanggal nota dibuat
    public function pendapatanBulan($bulan) {
        return $this->ambilNilai(
            "SELECT COALESCE(SUM(total), 0) FROM transaksi
             WHERE dibatalkan=0 AND status_bayar='Lunas' AND DATE_FORMAT(tgl_bayar, '%Y-%m') = ?",
            [$bulan]
        );
    }

    // jumlah nota dan pendapatan untuk beberapa bulan sekaligus
    public function rekapBulanan($daftarBulan) {
        $rekap = ['jumlah' => [], 'pendapatan' => []];
        foreach ($daftarBulan as $bulan) {
            $rekap['jumlah'][$bulan] = $this->jumlahBulan($bulan);
            $rekap['pendapatan'][$bulan] = $this->pendapatanBulan($bulan);
        }
        return $rekap;
    }

    // nota yang belum lunas pada bulan-bulan tersebut
    public function belumLunasBulan($daftarBulan) {
        $tanda = implode(',', array_fill(0, count($daftarBulan), '?'));
        return $this->ambilSemua(
            "SELECT t.*, p.nama FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             WHERE t.dibatalkan=0 AND t.status_bayar='Belum Lunas'
               AND DATE_FORMAT(t.tanggal, '%Y-%m') IN ($tanda)
             ORDER BY t.tanggal DESC, t.id_transaksi DESC",
            $daftarBulan
        );
    }
}
