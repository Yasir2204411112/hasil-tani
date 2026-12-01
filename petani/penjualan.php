<?php
require_once '../includes/auth_check.php';
cekRole('petani');
require_once '../config/database.php';

$id_petani = $_SESSION['user']['id_user'];

if (isset($_GET['update'])) {
    $id_transaksi = (int)$_GET['update'];
    $status = escape($_GET['status'] ?? '');

    if (in_array($status, ['dibayar','dikirim','selesai','dibatalkan'])) {
        $setClause = "t.status = '$status'";
        if ($status === 'selesai') {
            $setClause .= ", t.tgl_selesai = COALESCE(t.tgl_selesai, NOW())";
        }

        query("UPDATE transaksi t JOIN produk p ON t.id_produk = p.id_produk SET $setClause WHERE t.id_transaksi=$id_transaksi AND p.id_petani=$id_petani");
    }

    if ($status == 'dibatalkan') {
        $trx = getRow("SELECT t.id_produk, t.jumlah FROM transaksi t JOIN produk p ON t.id_produk = p.id_produk WHERE t.id_transaksi = $id_transaksi AND p.id_petani = $id_petani");
        if ($trx) {
            query("UPDATE produk SET stok = stok + {$trx['jumlah']}, status = 'tersedia' WHERE id_produk = {$trx['id_produk']}");
        }
    }

    header('Location: penjualan.php');
    exit;
}

$penjualan = getRows("
    SELECT t.*, u.nama_lengkap as pembeli, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, p.foto as foto_produk,
           mp.tipe as metode_tipe, mp.bank, mp.no_rekening, mp.atas_nama, mp.gambar_qris
    FROM transaksi t
    JOIN users u ON t.id_pembeli = u.id_user
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    LEFT JOIN metode_pembayaran mp ON t.id_metode = mp.id_metode
    WHERE p.id_petani = $id_petani
    ORDER BY t.tgl_transaksi DESC
");

$title = 'Riwayat Penjualan — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Riwayat Transaksi Penjualan</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Pantau status pesanan masuk dan verifikasi pembayaran pembeli</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="produk.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-box-open text-xs text-emerald-300"></i> <span>Produk & Stok</span>
            </a>
            <a href="penjualan.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-receipt text-xs"></i> <span>Riwayat Penjualan</span>
            </a>
            <a href="pengaturan_pembayaran.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-wallet text-xs text-amber-300"></i> <span>Rekening & QRIS</span>
            </a>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <div class="bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle mb-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-5">ID</th>
                        <th class="py-3 px-4">Komoditas</th>
                        <th class="py-3 px-4">Pembeli</th>
                        <th class="py-3 px-4">Jumlah</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4 text-center">Bukti Bayar</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-border">
                    <?php if (empty($penjualan)): ?>
                    <tr><td colspan="10" class="px-5 py-8 text-center text-ink-subtle">Belum ada riwayat penjualan produk.</td></tr>
                    <?php else: ?>
                        <?php foreach ($penjualan as $p): 
                            $img_trx = !empty($p['foto_produk']) ? $p['foto_produk'] : (!empty($p['gambar_komoditas']) ? $p['gambar_komoditas'] : null);
                            $petani_nama = $_SESSION['user']['nama_lengkap'] ?? 'Petani';
                            $tanggal_aksi = !empty($p['tgl_selesai']) ? $p['tgl_selesai'] : $p['tgl_transaksi'];
                        ?>
                        <tr class="hover:bg-sand-50/40">
                            <td class="py-3.5 px-5 font-mono font-semibold text-ink">#<?= $p['id_transaksi'] ?></td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <?php if ($img_trx): ?>
                                    <img src="../<?= ltrim($img_trx, '/') ?>" class="w-8 h-8 rounded object-cover border border-ink-border">
                                    <?php else: ?>
                                    <div class="w-8 h-8 rounded bg-sand-200 text-ink-muted flex items-center justify-center"><i class="fas fa-seedling text-xs"></i></div>
                                    <?php endif; ?>
                                    <span class="font-semibold text-ink"><?= htmlspecialchars($p['nama_komoditas']) ?></span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-ink"><?= htmlspecialchars($p['pembeli']) ?></td>
                            <td class="py-3.5 px-4 font-mono"><?= (float)$p['jumlah'] ?> <?= htmlspecialchars($p['satuan']) ?></td>
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-900">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4">
                                <?php if ($p['metode_tipe']): ?>
                                    <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase bg-sand-100 text-ink">
                                        <?= strtoupper($p['metode_tipe']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-ink-subtle">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <?php if (!empty($p['bukti_pembayaran'])): ?>
                                    <button type="button"
                                            onclick="openBuktiModal('<?= htmlspecialchars('../' . ltrim($p['bukti_pembayaran'], '/')) ?>', '<?= $p['id_transaksi'] ?>', '<?= htmlspecialchars($p['pembeli']) ?>', '<?= htmlspecialchars($petani_nama) ?>', 'Rp <?= number_format($p['total_harga'], 0, ',', '.') ?>', '<?= htmlspecialchars($p['catatan_pembayaran'] ?? '-') ?>', '<?= $p['tgl_bayar'] ? date('d/m/Y H:i', strtotime($p['tgl_bayar'])) : '-' ?>')"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 border border-brand-200 rounded font-semibold text-[11px] transition-colors">
                                        <i class="fas fa-file-invoice-dollar text-[10px]"></i>
                                        <span>Lihat</span>
                                    </button>
                                <?php else: ?>
                                    <span class="text-ink-subtle text-[11px] italic">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-4">
                                <?php
                                    $statusClass = match($p['status']) {
                                        'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'dipesan' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'dikirim' => 'bg-purple-50 text-purple-800 border-purple-200',
                                        'dibayar' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'dibatalkan' => 'bg-red-50 text-red-800 border-red-200',
                                        default => 'bg-red-50 text-red-800 border-red-200'
                                    };

                                    $statusText = match($p['status']) {
                                        'dipesan' => 'Menunggu Pembayaran',
                                        'dibayar' => 'Sudah Dibayar',
                                        'dikirim' => 'Sedang Dikirim',
                                        'selesai' => 'Sukses',
                                        'dibatalkan' => 'Dibatalkan',
                                        default => ucfirst($p['status'])
                                    };
                                ?>
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase <?= htmlspecialchars($statusClass) ?>">
                                    <?= htmlspecialchars($statusText) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-ink-subtle"><?= date('d/m/Y H:i', strtotime($tanggal_aksi)) ?></td>
                            <td class="py-3.5 px-4 text-right">
                                <?php if ($p['status'] == 'dipesan'): ?>
                                    <a href="?update=<?= $p['id_transaksi'] ?>&status=dibayar" class="text-xs font-semibold text-brand-700 hover:text-brand-900 mr-2">Konfirmasi Bayar</a>
                                    <a href="?update=<?= $p['id_transaksi'] ?>&status=dibatalkan" onclick="return confirm('Batalkan pesanan?')" class="text-xs font-semibold text-red-600 hover:text-red-800">Batalkan</a>
                                <?php elseif ($p['status'] == 'dibayar'): ?>
                                    <a href="?update=<?= $p['id_transaksi'] ?>&status=dikirim" class="text-xs font-semibold text-brand-700 hover:text-brand-900">Kirim Produk</a>
                                <?php elseif ($p['status'] == 'dikirim'): ?>
                                    <a href="?update=<?= $p['id_transaksi'] ?>&status=selesai" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Selesai</a>
                                <?php else: ?>
                                    <span class="text-ink-subtle text-[11px]">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Bukti Bayar -->
<div id="buktiModal" class="fixed inset-0 z-50 bg-ink/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-ink-border animate-in fade-in zoom-in duration-150">
        <div class="px-5 py-4 border-b border-ink-border flex items-center justify-between bg-sand-50">
            <div class="flex items-center gap-2">
                <i class="fas fa-receipt text-brand-700 text-sm"></i>
                <h3 id="modalTitle" class="font-bold text-sm text-ink">Bukti Pembayaran</h3>
            </div>
            <button type="button" onclick="closeBuktiModal()" class="text-ink-muted hover:text-ink text-sm p-1">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-5 space-y-4">
            <div class="bg-sand-100 rounded-xl overflow-hidden border border-ink-border flex items-center justify-center min-h-[220px] max-h-[360px] bg-slate-900/5">
                <img id="modalImg" src="" alt="Bukti Pembayaran" class="max-h-[360px] w-auto object-contain mx-auto">
            </div>
            <div class="grid grid-cols-2 gap-3 text-xs bg-sand-50/70 p-3.5 rounded-xl border border-ink-border">
                <div>
                    <span class="text-ink-subtle block">Pembeli:</span>
                    <span id="modalPembeli" class="font-semibold text-ink"></span>
                </div>
                <div>
                    <span class="text-ink-subtle block">Petani Penerima:</span>
                    <span id="modalPetani" class="font-semibold text-ink"></span>
                </div>
                <div>
                    <span class="text-ink-subtle block">Total Nominal:</span>
                    <span id="modalTotal" class="font-mono font-bold text-brand-900"></span>
                </div>
                <div>
                    <span class="text-ink-subtle block">Waktu Bayar:</span>
                    <span id="modalTgl" class="text-ink font-medium"></span>
                </div>
                <div class="col-span-2 pt-1 border-t border-ink-border/60">
                    <span class="text-ink-subtle block">Catatan Pembeli:</span>
                    <span id="modalCatatan" class="text-ink italic"></span>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a id="modalDirectLink" href="#" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-brand-50 hover:bg-brand-100 border border-brand-200 text-brand-800 rounded-lg text-xs font-semibold transition-colors">
                    <i class="fas fa-external-link-alt text-[10px]"></i> Buka Gambar Penuh
                </a>
                <button type="button" onclick="closeBuktiModal()" class="px-4 py-2 bg-brand-700 hover:bg-brand-800 text-white rounded-lg text-xs font-bold transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openBuktiModal(imgUrl, trxId, pembeli, petani, total, catatan, tgl) {
    document.getElementById('modalTitle').textContent = 'Bukti Pembayaran Transaksi #' + trxId;
    document.getElementById('modalImg').src = imgUrl;
    document.getElementById('modalDirectLink').href = imgUrl;
    document.getElementById('modalPembeli').textContent = pembeli;
    document.getElementById('modalPetani').textContent = petani;
    document.getElementById('modalTotal').textContent = total;
    document.getElementById('modalCatatan').textContent = catatan || '-';
    document.getElementById('modalTgl').textContent = tgl || '-';
    
    const modal = document.getElementById('buktiModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeBuktiModal() {
    const modal = document.getElementById('buktiModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('buktiModal').addEventListener('click', function(e) {
    if (e.target === this) closeBuktiModal();
});
</script>
</body>
</html>
