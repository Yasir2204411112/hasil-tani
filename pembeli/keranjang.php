<?php
require_once '../includes/auth_check.php';
cekRole('pembeli');
require_once '../config/database.php';

$id_pembeli = $_SESSION['user']['id_user'];

// Simpan pilihan saat jumlah item diperbarui agar pembeli tidak perlu mencentang ulang.
$raw_selected = isset($_POST['selected_items']) && is_array($_POST['selected_items'])
    ? $_POST['selected_items']
    : (isset($_GET['selected']) ? explode(',', $_GET['selected']) : []);
$selected_keranjang = array_values(array_unique(array_filter(array_map('intval', $raw_selected), fn($id) => $id > 0)));
$selected_query = empty($selected_keranjang) ? '' : '?selected=' . implode(',', $selected_keranjang);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id_keranjang = (int)$_POST['id_keranjang'];
    $jumlah = (float)$_POST['jumlah'];
    $dihapus = false;
    if ($jumlah > 0) {
        query("UPDATE keranjang SET jumlah = $jumlah WHERE id_keranjang = $id_keranjang AND id_pembeli = $id_pembeli");
    } else {
        query("DELETE FROM keranjang WHERE id_keranjang = $id_keranjang AND id_pembeli = $id_pembeli");
        $dihapus = true;
    }

    if (($_POST['ajax'] ?? '') === '1') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'jumlah' => $jumlah]);
        exit;
    }
    header('Location: keranjang.php' . $selected_query);
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    query("DELETE FROM keranjang WHERE id_keranjang = $id AND id_pembeli = $id_pembeli");
    header('Location: keranjang.php');
    exit;
}

$keranjang = getRows("
    SELECT kr.*, p.harga_jual, p.stok as stok_tersedia, p.foto, k.gambar as gambar_komoditas, k.nama_komoditas, k.satuan, u.nama_lengkap as petani
    FROM keranjang kr
    JOIN produk p ON kr.id_produk = p.id_produk
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    JOIN users u ON p.id_petani = u.id_user
    WHERE kr.id_pembeli = $id_pembeli
");

$total = array_sum(array_map(fn($item) => $item['jumlah'] * $item['harga_jual'], $keranjang));
$keranjang_count = count($keranjang);
$pesan_error = isset($_GET['error']) && $_GET['error'] === 'pilih';
$title = 'Keranjang Belanja — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Keranjang Belanja Anda</h1>
            <p class="text-xs text-brand-200/80 mt-0.5"><?= count($keranjang) ?> jenis komoditas siap dipesan</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-arrow-left text-xs"></i> <span>Kembali ke Dashboard</span>
            </a>
            <a href="katalog.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-store text-xs text-emerald-300"></i> <span>Katalog Komoditas</span>
            </a>
            <a href="riwayat.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-receipt text-xs text-brand-200"></i> <span>Riwayat Pesanan</span>
            </a>
            <a href="keranjang.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-cart-shopping text-xs"></i> <span>Keranjang</span>
                <?php if ($keranjang_count > 0): ?>
                    <span class="px-1.5 py-0.5 bg-white text-emerald-700 text-[10px] font-mono font-bold rounded-full"><?= $keranjang_count ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <?php if (empty($keranjang)): ?>
    <div class="text-center py-16 bg-white rounded-xl border border-ink-border shadow-subtle">
        <i class="fas fa-cart-shopping text-ink-subtle text-4xl mb-3"></i>
        <p class="text-sm font-semibold text-ink">Keranjang belanja Anda masih kosong</p>
        <p class="text-xs text-ink-muted mt-1 mb-4">Pilih komoditas segar langsung dari petani Bupon.</p>
        <a href="katalog.php" class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
            <i class="fas fa-store text-xs"></i> Buka Katalog Komoditas
        </a>
    </div>
    <?php else: ?>
    <?php if ($pesan_error): ?>
    <div class="flex items-center gap-2.5 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-lg mb-4 text-xs font-medium">
        <i class="fas fa-circle-exclamation text-amber-600"></i>
        <span>Pilih minimal satu komoditas untuk dilanjutkan ke checkout.</span>
    </div>
    <?php endif; ?>
    <div class="flex items-center gap-2 mb-3 px-1">
        <input type="checkbox" id="pilih-semua" class="w-4 h-4 accent-brand-700 rounded">
        <label for="pilih-semua" class="text-xs font-semibold text-ink-muted cursor-pointer">Pilih semua komoditas</label>
    </div>
    <div class="space-y-3">
        <?php foreach ($keranjang as $kr): 
            $img = !empty($kr['foto']) ? $kr['foto'] : (!empty($kr['gambar_komoditas']) ? $kr['gambar_komoditas'] : null);
        ?>
        <div class="cart-item bg-white rounded-xl border border-ink-border p-4 flex items-center justify-between shadow-subtle hover:border-brand-200 transition-colors cursor-pointer" data-harga="<?= (float)$kr['harga_jual'] ?>">
            <div class="flex items-center gap-3.5">
                <input type="checkbox" name="selected_items[]" value="<?= $kr['id_keranjang'] ?>" form="checkout-form"
                       data-total="<?= htmlspecialchars((string)($kr['jumlah'] * $kr['harga_jual']), ENT_QUOTES) ?>"
                       class="item-check w-4 h-4 accent-brand-700 rounded flex-shrink-0" aria-label="Pilih <?= htmlspecialchars($kr['nama_komoditas']) ?>"
                       <?= in_array((int)$kr['id_keranjang'], $selected_keranjang, true) ? 'checked' : '' ?>>
                <div class="w-12 h-12 bg-sand-100 border border-ink-border rounded-lg overflow-hidden flex items-center justify-center flex-shrink-0">
                    <?php if ($img): ?>
                        <img src="../<?= ltrim($img, '/') ?>" alt="<?= htmlspecialchars($kr['nama_komoditas']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-seedling text-brand-500 text-lg"></i>
                    <?php endif; ?>
                </div>
                <div>
                    <h3 class="font-bold text-ink text-sm"><?= htmlspecialchars($kr['nama_komoditas']) ?></h3>
                    <p class="text-xs text-ink-muted">Petani: <?= htmlspecialchars($kr['petani']) ?> &middot; Rp <?= number_format($kr['harga_jual'], 0, ',', '.') ?>/<?= htmlspecialchars($kr['satuan']) ?></p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <form method="POST" class="quantity-form flex items-center gap-1" onsubmit="return false;">
                    <input type="hidden" name="id_keranjang" value="<?= $kr['id_keranjang'] ?>">
                    <input type="hidden" name="update" value="1">
                    <button type="button" onclick="ubahJumlah(this.form, -0.5)" class="w-7 h-7 bg-sand-100 border border-ink-border rounded hover:bg-sand-200 flex items-center justify-center text-xs font-bold text-ink">-</button>
                    <input type="number" name="jumlah" value="<?= (float)$kr['jumlah'] ?>" min="0" step="0.5" 
                           class="w-14 text-center border border-ink-border rounded px-1 py-1 text-xs font-mono font-bold text-ink" onchange="simpanJumlah(this.form)">
                    <button type="button" onclick="ubahJumlah(this.form, 0.5)" class="w-7 h-7 bg-sand-100 border border-ink-border rounded hover:bg-sand-200 flex items-center justify-center text-xs font-bold text-ink">+</button>
                </form>
                <div class="text-right min-w-[100px]">
                    <p class="item-subtotal font-bold font-mono text-sm text-brand-900">Rp <?= number_format($kr['jumlah'] * $kr['harga_jual'], 0, ',', '.') ?></p>
                    <a href="?hapus=<?= $kr['id_keranjang'] ?>" class="text-[11px] font-semibold text-red-600 hover:text-red-800" onclick="return confirm('Hapus item ini?')">Hapus</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <form id="checkout-form" method="POST" action="checkout.php" class="bg-white rounded-xl border border-ink-border p-6 mt-6 shadow-subtle mb-10">
        <div class="flex justify-between items-center mb-4 pb-4 border-b border-ink-border">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-ink-muted">Total Komoditas Terpilih</span>
                <p id="jumlah-terpilih" class="text-[11px] font-semibold text-brand-700 mt-1">0 komoditas dipilih</p>
            </div>
            <span id="total-terpilih" class="text-2xl font-bold font-mono text-brand-900">Rp 0</span>
        </div>
        <button type="submit" class="block w-full text-center bg-brand-700 hover:bg-brand-800 text-white py-3 rounded-lg text-sm font-bold shadow-subtle transition-all active:scale-[0.98]">
            <i class="fas fa-credit-card mr-1.5"></i> Lanjut ke Checkout & Pembayaran
        </button>
    </form>
    <?php endif; ?>
</div>
<?php if (!empty($keranjang)): ?>
<script>
    const itemChecks = document.querySelectorAll('.item-check');
    const pilihSemua = document.getElementById('pilih-semua');
    const totalTerpilih = document.getElementById('total-terpilih');
    const jumlahTerpilih = document.getElementById('jumlah-terpilih');
    const formatRupiah = (nilai) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(nilai);
    function perbaruiPilihan() {
        let totalPilihan = 0;
        itemChecks.forEach((item) => {
            if (item.checked) totalPilihan += Number(item.dataset.total);
            item.closest('.cart-item').classList.toggle('border-brand-500', item.checked);
            item.closest('.cart-item').classList.toggle('bg-brand-50', item.checked);
        });
        totalTerpilih.textContent = formatRupiah(totalPilihan);
        const jumlahPilihan = [...itemChecks].filter((item) => item.checked).length;
        jumlahTerpilih.textContent = `${jumlahPilihan} komoditas dipilih`;
        pilihSemua.checked = itemChecks.length > 0 && [...itemChecks].every((item) => item.checked);
        pilihSemua.indeterminate = [...itemChecks].some((item) => item.checked) && !pilihSemua.checked;
    }
    pilihSemua.addEventListener('change', () => {
        itemChecks.forEach((item) => { item.checked = pilihSemua.checked; });
        perbaruiPilihan();
    });
    itemChecks.forEach((item) => item.addEventListener('change', perbaruiPilihan));
    function ubahJumlah(form, perubahan) {
        const inputJumlah = form.querySelector('input[name="jumlah"]');
        inputJumlah.value = Math.max(0.5, Number(inputJumlah.value) + perubahan);
        simpanJumlah(form);
    }

    function simpanJumlah(form) {
        if (form.dataset.memproses === '1') return;
        form.dataset.memproses = '1';
        const inputJumlah = form.querySelector('input[name="jumlah"]');
        const controls = form.querySelectorAll('button, input');
        controls.forEach((control) => { control.disabled = true; });

        const request = new XMLHttpRequest();
        request.open('POST', 'keranjang.php', true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
        request.onload = () => {
            try {
                if (request.status < 200 || request.status >= 300) throw new Error();
                const hasil = JSON.parse(request.responseText);
                if (!hasil.success) throw new Error();
                const card = form.closest('.cart-item');
                inputJumlah.value = hasil.jumlah;
                const subtotal = hasil.jumlah * Number(card.dataset.harga);
                card.querySelector('.item-check').dataset.total = subtotal;
                card.querySelector('.item-subtotal').textContent = formatRupiah(subtotal);
                perbaruiPilihan();
            } catch (error) {
                form.removeAttribute('onsubmit');
                form.submit();
                return;
            }
            form.dataset.memproses = '0';
            controls.forEach((control) => { control.disabled = false; });
        };
        request.onerror = () => {
            form.removeAttribute('onsubmit');
            form.submit();
        };
        const data = 'id_keranjang=' + encodeURIComponent(form.querySelector('[name="id_keranjang"]').value)
            + '&jumlah=' + encodeURIComponent(inputJumlah.value) + '&update=1&ajax=1';
        request.send(data);
    }
    document.querySelectorAll('.cart-item').forEach((card) => {
        card.addEventListener('click', (event) => {
            // Kontrol jumlah dan tautan hapus tetap memiliki perilaku masing-masing.
            if (event.target.closest('input, button, a, form, label')) return;
            const checkbox = card.querySelector('.item-check');
            checkbox.checked = !checkbox.checked;
            perbaruiPilihan();
        });
    });
    perbaruiPilihan();
</script>
<?php endif; ?>
</body>
</html>
