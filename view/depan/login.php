<?php
// Halaman login dan registrasi. Form-nya dikirim ke controller/auth.
require __DIR__ . '/../../config/inti.php';
$auth = new Auth();
if ($akunLogin = $auth->akun()) {
    pindah($auth->halamanUtama($akunLogin['peran']));
}
$tab = ($_GET['tab'] ?? '') === 'daftar' ? 'daftar' : 'login';
$judul = 'Login';
require __DIR__ . '/../layout/depan_atas.php';
$pesan = ambilPesan();
?>
<div class="auth">
    <div class="eb">RIA LAUNDRY</div>
    <h1>Selamat datang!</h1>
    <p class="sub">Masuk untuk mulai mengurus cucianmu.</p>
    <div class="box">
        <div class="tabs">
            <a href="?tab=login" class="<?=$tab === 'login' ? 'on' : ''?>">Login</a>
            <a href="?tab=daftar" class="<?=$tab === 'daftar' ? 'on' : ''?>">Registrasi</a>
        </div>
        <form method="post" action="<?=BASE?>/controller/auth/<?=$tab === 'login' ? 'masuk' : 'daftar'?>.php">
            <?php if ($tab === 'daftar'): ?>
                <label>Nama lengkap</label><input name="nama" required>
                <label>Nomor telepon</label><input name="telepon" required>
                <label>Alamat</label><input name="alamat" required>
            <?php endif; ?>
            <label>Username</label><input name="username" placeholder="Masukkan username" required>
            <label>Password</label><input type="password" name="password" placeholder="Minimal 6 karakter" required>
            <div style="margin-top:16px"><button class="btn f"><?=$tab === 'login' ? 'Login' : 'Daftar'?> →</button></div>
        </form>
        <p class="hint">Akun baru perlu diverifikasi karyawan sebelum bisa login.<br>Demo — karyawan: <b>marlina / marlina123</b>. Pelanggan: <b>siti / siti123</b> atau <b>budi / budi123</b>.</p>
    </div>
    <?php if ($pesan): ?><div class="note <?=$pesan['jenis'] === 'galat' ? 'err' : ''?>"><?=e($pesan['teks'])?></div><?php endif; ?>
</div>
<?php require __DIR__ . '/../layout/depan_bawah.php';
