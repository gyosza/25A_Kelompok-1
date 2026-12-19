http://localhost/ria_laundry/

AKUN CONTOH
  marlina / marlina123   (karyawan, kasir)
  hendra  / hendra123    (karyawan, petugas cuci)
  siti    / siti123      (pelanggan)
  budi    / budi123      (pelanggan)
  dewi, andi (password dewi123, andi123) = masih menunggu verifikasi karyawan
  Password disimpan apa adanya karena ini aplikasi latihan. Aplikasi sungguhan
  harus menyimpan password dengan password_hash() dan memeriksanya dengan password_verify().

STRUKTUR FOLDER (MVC)
  index.php      pintu masuk situs, menampilkan beranda
  config/        koneksi.php (database, session, BASE) dan inti.php (memuat semua yang dibutuhkan halaman)
  helper/        fungsi.php, fungsi kecil untuk tampilan (rupiah, tanggal, pesan, pindah halaman)
  model/         akses database, satu class per tabel
                 Model.php (induk), Karyawan, Pelanggan, Layanan, Transaksi, Auth (login)
  view/          halaman yang dilihat pengguna
                 layout/ (kepala, sidebar, footer), depan/ (beranda, harga, login),
                 karyawan/, pelanggan/, nota.php
  controller/    proses yang dijalankan saat form dikirim, satu folder per fitur, satu file per aksi
                 auth/ (masuk, daftar, keluar), profil/, order/, verifikasi/,
                 pelanggan/, layanan/, transaksi/, nota/
  assets/        style.css dan gambar
  database.sql   struktur tabel + data contoh

RELASI ANTARTABEL

- karyawan   1 --- N  pelanggan         (memverifikasi)
- karyawan   1 --- N  transaksi         (menangani)
- pelanggan  1 --- N  transaksi         (memiliki)
- transaksi  1 --- N  detail_transaksi  (memiliki)
- layanan    1 --- N  detail_transaksi  (digunakan)