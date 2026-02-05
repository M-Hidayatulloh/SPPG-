<?php
session_start();
include '../config/koneksi.php';
include '../layout/header.php';
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-white dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="max-w-2xl mx-auto px-4 pt-32 pb-20 relative z-10">

    <div class="text-center mb-10">
        <span class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4 inline-block shadow-sm backdrop-blur-sm">
            Layanan Masyarakat
        </span>
        <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2 transition-colors duration-300">
            Form Pengaduan
        </h2>
        <p class="text-slate-500 dark:text-slate-400 font-medium transition-colors duration-300">
            Sampaikan saran atau keluhan Anda untuk peningkatan gizi SPPG.
        </p>
    </div>

    <?php if(isset($_GET['tiket'])): ?>
    <div class="bg-emerald-50 dark:bg-emerald-900/20 border-l-4 border-emerald-500 p-6 mb-8 rounded-r-xl shadow-lg animate-fade-in">
        <div class="flex items-start gap-4">
            <div class="p-2 bg-emerald-100 dark:bg-emerald-800 rounded-full text-emerald-600 dark:text-emerald-300">
                <i class="bi bi-check-lg text-xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-emerald-800 dark:text-emerald-400 text-lg">Laporan Berhasil Dikirim!</h4>
                <p class="text-sm text-emerald-700 dark:text-emerald-500 mt-1">Nomor Tiket Anda:</p>
                <div class="mt-2 inline-block bg-white dark:bg-black px-4 py-2 rounded-lg border border-emerald-200 dark:border-emerald-800 font-mono font-bold text-xl tracking-wider text-slate-700 dark:text-white select-all">
                    <?php echo htmlspecialchars($_GET['tiket']); ?>
                </div>
                <p class="text-xs mt-2 text-emerald-600 dark:text-emerald-500 opacity-80">*Simpan nomor ini untuk memantau status laporan.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-neutral-900 rounded-[2.5rem] shadow-xl shadow-slate-200/60 dark:shadow-emerald-900/10 overflow-hidden border border-slate-100 dark:border-neutral-800 p-8 md:p-10 transition-colors duration-300">
        
        <form action="proses_laporan.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            
            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">Jenis Laporan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer relative group">
                        <input type="radio" name="jenis_laporan" value="Saran" class="peer sr-only" checked>
                        <div class="border-2 border-slate-100 dark:border-neutral-700 rounded-2xl p-4 text-center bg-slate-50/50 dark:bg-neutral-800/50 hover:bg-white dark:hover:bg-neutral-800 transition-all 
                            peer-checked:border-emerald-500 dark:peer-checked:border-emerald-500 
                            peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 
                            peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400">
                            <i class="bi bi-lightbulb-fill text-2xl mb-2 block text-emerald-400 group-hover:scale-110 transition-transform"></i>
                            <span class="font-bold text-sm">Saran / Masukan</span>
                        </div>
                    </label>

                    <label class="cursor-pointer relative group">
                        <input type="radio" name="jenis_laporan" value="Komplain" class="peer sr-only">
                        <div class="border-2 border-slate-100 dark:border-neutral-700 rounded-2xl p-4 text-center bg-slate-50/50 dark:bg-neutral-800/50 hover:bg-white dark:hover:bg-neutral-800 transition-all 
                            peer-checked:border-rose-500 dark:peer-checked:border-rose-500 
                            peer-checked:bg-rose-50 dark:peer-checked:bg-rose-900/20 
                            peer-checked:text-rose-700 dark:peer-checked:text-rose-400">
                            <i class="bi bi-exclamation-triangle-fill text-2xl mb-2 block text-rose-400 group-hover:scale-110 transition-transform"></i>
                            <span class="font-bold text-sm">Komplain / Keluhan</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Topik Permasalahan</label>
                <div class="relative">
                    <select name="topik" required class="w-full appearance-none px-4 py-3 rounded-xl bg-slate-50 dark:bg-neutral-800 border-2 border-slate-100 dark:border-neutral-700 focus:bg-white dark:focus:bg-neutral-900 focus:border-emerald-500 dark:focus:border-emerald-500 outline-none transition-all font-medium text-slate-800 dark:text-white cursor-pointer">
                        <option value="">-- Pilih Topik --</option>
                        <option value="Kualitas Makanan">Kualitas Makanan</option>
                        <option value="Keterlambatan">Keterlambatan Distribusi</option>
                        <option value="Porsi Makanan">Porsi Makanan</option>
                        <option value="Kebersihan / Higienitas">Kebersihan / Higienitas</option>
                        <option value="Pelayanan Petugas">Pelayanan Petugas</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">Identitas Pelapor</label>
                <div class="flex gap-4">
                    <label class="cursor-pointer relative group flex-1">
                        <input type="radio" name="pilihan_identitas" value="anonim" class="peer sr-only" onclick="toggleIdentitas(false)" checked>
                        <div class="border-2 border-slate-100 dark:border-neutral-700 rounded-xl p-3 text-center bg-slate-50/50 dark:bg-neutral-800/50 hover:bg-white dark:hover:bg-neutral-800 transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400">
                            <i class="bi bi-person-slash text-lg mb-1 block"></i>
                            <span class="font-bold text-xs uppercase">Anonim</span>
                        </div>
                    </label>
                    <label class="cursor-pointer relative group flex-1">
                        <input type="radio" name="pilihan_identitas" value="beridentitas" class="peer sr-only" onclick="toggleIdentitas(true)">
                        <div class="border-2 border-slate-100 dark:border-neutral-700 rounded-xl p-3 text-center bg-slate-50/50 dark:bg-neutral-800/50 hover:bg-white dark:hover:bg-neutral-800 transition-all peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-900/20 peer-checked:text-emerald-700 dark:peer-checked:text-emerald-400">
                            <i class="bi bi-person-check-fill text-lg mb-1 block"></i>
                            <span class="font-bold text-xs uppercase">Beridentitas</span>
                        </div>
                    </label>
                </div>
            </div>

            <div id="form-identitas" class="hidden mb-6 p-6 bg-slate-50 dark:bg-neutral-800 rounded-2xl border border-slate-200 dark:border-neutral-700 animate-fade-in relative">
                <div class="absolute -top-3 left-6 bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">DATA PELAPOR</div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_pelapor" id="inputNama" 
                            class="w-full px-4 py-2.5 rounded-xl bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-700 focus:border-emerald-500 outline-none text-sm dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kontak (WA/Email)</label>
                        <input type="text" name="kontak_pelapor" id="inputKontak" 
                            class="w-full px-4 py-2.5 rounded-xl bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-700 focus:border-emerald-500 outline-none text-sm dark:text-white">
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Judul Laporan</label>
                <input type="text" name="judul" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-neutral-800 border-2 border-slate-100 dark:border-neutral-700 focus:bg-white dark:focus:bg-neutral-900 focus:border-emerald-500 dark:focus:border-emerald-500 outline-none transition-all font-medium text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-neutral-500" 
                    placeholder="Contoh: Nasi hari ini agak keras">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Detail Kejadian</label>
                <textarea name="isi" rows="4" required 
                    class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-neutral-800 border-2 border-slate-100 dark:border-neutral-700 focus:bg-white dark:focus:bg-neutral-900 focus:border-emerald-500 dark:focus:border-emerald-500 outline-none resize-none text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-neutral-500 transition-all" 
                    placeholder="Jelaskan detail laporan Anda..."></textarea>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                    Bukti Foto (Wajib) <span class="text-red-500">*</span>
                </label>
                <div class="relative group cursor-pointer">
                    <input type="file" name="foto_bukti" id="fotoInput" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10 file:cursor-pointer" accept=".jpg,.jpeg,.png">
                    
                    <div class="border-2 border-dashed border-slate-300 dark:border-neutral-700 rounded-xl p-6 flex flex-col items-center justify-center text-center bg-slate-50 dark:bg-neutral-800/50 transition-all group-hover:border-emerald-500 dark:group-hover:border-emerald-500 group-hover:bg-emerald-50 dark:group-hover:bg-emerald-900/10">
                        <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-neutral-700 text-slate-500 dark:text-slate-300 flex items-center justify-center mb-2 group-hover:bg-white dark:group-hover:bg-neutral-800 group-hover:text-emerald-500 dark:group-hover:text-emerald-400 transition-colors shadow-sm">
                            <i class="bi bi-camera-fill text-lg"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Klik untuk upload foto</p>
                        <p class="text-xs text-slate-400 dark:text-neutral-500 mt-1">Hanya JPG/PNG, Maks. 5MB</p>
                    </div>
                </div>
            </div>

            <button type="submit" name="kirim" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-emerald-500/30 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                <span>Kirim Laporan</span>
                <i class="bi bi-send-fill"></i>
            </button>

        </form>
    </div>
</div>

<script>
    function toggleIdentitas(show) {
        const form = document.getElementById('form-identitas');
        const inputNama = document.getElementById('inputNama');
        const inputKontak = document.getElementById('inputKontak');
        
        if (show) {
            form.classList.remove('hidden');
            inputNama.required = true;
            inputKontak.required = true;
        } else {
            form.classList.add('hidden');
            inputNama.required = false;
            inputKontak.required = false;
            inputNama.value = ''; 
            inputKontak.value = '';
        }
    }

    function validateForm() {
        const fileInput = document.getElementById('fotoInput');
        const file = fileInput.files[0];
        
        if (file) {
            if (file.size > 5242880) { // 5MB
                alert("Maaf, ukuran file terlalu besar! Maksimal 5MB.");
                return false;
            }
            const fileType = file.type;
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validTypes.includes(fileType)) {
                alert("Format file tidak valid. Harap upload file JPG atau PNG.");
                return false;
            }
        }
        return true;
    }

    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; if (width < 768) { hoverRadius = 100; } else { hoverRadius = 200; } } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); window.addEventListener('touchmove', (e) => { if(e.touches.length > 0) { mouse.x = e.touches[0].clientX; mouse.y = e.touches[0].clientY; } }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include '../layout/footer.php'; ?>