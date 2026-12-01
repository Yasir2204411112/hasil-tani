<?php
require_once '../includes/auth_check.php';
cekRole('petani');
require_once '../config/database.php';

$title = 'Dashboard Petani — HasilTani Bupon';
$id_petani = $_SESSION['user']['id_user'];

$total_produk = getRow("SELECT COUNT(*) as total FROM produk WHERE id_petani = $id_petani")['total'];
$total_terjual = getRow("SELECT COUNT(*) as total FROM transaksi t JOIN produk p ON t.id_produk = p.id_produk WHERE p.id_petani = $id_petani AND t.status='selesai'")['total'];
$total_pendapatan = getRow("SELECT COALESCE(SUM(t.total_harga),0) as total FROM transaksi t JOIN produk p ON t.id_produk = p.id_produk WHERE p.id_petani = $id_petani AND t.status='selesai'")['total'];

$pesanan_baru = getRows("
    SELECT t.*, u.nama_lengkap as pembeli, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, p.foto as foto_produk,
           mp.tipe as metode_tipe, mp.bank, mp.no_rekening, mp.atas_nama
    FROM transaksi t
    JOIN users u ON t.id_pembeli = u.id_user
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    LEFT JOIN metode_pembayaran mp ON t.id_metode = mp.id_metode
    WHERE p.id_petani = $id_petani AND t.status IN ('dipesan','dibayar')
    ORDER BY t.tgl_transaksi DESC
");

include '../includes/header.php';
?>

<!-- Header Banner with Atmospheric Image -->
<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1920&q=80" 
             alt="Petani Panen Padi" 
             class="w-full h-full object-cover object-center opacity-25 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>

    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-brand-500/20 text-brand-300 text-[11px] font-semibold tracking-wide border border-brand-500/30 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Portal Petani Produsen Bupon
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold font-display tracking-tight text-white">Kelola Penjualan & Panen</h1>
                <p class="text-xs text-brand-200/80 mt-1">Selamat datang kembali, <?= htmlspecialchars($_SESSION['user']['nama_lengkap']) ?></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                    <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
                </a>
                <a href="produk.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-box-open text-xs text-emerald-300"></i> <span>Produk & Stok</span>
                </a>
                <a href="penjualan.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-receipt text-xs text-brand-200"></i> <span>Riwayat Penjualan</span>
                </a>
                <a href="pengaturan_pembayaran.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-wallet text-xs text-amber-300"></i> <span>Rekening & QRIS</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Produk Aktif Terpasang</span>
            <p class="text-2xl font-bold font-mono text-ink mt-2"><?= $total_produk ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Komoditas yang Anda tawarkan</span>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Transaksi Sukses</span>
            <p class="text-2xl font-bold font-mono text-ink mt-2"><?= $total_terjual ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Pesanan selesai terkirim</span>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-5 shadow-subtle">
            <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Total Penerimaan Dana</span>
            <p class="text-2xl font-bold font-mono text-brand-800 mt-2">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
            <span class="text-[11px] text-ink-subtle mt-1 block">Hasil penjualan komoditas Anda</span>
        </div>
    </div>

    <!-- Pesanan Baru Masuk -->
    <div class="bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle mb-10">
        <div class="px-6 py-4 border-b border-ink-border flex items-center justify-between bg-sand-50/50">
            <div class="flex items-center gap-2">
                <i class="fas fa-bell text-brand-700 text-sm"></i>
                <h2 class="font-bold text-sm text-ink">Pesanan Masuk Perlu Diproses</h2>
            </div>
            <a href="penjualan.php" class="text-xs font-bold text-brand-700 hover:text-brand-800">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-5">ID</th>
                        <th class="py-3 px-4">Pembeli</th>
                        <th class="py-3 px-4">Komoditas</th>
                        <th class="py-3 px-4">Jumlah</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-border">
                    <?php if (empty($pesanan_baru)): ?>
                        <tr><td colspan="7" class="px-5 py-8 text-center text-ink-subtle">Tidak ada pesanan tertunda saat ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pesanan_baru as $p): ?>
                        <tr class="hover:bg-sand-50/40">
                            <td class="py-3.5 px-5 font-mono font-semibold text-ink">#<?= $p['id_transaksi'] ?></td>
                            <td class="py-3.5 px-4 font-medium text-ink"><?= htmlspecialchars($p['pembeli']) ?></td>
                            <td class="py-3.5 px-4"><?= htmlspecialchars($p['nama_komoditas']) ?></td>
                            <td class="py-3.5 px-4 font-mono"><?= (float)$p['jumlah'] ?> <?= htmlspecialchars($p['satuan']) ?></td>
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-900">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase <?= $p['status'] == 'dipesan' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="penjualan.php?update=<?= $p['id_transaksi'] ?>" class="inline-flex items-center gap-1 text-xs font-bold text-brand-700 hover:text-brand-900 bg-brand-50 border border-brand-200 px-3 py-1.5 rounded">
                                    <span>Proses</span>
                                    <i class="fas fa-chevron-right text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
