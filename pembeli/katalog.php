<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];

// Badge menunjukkan jumlah jenis komoditas yang tersimpan, bukan total satuannya.
$keranjang_count = (int)(getRow("SELECT COUNT(*) AS total FROM keranjang WHERE id_pembeli = $id_pembeli")['total'] ?? 0);

if (isset($_GET['beli'])) {
    $id_produk = (int)$_GET['beli'];
    $cek = getRow("SELECT * FROM keranjang WHERE id_pembeli = $id_pembeli AND id_produk = $id_produk");
    if ($cek) {
        query("UPDATE keranjang SET jumlah = jumlah + 1 WHERE id_keranjang = {$cek['id_keranjang']}");
    } else {
        query("INSERT INTO keranjang (id_pembeli, id_produk, jumlah) VALUES ($id_pembeli, $id_produk, 1)");
    }
    header('Location: katalog.php');
    exit;
}

$where = "WHERE p.status='tersedia' AND p.stok > 0";
if (isset($_GET['komoditas']) && $_GET['komoditas'] != '') {
    $kom = (int)$_GET['komoditas'];
    $where .= " AND p.id_komoditas = $kom";
}

$produk = getRows("
    SELECT p.*, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas, u.nama_lengkap as petani, u.alamat,
           (SELECT AVG(rating) FROM ulasan ul JOIN transaksi t ON ul.id_transaksi = t.id_transaksi WHERE t.id_produk = p.id_produk) as rating
    FROM produk p
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    $where
    ORDER BY p.created_at DESC
");

$komoditas = getRows("SELECT * FROM komoditas ORDER BY nama_komoditas");
$title = 'Katalog Komoditas — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Katalog Komoditas Pangan</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Produk panen segar langsung dari kelompok tani Kecamatan Bupon</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-arrow-left text-xs"></i> <span>Kembali ke Dashboard</span>
            </a>
            <a href="katalog.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-store text-xs"></i> <span>Katalog Komoditas</span>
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

    <!-- Filter Komoditas -->
    <div class="flex flex-wrap gap-2 mb-8">
        <a href="katalog.php" 
           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors <?= !isset($_GET['komoditas']) || $_GET['komoditas'] == '' ? 'bg-brand-700 text-white' : 'bg-white border border-ink-border text-ink-muted hover:bg-sand-50' ?>">
            Semua Komoditas
        </a>
        <?php foreach ($komoditas as $k): ?>
            <a href="katalog.php?komoditas=<?= $k['id_komoditas'] ?>" 
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors <?= (isset($_GET['komoditas']) && $_GET['komoditas'] == $k['id_komoditas']) ? 'bg-brand-700 text-white' : 'bg-white border border-ink-border text-ink-muted hover:bg-sand-50' ?>">
                <?= htmlspecialchars($k['nama_komoditas']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Grid -->
    <?php if (empty($produk)): ?>
    <div class="text-center py-16 bg-white rounded-xl border border-ink-border">
        <i class="fas fa-box-open text-ink-subtle text-4xl mb-3"></i>
        <p class="text-sm font-semibold text-ink">Belum ada komoditas tersedia</p>
        <p class="text-xs text-ink-muted mt-1">Petani belum mendaftarkan pasokan pada kategori ini.</p>
        <a href="katalog.php" class="text-brand-700 hover:underline text-xs font-bold mt-3 inline-block">Tampilkan semua komoditas</a>
    </div>
    <?php else: ?>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <?php foreach ($produk as $p): ?>
        <?php
            $img = $p['foto'] ? $p['foto'] : ($p['gambar_komoditas'] ? $p['gambar_komoditas'] : null);
        ?>
        <div class="bg-white rounded-xl border border-ink-border overflow-hidden hover:border-brand-300 hover:shadow-card transition-all flex flex-col justify-between cursor-pointer group"
             onclick="openDetailModal(this)"
             data-id-produk="<?= $p['id_produk'] ?>"
             data-id-komoditas="<?= $p['id_komoditas'] ?>"
             data-nama="<?= htmlspecialchars($p['nama_komoditas']) ?>"
             data-petani="<?= htmlspecialchars($p['petani']) ?>"
             data-rating="<?= $p['rating'] ? number_format($p['rating'], 1) : '' ?>"
             data-stok="<?= (float)$p['stok'] ?> <?= htmlspecialchars($p['satuan']) ?>"
             data-harga="Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?>/<?= htmlspecialchars($p['satuan']) ?>"
             data-deskripsi="<?= htmlspecialchars($p['deskripsi'] ?: 'Kualitas panen terjamin hasil kelompok tani Bupon.') ?>"
             data-img="<?= $img ? htmlspecialchars('../' . ltrim($img, '/')) : '' ?>">
            <div>
                <div class="h-36 bg-sand-100 flex items-center justify-center relative overflow-hidden">
                    <?php if ($img): ?>
                    <img src="../<?= ltrim($img, '/') ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                    <i class="fas fa-seedling text-brand-300 text-4xl"></i>
                    <?php endif; ?>
                    
                    <span class="absolute top-3 right-3 px-2 py-0.5 bg-brand-900/90 text-white rounded text-[10px] font-mono font-semibold">
                        Stok: <?= (float)$p['stok'] ?> <?= htmlspecialchars($p['satuan']) ?>
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-ink font-display text-sm mb-1"><?= htmlspecialchars($p['nama_komoditas']) ?></h3>
                    <p class="text-xs text-ink-muted flex items-center gap-1.5 mb-2">
                        <i class="fas fa-user-circle text-ink-subtle"></i>
                        <span><?= htmlspecialchars($p['petani']) ?></span>
                    </p>
                    <?php if ($p['rating']): ?>
                        <div class="text-amber-500 text-xs mb-2">
                            <?php $r = round($p['rating']); echo str_repeat('★', $r) . str_repeat('☆', 5-$r); ?>
                            <span class="text-ink-muted ml-1 font-mono text-[11px]">(<?= number_format($p['rating'], 1) ?>)</span>
                        </div>
                    <?php endif; ?>
                    <p class="text-xs text-ink-muted line-clamp-2 leading-relaxed">
                        <?= htmlspecialchars($p['deskripsi'] ?: 'Kualitas panen terjamin hasil kelompok tani Bupon.') ?>
                    </p>
                </div>
            </div>

            <div class="p-4 pt-3 border-t border-ink-border flex items-center justify-between bg-sand-50/40">
                <div>
                    <span class="block text-[10px] uppercase font-bold text-ink-muted tracking-wider">Harga Petani</span>
                    <span class="text-sm font-bold font-mono text-brand-800">
                        Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?>
                        <span class="text-[11px] font-normal text-ink-muted">/<?= htmlspecialchars($p['satuan']) ?></span>
                    </span>
                </div>
                <a href="katalog.php?beli=<?= $p['id_produk'] ?>" 
                   onclick="event.stopPropagation()"
                   class="inline-flex items-center gap-1.5 bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors active:scale-95">
                    <i class="fas fa-cart-plus text-[11px]"></i>
                    <span>+ Pesan</span>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</div>

<!-- Modal Detail Produk -->
<div id="detailModal" class="fixed inset-0 z-50 bg-ink/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl animate-in fade-in zoom-in duration-200">
        <!-- Close button top right -->
        <div class="sticky top-0 right-0 z-10 flex justify-end p-4 pointer-events-none">
            <button type="button" onclick="closeDetailModal()" class="pointer-events-auto w-8 h-8 flex items-center justify-center rounded-full bg-white text-ink-muted hover:text-ink hover:bg-sand-100 shadow-subtle border border-ink-border transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="px-6 pb-8 -mt-6">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Kolom Kiri: Info Produk -->
                <div>
                    <div class="w-full aspect-[4/3] bg-sand-100 rounded-xl overflow-hidden mb-5 flex items-center justify-center border border-ink-border" id="modalImgContainer">
                        <!-- Image injected by JS -->
                    </div>
                    
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div>
                            <h2 id="modalNama" class="text-2xl font-bold text-ink font-display"></h2>
                            <p class="text-sm text-ink-muted flex items-center gap-1.5 mt-1">
                                <i class="fas fa-user-circle text-ink-subtle"></i>
                                <span id="modalPetani"></span>
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] uppercase font-bold text-ink-muted tracking-wider mb-0.5">Harga</span>
                            <span id="modalHarga" class="text-lg font-bold font-mono text-brand-800"></span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 mb-5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-brand-50 border border-brand-200 text-brand-800 text-[11px] font-semibold rounded">
                            <i class="fas fa-box"></i> Stok: <span id="modalStok"></span>
                        </span>
                        <div id="modalRatingContainer" class="hidden items-center gap-1 text-amber-500 text-xs bg-amber-50 border border-amber-200 px-2 py-1 rounded">
                            <i class="fas fa-star"></i>
                            <span id="modalRating" class="font-bold"></span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-ink-muted mb-2">Deskripsi Produk</h4>
                        <p id="modalDeskripsi" class="text-sm text-ink-muted leading-relaxed"></p>
                    </div>

                    <a id="modalPesanBtn" href="#" class="w-full inline-flex items-center justify-center gap-2 bg-brand-700 hover:bg-brand-800 text-white py-3 rounded-xl font-bold shadow-subtle transition-colors">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </a>
                </div>

                <!-- Kolom Kanan: Chart Harga -->
                <div class="flex flex-col">
                    <h3 class="text-lg font-bold text-ink font-display mb-1">Riwayat Harga Pasar</h3>
                    <p class="text-xs text-ink-muted mb-6">Berdasarkan data harga yang ditetapkan pengawas (HET) untuk komoditas ini.</p>
                    
                    <div class="bg-sand-50/50 border border-ink-border rounded-xl p-4 flex-grow relative min-h-[300px]">
                        <div id="chartLoading" class="absolute inset-0 flex items-center justify-center bg-sand-50/80 z-10 rounded-xl">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-circle-notch fa-spin text-brand-500 text-2xl"></i>
                                <span class="text-xs font-semibold text-ink-muted">Memuat data grafik...</span>
                            </div>
                        </div>
                        <div id="chartEmpty" class="absolute inset-0 hidden items-center justify-center bg-sand-50/80 z-10 rounded-xl">
                            <span class="text-xs font-semibold text-ink-muted">Belum ada riwayat harga.</span>
                        </div>
                        <canvas id="hargaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let hargaChart = null;

    function openDetailModal(cardElem) {
        // Ambil data dari elemen card
        const idProduk = cardElem.getAttribute('data-id-produk');
        const idKomoditas = cardElem.getAttribute('data-id-komoditas');
        const nama = cardElem.getAttribute('data-nama');
        const petani = cardElem.getAttribute('data-petani');
        const rating = cardElem.getAttribute('data-rating');
        const stok = cardElem.getAttribute('data-stok');
        const harga = cardElem.getAttribute('data-harga');
        const deskripsi = cardElem.getAttribute('data-deskripsi');
        const imgUrl = cardElem.getAttribute('data-img');

        // Isi modal dengan data
        document.getElementById('modalNama').textContent = nama;
        document.getElementById('modalPetani').textContent = petani;
        document.getElementById('modalHarga').textContent = harga;
        document.getElementById('modalStok').textContent = stok;
        document.getElementById('modalDeskripsi').textContent = deskripsi;
        
        const ratingContainer = document.getElementById('modalRatingContainer');
        if (rating) {
            document.getElementById('modalRating').textContent = rating;
            ratingContainer.classList.remove('hidden');
            ratingContainer.classList.add('flex');
        } else {
            ratingContainer.classList.add('hidden');
            ratingContainer.classList.remove('flex');
        }

        const imgContainer = document.getElementById('modalImgContainer');
        if (imgUrl) {
            imgContainer.innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover">`;
        } else {
            imgContainer.innerHTML = `<i class="fas fa-seedling text-brand-300 text-6xl"></i>`;
        }

        document.getElementById('modalPesanBtn').href = 'katalog.php?beli=' + idProduk;

        // Tampilkan modal
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        // Load Chart Data
        loadChartData(idKomoditas, nama);
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    document.getElementById('detailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDetailModal();
        }
    });

    async function loadChartData(idKomoditas, namaKomoditas) {
        const loading = document.getElementById('chartLoading');
        const empty = document.getElementById('chartEmpty');
        
        loading.classList.remove('hidden');
        empty.classList.add('hidden');

        try {
            const response = await fetch(`../api/harga_history.php?id_komoditas=${idKomoditas}`);
            const result = await response.json();
            
            loading.classList.add('hidden');

            if (result.success && result.data.length > 0) {
                renderChart(result.data, namaKomoditas);
            } else {
                empty.classList.remove('hidden');
                empty.classList.add('flex');
                if (hargaChart) {
                    hargaChart.destroy();
                }
            }
        } catch (error) {
            console.error('Error fetching chart data:', error);
            loading.classList.add('hidden');
        }
    }

    function renderChart(data, namaKomoditas) {
        const ctx = document.getElementById('hargaChart').getContext('2d');
        
        if (hargaChart) {
            hargaChart.destroy();
        }

        const labels = data.map(item => {
            const date = new Date(item.tanggal_berlaku);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });
        
        const dataRekomendasi = data.map(item => parseFloat(item.harga_rekomendasi));
        const dataMin = data.map(item => parseFloat(item.harga_min));
        const dataMax = data.map(item => parseFloat(item.harga_max));

        // Create sleek gradients
        let gradientRek = ctx.createLinearGradient(0, 0, 0, 300);
        gradientRek.addColorStop(0, 'rgba(16, 185, 129, 0.45)');
        gradientRek.addColorStop(1, 'rgba(16, 185, 129, 0.01)');

        let gradientMax = ctx.createLinearGradient(0, 0, 0, 300);
        gradientMax.addColorStop(0, 'rgba(239, 68, 68, 0.15)');
        gradientMax.addColorStop(1, 'rgba(239, 68, 68, 0.0)');

        let gradientMin = ctx.createLinearGradient(0, 0, 0, 300);
        gradientMin.addColorStop(0, 'rgba(59, 130, 246, 0.15)');
        gradientMin.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

        hargaChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'HET Maks',
                        data: dataMax,
                        borderColor: '#ef4444',
                        backgroundColor: gradientMax,
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointRadius: 0,
                        fill: '+1', // Fill down to the next dataset (Rekomendasi)
                        tension: 0.4
                    },
                    {
                        label: 'Harga Rekomendasi',
                        data: dataRekomendasi,
                        borderColor: '#10b981',
                        backgroundColor: gradientRek,
                        borderWidth: 3,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4,
                        z: 10
                    },
                    {
                        label: 'HET Min',
                        data: dataMin,
                        borderColor: '#3b82f6',
                        backgroundColor: gradientMin,
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointRadius: 0,
                        fill: 'origin',
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(20, 28, 24, 0.9)',
                        titleFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            color: '#8a9990'
                        }
                    },
                    y: {
                        grid: {
                            color: '#e3e8e5',
                            drawBorder: false,
                        },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            color: '#8a9990',
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                }
            }
        });
    }
</script>

</body>
</html>
