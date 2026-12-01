<?php
require_once '../includes/auth_check.php';
cekRole('admin');
require_once '../config/database.php';

$title = 'Dashboard Pengawas — HasilTani Bupon';

$total_petani = getRow("SELECT COUNT(*) as total FROM users WHERE role='petani'")['total'];
$total_pembeli = getRow("SELECT COUNT(*) as total FROM users WHERE role='pembeli'")['total'];
$total_komoditas = getRow("SELECT COUNT(*) as total FROM komoditas")['total'];
$total_transaksi = getRow("SELECT COUNT(*) as total FROM transaksi")['total'];
$total_pendapatan = getRow("SELECT COALESCE(SUM(total_harga),0) as total FROM transaksi WHERE status='selesai'")['total'];

$transaksi_terbaru = getRows("
    SELECT t.*, u.nama_lengkap as pembeli, k.nama_komoditas, k.satuan, u2.nama_lengkap as petani,
           mp.tipe as metode_tipe, mp.bank, mp.no_rekening, mp.atas_nama
    FROM transaksi t
    JOIN users u ON t.id_pembeli = u.id_user
    JOIN produk p ON t.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u2 ON p.id_petani = u2.id_user
    LEFT JOIN metode_pembayaran mp ON t.id_metode = mp.id_metode
    ORDER BY t.tgl_transaksi DESC LIMIT 5
");

include '../includes/header.php';
?>

<!-- Header Banner with Atmospheric Image -->
<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-20 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>

    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[11px] font-semibold tracking-wide border border-emerald-500/30 mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Portal Pengawas & Administrator Wilayah
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold font-display tracking-tight text-white">Dashboard Monitoring Pasar</h1>
                <p class="text-xs text-brand-200/80 mt-1">Pengendalian harga batas pasar & validasi transaksi Kecamatan Bupon</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                    <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
                </a>
                <a href="manage_harga.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-chart-line text-xs text-emerald-300"></i> <span>Harga Acuan</span>
                </a>
                <a href="manage_komoditas.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-seedling text-xs text-emerald-300"></i> <span>Komoditas</span>
                </a>
                <a href="manage_users.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-users text-xs text-brand-200"></i> <span>Pengguna</span>
                </a>
                <a href="laporan.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                    <i class="fas fa-file-invoice text-xs text-amber-300"></i> <span>Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-ink-border p-4 shadow-subtle">
            <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Petani Terdaftar</span>
            <p class="text-2xl font-bold font-mono text-ink mt-1"><?= $total_petani ?></p>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-4 shadow-subtle">
            <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Pembeli Aktif</span>
            <p class="text-2xl font-bold font-mono text-ink mt-1"><?= $total_pembeli ?></p>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-4 shadow-subtle">
            <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Jenis Komoditas</span>
            <p class="text-2xl font-bold font-mono text-ink mt-1"><?= $total_komoditas ?></p>
        </div>
        <div class="bg-white rounded-xl border border-ink-border p-4 shadow-subtle">
            <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Total Transaksi</span>
            <p class="text-2xl font-bold font-mono text-ink mt-1"><?= $total_transaksi ?></p>
        </div>
        <div class="col-span-2 md:col-span-1 bg-white rounded-xl border border-ink-border p-4 shadow-subtle">
            <span class="text-[10px] font-bold uppercase tracking-wider text-ink-muted">Volume Perdagangan</span>
            <p class="text-lg font-bold font-mono text-brand-800 mt-1">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div class="bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle mb-10">
        <div class="px-6 py-4 border-b border-ink-border flex items-center justify-between bg-sand-50/50">
            <div class="flex items-center gap-2">
                <i class="fas fa-clock-rotate-left text-brand-700 text-sm"></i>
                <h2 class="font-bold text-sm text-ink">Aktivitas Transaksi Terkini</h2>
            </div>
            <a href="laporan.php" class="text-xs font-bold text-brand-700 hover:text-brand-800">Laporan Lengkap &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-5">ID</th>
                        <th class="py-3 px-4">Pembeli</th>
                        <th class="py-3 px-4">Komoditas</th>
                        <th class="py-3 px-4">Petani</th>
                        <th class="py-3 px-4">Nilai Transaksi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Bukti Bayar</th>
                        <th class="py-3 px-4">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-border text-slate-700">
                    <?php if (empty($transaksi_terbaru)): ?>
                        <tr><td colspan="8" class="px-5 py-8 text-center text-ink-subtle">Belum ada catatan transaksi berlangsung.</td></tr>
                    <?php else: ?>
                        <?php foreach ($transaksi_terbaru as $t): 
                            $tanggal_aksi = !empty($t['tgl_selesai']) ? $t['tgl_selesai'] : $t['tgl_transaksi'];
                        ?>
                        <tr class="hover:bg-sand-50/40">
                            <td class="py-3.5 px-5 font-mono font-semibold text-ink">#<?= $t['id_transaksi'] ?></td>
                            <td class="py-3.5 px-4 font-medium text-ink"><?= htmlspecialchars($t['pembeli']) ?></td>
                            <td class="py-3.5 px-4"><?= htmlspecialchars($t['nama_komoditas']) ?> <span class="text-ink-subtle text-[10px]">(<?= (float)$t['jumlah'] ?> <?= htmlspecialchars($t['satuan']) ?>)</span></td>
                            <td class="py-3.5 px-4 text-ink-muted"><?= htmlspecialchars($t['petani']) ?></td>
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-900">Rp <?= number_format($t['total_harga'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase
                                    <?= match($t['status']) {
                                        'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'dipesan' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'dikirim' => 'bg-purple-50 text-purple-800 border-purple-200',
                                        'dibayar' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-red-50 text-red-800 border-red-200'
                                    } ?>">
                                    <?= match($t['status']) {
                                        'selesai' => 'Sukses',
                                        'dipesan' => 'Dipesan',
                                        'dikirim' => 'Dikirim',
                                        'dibayar' => 'Dibayar',
                                        'dibatalkan' => 'Dibatalkan',
                                        default => ucfirst($t['status'])
                                    } ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <?php if (!empty($t['bukti_pembayaran'])): ?>
                                    <button type="button" 
                                            onclick="openBuktiModal('<?= htmlspecialchars('../' . ltrim($t['bukti_pembayaran'], '/')) ?>', '<?= $t['id_transaksi'] ?>', '<?= htmlspecialchars($t['pembeli']) ?>', '<?= htmlspecialchars($t['petani']) ?>', 'Rp <?= number_format($t['total_harga'], 0, ',', '.') ?>', '<?= htmlspecialchars($t['catatan_pembayaran'] ?? '-') ?>', '<?= $t['tgl_bayar'] ? date('d/m/Y H:i', strtotime($t['tgl_bayar'])) : '-' ?>')"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-brand-50 hover:bg-brand-100 text-brand-800 border border-brand-200 rounded font-semibold text-[11px] transition-colors">
                                        <i class="fas fa-file-invoice-dollar text-[10px]"></i>
                                        <span>Lihat</span>
                                    </button>
                                <?php else: ?>
                                    <span class="text-ink-subtle text-[11px] italic">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-4 text-ink-subtle"><?= date('d/m/Y H:i', strtotime($tanggal_aksi)) ?></td>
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
