<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];

// Hanya item yang dipilih di halaman keranjang yang boleh diproses.
$posted_items = isset($_POST['selected_items']) && is_array($_POST['selected_items']) ? $_POST['selected_items'] : [];
$selected_items = array_values(array_unique(array_filter(
    array_map('intval', $posted_items),
    fn($id) => $id > 0
)));

if (empty($selected_items)) {
    header('Location: keranjang.php?error=pilih');
    exit;
}

$selected_ids = implode(',', $selected_items);
$keranjang_count = (int)(getRow("SELECT COUNT(*) AS total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'] ?? 0);

$keranjang = getRows("
    SELECT kr.*, p.harga_jual, p.stok as stok_tersedia, p.id_petani, p.foto, k.gambar as gambar_komoditas, k.nama_komoditas, k.satuan, u.nama_lengkap as petani
    FROM keranjang kr
    JOIN produk p ON kr.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE kr.id_pembeli = $id_pembeli AND kr.id_keranjang IN ($selected_ids)
");

if (empty($keranjang) || count($keranjang) !== count($selected_items)) {
    header('Location: keranjang.php?error=pilih');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    $stok_tidak_cukup = array_filter($keranjang, fn($item) => $item['jumlah'] > $item['stok_tersedia']);
    if (!empty($stok_tidak_cukup)) {
        $msg = 'Stok salah satu komoditas sudah tidak mencukupi. Silakan kembali ke keranjang dan periksa pesanan.';
    } else {
        foreach ($keranjang as $item) {
            $jumlah = $item['jumlah'];
            $total_harga = $jumlah * $item['harga_jual'];
            query("INSERT INTO transaksi (id_pembeli, id_produk, jumlah, total_harga) VALUES ($id_pembeli, {$item['id_produk']}, $jumlah, $total_harga)");
            $stok_baru = $item['stok_tersedia'] - $jumlah;
            $status_baru = $stok_baru <= 0 ? "'habis'" : "'tersedia'";
            query("UPDATE produk SET stok = $stok_baru, status = $status_baru WHERE id_produk = {$item['id_produk']}");
        }
        query("DELETE FROM keranjang WHERE id_pembeli = $id_pembeli AND id_keranjang IN ($selected_ids)");
        header('Location: riwayat.php?success=1');
        exit;
    }
}

$total = array_sum(array_map(fn($item) => $item['jumlah'] * $item['harga_jual'], $keranjang));
$title = 'Checkout Pesanan — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Konfirmasi Checkout</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Periksa kembali rincian komoditas sebelum membuat pesanan</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="keranjang.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-arrow-left text-xs"></i> <span>Kembali ke Keranjang</span>
            </a>
            <a href="katalog.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-store text-xs text-emerald-300"></i> <span>Katalog Komoditas</span>
            </a>
            <a href="riwayat.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-receipt text-xs text-brand-200"></i> <span>Riwayat Pesanan</span>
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

    <?php if (!empty($msg)): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6 text-sm">
        <i class="fas fa-circle-exclamation text-red-500"></i> <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-3 gap-6 mb-10">
        <div class="lg:col-span-2 space-y-3">
            <?php foreach ($keranjang as $item): 
                $img = !empty($item['foto']) ? $item['foto'] : (!empty($item['gambar_komoditas']) ? $item['gambar_komoditas'] : null);
            ?>
            <div class="bg-white rounded-xl border border-ink-border p-4 flex justify-between items-center shadow-subtle">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 bg-sand-100 border border-ink-border rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                        <?php if ($img): ?>
                            <img src="../<?= ltrim($img, '/') ?>" alt="<?= htmlspecialchars($item['nama_komoditas']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-seedling text-brand-500 text-lg"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-ink text-sm"><?= htmlspecialchars($item['nama_komoditas']) ?></h3>
                        <p class="text-xs text-ink-muted">Petani: <?= htmlspecialchars($item['petani']) ?> &middot; <?= (float)$item['jumlah'] ?> <?= htmlspecialchars($item['satuan']) ?> &times; Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></p>
                    </div>
                </div>
                <p class="font-bold font-mono text-sm text-brand-900">Rp <?= number_format($item['jumlah'] * $item['harga_jual'], 0, ',', '.') ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div>
            <div class="bg-white rounded-xl border border-ink-border p-6 sticky top-24 shadow-subtle">
                <h3 class="font-bold text-xs uppercase tracking-wider text-ink-muted mb-4">Ringkasan Pesanan</h3>
                <div class="space-y-2 text-xs">
                    <?php foreach ($keranjang as $item): ?>
                    <div class="flex justify-between text-ink-muted">
                        <span><?= htmlspecialchars($item['nama_komoditas']) ?> (<?= (float)$item['jumlah'] ?>)</span>
                        <span class="font-mono text-ink">Rp <?= number_format($item['jumlah'] * $item['harga_jual'], 0, ',', '.') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <hr class="my-4 border-ink-border">
                <div class="flex justify-between font-bold text-base mb-6">
                    <span class="text-ink">Total Bayar</span>
                    <span class="font-mono text-brand-900">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
                <form method="POST">
                    <?php foreach ($selected_items as $id_keranjang): ?>
                    <input type="hidden" name="selected_items[]" value="<?= $id_keranjang ?>">
                    <?php endforeach; ?>
                    <button type="submit" name="checkout" onclick="return confirm('Konfirmasi dan buat pesanan ini?')"
                            class="w-full bg-brand-700 hover:bg-brand-800 text-white py-3 rounded-lg text-sm font-bold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-check-circle mr-1.5"></i> Buat Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
