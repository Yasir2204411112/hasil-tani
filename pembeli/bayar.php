<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];
$id_transaksi = (int)($_GET['id'] ?? 0);
$keranjang_count = (int)(getRow("SELECT COUNT(*) AS total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'] ?? 0);

$transaksi = getRow("
    SELECT t.*, p.harga_jual, p.foto as foto_produk, p.id_petani, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, u.nama_lengkap as petani, u.alamat as alamat_petani
    FROM transaksi t
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE t.id_transaksi = $id_transaksi AND t.id_pembeli = $id_pembeli AND t.status = 'dipesan'
");

if (!$transaksi) {
    header('Location: riwayat.php');
    exit;
}

$id_petani = $transaksi['id_petani'];
$metode = getRows("SELECT * FROM metode_pembayaran WHERE id_petani = $id_petani ORDER BY created_at ASC");

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['konfirmasi'])) {
    $id_metode = (int)($_POST['id_metode'] ?? 0);
    $catatan = escape($_POST['catatan_pembayaran'] ?? '');

    $cek_metode = getRow("SELECT id_metode FROM metode_pembayaran WHERE id_metode = $id_metode AND id_petani = $id_petani");
    if (!$cek_metode) {
        $msg = 'Pilih metode pembayaran yang valid';
    } elseif (empty($_FILES['bukti_pembayaran']['name'])) {
        $msg = 'Upload bukti pembayaran';
    } else {
        $ext = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allowed)) {
            $msg = 'Format bukti harus JPG, PNG, atau WebP';
        } else {
            $bukti = 'uploads/bukti/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], '../' . $bukti);

            query("UPDATE transaksi SET
                status = 'dibayar',
                id_metode = $id_metode,
                bukti_pembayaran = '$bukti',
                catatan_pembayaran = '$catatan',
                tgl_bayar = NOW()
                WHERE id_transaksi = $id_transaksi AND id_pembeli = $id_pembeli");

            header('Location: riwayat.php?bayar=1');
            exit;
        }
    }
}

$title = 'Bayar Pesanan — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Pembayaran Pesanan #<?= $transaksi['id_transaksi'] ?></h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Selesaikan transaksi langsung kepada petani</p>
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

    <?php if ($msg): ?>
    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6 text-sm">
        <i class="fas fa-circle-exclamation text-red-500"></i> <?= $msg ?>
    </div>
    <?php endif; ?>

    <!-- Info Pesanan -->
    <div class="bg-white rounded-xl border border-slate-100 p-5 mb-6 shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)]">
        <h2 class="font-semibold text-slate-900 mb-3 flex items-center gap-2"><i class="fas fa-receipt text-indigo-600"></i> Ringkasan Pesanan #<?= $transaksi['id_transaksi'] ?></h2>
        <?php 
        $img_bayar = !empty($transaksi['foto_produk']) ? $transaksi['foto_produk'] : (!empty($transaksi['gambar_komoditas']) ? $transaksi['gambar_komoditas'] : null);
        ?>
        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg mb-4 border border-slate-100">
            <?php if ($img_bayar): ?>
            <img src="../<?= ltrim($img_bayar, '/') ?>" class="w-14 h-14 rounded-lg object-cover border border-slate-200" alt="<?= htmlspecialchars($transaksi['nama_komoditas']) ?>">
            <?php else: ?>
            <div class="w-14 h-14 rounded-lg bg-slate-200 text-slate-400 flex items-center justify-center">
                <i class="fas fa-seedling text-lg text-emerald-600"></i>
            </div>
            <?php endif; ?>
            <div>
                <h3 class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($transaksi['nama_komoditas']) ?></h3>
                <p class="text-xs text-slate-500">Petani: <span class="font-medium text-slate-700"><?= htmlspecialchars($transaksi['petani']) ?></span></p>
                <p class="text-xs font-mono text-slate-600"><?= (float)$transaksi['jumlah'] ?> <?= htmlspecialchars($transaksi['satuan']) ?> &times; Rp <?= number_format($transaksi['harga_jual'], 0, ',', '.') ?></p>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400">Petani & Lokasi</p>
                <p class="font-medium text-slate-900"><?= htmlspecialchars($transaksi['petani']) ?> (<?= htmlspecialchars($transaksi['alamat_petani'] ?? 'Kecamatan Bupon') ?>)</p>
            </div>
            <div>
                <p class="text-slate-400">Total Tagihan</p>
                <p class="font-bold text-xl text-indigo-600">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></p>
            </div>
        </div>
    </div>

    <?php if (empty($metode)): ?>
    <div class="bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 rounded-xl mb-6 text-sm flex items-center gap-3">
        <i class="fas fa-clock text-amber-500"></i> Petani belum mengatur metode pembayaran. Silakan tunggu atau hubungi petani.
    </div>
    <?php else: ?>
    <!-- Pilih Metode & Upload -->
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-100 p-5 shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)]">
            <h2 class="font-semibold text-slate-900 mb-4 flex items-center gap-2"><i class="fas fa-credit-card text-indigo-600"></i> Pilih Metode Pembayaran</h2>

            <div class="space-y-3">
                <?php foreach ($metode as $m): ?>
                <label class="block border border-slate-200 rounded-xl p-4 cursor-pointer has-[:checked]:border-indigo-500 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/20 hover:bg-slate-50 transition-all duration-200">
                    <div class="flex items-start gap-3">
                        <input type="radio" name="id_metode" value="<?= $m['id_metode'] ?>" required class="mt-1 accent-indigo-600">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 rounded-lg <?= $m['tipe'] == 'qris' ? 'bg-violet-100' : 'bg-emerald-100' ?> flex items-center justify-center">
                                    <i class="fas fa-<?= $m['tipe'] == 'qris' ? 'qrcode text-violet-600' : 'building-columns text-emerald-600' ?> text-sm"></i>
                                </span>
                                <span class="font-semibold text-slate-900 text-sm"><?= ucfirst($m['tipe']) ?></span>
                            </div>
                            <?php if ($m['tipe'] == 'qris' && $m['gambar_qris']): ?>
                            <img src="../<?= $m['gambar_qris'] ?>" class="mt-3 h-32 object-contain rounded-lg border border-slate-200 bg-white p-2">
                            <?php elseif ($m['tipe'] == 'transfer'): ?>
                            <div class="mt-2 text-sm text-slate-600 space-y-0.5">
                                <p><span class="font-medium"><?= htmlspecialchars($m['bank']) ?></span></p>
                                <p class="text-slate-900 font-mono"><?= htmlspecialchars($m['no_rekening']) ?></p>
                                <p class="text-slate-400">a.n. <?= htmlspecialchars($m['atas_nama']) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-100 p-5 shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)]">
            <h2 class="font-semibold text-slate-900 mb-4 flex items-center gap-2"><i class="fas fa-upload text-indigo-600"></i> Upload Bukti Pembayaran</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">File Bukti <span class="text-red-500">*</span></label>
                    <input type="file" name="bukti_pembayaran" accept="image/*" required
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all duration-200">
                    <p class="text-xs text-slate-400 mt-1.5">Format: JPG, PNG, WebP. Pastikan foto jelas.</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan (opsional)</label>
                    <textarea name="catatan_pembayaran" rows="2" placeholder="Contoh: Sudah transfer dari BCA a.n. Budi Santoso"
                              class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200"></textarea>
                </div>
            </div>
        </div>

        <button type="submit" name="konfirmasi" onclick="return confirm('Pastikan Anda sudah transfer ke rekening tujuan. Konfirmasi pembayaran?')"
                class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-3 rounded-full text-sm font-bold shadow-button hover:-translate-y-0.5 hover:shadow-[0_6px_20px_0_rgba(79,70,229,0.35)] transition-all duration-200">
            <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
        </button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
