<?php
require_once '../includes/auth_check.php';
cekRole('admin');
require_once '../config/database.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $nama = escape($_POST['nama_komoditas']);
    $satuan = escape($_POST['satuan']);
    $deskripsi = escape($_POST['deskripsi']);
    $edit_id = (int)($_POST['edit_id'] ?? 0);

    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed)) {
            $gambar = 'uploads/komoditas/' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], '../' . $gambar);
        }
    }

    if ($edit_id) {
        if ($gambar) {
            $old = getRow("SELECT gambar FROM komoditas WHERE id_komoditas = $edit_id");
            if ($old && $old['gambar'] && file_exists('../' . $old['gambar'])) unlink('../' . $old['gambar']);
            query("UPDATE komoditas SET nama_komoditas='$nama', satuan='$satuan', deskripsi='$deskripsi', gambar='$gambar' WHERE id_komoditas=$edit_id");
        } else {
            query("UPDATE komoditas SET nama_komoditas='$nama', satuan='$satuan', deskripsi='$deskripsi' WHERE id_komoditas=$edit_id");
        }
        $msg = 'Komoditas berhasil diperbarui';
    } else {
        query("INSERT INTO komoditas (nama_komoditas, satuan, deskripsi, gambar) VALUES ('$nama', '$satuan', '$deskripsi', '$gambar')");
        $msg = 'Komoditas berhasil ditambahkan';
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $old = getRow("SELECT gambar FROM komoditas WHERE id_komoditas = $id");
    if ($old && $old['gambar'] && file_exists('../' . $old['gambar'])) unlink('../' . $old['gambar']);
    query("DELETE FROM komoditas WHERE id_komoditas = $id");
    $msg = 'Komoditas berhasil dihapus';
}

$komoditas = getRows("SELECT * FROM komoditas ORDER BY nama_komoditas");

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_data = getRow("SELECT * FROM komoditas WHERE id_komoditas = $edit_id");
}

$title = 'Kelola Komoditas — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Master Data Komoditas</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Daftar jenis hasil bumi lokal Kecamatan Bupon</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="manage_harga.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-chart-line text-xs text-emerald-300"></i> <span>Harga Acuan</span>
            </a>
            <a href="manage_komoditas.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-seedling text-xs"></i> <span>Komoditas</span>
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
        <!-- Form Tambah/Edit -->
        <div class="bg-white rounded-xl border border-ink-border p-6 shadow-subtle h-fit">
            <h2 class="font-bold text-sm text-ink mb-4 flex items-center gap-2">
                <i class="fas fa-<?= $edit_data ? 'pen-to-square' : 'plus-circle' ?> text-brand-700"></i>
                <span><?= $edit_data ? 'Edit Komoditas' : 'Tambah Komoditas' ?></span>
            </h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" value="<?= $edit_data['id_komoditas'] ?? 0 ?>">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Nama Komoditas <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_komoditas" required value="<?= htmlspecialchars($edit_data['nama_komoditas'] ?? '') ?>"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Satuan <span class="text-red-500">*</span></label>
                        <select name="satuan" required
                                class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink focus:border-brand-600 outline-none">
                            <?php foreach (['kg','ikat','butir','sisir','karung','liter'] as $s): ?>
                            <option value="<?= $s ?>" <?= ($edit_data && $edit_data['satuan'] == $s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Gambar</label>
                        <input type="file" name="gambar" accept="image/*"
                               class="w-full text-xs text-ink file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-800 hover:file:bg-brand-100" onchange="previewImage(this, 'preview')">
                        <?php if ($edit_data && $edit_data['gambar']): ?>
                        <img id="preview" src="../<?= $edit_data['gambar'] ?>" class="mt-2 h-16 w-16 object-cover rounded-lg border border-ink-border">
                        <?php else: ?>
                        <img id="preview" class="mt-2 h-16 w-16 object-cover rounded-lg border border-ink-border hidden">
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                                  class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink placeholder:text-ink-subtle focus:border-brand-600 outline-none"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" name="simpan"
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-brand-700 hover:bg-brand-800 text-white py-2.5 rounded-lg text-xs font-bold shadow-subtle transition-all active:scale-[0.98]">
                            <i class="fas fa-save"></i> <?= $edit_data ? 'Perbarui' : 'Simpan' ?>
                        </button>
                        <?php if ($edit_data): ?>
                        <a href="manage_komoditas.php" class="inline-flex items-center justify-center border border-ink-border text-ink py-2.5 px-3.5 rounded-lg text-xs font-semibold hover:bg-sand-50 transition-colors">
                            Batal
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Daftar Komoditas -->
        <div class="md:col-span-2 bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle">
            <div class="px-6 py-4 border-b border-ink-border flex items-center gap-2 bg-sand-50/50">
                <i class="fas fa-list text-brand-700 text-sm"></i>
                <h2 class="font-bold text-sm text-ink">Daftar Komoditas</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-5">Gambar</th>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Satuan</th>
                            <th class="py-3 px-4">Deskripsi</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-border">
                        <?php foreach ($komoditas as $k): ?>
                        <tr class="hover:bg-sand-50/40">
                            <td class="py-3.5 px-5">
                                <?php if ($k['gambar']): ?>
                                <img src="../<?= $k['gambar'] ?>" class="h-10 w-10 object-cover rounded border border-ink-border">
                                <?php else: ?>
                                <div class="h-10 w-10 bg-sand-100 rounded flex items-center justify-center text-brand-700"><i class="fas fa-leaf text-xs"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-ink"><?= htmlspecialchars($k['nama_komoditas']) ?></td>
                            <td class="py-3.5 px-4"><span class="px-2 py-0.5 bg-sand-100 rounded text-[11px] font-mono text-ink"><?= $k['satuan'] ?></span></td>
                            <td class="py-3.5 px-4 text-ink-muted max-w-xs truncate"><?= htmlspecialchars($k['deskripsi'] ?? '-') ?></td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <a href="?edit=<?= $k['id_komoditas'] ?>" class="text-brand-700 hover:text-brand-900 font-semibold"><i class="fas fa-pen-to-square"></i> Edit</a>
                                <a href="?hapus=<?= $k['id_komoditas'] ?>" onclick="return confirm('Yakin hapus?')"
                                   class="text-red-600 hover:text-red-700 font-semibold"><i class="fas fa-trash-can"></i> Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
