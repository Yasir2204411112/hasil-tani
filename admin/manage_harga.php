<?php
require_once '../includes/auth_check.php';
cekRole('admin');
require_once '../config/database.php';
require_once '../includes/functions.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $id_komoditas = (int)$_POST['id_komoditas'];
    $harga_min = (int)str_replace(['.', ','], '', $_POST['harga_min'] ?? '');
    $harga_max = (int)str_replace(['.', ','], '', $_POST['harga_max'] ?? '');
    $toleransi = max(0, min(100, (int)($_POST['toleransi'] ?? 0)));
    $tanggal = $_POST['tanggal_berlaku'] ?? '';
    $id_admin = $_SESSION['user']['id_user'];

    if (!$id_komoditas || !$tanggal || $harga_min <= 0 || $harga_max <= 0 || $harga_min > $harga_max) {
        $msg = 'Data harga tidak valid. Pastikan harga minimum tidak melebihi harga maksimum.';
    } else {
        $sentimen = getRow("SELECT AVG(u.sentimen_skor) AS rata_rata
            FROM ulasan u
            JOIN transaksi t ON t.id_transaksi = u.id_transaksi
            JOIN produk p ON p.id_produk = t.id_produk
            WHERE p.id_komoditas = $id_komoditas AND u.sentimen_skor IS NOT NULL");
        $perhitungan = calculateDynamicCommodityPrice($harga_min, $harga_max, $sentimen['rata_rata'] ?? null);
        $harga_rekomendasi = (int)$perhitungan['harga_baru'];

        $cek = getRow("SELECT id_harga FROM harga_pasar WHERE id_komoditas = $id_komoditas AND tanggal_berlaku = '$tanggal'");
        if ($cek) {
            query("UPDATE harga_pasar SET harga_min=$harga_min, harga_max=$harga_max, harga_rekomendasi=$harga_rekomendasi, toleransi=$toleransi, updated_by=$id_admin WHERE id_harga={$cek['id_harga']}");
        } else {
            query("INSERT INTO harga_pasar (id_komoditas, harga_min, harga_max, harga_rekomendasi, toleransi, tanggal_berlaku, updated_by) 
                    VALUES ($id_komoditas, $harga_min, $harga_max, $harga_rekomendasi, $toleransi, '$tanggal', $id_admin)");
        }
        query("UPDATE produk SET harga_jual=$harga_rekomendasi WHERE id_komoditas=$id_komoditas");
        $msg = 'Harga jual Rp ' . number_format($harga_rekomendasi, 0, ',', '.') . ' berhasil ditetapkan dengan Dynamic Pricing dan diselaraskan pada produk petani.';
    }
}

$komoditas = getRows("SELECT * FROM komoditas ORDER BY nama_komoditas");
$harga_list = getRows("
    SELECT hp.*, k.nama_komoditas, k.satuan, u.nama_lengkap 
    FROM harga_pasar hp 
    JOIN komoditas k ON hp.id_komoditas = k.id_komoditas 
    JOIN users u ON hp.updated_by = u.id_user 
    ORDER BY hp.tanggal_berlaku DESC
");

$title = 'Atur Harga Pasar — HasilTani Bupon';
include '../includes/header.php';
?>

<div class="relative overflow-hidden bg-brand-950 text-white border-b border-brand-900">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-20 brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/60"></div>
    </div>
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Penetapan Harga Dynamic ONJES</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Admin menetapkan harga jual komoditas berdasarkan rentang pasar dan sentimen ulasan</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="manage_harga.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-chart-line text-xs"></i> <span>Harga Acuan</span>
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

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <?php if ($msg): ?>
        <div class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-6 text-xs font-medium">
            <i class="fas fa-check-circle text-emerald-600"></i>
            <span><?= htmlspecialchars($msg) ?></span>
        </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-3 gap-6 mb-10">
        <!-- Form Set Harga -->
        <div class="bg-white rounded-xl border border-ink-border p-6 shadow-subtle h-fit">
            <h2 class="font-bold text-sm text-ink mb-4 flex items-center gap-2">
                <i class="fas fa-sliders text-brand-700"></i>
                <span>Tetapkan Harga Jual Admin</span>
            </h2>
            <p class="text-xs leading-relaxed text-ink-muted mb-4">Harga jual dihitung otomatis dari titik tengah harga minimum–maksimum, lalu disesuaikan dengan rata-rata sentimen ulasan.</p>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Pilih Komoditas <span class="text-red-500">*</span></label>
                    <select name="id_komoditas" required id="id_komoditas"
                            class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink focus:border-brand-600 outline-none">
                        <option value="">-- Pilih Komoditas --</option>
                        <?php foreach ($komoditas as $k): ?>
                        <option value="<?= $k['id_komoditas'] ?>"><?= htmlspecialchars($k['nama_komoditas']) ?> (<?= $k['satuan'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Harga Min (Rp)</label>
                        <input type="text" name="harga_min" required id="harga_min" placeholder="0"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm font-mono text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none"
                               oninput="formatRupiah(this)">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Harga Max (Rp)</label>
                        <input type="text" name="harga_max" required id="harga_max" placeholder="0"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm font-mono text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none"
                               oninput="formatRupiah(this)">
                    </div>
                </div>
                <div class="rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-3 text-xs text-brand-900">
                    <i class="fas fa-calculator mr-1.5"></i>Harga jual rekomendasi akan dihitung dan ditetapkan saat disimpan.
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Toleransi (%)</label>
                        <input type="number" name="toleransi" value="10" min="0" max="100"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm font-mono text-ink focus:border-brand-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Tgl Berlaku</label>
                        <input type="date" name="tanggal_berlaku" required value="<?= date('Y-m-d') ?>"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-xs text-ink focus:border-brand-600 outline-none">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" name="simpan"
                            class="w-full py-2.5 px-4 bg-brand-700 hover:bg-brand-800 text-white rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
                        <i class="fas fa-calculator mr-1.5"></i> Hitung & Tetapkan Harga
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Harga Pasar -->
        <div class="md:col-span-2 bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle">
            <div class="px-6 py-4 border-b border-ink-border flex items-center gap-2 bg-sand-50/50">
                <i class="fas fa-chart-line text-brand-700 text-sm"></i>
                <h2 class="font-bold text-sm text-ink">Histori Harga yang Ditetapkan Admin</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-5">Komoditas</th>
                            <th class="py-3 px-4">Min (Rp)</th>
                            <th class="py-3 px-4">Rekomendasi</th>
                            <th class="py-3 px-4">Max (Rp)</th>
                            <th class="py-3 px-4">Toleransi</th>
                            <th class="py-3 px-4">Berlaku</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-border">
                        <?php foreach ($harga_list as $h): ?>
                        <tr class="hover:bg-sand-50/40">
                            <td class="py-3.5 px-5 font-semibold text-ink"><?= htmlspecialchars($h['nama_komoditas']) ?> <span class="text-[10px] text-ink-muted font-normal">/<?= $h['satuan'] ?></span></td>
                            <td class="py-3.5 px-4 font-mono text-ink-muted"><?= number_format($h['harga_min'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4 font-mono font-bold text-brand-900"><?= number_format($h['harga_rekomendasi'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4 font-mono text-ink-muted"><?= number_format($h['harga_max'], 0, ',', '.') ?></td>
                            <td class="py-3.5 px-4"><span class="px-2 py-0.5 bg-brand-50 border border-brand-200 text-brand-800 rounded font-mono text-[10px]">&plusmn;<?= $h['toleransi'] ?>%</span></td>
                            <td class="py-3.5 px-4 text-ink-subtle"><?= date('d/m/Y', strtotime($h['tanggal_berlaku'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function formatRupiah(el) {
    let val = el.value.replace(/[^,\d]/g, '').toString();
    let split = val.split(',');
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    el.value = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
}
</script>
</body>
</html>
