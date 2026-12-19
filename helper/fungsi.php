<?php
// Fungsi bantu untuk tampilan dan alur halaman (format angka, tanggal, pesan, pindah halaman).

// amankan teks sebelum ditampilkan (mencegah XSS)
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// format angka jadi rupiah, contoh Rp7.000
function rp($n) {
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}

// format jumlah, 3.00 jadi 3
function qty($n) {
    return rtrim(rtrim(number_format((float) $n, 2, ',', ''), '0'), ',');
}

// nama bulan dalam bahasa Indonesia
function bulan($m) {
    return [
        '',
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ][(int) $m];
}

// format tanggal, contoh 20 Oktober 2026
function tgl($d) {
    if (!$d) {
        return '-';
    }
    $t = strtotime($d);
    return date('d', $t) . ' ' . bulan(date('n', $t)) . ' ' . date('Y', $t);
}

// label warna untuk status cucian
function badge_cuci($status) {
    return '<span class="bd ' .
        ['Diterima' => 'bl', 'Diproses' => 'bl', 'Selesai' => 'gr', 'Diambil' => 'gy'][$status] .
        '">' .
        e($status) .
        '</span>';
}

// label warna untuk status bayar
function badge_bayar($row) {
    if ($row['dibatalkan']) {
        return '<span class="bd rd">Dibatalkan</span>';
    }
    return '<span class="bd ' .
        ($row['status_bayar'] === 'Lunas' ? 'gr' : 'yl') .
        '">' .
        e($row['status_bayar']) .
        '</span>';
}

// ikon SVG sederhana untuk sidebar dan kartu
function icon($n) {
    $p = [
        'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'shirt' => '<path d="M8 3 3 6l2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 0 1-8 0z"/>',
        'phone' =>
            '<path d="M5 3h4l2 5-3 2a11 11 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'washer' =>
            '<rect x="4" y="3" width="16" height="18" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M7 6h2"/>',
        'bed' => '<path d="M3 19V6M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-8v6"/>',
        'pin' =>
            '<path d="M12 22s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z"/><circle cx="12" cy="10" r="2"/>',
        'out' => '<path d="M4 12h14M13 6l6 6-6 6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'iron' => '<path d="M3 17h18l-2-6a4 4 0 0 0-4-3H9a6 6 0 0 0-6 6zM3 20h18"/>',
        'car' => '<path d="M3 16v-4l2-5h14l2 5v4M3 16h18M7 19v-3M17 19v-3"/>'
    ];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' .
        $p[$n] .
        '</svg>';
}

// ubah teks angka dari form jadi bilangan, koma dianggap titik desimal (1,5 jadi 1.5)
function angka($teks) {
    return (float) str_replace(',', '.', $teks);
}

// pindah halaman, alamatnya relatif terhadap folder project
function pindah($alamat) {
    header('Location: ' . BASE . '/' . $alamat);
    exit();
}

// kalau halaman controller dibuka tanpa mengirim form, kembalikan ke halaman asalnya
function harusPost($kembali) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        pindah($kembali);
    }
}

// simpan pesan yang ditampilkan satu kali di halaman berikutnya, jenisnya 'info' atau 'galat'
function pesan($teks, $jenis = 'info') {
    $_SESSION['pesan'] = ['teks' => $teks, 'jenis' => $jenis];
}

// ambil pesan yang tadi disimpan lalu hapus, supaya tidak muncul dua kali
function ambilPesan() {
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);
    return $pesan;
}
