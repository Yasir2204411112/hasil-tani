<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = escape($_POST['nama_lengkap']);
    $email = escape($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];
    $role = escape($_POST['role']);
    $alamat = escape($_POST['alamat']);
    $no_hp = escape($_POST['no_hp']);

    if ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sesuai';
    } elseif (!in_array($role, ['petani', 'pembeli'])) {
        $error = 'Role tidak valid';
    } else {
        $cek = getRow("SELECT id_user FROM users WHERE email = '$email'");
        if ($cek) {
            $error = 'Email sudah terdaftar';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (nama_lengkap, email, password, role, alamat, no_hp) 
                    VALUES ('$nama', '$email', '$hash', '$role', '$alamat', '$no_hp')";
            if (query($sql)) {
                $success = 'Akun berhasil didaftarkan! Silakan masuk.';
            } else {
                $error = 'Gagal mendaftar: ' . $conn->error;
            }
        }
    }
}

$title = 'Registrasi Akun — HasilTani Bupon';
include 'includes/header.php';
?>

<div class="min-h-[85vh] flex items-center justify-center px-4 py-12 relative overflow-hidden bg-brand-950">
    <!-- Unsplash Subtle Harvest/Paddy Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-25 brightness-75">
        <div class="absolute inset-0 bg-brand-950/80 backdrop-blur-[2px]"></div>
    </div>

    <div class="w-full max-w-xl relative z-10">
        <div class="bg-white border border-ink-border rounded-xl p-8 shadow-elevated">
            
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-ink-border">
                <img src="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>" 
                     alt="Kabupaten Luwu" 
                     class="h-10 w-auto object-contain"
                     onerror="this.style.display='none'">
                <div>
                    <h2 class="text-xl font-bold text-ink font-display">Daftar Akun Baru</h2>
                    <p class="text-xs text-ink-muted">Bergabung dalam ekosistem komoditas Kecamatan Bupon</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="flex items-center gap-2.5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 text-xs">
                    <i class="fas fa-circle-exclamation text-red-500"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg mb-5 text-xs">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-emerald-600"></i>
                        <span><?= htmlspecialchars($success) ?></span>
                    </div>
                    <a href="login.php" class="font-bold underline text-emerald-900">Masuk Sekarang</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" required
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                      placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                               placeholder="Nama lengkap sesuai KTP">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                      placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Kata Sandi <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required minlength="6"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                      placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                               placeholder="Min. 6 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Ulangi Kata Sandi <span class="text-red-500">*</span></label>
                        <input type="password" name="konfirmasi_password" required
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                      placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                               placeholder="Ketik ulang sandi">
                    </div>
                </div>

                <!-- Peran / Role Selection -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-2">Pilih Peran Pengguna <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="border border-ink-border rounded-lg p-3.5 cursor-pointer hover:border-brand-300 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition-all flex items-start gap-3">
                            <input type="radio" name="role" value="petani" class="mt-0.5 text-brand-700 focus:ring-brand-600" required>
                            <div>
                                <span class="block text-sm font-bold text-ink">Petani Produsen</span>
                                <span class="block text-[11px] text-ink-muted mt-0.5">Memasok & menjual hasil panen lokal</span>
                            </div>
                        </label>
                        <label class="border border-ink-border rounded-lg p-3.5 cursor-pointer hover:border-brand-300 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition-all flex items-start gap-3">
                            <input type="radio" name="role" value="pembeli" class="mt-0.5 text-brand-700 focus:ring-brand-600">
                            <div>
                                <span class="block text-sm font-bold text-ink">Pembeli / Pedagang</span>
                                <span class="block text-[11px] text-ink-muted mt-0.5">Membeli komoditas pangan langsung</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Alamat / Dusun / Desa</label>
                        <textarea name="alamat" rows="2"
                                  class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                         placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                                  placeholder="Contoh: Desa Noling, Kec. Bupon"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Nomor WhatsApp / HP</label>
                        <input type="text" name="no_hp"
                               class="w-full px-3.5 py-2 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                      placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                               placeholder="0812xxxxxxxx">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-brand-700 hover:bg-brand-800 text-white py-2.5 rounded-lg text-sm font-semibold 
                                   shadow-subtle transition-all duration-150 active:scale-[0.98]">
                        <i class="fas fa-user-plus text-xs"></i>
                        <span>Selesaikan Pendaftaran</span>
                    </button>
                </div>
            </form>

            <div class="text-center mt-6 pt-5 border-t border-ink-border">
                <p class="text-xs text-ink-muted">
                    Sudah memiliki akun?
                    <a href="login.php" class="font-bold text-brand-700 hover:text-brand-800">Masuk di sini</a>
                </p>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
