<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    $redirect = match($role) {
        'admin' => 'admin/dashboard.php',
        'petani' => 'petani/dashboard.php',
        default => 'pembeli/dashboard.php'
    };
    header("Location: $redirect");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = escape($_POST['email']);
    $password = $_POST['password'];

    $user = getRow("SELECT * FROM users WHERE email = '$email'");

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        $role = $user['role'];
        $redirect = match($role) {
            'admin' => 'admin/dashboard.php',
            'petani' => 'petani/dashboard.php',
            default => 'pembeli/dashboard.php'
        };
        header("Location: $redirect");
        exit;
    } else {
        $error = 'Email atau password salah!';
    }
}

$title = 'Masuk Portal — HasilTani Kecamatan Bupon';
include 'includes/header.php';
?>

<div class="min-h-[80vh] flex items-center justify-center px-4 py-12 relative overflow-hidden bg-brand-950">
    <!-- Unsplash Subtle Harvest/Paddy Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=1920&q=80" 
             alt="Pertanian" 
             class="w-full h-full object-cover object-center opacity-25 brightness-75">
        <div class="absolute inset-0 bg-brand-950/80 backdrop-blur-[2px]"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white border border-ink-border rounded-xl p-8 shadow-elevated">
            
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-ink-border">
                <img src="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>" 
                     alt="Kabupaten Luwu" 
                     class="h-10 w-auto object-contain"
                     onerror="this.style.display='none'">
                <div>
                    <h2 class="text-xl font-bold text-ink font-display">Masuk ke Sistem</h2>
                    <p class="text-xs text-ink-muted">Akses portal petani, pembeli, dan pengawas</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="flex items-center gap-2.5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-5 text-xs">
                    <i class="fas fa-circle-exclamation text-red-500"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted mb-1.5">Alamat Email</label>
                    <input type="email" name="email" required
                           class="w-full px-3.5 py-2.5 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                  placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink-muted">Kata Sandi</label>
                    </div>
                    <input type="password" name="password" required
                           class="w-full px-3.5 py-2.5 bg-white border border-ink-border rounded-lg text-sm text-ink 
                                  placeholder:text-ink-subtle focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition-colors"
                           placeholder="••••••••">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-brand-700 hover:bg-brand-800 text-white py-2.5 rounded-lg text-sm font-semibold 
                                   shadow-subtle transition-all duration-150 active:scale-[0.98]">
                        <i class="fas fa-arrow-right-to-bracket text-xs"></i>
                        <span>Masuk ke Akun</span>
                    </button>
                </div>
            </form>

            <div class="text-center mt-6 pt-5 border-t border-ink-border">
                <p class="text-xs text-ink-muted">
                    Belum memiliki akun terdaftar?
                    <a href="register.php" class="font-bold text-brand-700 hover:text-brand-800">Daftar sekarang</a>
                </p>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
