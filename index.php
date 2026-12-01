<?php
session_start();
require_once 'config/database.php';
$title = 'HasilTani — Platform Pemasaran Komoditas Kecamatan Bupon';

// Fetch komoditas and latest market prices
$komoditas = getRows("SELECT k.*, 
                             hp.harga_min, hp.harga_max, hp.harga_rekomendasi, hp.toleransi, hp.tanggal_berlaku
                      FROM komoditas k
                      LEFT JOIN (
                          SELECT hp1.* FROM harga_pasar hp1
                          INNER JOIN (
                              SELECT id_komoditas, MAX(tanggal_berlaku) as max_tgl
                              FROM harga_pasar GROUP BY id_komoditas
                          ) hp2 ON hp1.id_komoditas = hp2.id_komoditas AND hp1.tanggal_berlaku = hp2.max_tgl
                      ) hp ON k.id_komoditas = hp.id_komoditas
                      ORDER BY k.nama_komoditas ASC
                      LIMIT 8");

$total_petani = getRow("SELECT COUNT(*) as total FROM users WHERE role = 'petani'")['total'] ?? 0;
$total_produk = getRow("SELECT COUNT(*) as total FROM produk WHERE status = 'tersedia'")['total'] ?? 0;
$total_transaksi = getRow("SELECT COUNT(*) as total FROM transaksi WHERE status = 'selesai'")['total'] ?? 0;
?>
<?php include 'includes/header.php'; ?>

<!-- ==================== HERO SECTION (EDITORIAL & AUTHENTIC) ==================== -->
<section class="border-b border-ink-border relative overflow-hidden bg-brand-950 text-white">
    <!-- Unsplash High Quality Atmospheric Agricultural Background -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1920&q=80" 
             alt="Lahan Pertanian Indonesia" 
             class="w-full h-full object-cover object-center brightness-[0.28] saturate-125">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/85 to-transparent"></div>
        <div class="absolute inset-0 bg-line-grid opacity-20 pointer-events-none"></div>
    </div>
    
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            
            <!-- Left Narrative -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 text-emerald-300 text-xs font-semibold rounded-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Wilayah Pertanian Kecamatan Bupon, Kab. Luwu</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white font-display tracking-tight leading-[1.15]">
                    Pemasaran Hasil Tani Langsung dari Petani dengan Batas Harga Transparan.
                </h1>

                <p class="text-base sm:text-lg text-brand-100/80 leading-relaxed max-w-2xl font-normal">
                    Menghubungkan kelompok tani di Kecamatan Bupon dengan pasar konsumsi dan pedagang. Dilengkapi mekanisme batas rentang harga pasar wajar untuk melindungi pendapatan petani dan kepastian harga pembeli.
                </p>

                <div class="flex flex-wrap items-center gap-4">
                    <a href="<?= base_url('register.php') ?>" 
                       class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-xl font-bold shadow-elevated hover:shadow-[0_8px_30px_rgb(20,184,101,0.3)] transition-all duration-300 hover:-translate-y-0.5 w-full sm:w-auto">
                        <span>Mulai Berjualan</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="<?= base_url('pembeli/katalog.php') ?>" 
                       class="inline-flex items-center justify-center gap-2 bg-white text-ink hover:text-brand-700 px-6 py-3 rounded-xl font-semibold shadow-subtle hover:shadow-elevated transition-all duration-300 w-full sm:w-auto border border-ink-border">
                        <i class="fas fa-store text-xs text-brand-200"></i>
                        <span>Lihat Katalog Produk</span>
                    </a>
                </div>

                <!-- Grounded Statistics Strip -->
                <div class="pt-8 border-t border-white/15 grid grid-cols-3 gap-6">
                    <div>
                        <span class="block text-2xl font-bold text-white font-display"><?= number_format($total_petani) ?>+</span>
                        <span class="text-xs text-brand-200/70 font-medium">Petani Terdaftar</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white font-display"><?= number_format($total_produk) ?></span>
                        <span class="text-xs text-brand-200/70 font-medium">Komoditas Siap Pasok</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white font-display">100%</span>
                        <span class="text-xs text-brand-200/70 font-medium">Lokal Bupon</span>
                    </div>
                </div>
            </div>

            <!-- Right: Authentic Context & Office Photography -->
            <div class="lg:col-span-5">
                <div class="relative w-full aspect-[4/3] rounded-[2rem] overflow-hidden shadow-2xl group">
                    <div class="absolute inset-0 bg-brand-900/10 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                    <img src="<?= base_url('assets/images/kantor-bupon.png') ?>" 
                         alt="Pertanian Bupon" 
                         class="w-full h-full object-cover scale-105 group-hover:scale-100 transition-transform duration-700 ease-out" onerror="this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&auto=format&fit=crop&q=80'">
                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-4 text-white">
                            <span class="text-[11px] uppercase tracking-wider text-emerald-300 font-semibold block">Pusat Layanan Wilayah</span>
                            <p class="text-sm font-semibold">Kantor Kecamatan Bupon, Kab. Luwu</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==================== MARKET PRICE BOARD (DATA GROUNDED) ==================== -->
<section class="py-14 bg-sand-50 border-b border-ink-border">
    <div class="w-full px-4 sm:px-6 lg:px-8 relative">
        
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-ink font-display tracking-tight mb-3">Update Harga Pasar</h2>
                <p class="text-ink-muted">Pantauan harga rata-rata komoditas hari ini di Kecamatan Bupon</p>
            </div>
            <a href="<?= base_url('pembeli/katalog.php') ?>" class="text-xs font-bold text-brand-700 hover:text-brand-800 inline-flex items-center gap-1">
                Lihat Semua <i class="fas fa-chevron-right text-[10px]"></i>
            </a>
        </div>

        <!-- Price Table -->
        <div class="bg-white border border-ink-border rounded-xl shadow-subtle overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-sand-100/70 border-b border-ink-border text-xs font-bold text-ink-muted uppercase tracking-wider">
                            <th class="py-3.5 px-5">Komoditas</th>
                            <th class="py-3.5 px-4">Satuan</th>
                            <th class="py-3.5 px-4">Batas Min (HET Bawah)</th>
                            <th class="py-3.5 px-4">Harga Rekomendasi</th>
                            <th class="py-3.5 px-4">Batas Max (HET Atas)</th>
                            <th class="py-3.5 px-4">Toleransi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-border">
                        <?php if (empty($komoditas)): ?>
                            <tr>
                                <td colspan="6" class="py-6 text-center text-ink-muted">Belum ada data komoditas terdaftar.</td>
                            </tr>
                        <?php else: ?>
                        <?php foreach ($komoditas as $k): ?>
                            <tr class="hover:bg-sand-50/50 transition-colors">
                                <td class="py-4 px-5 font-semibold text-ink flex items-center gap-3">
                                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-brand-50 border border-brand-100/50 shrink-0">
                                        <?php if ($k['gambar']): ?>
                                            <img src="<?= base_url($k['gambar']) ?>" 
                                                 alt="<?= htmlspecialchars($k['nama_komoditas']) ?>"
                                                 class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <i class="fas fa-wheat-awn text-brand-700 text-xs"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span><?= htmlspecialchars($k['nama_komoditas']) ?></span>
                                </td>
                                    <td class="py-4 px-4 text-ink-muted font-medium"><?= htmlspecialchars($k['satuan']) ?></td>
                                    <td class="py-4 px-4 font-mono text-ink-muted">
                                        <?= $k['harga_min'] ? 'Rp ' . number_format($k['harga_min'], 0, ',', '.') : '<span class="text-ink-subtle italic">-</span>' ?>
                                    </td>
                                    <td class="py-4 px-4 font-mono font-bold text-brand-800">
                                        <?= $k['harga_rekomendasi'] ? 'Rp ' . number_format($k['harga_rekomendasi'], 0, ',', '.') : '<span class="text-ink-subtle italic">-</span>' ?>
                                    </td>
                                    <td class="py-4 px-4 font-mono text-ink-muted">
                                        <?= $k['harga_max'] ? 'Rp ' . number_format($k['harga_max'], 0, ',', '.') : '<span class="text-ink-subtle italic">-</span>' ?>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-block text-[11px] font-semibold px-2 py-0.5 bg-brand-50 border border-brand-200 text-brand-800 rounded">
                                            &plusmn;<?= (int)($k['toleransi'] ?? 10) ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<!-- ==================== KOMODITAS UNGGULAN GRID ==================== -->
<section class="py-16 bg-white border-b border-ink-border">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-xl mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-800">Hasil Bumi Daerah</span>
            <h2 class="text-2xl font-bold text-ink font-display mt-1">Komoditas Unggulan Petani Bupon</h2>
            <p class="text-sm text-ink-muted mt-1">Dikelola dan diproduksi langsung oleh petani lokal di desa-desa Kecamatan Bupon.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            <?php foreach ($komoditas as $k): ?>
                <div class="border border-ink-border rounded-xl overflow-hidden bg-white hover:border-brand-300 hover:shadow-card transition-all group flex flex-col justify-between">
                    <div>
                        <div class="w-full aspect-[4/3] bg-ink-border overflow-hidden">
                            <?php if ($k['gambar']): ?>
                                <img src="<?= base_url($k['gambar']) ?>" 
                                     alt="<?= htmlspecialchars($k['nama_komoditas']) ?>" 
                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-sand-50 text-brand-700">
                                    <i class="fas fa-seedling text-3xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-ink font-display text-base mb-1"><?= htmlspecialchars($k['nama_komoditas']) ?></h3>
                            <p class="text-xs text-ink-muted leading-relaxed line-clamp-2 mb-2">
                                <?= htmlspecialchars($k['deskripsi'] ?: 'Hasil pertanian berkualitas tinggi dari lahan subur Kecamatan Bupon.') ?>
                            </p>
                        </div>
                    </div>
                    <div class="p-5 pt-3 border-t border-ink-border flex items-center justify-between text-xs bg-sand-50/30">
                        <span class="text-ink-subtle">Satuan jual:</span>
                        <span class="font-bold text-ink uppercase">/<?= htmlspecialchars($k['satuan']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ==================== CARA KERJA SISTEM (CLEAR 3-STEP) ==================== -->
<section class="py-16 bg-sand-50/60 bg-grid-subtle relative border-b border-ink-border">
    <div class="w-full px-4 sm:px-6 lg:px-8 relative">
        
        <div class="max-w-xl mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-800">Mekanisme Sistem</span>
            <h2 class="text-2xl font-bold text-ink font-display mt-1">Alur Transaksi & Stabilitas Harga</h2>
            <p class="text-sm text-ink-muted mt-1">Tiga langkah terstruktur menjamin transparansi rantai pasok lokal.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            
            <div class="border border-ink-border rounded-xl p-6 bg-white space-y-3">
                <span class="text-xs font-bold font-mono px-2 py-0.5 bg-brand-50 text-brand-800 border border-brand-200 rounded">01</span>
                <h3 class="font-bold text-ink text-base">Penetapan Batas Pasar</h3>
                <p class="text-xs text-ink-muted leading-relaxed">
                    Admin pengawas memasukkan data harga pasar regional, menetapkan rentang batas bawah (<em class="italic">harga_min</em>) dan batas atas (<em class="italic">harga_max</em>) serta batas toleransi.
                </p>
            </div>

            <div class="border border-ink-border rounded-xl p-6 bg-white space-y-3">
                <span class="text-xs font-bold font-mono px-2 py-0.5 bg-brand-50 text-brand-800 border border-brand-200 rounded">02</span>
                <h3 class="font-bold text-ink text-base">Petani Memasukkan Produk</h3>
                <p class="text-xs text-ink-muted leading-relaxed">
                    Petani mendaftarkan stok hasil panen dan menetapkan harga jual di dalam koridor rentang pasar yang diizinkan oleh sistem, mencegah persaingan tidak sehat.
                </p>
            </div>

            <div class="border border-ink-border rounded-xl p-6 bg-white space-y-3">
                <span class="text-xs font-bold font-mono px-2 py-0.5 bg-brand-50 text-brand-800 border border-brand-200 rounded">03</span>
                <h3 class="font-bold text-ink text-base">Pemesanan & Pembayaran Transparan</h3>
                <p class="text-xs text-ink-muted leading-relaxed">
                    Pembeli memesan langsung, melakukan transfer bank atau QRIS resmi petani, mengunggah bukti bayar, dan memberikan ulasan kualitas komoditas.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- ==================== CALL TO ACTION ==================== -->
<section class="py-16 bg-brand-950 text-white border-t border-brand-800 relative overflow-hidden">
    <!-- Unsplash Landscape Backdrop -->
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80" 
             alt="Pemandangan Alam Pertanian" 
             class="w-full h-full object-cover object-center">
    </div>
    
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1 text-center md:text-left">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 font-display">Siap Bergabung dengan HasilTani?</h2>
            <p class="text-lg text-brand-100 mb-10 max-w-2xl mx-auto">
                Daftarkan diri Anda sebagai petani untuk mulai menjual, atau sebagai pembeli untuk mendapatkan hasil bumi terbaik langsung dari sumbernya.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="<?= base_url('register.php') ?>" class="bg-brand-500 hover:bg-brand-400 text-white font-bold text-sm px-6 py-3 rounded-lg shadow-subtle transition-all active:scale-[0.98]">
                    Daftar Sekarang
                </a>
                <a href="<?= base_url('login.php') ?>" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-medium text-sm px-5 py-3 rounded-lg backdrop-blur-md transition-colors">
                    Masuk ke Akun
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
