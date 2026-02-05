<?php
// LOGIKA PATH OTOMATIS
$in_subfolder_footer = false;
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) {
    $in_subfolder_footer = true;
}
$prefix = $in_subfolder_footer ? "../" : "";
?>

    </main> 
    
    <footer class="relative bg-white dark:bg-neutral-900 text-slate-600 dark:text-slate-400 py-20 mt-24 border-t border-slate-200 dark:border-neutral-800 font-sans overflow-hidden transition-colors duration-500">
        
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
            <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-emerald-400/10 rounded-full blur-[100px] animate-pulse-slow"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-400/10 rounded-full blur-[100px] animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                
                <div class="md:col-span-2 reveal-element" style="transition-delay: 100ms;">
                    <div class="flex items-center gap-4 mb-6 group">
                        <div class="relative">
                            <div class="absolute inset-0 bg-emerald-500 blur-lg opacity-20 rounded-full group-hover:opacity-40 transition duration-500"></div>
                            <img src="<?php echo $prefix; ?>assets/img/logo BGNN.png" 
                                 alt="Logo BGNN" 
                                 class="h-14 w-auto object-contain relative z-10 animate-float"> 
                        </div>
                        
                        <div class="flex flex-col">
                            <span class="font-black text-3xl text-slate-800 dark:text-white leading-none tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-slate-800 to-slate-500 dark:from-white dark:to-slate-400">
                                SPPG
                            </span>
                            <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-[0.2em] mt-1">
                                Dapur Banyumanik
                            </span>
                        </div>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed max-w-sm hover:text-slate-700 dark:hover:text-slate-300 transition duration-300">
                        Platform digital pelayanan pemenuhan gizi yang transparan, tepat sasaran, dan higienis demi masa depan generasi cerdas Banyumanik.
                    </p>
                </div>

                <div class="reveal-element" style="transition-delay: 200ms;">
                    <h6 class="font-bold text-slate-900 dark:text-white mb-6 uppercase text-xs tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Hubungi Kami
                    </h6>
                    <ul class="space-y-4 text-sm">
                        <li class="group flex items-start gap-3 transition hover:translate-x-1 duration-300">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition">
                                <i class="bi bi-geo-alt-fill text-xs"></i>
                            </div>
                            <span class="text-slate-500 dark:text-slate-400 pt-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
                                Jl. Karangrejo Raya No. 12, Banyumanik.
                            </span>
                        </li>
                        <li class="group flex items-center gap-3 transition hover:translate-x-1 duration-300">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition">
                                <i class="bi bi-envelope-fill text-xs"></i>
                            </div>
                            <span class="text-slate-500 dark:text-slate-400 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
                                admin@sppg.id
                            </span>
                        </li>
                        <li class="group flex items-center gap-3 transition hover:translate-x-1 duration-300">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition">
                                <i class="bi bi-telephone-fill text-xs"></i>
                            </div>
                            <span class="text-slate-500 dark:text-slate-400 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
                                (024) 7654-3210
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="reveal-element" style="transition-delay: 300ms;">
                    <h6 class="font-bold text-slate-900 dark:text-white mb-6 uppercase text-xs tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span> Jam Kerja
                    </h6>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-400">
                        <li class="flex justify-between items-center pb-2 border-b border-dashed border-slate-200 dark:border-neutral-800">
                            <span>Senin - Jumat</span>
                            <span class="bg-slate-100 dark:bg-neutral-800 px-2 py-1 rounded text-xs font-bold text-slate-700 dark:text-slate-300">04:00 - 14:00</span>
                        </li>
                        <li class="flex justify-between items-center pb-2 border-b border-dashed border-slate-200 dark:border-neutral-800">
                            <span>Sabtu</span>
                            <span class="bg-slate-100 dark:bg-neutral-800 px-2 py-1 rounded text-xs font-bold text-slate-700 dark:text-slate-300">04:00 - 12:00</span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span>Minggu</span>
                            <span class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-2 py-1 rounded text-xs font-bold">Libur</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-slate-100 dark:border-neutral-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-6 reveal-element" style="transition-delay: 400ms;">
                <p class="text-xs font-medium text-slate-400 dark:text-slate-600">
                    &copy; <?php echo date('Y'); ?> Tim SPPG Banyumanik. <span class="hidden md:inline"></span>
                </p>
                
                <div class="flex gap-4">
                    <a href="#" class="group relative w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 dark:bg-neutral-800 text-slate-500 transition-all hover:bg-gradient-to-tr hover:from-purple-500 hover:to-pink-500 hover:text-white hover:shadow-lg hover:-translate-y-1">
                        <i class="bi bi-instagram text-lg"></i>
                    </a>
                    <a href="#" class="group relative w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 dark:bg-neutral-800 text-slate-500 transition-all hover:bg-blue-600 hover:text-white hover:shadow-lg hover:-translate-y-1">
                        <i class="bi bi-facebook text-lg"></i>
                    </a>
                    <a href="#" class="group relative w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 dark:bg-neutral-800 text-slate-500 transition-all hover:bg-green-500 hover:text-white hover:shadow-lg hover:-translate-y-1">
                        <i class="bi bi-whatsapp text-lg"></i>
                    </a>
                </div>
            </div>

        </div>
    </footer>

    <style>
        /* Animasi Floating Logo */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        /* Animasi Scroll Reveal */
        .reveal-element {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
        }
        .reveal-element.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Background Pulse */
        @keyframes pulse-slow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.1); }
        }
        .animate-pulse-slow {
            animation: pulse-slow 6s infinite ease-in-out;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. ANIMASI SCROLL (Tetap Sama)
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) { entry.target.classList.add('active'); }
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal-element').forEach(el => observer.observe(el));
        });

        // 2. CONFIG SWEETALERT DARK MODE
        // Fungsi untuk cek mode gelap
        function isDarkMode() {
            return document.documentElement.classList.contains('dark');
        }

        // Setting warna dinamis
        const getSwalConfig = () => {
            const dark = isDarkMode();
            return {
                background: dark ? '#171717' : '#ffffff', // Hitam Neutral-900 vs Putih
                color: dark ? '#f1f5f9' : '#334155',      // Teks Putih vs Slate-700
                confirmButtonColor: '#10b981',            // Emerald
                cancelButtonColor: dark ? '#3f3f46' : '#64748b' // Abu gelap vs Abu terang
            };
        };

        // 3. LOGIC NOTIFIKASI
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');

        if(pesan){
            // Bersihkan URL
            window.history.replaceState({}, document.title, window.location.pathname);
            
            // Ambil config warna
            const config = getSwalConfig();

            let title = 'Berhasil!', icon = 'success', text = 'Aksi berhasil dilakukan.';

            if(pesan == 'sukses' || pesan == 'sukses_tambah') { 
                text = 'Data berhasil disimpan.'; 
            } else if(pesan == 'sukses_hapus') { 
                title = 'Terhapus!'; text = 'Data berhasil dihapus permanen.'; 
            } else if(pesan == 'sukses_update') { 
                title = 'Diperbarui!'; text = 'Perubahan data berhasil disimpan.'; 
            } else if(pesan == 'gagal' || pesan == 'gagal_username') { 
                title = 'Gagal!'; icon = 'error'; text = 'Terjadi kesalahan atau data duplikat.'; config.confirmButtonColor = '#ef4444'; 
            } else if(pesan == 'akses_ditolak') { 
                title = 'Ditolak!'; icon = 'warning'; text = 'Anda tidak memiliki akses.'; config.confirmButtonColor = '#f59e0b';
            }

            // Tampilkan Alert
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                background: config.background,
                color: config.color,
                confirmButtonColor: config.confirmButtonColor,
                timer: 3000,
                timerProgressBar: true
            });
        }

        // 4. KONFIRMASI HAPUS (Tombol Delete)
        const tombolHapus = document.querySelectorAll('.btn-hapus, a[href*="hapus"]');
        tombolHapus.forEach(btn => {
            btn.addEventListener('click', function(e){
                if(!this.getAttribute('onclick')){ // Cek biar gak bentrok sama onclick inline
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    const config = getSwalConfig();

                    Swal.fire({
                        title: 'Anda Yakin?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        background: config.background,
                        color: config.color,
                        confirmButtonColor: '#ef4444', // Merah untuk bahaya
                        cancelButtonColor: config.cancelButtonColor,
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) document.location.href = href;
                    })
                }
            });
        });
    </script>
</body>
</html>