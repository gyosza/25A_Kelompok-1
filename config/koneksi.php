<?php
// Koneksi database (PDO), session, dan alamat dasar project (BASE).
session_start();

class Database {
    private static $koneksi = null;

    // satu koneksi saja yang dipakai bersama oleh semua model
    public static function koneksi() {
        if (self::$koneksi === null) {
            try {
                self::$koneksi = new PDO(
                    'mysql:host=localhost;dbname=ria_laundry;charset=utf8mb4',
                    'root',
                    '',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('Koneksi database gagal. Import database.sql dulu dan cek config/koneksi.php.');
            }
        }
        return self::$koneksi;
    }
}

// Alamat dasar project dipakai untuk link CSS, gambar, dan pindah halaman.
// Dihitung dari alamat halaman yang sedang dibuka, jadi tetap benar di folder mana pun.
$folderProject = str_replace('\\', '/', dirname(__DIR__));
$fileSekarang = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
$alamatSekarang = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
// contoh: file = C:/laragon/www/ria_laundry/view/depan/harga.php, bagian dalam project = /view/depan/harga.php
$bagianDalam = substr($fileSekarang, strlen($folderProject));
if ($bagianDalam !== '' && substr($alamatSekarang, -strlen($bagianDalam)) === $bagianDalam) {
    define('BASE', substr($alamatSekarang, 0, strlen($alamatSekarang) - strlen($bagianDalam)));
} else {
    define('BASE', '');
}
