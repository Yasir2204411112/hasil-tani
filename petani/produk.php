<?php
require_once '../includes/auth_check.php';
cekRole('petani');
require_once '../config/database.php';
require_once '../includes/functions.php';

$id_petani = $_SESSION['user']['id_user'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $id_komoditas = (int)$_POST['id_komoditas'];
    $stok = str_replace(',', '.', $_POST['stok']);
    $deskripsi = escape($_POST['deskripsi']);

    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed)) {
            $foto = 'uploads/produk/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../' . $foto);
        }
    }

    $harga = getRow("SELECT harga_min, harga_max, harga_rekomendasi FROM harga_pasar WHERE id_komoditas = $id_komoditas ORDER BY tanggal_berlaku DESC LIMIT 1");
    if (!$harga) {
        $msg = '<div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6 text-sm"><i class="fas fa-circle-exclamation text-red-500"></i> Admin belum menetapkan harga untuk komoditas ini.</div>';
    } else {
        // Harga jual merupakan hasil Dynamic Pricing yang telah ditetapkan admin.
        // Nilai dari form tidak dipakai agar tidak dapat diubah dari sisi klien.
        $harga_jual = (int)$harga['harga_rekomendasi'];

        $edit_id = (int)($_POST['edit_id'] ?? 0);
        if ($edit_id) {
            if ($foto) {
                $old = getRow("SELECT foto FROM produk WHERE id_produk = $edit_id AND id_petani = $id_petani");
                if ($old && $old['foto'] && file_exists('../' . $old['foto'])) unlink('../' . $old['foto']);
                query("UPDATE produk SET id_komoditas=$id_komoditas, stok='$stok', harga_jual=$harga_jual, deskripsi='$deskripsi', foto='$foto' WHERE id_produk=$edit_id AND id_petani=$id_petani");
            } else {
                query("UPDATE produk SET id_komoditas=$id_komoditas, stok='$stok', harga_jual=$harga_jual, deskripsi='$deskripsi' WHERE id_produk=$edit_id AND id_petani=$id_petani");
            }
            $msg = '<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3 rounded-xl mb-6 text-sm"><i class="fas fa-check-circle text-emerald-500"></i> Produk berhasil diperbarui</div>';
        } else {
            query("INSERT INTO produk (id_petani, id_komoditas, stok, harga_jual, deskripsi, foto) VALUES ($id_petani, $id_komoditas, '$stok', $harga_jual, '$deskripsi', '$foto')");
            $msg = '<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3 rounded-xl mb-6 text-sm"><i class="fas fa-check-circle text-emerald-500"></i> Produk berhasil ditambahkan dengan harga Rp ' . number_format($harga_jual, 0, ',', '.') . '</div>';
        }
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $old = getRow("SELECT foto FROM produk WHERE id_produk = $id AND id_petani = $id_petani");
    if ($old && $old['foto'] && file_exists('../' . $old['foto'])) unlink('../' . $old['foto']);
    query("DELETE FROM produk WHERE id_produk = $id AND id_petani = $id_petani");
    $msg = '<div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3 rounded-xl mb-6 text-sm"><i class="fas fa-check-circle text-emerald-500"></i> Produk berhasil dihapus</div>';
}

$komoditas = getRows("SELECT * FROM komoditas ORDER BY nama_komoditas");
$produk = getRows("
    SELECT p.*, k.nama_komoditas, k.satuan, k.gambar as gambar_komoditas,
           (SELECT harga_rekomendasi FROM harga_pasar WHERE id_komoditas = p.id_komoditas ORDER BY tanggal_berlaku DESC LIMIT 1) as harga_pasar,
           (SELECT harga_min FROM harga_pasar WHERE id_komoditas = p.id_komoditas ORDER BY tanggal_berlaku DESC LIMIT 1) as harga_min,
           (SELECT harga_max FROM harga_pasar WHERE id_komoditas = p.id_komoditas ORDER BY tanggal_berlaku DESC LIMIT 1) as harga_max
    FROM produk p
    JOIN komoditas k ON p.id_komoditas = k.id_komoditas
    WHERE p.id_petani = $id_petani
    ORDER BY p.created_at DESC
");

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_data = getRow("SELECT * FROM produk WHERE id_produk = $edit_id AND id_petani = $id_petani");
}

$title = 'Kelola Produk — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Kelola Produk & Stok Panen</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Atur hasil panen sesuai harga jual Dynamic Pricing yang ditetapkan admin</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="produk.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-box-open text-xs"></i> <span>Produk & Stok</span>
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

<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <?= $msg ?>

    <div class="grid md:grid-cols-3 gap-6 mb-10">
        <!-- Form -->
        <div class="bg-white rounded-xl border border-slate-100 p-6 shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)] h-fit">
            <h2 class="font-semibold text-slate-900 mb-5 flex items-center gap-2">
                <i class="fas fa-<?= $edit_data ? 'pen-to-square' : 'plus-circle' ?> text-indigo-600"></i>
                <?= $edit_data ? 'Edit Produk' : 'Tambah Produk' ?>
            </h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?= $edit_data['id_produk'] ?? 0 ?>">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Komoditas <span class="text-red-500">*</span></label>
                        <select name="id_komoditas" required onchange="cekHarga(this)"
                                class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 
                                       focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200">
                            <option value="">-- Pilih --</option>
                            <?php foreach ($komoditas as $k): ?>
                            <option value="<?= $k['id_komoditas'] ?>" <?= ($edit_data && $edit_data['id_komoditas'] == $k['id_komoditas']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['nama_komoditas']) ?> (<?= $k['satuan'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Stok Tersedia <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" step="0.01" required value="<?= $edit_data['stok'] ?? '' ?>"
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400 
                                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Produk</label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all duration-200" onchange="previewImage(this, 'preview_foto')">
                        <?php if ($edit_data && $edit_data['foto']): ?>
                        <img id="preview_foto" src="../<?= $edit_data['foto'] ?>" class="mt-2 h-20 w-20 object-cover rounded-lg border border-slate-200">
                        <?php else: ?>
                        <img id="preview_foto" class="mt-2 h-20 w-20 object-cover rounded-lg border border-slate-200 hidden">
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Harga Jual (Rp)
                            <span class="text-xs font-normal text-slate-400">- ditetapkan admin dengan Dynamic Pricing</span>
                        </label>
                        <input type="text" id="harga_jual" readonly
                            value="<?= $edit_data ? number_format($edit_data['harga_jual'], 0, ',', '.') : '' ?>"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-semibold text-indigo-700 placeholder:text-slate-400 cursor-not-allowed"
                               placeholder="Pilih komoditas terlebih dahulu">
                        <p id="info_harga" class="text-xs text-slate-400 mt-1.5"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" placeholder="Kualitas produk, waktu panen, dll."
                                  class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400 
                                         focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 focus:ring-offset-1 outline-none transition-all duration-200"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="simpan"
                            class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 text-white py-2.5 rounded-full text-sm font-bold 
                                   shadow-button hover:-translate-y-0.5 hover:shadow-[0_6px_20px_0_rgba(79,70,229,0.35)] transition-all duration-200">
                        <i class="fas fa-save"></i> <?= $edit_data ? 'Perbarui' : 'Simpan' ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="md:col-span-2 bg-white rounded-xl border border-slate-100 overflow-hidden shadow-[0_4px_20px_-2px_rgba(79,70,229,0.06)]">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fas fa-box text-indigo-600 text-sm"></i>
                <h2 class="font-semibold text-slate-900">Produk Saya</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                        <tr><th class="text-left px-6 py-3 font-semibold">Foto</th><th class="text-left px-6 py-3 font-semibold">Komoditas</th><th class="text-left px-6 py-3 font-semibold">Stok</th><th class="text-left px-6 py-3 font-semibold">Harga Jual</th><th class="text-left px-6 py-3 font-semibold">Rentang Min-Max</th><th class="text-left px-6 py-3 font-semibold">Status</th><th class="text-left px-6 py-3 font-semibold">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($produk)): ?>
                            <tr><td colspan="7" class="px-6 py-8 text-center text-slate-400">Belum ada produk. Tambah produk pertama Anda!</td></tr>
                        <?php else: ?>
                            <?php foreach ($produk as $p): 
                                $img_produk = !empty($p['foto']) ? $p['foto'] : (!empty($p['gambar_komoditas']) ? $p['gambar_komoditas'] : null);
                            ?>
                            <tr class="hover:bg-slate-50 transition-colors duration-150">
                                <td class="px-6 py-3">
                                    <?php if ($img_produk): ?>
                                    <img src="../<?= ltrim($img_produk, '/') ?>" class="h-12 w-12 object-cover rounded-lg border border-slate-200" alt="<?= htmlspecialchars($p['nama_komoditas']) ?>">
                                    <?php else: ?>
                                    <div class="h-12 w-12 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400"><i class="fas fa-seedling"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-3 font-medium text-slate-900"><?= htmlspecialchars($p['nama_komoditas']) ?></td>
                                <td class="px-6 py-3 text-slate-600"><?= $p['stok'] ?> <?= $p['satuan'] ?></td>
                                <td class="px-6 py-3 font-semibold text-indigo-600">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                <td class="px-6 py-3 text-slate-500">
                                    <?= ($p['harga_min'] && $p['harga_max']) ? 'Rp ' . number_format($p['harga_min'], 0, ',', '.') . ' - Rp ' . number_format($p['harga_max'], 0, ',', '.') : '-' ?>
                                </td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold <?= $p['status'] == 'tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $p['status'] == 'tersedia' ? 'bg-emerald-500' : 'bg-red-500' ?>"></span>
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-3">
                                    <a href="?edit=<?= $p['id_produk'] ?>" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium mr-3 transition-colors"><i class="fas fa-pen-to-square"></i></a>
                                    <a href="?hapus=<?= $p['id_produk'] ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600 hover:text-red-700 text-sm font-medium transition-colors"><i class="fas fa-trash-can"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function formatRupiah(input) {
    let val = input.value.replace(/[^0-9]/g, '');
    if (val) input.value = new Intl.NumberFormat('id-ID').format(val);
}

function cekHarga(select) {
    const id = select.value;
    const info = document.getElementById('info_harga');
    const hargaInput = document.getElementById('harga_jual');
    if (!id) { info.textContent = ''; return; }

    fetch('../api/harga.php?id_komoditas=' + id)
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            const harga = d.harga;
            hargaInput.value = new Intl.NumberFormat('id-ID').format(harga.harga_rekomendasi);
            info.innerHTML = 'Harga yang ditetapkan admin: <strong>Rp ' + new Intl.NumberFormat('id-ID').format(harga.harga_rekomendasi) + '</strong> (Rentang pasar: Rp ' + new Intl.NumberFormat('id-ID').format(harga.harga_min) + ' - Rp ' + new Intl.NumberFormat('id-ID').format(harga.harga_max) + ')';
            info.className = 'text-xs mt-1.5 text-slate-500';
        } else {
            info.innerHTML = d.message;
            info.className = 'text-xs mt-1.5 text-red-500';
        }
    })
    .catch(() => { info.innerHTML = 'Gagal memuat data harga'; info.className = 'text-xs mt-1.5 text-red-500'; });
}

<?php if ($edit_data): ?>
document.addEventListener('DOMContentLoaded', function() {
    cekHarga(document.querySelector('[name="id_komoditas"]'));
});
<?php endif; ?>
</script>
</body>
</html>
