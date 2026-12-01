<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$title = 'Dashboard Pembeli — HasilTani Bupon';
$id_pembeli = $_SESSION['user']['id_user'];

$total_pesanan = getRow("SELECT COUNT(*) as total FROM transaksi WHERE id_pembeli = $id_pembeli")['total'];
$total_belanja = getRow("SELECT COALESCE(SUM(total_harga),0) as total FROM transaksi WHERE id_pembeli = $id_pembeli AND status='selesai'")['total'];
$keranjang_count = getRow("SELECT COUNT(*) as total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'];

$produk_terbaru = getRows("
    SELECT p.*, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, u.nama_lengkap as petani
    FROM produk p
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE p.status = 'tersedia' AND p.stok > 0
    ORDER BY p.created_at DESC LIMIT 4
");

$keranjang = getRows("
    SELECT kr.*, p.harga_jual, p.foto, k.gambar as gambar_komoditas, k.nama_komoditas, k.satuan, u.nama_lengkap as petani
    FROM keranjang kr
    JOIN produk p ON kr.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE kr.id_pembeli = $id_pembeli
");

include '../includes/header.php';
?>

<!-- Header Banner with Atmospheric Image -->
<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1920&q=80" 
             alt="Pasar Hasil Pertanian" 
             class="w-full h-full object-cover object-center opacity-25 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>

    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-brand-500/20 text-brand-300 text-[11px] font-semibold tracking-wide border border-brand-500/30 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Portal Konsumen & Pembeli
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold font-display tracking-tight text-white">Pesanan & Belanja Komoditas</h1>
                <p class="text-xs text-brand-200/80 mt-1">Selamat datang, <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                    <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
                </a>
                <a href="katalog.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-store text-xs text-emerald-300"></i> <span>Katalog Komoditas</span>
                </a>
                <a href="riwayat.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-receipt text-xs text-brand-200"></i> <span>Riwayat Pesanan</span>
                </a>
                <a href="keranjang.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all relative">
                    <i class="fas fa-cart-shopping text-xs text-amber-300"></i> <span>Keranjang</span>
                    <?php if ($keranjang_count > 0): ?>
                        <span class="px-1.5 py-0.2 bg-emerald-500 text-brand-950 text-[10px] font-mono font-bold rounded-full"><?= $keranjang_count ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <!-- Stats Matrix -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Total Pesanan</span>
            <p class="text-2xl font-bold font-mono text-ink mt-2"><?= $total_pesanan ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Transaksi yang dibuat</span>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Total Pembelian Selesai</span>
            <p class="text-2xl font-bold font-mono text-brand-800 mt-2">Rp <?= number_format($total_belanja, 0, ',', '.') ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Akumulasi transaksi sukses</span>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Item di Keranjang</span>
            <p class="text-2xl font-bold font-mono text-ink mt-2"><?= $keranjang_count ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Menunggu diproses checkout</span>
        </div>
    </div>

    <!-- Keranjang Preview -->
    <?php if (!empty($keranjang)): ?>
    <div class="bg-white rounded-xl border border-ink-border overflow-hidden mb-8 shadow-subtle">
        <div class="px-6 py-4 border-b border-ink-border flex justify-between items-center bg-sand-50/50">
            <h2 class="font-bold text-sm text-ink flex items-center gap-2">
                <i class="fas fa-cart-shopping text-brand-700"></i> 
                <span>Keranjang Belanja Aktif</span>
            </h2>
            <a href="keranjang.php" class="text-xs font-bold text-brand-700 hover:text-brand-800 transition-colors">
                Lanjut ke Pembayaran <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="divide-y divide-ink-border">
            <?php foreach ($keranjang as $kr): 
                $img = !empty($kr['foto']) ? $kr['foto'] : (!empty($kr['gambar_komoditas']) ? $kr['gambar_komoditas'] : null);
            ?>
            <div class="p-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-sand-100 border border-ink-border rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                        <?php if ($img): ?>
                            <img src="../<?= ltrim($img, '/') ?>" alt="<?= htmlspecialchars($kr['nama_komoditas']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <i class="fas fa-seedling text-brand-500 text-sm"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-ink"><?= htmlspecialchars($kr['nama_komoditas']) ?></h4>
                        <p class="text-xs text-ink-muted">Petani: <?= htmlspecialchars($kr['petani']) ?> &middot; Jumlah: <?= (float)$kr['jumlah'] ?> <?= htmlspecialchars($kr['satuan']) ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold font-mono text-brand-800">Rp <?= number_format($kr['harga_jual'] * $kr['jumlah'], 0, ',', '.') ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Komoditas Tersedia Terbaru -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-ink font-display">Komoditas Terbaru</h2>
            <a href="katalog.php" class="text-xs font-bold text-brand-700 hover:text-brand-800">Lihat Semua Katalog &rarr;</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($produk_terbaru as $p): 
                $img = !empty($p['foto']) ? $p['foto'] : (!empty($p['gambar_komoditas']) ? $p['gambar_komoditas'] : null);
            ?>
            <div class="bg-white rounded-xl border border-ink-border overflow-hidden hover:border-brand-300 transition-all flex flex-col justify-between">
                <div class="h-32 bg-sand-100 relative overflow-hidden flex items-center justify-center">
                    <?php if ($img): ?>
                        <img src="../<?= ltrim($img, '/') ?>" alt="<?= htmlspecialchars($p['nama_komoditas']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-seedling text-brand-400 text-2xl"></i>
                    <?php endif; ?>
                    <span class="absolute top-2 right-2 text-[10px] font-bold uppercase tracking-wider text-brand-700 bg-white/90 backdrop-blur-sm border border-brand-200 px-2 py-0.5 rounded shadow-subtle">
                        Stok <?= (float)$p['stok'] ?> <?= htmlspecialchars($p['satuan']) ?>
                    </span>
                </div>
                <div class="p-4 flex flex-col justify-between flex-grow">
                    <div>
                        <h3 class="font-bold text-ink text-sm"><?= htmlspecialchars($p['nama_komoditas']) ?></h3>
                        <p class="text-xs text-ink-muted mt-0.5">Petani: <?= htmlspecialchars($p['petani']) ?></p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-ink-border flex items-center justify-between">
                        <span class="text-xs font-bold font-mono text-brand-800">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?>/<?= htmlspecialchars($p['satuan']) ?></span>
                        <a href="katalog.php?beli=<?= $p['id_produk'] ?>" class="text-xs font-semibold text-brand-700 hover:underline">+ Beli</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
