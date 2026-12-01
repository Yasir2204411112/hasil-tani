<?php
require_once '../includes/auth_check.php';
cekRole('admin');
require_once '../config/database.php';

$msg = '';
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id != $_SESSION['user']['id_user']) {
        query("DELETE FROM users WHERE id_user = $id");
        $msg = 'User berhasil dihapus';
    } else {
        $msg = 'Tidak bisa menghapus akun sendiri';
    }
}

$users = getRows("SELECT * FROM users ORDER BY created_at DESC");
$title = 'Kelola Pengguna — HasilTani Bupon';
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
            <h1 class="text-xl sm:text-2xl font-bold font-display text-white">Kelola Data Pengguna</h1>
            <p class="text-xs text-brand-200/80 mt-0.5">Daftar akun petani, pembeli, dan petugas sistem</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-grid-2 text-xs"></i> <span>Dashboard</span>
            </a>
            <a href="manage_harga.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-chart-line text-xs text-emerald-300"></i> <span>Harga Acuan</span>
            </a>
            <a href="manage_komoditas.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-lg text-xs font-semibold backdrop-blur-md transition-all">
                <i class="fas fa-seedling text-xs text-emerald-300"></i> <span>Komoditas</span>
            </a>
            <a href="manage_users.php" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold shadow-subtle transition-all">
                <i class="fas fa-users text-xs"></i> <span>Pengguna</span>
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

    <div class="bg-white rounded-xl border border-ink-border overflow-hidden shadow-subtle mb-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-sand-100/50 border-b border-ink-border font-bold text-ink-muted uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-5">Nama Lengkap</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">No. HP</th>
                        <th class="py-3 px-4">Alamat</th>
                        <th class="py-3 px-4">Tanggal Daftar</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-border">
                    <?php foreach ($users as $u): ?>
                    <tr class="hover:bg-sand-50/40">
                        <td class="py-3.5 px-5 font-semibold text-ink"><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                        <td class="py-3.5 px-4 font-mono text-ink-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block text-[10px] font-bold px-2 py-0.5 border rounded uppercase
                                <?= match($u['role']) {
                                    'admin' => 'bg-amber-50 text-amber-800 border-amber-200',
                                    'petani' => 'bg-brand-50 text-brand-800 border-brand-200',
                                    default => 'bg-slate-100 text-slate-800 border-slate-200'
                                } ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-ink-muted"><?= htmlspecialchars($u['no_hp'] ?? '-') ?></td>
                        <td class="py-3.5 px-4 text-ink-muted max-w-xs truncate"><?= htmlspecialchars($u['alamat'] ?? '-') ?></td>
                        <td class="py-3.5 px-4 text-ink-subtle"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td class="py-3.5 px-4 text-right">
                            <?php if ($u['id_user'] != $_SESSION['user']['id_user']): ?>
                                <a href="?hapus=<?= $u['id_user'] ?>" onclick="return confirm('Yakin hapus user ini?')" 
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash text-[10px]"></i> Hapus
                                </a>
                            <?php else: ?>
                                <span class="text-ink-subtle text-[11px] italic">Akun aktif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
