<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'HasilTani Digital — Kecamatan Bupon, Luwu' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>">

    <!-- Typography: Plus Jakarta Sans & Newsreader / Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['Space Grotesk', 'Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f2f7f4',
                            100: '#e1ede5',
                            200: '#c5dccc',
                            300: '#9ec3ab',
                            400: '#71a384',
                            500: '#4e8563',
                            600: '#3c6b4e',
                            700: '#315640',
                            800: '#294534',
                            900: '#23392c',
                            950: '#111f17',
                        },
                        sand: {
                            50: '#faf9f6',
                            100: '#f5f2eb',
                            200: '#e9e4d8',
                            300: '#dad2c0',
                            400: '#c5b8a0',
                            500: '#b0a085',
                            800: '#463f35',
                            900: '#2c2720',
                        },
                        ink: {
                            DEFAULT: '#141c18',
                            muted: '#526058',
                            subtle: '#8a9990',
                            border: '#e3e8e5',
                            card: '#ffffff',
                            bg: '#f8faf9',
                        }
                    },
                    boxShadow: {
                        'subtle': '0 1px 2px 0 rgba(20, 28, 24, 0.04), 0 1px 3px 0 rgba(20, 28, 24, 0.03)',
                        'card': '0 4px 20px -2px rgba(20, 28, 24, 0.06)',
                        'elevated': '0 12px 32px -4px rgba(20, 28, 24, 0.08)',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: #f6f8f7;
            color: #141c18;
        }
        h1, h2, h3, .font-heading {
            letter-spacing: -0.025em;
        }
        /* Subtle agricultural grid & texture patterns (Anti-AI Slop, Editorial) */
        .bg-grid-subtle {
            background-image: 
                radial-gradient(circle at 1px 1px, rgba(35, 57, 44, 0.07) 1px, transparent 0);
            background-size: 24px 24px;
        }
        .bg-line-grid {
            background-image: 
                linear-gradient(to right, rgba(20, 28, 24, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(20, 28, 24, 0.035) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .bg-diagonal-stripes {
            background-image: repeating-linear-gradient(
                45deg,
                rgba(35, 57, 44, 0.02) 0,
                rgba(35, 57, 44, 0.02) 1px,
                transparent 0,
                transparent 16px
            );
        }
    </style>
</head>
<body class="bg-[#f6f8f7] bg-grid-subtle text-ink antialiased flex flex-col min-h-screen selection:bg-brand-100 selection:text-brand-900">

    <!-- Top Gov / Regional Header Strip -->
    <div class="bg-brand-950 text-white/80 border-b border-brand-900/50 text-[11px] font-medium tracking-wide">
        <div class="w-full px-4 sm:px-6 lg:px-8 h-8 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Pemerintah Kecamatan Bupon &middot; Kabupaten Luwu</span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-white/60">
                <span>Ekosistem Pangan & Pertanian Terpadu</span>
                <span class="text-white/30">&bull;</span>
                <span class="text-emerald-300">Stabilitas Harga Pasar</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-ink-border/80">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Brand & Logo Identification -->
                <a href="<?= base_url('index.php') ?>" class="flex items-center gap-3.5 group">
                    <img src="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>" 
                         alt="Logo Luwu" 
                         class="h-11 w-auto object-contain transition-transform duration-200 group-hover:scale-105"
                         onerror="this.style.display='none'">
                    
                    <div class="flex flex-col border-l border-ink-border pl-3.5 py-0.5">
                        <div class="flex items-baseline gap-1.5">
                            <span class="font-bold text-xl tracking-tight text-ink font-display">HasilTani</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 bg-brand-50 text-brand-700 border border-brand-200 rounded">Bupon</span>
                        </div>
                        <span class="text-[11px] text-ink-muted font-normal">Pusat Pemasaran & Harga Terbuka</span>
                    </div>
                </a>

                <!-- Nav & User Section -->
                <?php if (isset($_SESSION['user'])): ?>
                    <?php $user = $_SESSION['user']; ?>
                    <div class="flex items-center gap-3 lg:gap-4">
                        
                        <!-- Role Badge -->
                        <?php 
                        $badgeClasses = match($user['role']) {
                            'admin' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'petani' => 'bg-brand-50 text-brand-800 border-brand-200',
                            default => 'bg-slate-100 text-slate-800 border-slate-200'
                        };
                        ?>
                        <div class="hidden md:flex flex-col items-end">
                            <span class="text-sm font-semibold text-ink"><?= htmlspecialchars($user['nama_lengkap']) ?></span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 border rounded <?= $badgeClasses ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </div>

                        <!-- Dashboard Link -->
                        <?php 
                        $dashboard_link = match($user['role']) {
                            'admin' => base_url('admin/dashboard.php'),
                            'petani' => base_url('petani/dashboard.php'),
                            default => base_url('pembeli/dashboard.php')
                        };
                        ?>
                        <a href="<?= $dashboard_link ?>" 
                           class="inline-flex items-center gap-2 px-3.5 py-2 text-sm font-semibold text-brand-800 bg-brand-50/80 hover:bg-brand-100 border border-brand-200 rounded-lg transition-colors">
                            <i class="fas fa-grid-2 text-xs"></i>
                            <span>Dashboard</span>
                        </a>

                        <!-- Logout -->
                        <a href="<?= base_url('logout.php') ?>" 
                           class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                            <i class="fas fa-arrow-right-from-bracket text-xs"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </a>
                    </div>

                <?php else: ?>
                    <div class="flex items-center gap-3">
                        <a href="<?= base_url('login.php') ?>" 
                           class="text-sm font-semibold text-ink-muted hover:text-ink px-3.5 py-2 transition-colors">
                            Masuk
                        </a>
                        <a href="<?= base_url('register.php') ?>" 
                           class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-subtle transition-all duration-150 active:scale-[0.98]">
                            <span>Daftar Akun</span>
                            <i class="fas fa-arrow-right text-[10px] text-white/70"></i>
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </header>

    <main class="flex-1">
