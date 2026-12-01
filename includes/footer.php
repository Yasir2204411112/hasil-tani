    </main>

    <!-- Editorial Regional Footer -->
    <footer class="bg-brand-950 text-white/80 border-t border-brand-900">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12 pb-12 border-b border-brand-900/60">

                <!-- Col 1: Government & Entity Context -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="<?= base_url('assets/images/LOGO-LUWU-new.png') ?>" 
                             alt="Logo Kabupaten Luwu" 
                             class="h-10 w-auto object-contain brightness-110"
                             onerror="this.style.display='none'">
                        <div>
                            <span class="font-bold text-lg text-white font-display tracking-tight">HasilTani Bupon</span>
                            <span class="block text-[11px] text-brand-300 font-medium">Inisiatif Digitalisasi Pasar Pertanian</span>
                        </div>
                    </div>
                    <p class="text-sm text-brand-200/70 leading-relaxed max-w-sm">
                        Platform stabilisasi harga komoditas pangan dan kanal penjualan langsung petani lokal Kecamatan Bupon, Kabupaten Luwu, Sulawesi Selatan.
                    </p>
                    <div class="pt-2 flex items-center gap-2 text-[12px] text-brand-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Transparansi Pasar &middot; Anti-Tengkulak &middot; Keadilan Harga</span>
                    </div>
                </div>

                <!-- Col 2: Navigasi Ringkas -->
                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Layanan & Akses</h4>
                    <ul class="space-y-2.5 text-sm text-brand-200/70">
                        <li><a href="<?= base_url('index.php') ?>" class="hover:text-white transition-colors">Beranda Utama</a></li>
                        <li><a href="<?= base_url('pembeli/katalog.php') ?>" class="hover:text-white transition-colors">Katalog Komoditas</a></li>
                        <li><a href="<?= base_url('login.php') ?>" class="hover:text-white transition-colors">Portal Petani & Pembeli</a></li>
                        <li><a href="<?= base_url('register.php') ?>" class="hover:text-white transition-colors">Registrasi Akun Baru</a></li>
                    </ul>
                </div>

                <!-- Col 3: Kantor & Wilayah -->
                <div class="md:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Wilayah Layanan</h4>
                    <p class="text-sm text-brand-200/70 leading-relaxed">
                        Kantor Kecamatan Bupon<br>
                        Kabupaten Luwu, Provinsi Sulawesi Selatan<br>
                        Kode Pos 91993
                    </p>
                    <div class="pt-2 text-xs text-brand-300/80">
                        Pertanyaan teknis & kemitraan kelompok tani dapat dikoordinasikan melalui kantor desa setempat atau admin sistem.
                    </div>
                </div>

            </div>

            <!-- Bottom Legal Strip -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-brand-300/60">
                <p>&copy; <?= date('Y') ?> Pemerintah Kecamatan Bupon &middot; HasilTani Digital. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <span>Sistem Pemantauan Harga Komoditas</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Image Preview Handler -->
    <script>
        function previewImage(input, imgId) {
            const reader = new FileReader();
            reader.onload = function() {
                const img = document.getElementById(imgId || 'preview');
                if (img) {
                    img.src = reader.result;
                    img.classList.remove('hidden');
                }
            };
            if (input.files[0]) reader.readAsDataURL(input.files[0]);
        }
    </script>
</body>
</html>
