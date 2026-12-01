<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];
$keranjang_count = (int)(getRow("SELECT COUNT(*) AS total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'] ?? 0);

if (isset($_GET['terima'])) {
    $id = (int)$_GET['terima'];
    query("UPDATE transaksi SET status='selesai', tgl_selesai = COALESCE(tgl_selesai, NOW()) WHERE id_transaksi=$id AND id_pembeli=$id_pembeli AND status='dikirim'");
    header('Location: riwayat.php');
    exit;
}

if (isset($_GET['batalkan'])) {
    $id = (int)$_GET['batalkan'];
    $trx = getRow("SELECT id_produk, jumlah, status FROM transaksi WHERE id_transaksi=$id AND id_pembeli=$id_pembeli AND status IN ('dipesan','dibayar')");

    if ($trx) {
        query("UPDATE transaksi SET status='dibatalkan' WHERE id_transaksi=$id AND id_pembeli=$id_pembeli AND status IN ('dipesan','dibayar')");
        query("UPDATE produk SET stok = stok + {$trx['jumlah']}, status = 'tersedia' WHERE id_produk = {$trx['id_produk']}");
    }

    header('Location: riwayat.php?batal=1');
    exit;
}

$transaksi = getRows("
    SELECT t.*, p.harga_jual, p.foto as foto_produk, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, u.nama_lengkap as petani,
           (SELECT id_ulasan FROM ulasan WHERE id_transaksi = t.id_transaksi) as sudah_diulas,
           mp.tipe as metode_tipe, mp.bank, mp.no_rekening, mp.atas_nama
    FROM transaksi t
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    LEFT JOIN metode_pembayaran mp ON t.id_metode = mp.id_metode
    WHERE t.id_pembeli = $id_pembeli
    ORDER BY t.tgl_transaksi DESC
");

$success = isset($_GET['success']);
$bayar_ok = isset($_GET['bayar']);
$batal_ok = isset($_GET['batal']);
$title = 'Riwayat Pesanan — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Riwayat Transaksi Pembelian</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Daftar transaksi dan pelacakan status pengiriman komoditas</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-arrow-left text-xs"></i> <span>Kembali ke Dashboard</span>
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

    <?php if ($success): ?>
    <div class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 text-xs font-medium">
        <i class="fas fa-check-circle text-emerald-600"></i>
        <span>Pesanan berhasil dibuat! Silakan lanjutkan pembayaran ke petani.</span>
    </div>
    <?php elseif ($bayar_ok): ?>
    <div class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 text-xs font-medium">
        <i class="fas fa-check-circle text-emerald-600"></i>
        <span>Bukti pembayaran berhasil dikirim! Menunggu konfirmasi petani.</span>
    </div>
    <?php elseif ($batal_ok): ?>
    <div class="flex items-center gap-2.5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-xs font-medium">
        <i class="fas fa-times-circle text-red-600"></i>
        <span>Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.</span>
    </div>
    <?php endif; ?>

    <?php if (empty($transaksi)): ?>
    <div class="text-center py-16 bg-white rounded-xl border border-ink-border shadow-subtle mb-10">
        <i class="fas fa-receipt text-ink-subtle text-4xl mb-3"></i>
        <p class="text-sm font-semibold text-ink">Belum ada riwayat pesanan</p>
        <p class="text-xs text-ink-muted mt-1 mb-4">Anda belum pernah melakukan pemesanan komoditas.</p>
        <a href="katalog.php" class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
            <i class="fas fa-store text-xs"></i> Mulai Belanja
        </a>
    </div>
    <?php else: ?>
    <div class="space-y-4 mb-10">
        <?php foreach ($transaksi as $t): ?>
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-ink-border">
                <span class="font-mono text-xs font-bold text-ink">ID Pesanan #<?= $t['id_transaksi'] ?> &middot; <span class="text-ink-subtle font-normal"><?= date('d/m/Y H:i', strtotime($t['tgl_transaksi'])) ?></span></span>
                <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase
                    <?= match($t['status']) {
                        'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'dipesan' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'dikirim' => 'bg-purple-50 text-purple-800 border-purple-200',
                        'dibayar' => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-red-50 text-red-800 border-red-200'
                    } ?>">
                    <?= match($t['status']) {
                        'dipesan' => 'Menunggu Pembayaran',
                        'dibayar' => 'Sudah Dibayar (Menunggu Kirim)',
                        'dikirim' => 'Sedang Dikirim',
                        'selesai' => 'Transaksi Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        default => ucfirst($t['status'])
                    } ?>
                </span>
            </div>

            <div class="py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <?php 
                    $img_trx = !empty($t['foto_produk']) ? $t['foto_produk'] : (!empty($t['gambar_komoditas']) ? $t['gambar_komoditas'] : null);
                    ?>
                    <?php if ($img_trx): ?>
                    <img src="../<?= ltrim($img_trx, '/') ?>" class="w-12 h-12 rounded-lg object-cover border border-ink-border">
                    <?php else: ?>
                    <div class="w-12 h-12 rounded-lg bg-sand-100 flex items-center justify-center text-ink-subtle">
                        <i class="fas fa-seedling text-base text-brand-400"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="font-bold text-sm text-ink font-display"><?= htmlspecialchars($t['nama_komoditas']) ?></h3>
                        <p class="text-xs text-ink-muted mt-0.5">Petani: <span class="text-ink font-medium"><?= htmlspecialchars($t['petani']) ?></span> &middot; Jumlah: <span class="font-mono font-semibold text-ink"><?= (float)$t['jumlah'] ?> <?= htmlspecialchars($t['satuan']) ?></span></p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <span class="text-[10px] text-ink-muted uppercase tracking-wider block font-bold">Total Pembayaran</span>
                    <span class="font-bold font-mono text-brand-900 text-sm">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="pt-3 border-t border-ink-border flex gap-2 flex-wrap items-center">
                <?php if ($t['status'] == 'dipesan'): ?>
                    <a href="bayar.php?id=<?= $t['id_transaksi'] ?>" class="inline-flex items-center gap-1.5 bg-brand-700 hover:bg-brand-800 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-credit-card text-[10px]"></i> Bayar Sekarang
                    </a>
                    <a href="?batalkan=<?= $t['id_transaksi'] ?>" onclick="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')" class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-ban text-[10px]"></i> Batalkan Pesanan
                    </a>
                <?php elseif ($t['status'] == 'dibayar'): ?>
                    <span class="text-amber-700 text-xs font-medium flex items-center"><i class="fas fa-clock mr-1.5"></i> Pembayaran sedang diverifikasi & disiapkan petani</span>
                    <a href="?batalkan=<?= $t['id_transaksi'] ?>" onclick="return confirm('Batalkan pesanan yang sudah dibayar? Uang dan stok akan diproses sesuai pembatalan.')" class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-ban text-[10px]"></i> Batalkan Pesanan
                    </a>
                <?php elseif ($t['status'] == 'dikirim'): ?>
                    <a href="?terima=<?= $t['id_transaksi'] ?>" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-check text-[10px]"></i> Konfirmasi Terima Pesanan
                    </a>
                <?php endif; ?>
                
                <?php if ($t['status'] == 'selesai' && !$t['sudah_diulas']): ?>
                    <a href="ulasan.php?id_transaksi=<?= $t['id_transaksi'] ?>" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-star text-[10px]"></i> Beri Ulasan Komoditas
                    </a>
                <?php elseif ($t['status'] == 'selesai' && $t['sudah_diulas']): ?>
                    <span class="text-emerald-700 text-xs font-medium flex items-center"><i class="fas fa-check-circle mr-1.5"></i> Ulasan telah dikirim</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
