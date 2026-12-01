<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];
$keranjang_count = (int)(getRow("SELECT COUNT(*) AS total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'] ?? 0);

if (!isset($_GET['id_transaksi'])) {
    header('Location: riwayat.php');
    exit;
}

$id_transaksi = (int)$_GET['id_transaksi'];

$transaksi = getRow("
    SELECT t.*, p.harga_jual, k.nama_komoditas, k.satuan, u.nama_lengkap as petani
    FROM transaksi t
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE t.id_transaksi = $id_transaksi AND t.id_pembeli = $id_pembeli AND t.status = 'selesai'
");

if (!$transaksi) {
    header('Location: riwayat.php');
    exit;
}

$sudah = getRow("SELECT id_ulasan FROM ulasan WHERE id_transaksi = $id_transaksi");
if ($sudah) {
    header('Location: riwayat.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int)$_POST['rating'];
    $komentar = escape($_POST['komentar']);
    if ($rating >= 1 && $rating <= 5) {
        query("INSERT INTO ulasan (id_transaksi, id_user, rating, komentar) VALUES ($id_transaksi, $id_pembeli, $rating, '$komentar')");
        header('Location: riwayat.php?ulasan=1');
        exit;
    }
}

$title = 'Beri Ulasan Komoditas — HasilTani Bupon';
include '../includes/header.php';
?>

<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-20 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Penilaian Produk</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Beri ulasan kualitas hasil panen untuk transparansi pasar</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="riwayat.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-arrow-left text-xs"></i> <span>Kembali ke Riwayat</span>
            </a>
            <a href="katalog.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-store text-xs text-emerald-300"></i> <span>Katalog Komoditas</span>
            </a>
            <a href="riwayat.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-receipt text-xs"></i> <span>Riwayat Pesanan</span>
            </a>
            <a href="keranjang.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-cart-shopping text-xs text-amber-300"></i> <span>Keranjang</span>
                <?php if ($keranjang_count > 0): ?>
                    <span class="px-1.5 py-0.5 bg-emerald-500 text-brand-950 text-[10px] font-mono font-bold rounded-full"><?= $keranjang_count ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl border border-ink-border p-8 shadow-subtle mb-10">
        <div class="text-center mb-6 pb-4 border-b border-ink-border">
            <h2 class="text-lg font-bold text-ink font-display"><?= htmlspecialchars($transaksi['nama_komoditas']) ?></h2>
            <p class="text-xs text-ink-muted mt-0.5">
                Petani Produsen: <span class="font-semibold text-ink"><?= htmlspecialchars($transaksi['petani']) ?></span>
            </p>
        </div>

        <form method="POST" class="space-y-6">
            <div class="text-center">
                <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-2">Penilaian Bintang</label>
                <div class="flex justify-center gap-2 text-3xl" id="star-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <button type="button" onclick="setRating(<?= $i ?>)" 
                            class="star text-sand-200 hover:text-amber-400 transition-colors cursor-pointer" data-value="<?= $i ?>">
                        ★
                    </button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating_value" value="5">
                <p id="rating_label" class="text-xs font-bold text-brand-800 mt-2 font-display">Sangat Baik</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Ulasan & Catatan Kualitas <span class="font-normal text-ink-subtle">(opsional)</span></label>
                <textarea name="komentar" rows="3" placeholder="Ceritakan kesegaran, kebersihan, atau aroma hasil panen yang diterima..."
                          class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none"></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-brand-700 hover:bg-brand-800 text-white py-3 rounded-lg text-sm font-bold shadow-subtle transition-all active:scale-[0.98]">
                <i class="fas fa-paper-plane mr-1.5"></i> Kirim Ulasan Komoditas
            </button>
        </form>
    </div>
</div>

<script>
function setRating(val) {
    document.getElementById('rating_value').value = val;
    document.querySelectorAll('.star').forEach((star, i) => {
        star.classList.toggle('text-amber-400', i < val);
        star.classList.toggle('text-sand-200', i >= val);
    });
    const labels = ['', 'Buruk', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik'];
    document.getElementById('rating_label').textContent = labels[val];
}
setRating(5);
</script>
</body>
</html>
