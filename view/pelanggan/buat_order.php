<?php
// Form order baru. Profil harus lengkap dulu sebelum bisa memesan.
require __DIR__ . '/../../config/inti.php';
$akun = (new Auth())->wajib('pelanggan');

$lengkap = (new Pelanggan())->profilLengkap($akun);
$daftarLayanan = (new Layanan())->untukOrder();

$peran = 'pelanggan';
$menuAktif = 'buat_order';
$judul = 'Buat Order';
$subjudul = 'Pilih layanan, lalu biarkan kami yang mengurusnya.';
$aksiHeader = '';
require __DIR__ . '/../layout/dashboard_atas.php';
?>
<?php if (!$lengkap): ?>
<div class="note">Lengkapi dulu <b>nama, nomor telepon, dan alamat</b> di <a href="profil.php" style="color:#1D4FD8;font-weight:700">halaman Profil</a> sebelum membuat order.</div>
<?php endif; ?>
<form method="post" action="<?=BASE?>/controller/order/kirim.php" class="fc">
    <h3>Detail cucianmu</h3>
    <label>Pilih layanan, lalu isi jumlahnya</label>
    <?php foreach ($daftarLayanan as $lay): ?>
        <div class="opt baris-layanan">
            <label class="pilih">
                <input type="checkbox" name="layanan[]" value="<?=$lay['id_layanan']?>" data-tarif="<?=$lay['tarif']?>" <?=$lengkap ? '' : 'disabled'?>>
                <?=e($lay['nama'])?>
            </label>
            <span class="harga"><?=rp($lay['tarif'])?>/<?=e($lay['satuan'])?></span>
            <span class="jumlah">
                <input type="number" name="jumlah[<?=$lay['id_layanan']?>]" value="1" min="0.1" step="0.1" disabled>
                <?=e($lay['satuan'])?>
            </span>
        </div>
    <?php endforeach; ?>
    <p class="hint" style="margin-top:6px">Isi jumlah sesuai satuan di samping kolomnya (Kg, Pcs, atau m²). Jumlah harus lebih dari 0.</p>
    <label style="margin-top:18px">Cara pengantaran</label>
    <div class="two">
        <label class="opt"><input type="radio" name="jemput" value="0" checked>Antar Sendiri</label>
        <label class="opt"><input type="radio" name="jemput" value="1">Antar Jemput</label>
    </div>
    <div class="sum"><span>Perkiraan biaya layanan</span><b id="total">Rp0</b></div>
    <p class="hint" style="margin-top:4px">Total akhir sesuai berat atau jumlah aktual. Biaya antar jemput dikonfirmasi oleh laundry.</p>
    <button class="btn f" style="margin-top:14px" <?=$lengkap ? '' : 'disabled'?>>Kirim Order →</button>
</form>
<script>
// kolom jumlah hanya aktif kalau layanannya dicentang, lalu perkiraan biaya dihitung ulang
var barisLayanan = document.querySelectorAll('.baris-layanan');

function hitungTotal() {
    var total = 0;
    barisLayanan.forEach(function (baris) {
        var centang = baris.querySelector('input[type=checkbox]');
        var jumlah = baris.querySelector('input[type=number]');
        jumlah.disabled = !centang.checked;
        if (centang.checked) {
            total += centang.dataset.tarif * (parseFloat(jumlah.value) || 0);
        }
    });
    document.getElementById('total').textContent = 'Rp' + Math.round(total).toLocaleString('id-ID');
}

barisLayanan.forEach(function (baris) {
    baris.querySelector('input[type=checkbox]').onchange = hitungTotal;
    baris.querySelector('input[type=number]').oninput = hitungTotal;
});
hitungTotal();
</script>
<?php require __DIR__ . '/../layout/dashboard_bawah.php';
