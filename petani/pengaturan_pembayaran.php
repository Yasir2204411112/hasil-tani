<?php
require_once '../includes/auth_check.php';
cekRole('petani');
require_once '../config/database.php';

$id_petani = $_SESSION['user']['id_user'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $tipe = escape($_POST['tipe']);

    if ($tipe == 'qris') {
        $gambar_qris = '';
        if (!empty($_FILES['gambar_qris']['name'])) {
            $ext = strtolower(pathinfo($_FILES['gambar_qris']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if (in_array($ext, $allowed)) {
                $gambar_qris = 'uploads/qris/' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['gambar_qris']['tmp_name'], '../' . $gambar_qris);
            }
        }
        query("INSERT INTO metode_pembayaran (id_petani, tipe, gambar_qris) VALUES ($id_petani, 'qris', '$gambar_qris')");
        $msg = 'Metode QRIS berhasil ditambahkan';
    } else {
        $no_rekening = escape($_POST['no_rekening']);
        $bank = escape($_POST['bank']);
        $atas_nama = escape($_POST['atas_nama']);
        query("INSERT INTO metode_pembayaran (id_petani, tipe, no_rekening, bank, atas_nama) VALUES ($id_petani, 'transfer', '$no_rekening', '$bank', '$atas_nama')");
        $msg = 'Metode Transfer berhasil ditambahkan';
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $m = getRow("SELECT gambar_qris FROM metode_pembayaran WHERE id_metode = $id AND id_petani = $id_petani");
    if ($m && $m['gambar_qris'] && file_exists('../' . $m['gambar_qris'])) {
        unlink('../' . $m['gambar_qris']);
    }
    query("DELETE FROM metode_pembayaran WHERE id_metode = $id AND id_petani = $id_petani");
    $msg = 'Metode pembayaran berhasil dihapus';
}

$metode = getRows("SELECT * FROM metode_pembayaran WHERE id_petani = $id_petani ORDER BY created_at DESC");
$title = 'Pengaturan Rekening & QRIS — HasilTani Bupon';
include '../includes/header.php';
?>

<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1595974482597-4b8da8879bc5?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-20 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Metode Pembayaran Petani</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Kelola rekening bank dan barcode QRIS untuk menerima pembayaran pembeli</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="produk.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-box-open text-xs text-emerald-300"></i> <span>Produk & Stok</span>
            </a>
            <a href="penjualan.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-receipt text-xs text-brand-200"></i> <span>Riwayat Penjualan</span>
            </a>
            <a href="pengaturan_pembayaran.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-wallet text-xs"></i> <span>Rekening & QRIS</span>
            </a>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <?php if ($msg): ?>
    <div class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 text-xs font-medium">
        <i class="fas fa-check-circle text-emerald-600"></i>
        <span><?= htmlspecialchars($msg) ?></span>
    </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-2 gap-6 mb-10">
        <!-- Form Tambah Metode -->
        <div class="space-y-6">
            <!-- QRIS Form -->
            <div class="bg-white rounded-xl border border-ink-border p-6 shadow-subtle">
                <h2 class="font-bold text-sm text-ink mb-4 flex items-center gap-2">
                    <i class="fas fa-qrcode text-brand-700"></i>
                    <span>Unggah Barcode QRIS</span>
                </h2>
                <form method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="tipe" value="qris">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">File Foto QRIS <span class="text-red-500">*</span></label>
                        <input type="file" name="gambar_qris" accept="image/*" required
                               class="w-full text-xs text-ink file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100">
                    </div>
                    <button type="submit" name="simpan"
                            class="w-full py-2.5 px-4 bg-brand-700 hover:bg-brand-800 text-white rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-save mr-1.5"></i> Simpan Barcode QRIS
                    </button>
                </form>
            </div>

            <!-- Transfer Bank Form -->
            <div class="bg-white rounded-xl border border-ink-border p-6 shadow-subtle">
                <h2 class="font-bold text-sm text-ink mb-4 flex items-center gap-2">
                    <i class="fas fa-building-columns text-brand-700"></i>
                    <span>Tambah Rekening Bank</span>
                </h2>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="tipe" value="transfer">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Nama Bank <span class="text-red-500">*</span></label>
                        <input type="text" name="bank" required placeholder="Contoh: BRI / BNI / Bank Sulselbar"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Nomor Rekening <span class="text-red-500">*</span></label>
                        <input type="text" name="no_rekening" required placeholder="1234567890"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm font-mono text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Atas Nama Pemilik <span class="text-red-500">*</span></label>
                        <input type="text" name="atas_nama" required placeholder="Nama pemilik buku tabungan"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none">
                    </div>
                    <button type="submit" name="simpan"
                            class="w-full py-2.5 px-4 bg-brand-700 hover:bg-brand-800 text-white rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-save mr-1.5"></i> Simpan Rekening Bank
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Metode Aktif -->
        <div class="bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle h-fit">
            <div class="px-6 py-4 border-b border-ink-border flex items-center gap-2 bg-sand-50/50">
                <i class="fas fa-wallet text-brand-700 text-sm"></i>
                <h2 class="font-bold text-sm text-ink">Metode Pembayaran Tersimpan</h2>
            </div>
            <div class="divide-y divide-ink-border">
                <?php if (empty($metode)): ?>
                <div class="p-6 text-center text-xs text-ink-subtle">Belum ada metode pembayaran yang Anda daftarkan.</div>
                <?php else: ?>
                    <?php foreach ($metode as $m): ?>
                    <div class="p-4 sm:p-5 flex items-center justify-between hover:bg-sand-50/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-brand-50 border border-brand-200 flex items-center justify-center text-brand-700">
                                <i class="fas fa-<?= $m['tipe'] == 'qris' ? 'qrcode' : 'building-columns' ?>"></i>
                            </div>
                            <div>
                                <?php if ($m['tipe'] == 'qris'): ?>
                                    <h4 class="text-xs font-bold text-ink">QRIS Standard Nasional</h4>
                                    <span class="text-[11px] text-ink-muted">Scan barcode langsung saat transaksi</span>
                                <?php else: ?>
                                    <h4 class="text-xs font-bold text-ink"><?= htmlspecialchars($m['bank']) ?> — <span class="font-mono"><?= htmlspecialchars($m['no_rekening']) ?></span></h4>
                                    <span class="text-[11px] text-ink-muted">a.n. <?= htmlspecialchars($m['atas_nama']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="?hapus=<?= $m['id_metode'] ?>" onclick="return confirm('Hapus metode ini?')" class="text-xs font-semibold text-red-600 hover:text-red-800">
                            Hapus
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
        </div>

        <!-- Form Transfer -->
        <div class="bg-white rounded-xl border border-slate-100 p-6 shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)] h-fit">
            <h2 class="font-semibold text-slate-900 mb-5 flex items-center gap-2"><i class="fas fa-building-columns text-indigo-600"></i> Tambah Transfer Bank</h2>
            <form method="POST">
                <input type="hidden" name="tipe" value="transfer">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Bank <span class="text-red-500">*</span></label>
                        <select name="bank" required
                                class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200">
                            <option value="">-- Pilih Bank --</option>
                            <option value="BRI">BRI</option>
                            <option value="BNI">BNI</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BCA">BCA</option>
                            <option value="BSI">BSI</option>
                            <option value="BTN">BTN</option>
                            <option value="CIMB Niaga">CIMB Niaga</option>
                            <option value="Danamon">Danamon</option>
                            <option value="Maybank">Maybank</option>
                            <option value="Permata">Permata</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. Rekening <span class="text-red-500">*</span></label>
                        <input type="text" name="no_rekening" required
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200" placeholder="1234567890">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Atas Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="atas_nama" required
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200" placeholder="SUPARDI">
                    </div>
                    <button type="submit" name="simpan"
                            class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-2.5 rounded-full text-sm font-bold shadow-button hover:-translate-y-0.5 hover:shadow-[0_6px_20px_0_rgba(79,70,229,0.35)] transition-all duration-200">
                        <i class="fas fa-save"></i> Simpan Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Metode -->
    <div class="mt-6 bg-white rounded-xl border border-slate-100 overflow-hidden shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)]">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
            <i class="fas fa-list text-indigo-600 text-sm"></i>
            <h2 class="font-semibold text-slate-900">Metode Pembayaran Saya</h2>
        </div>
        <?php if (empty($metode)): ?>
        <div class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada metode pembayaran. Tambahkan QRIS atau Transfer di atas.</div>
        <?php else: ?>
        <div class="divide-y divide-slate-100">
            <?php foreach ($metode as $m): ?>
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl <?= $m['tipe'] == 'qris' ? 'bg-violet-100' : 'bg-emerald-100' ?> flex items-center justify-center shrink-0">
                        <i class="fas fa-<?= $m['tipe'] == 'qris' ? 'qrcode text-violet-600' : 'building-columns text-emerald-600' ?>"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 text-sm"><?= ucfirst($m['tipe']) ?></p>
                        <?php if ($m['tipe'] == 'qris'): ?>
                            <p class="text-xs text-slate-400">QRIS</p>
                            <?php if ($m['gambar_qris']): ?>
                            <img src="../<?= $m['gambar_qris'] ?>" class="mt-2 h-24 w-24 object-cover rounded-lg border border-slate-200">
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-xs text-slate-600 mt-1">
                                <span class="font-medium"><?= htmlspecialchars($m['bank']) ?></span> —
                                <?= htmlspecialchars($m['no_rekening']) ?>
                                <br><span class="text-slate-400">a.n. <?= htmlspecialchars($m['atas_nama']) ?></span>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="?hapus=<?= $m['id_metode'] ?>" onclick="return confirm('Yakin hapus metode ini?')" class="text-red-600 hover:text-red-700 text-sm transition-colors"><i class="fas fa-trash-can"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
