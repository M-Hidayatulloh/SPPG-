<?php 
include 'config/koneksi.php'; 
include 'layout/header.php'; 

// LOGIKA FILTER TANGGAL
$where = "";
$tgl_awal = "";
$tgl_akhir = "";
$label_hasil = "Menampilkan Semua Arsip Menu";

if(isset($_POST['cari'])){
    $tgl_awal = $_POST['tgl_awal'];
    $tgl_akhir = $_POST['tgl_akhir'];
    
    if(!empty($tgl_awal) && !empty($tgl_akhir)){
        $where = "WHERE tanggal_menu BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        $label_hasil = "Hasil Pencarian: " . date('d M Y', strtotime($tgl_awal)) . " s/d " . date('d M Y', strtotime($tgl_akhir));
    }
}

// QUERY DATA
$query_str = "SELECT * FROM menus $where ORDER BY tanggal_menu DESC";
$menus = mysqli_query($koneksi, $query_str);
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-white dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="pt-32 pb-12 relative overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-gradient-to-b from-emerald-50/50 to-transparent dark:from-emerald-900/10 dark:to-transparent pointer-events-none -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 text-center">
        <span class="text-emerald-600 dark:text-emerald-400 font-bold tracking-widest uppercase text-xs border border-emerald-200 dark:border-emerald-800 px-3 py-1 rounded-full bg-white/50 dark:bg-black/50 backdrop-blur shadow-sm">
            Arsip Dapur
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 dark:text-white mt-4 mb-3">
            Riwayat Menu Sehat
        </h1>
        <p class="text-slate-500 dark:text-slate-400 max-w-2xl mx-auto text-lg">
            Jelajahi koleksi menu bergizi yang telah kami sajikan untuk siswa-siswi Banyumanik.
        </p>
    </div>
</div>

<section class="pb-20 relative z-10">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="bg-white dark:bg-neutral-900 rounded-[2rem] p-6 shadow-xl border border-slate-100 dark:border-neutral-800 mb-12">
            <form action="" method="POST" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="w-full md:w-auto flex-1">
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase mb-2 ml-1">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 text-slate-800 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="w-full md:w-auto flex-1">
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase mb-2 ml-1">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 text-slate-800 dark:text-white outline-none focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" name="cari" class="flex-1 md:flex-none bg-slate-900 dark:bg-white text-white dark:text-black px-6 py-3 rounded-xl font-bold hover:bg-slate-800 dark:hover:bg-slate-200 transition shadow-lg">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="riwayat_menu.php" class="flex-1 md:flex-none px-6 py-3 rounded-xl font-bold bg-slate-100 dark:bg-neutral-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-neutral-700 transition border border-slate-200 dark:border-neutral-700 text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="mb-8 flex items-center gap-3">
            <div class="h-px bg-slate-200 dark:bg-neutral-800 flex-1"></div>
            <span class="text-xs font-bold uppercase text-slate-400 tracking-wider"><?php echo $label_hasil; ?></span>
            <div class="h-px bg-slate-200 dark:bg-neutral-800 flex-1"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if(mysqli_num_rows($menus) > 0){
                while($m = mysqli_fetch_assoc($menus)){
                    // Logika Gambar (URL Cloudinary vs Lokal)
                    $foto_db = $m['foto'];
                    if (filter_var($foto_db, FILTER_VALIDATE_URL)) {
                        $foto = $foto_db;
                    } else {
                        // Di halaman publik (root), akses assets langsung tanpa ../
                        $foto = (!empty($foto_db)) ? $foto_db : "";
                    }

                    // --- PERBAIKAN: DEFINISI VARIABEL GIZI ---
                    $energi  = isset($m['kalori']) ? $m['kalori'] : 0;
                    $protein = isset($m['protein']) ? $m['protein'] : 0;
                    $karbo   = isset($m['karbo']) ? $m['karbo'] : 0;
                    $lemak   = isset($m['lemak']) ? $m['lemak'] : 0;
                    $serat   = isset($m['serat']) ? $m['serat'] : 0;
            ?>
                <div class="group bg-white dark:bg-neutral-900 rounded-[2.5rem] overflow-hidden border border-slate-100 dark:border-neutral-800 shadow-lg hover:shadow-2xl dark:shadow-emerald-900/10 transition-all duration-300 hover:-translate-y-2 flex flex-col h-full">
                    
                    <div class="h-60 overflow-hidden relative shrink-0">
                        <?php if(!empty($foto)): ?>
                            <img src="<?php echo $foto; ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                        <?php else: ?>
                            <div class="w-full h-full bg-slate-100 dark:bg-neutral-800 flex items-center justify-center text-slate-300 dark:text-neutral-600"><i class="bi bi-image text-4xl"></i></div>
                        <?php endif; ?>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-80"></div>
                        
                        <div class="absolute top-4 left-4 bg-white/90 dark:bg-black/80 backdrop-blur-md px-3 py-1.5 rounded-lg text-xs font-bold text-slate-800 dark:text-white shadow-sm border border-white/20">
                            <i class="bi bi-calendar2-week me-1 text-emerald-500"></i> <?php echo date('d M Y', strtotime($m['tanggal_menu'])); ?>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mb-2 leading-tight group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
                            <?php echo $m['nama_menu']; ?>
                        </h3>
                        
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-3 leading-relaxed flex-1">
                            <?php echo $m['deskripsi']; ?>
                        </p>
                        
                        <div class="bg-slate-50 dark:bg-neutral-800 rounded-2xl p-4 border border-slate-100 dark:border-neutral-700">
                            <div class="flex items-center gap-2 mb-3 pb-3 border-b border-slate-200 dark:border-neutral-700">
                                <div class="w-6 h-6 rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 flex items-center justify-center text-xs"><i class="bi bi-lightning-charge-fill"></i></div>
                                <span class="font-bold text-slate-700 dark:text-white text-xs">Energi: <?php echo $energi; ?> Kkal</span>
                            </div>
                            <div class="grid grid-cols-4 gap-1 text-center">
                                <div><span class="block text-[9px] text-slate-400 uppercase font-bold">Prot</span><span class="text-xs font-black text-slate-800 dark:text-white"><?php echo $protein; ?>g</span></div>
                                <div><span class="block text-[9px] text-slate-400 uppercase font-bold">Krb</span><span class="text-xs font-black text-slate-800 dark:text-white"><?php echo $karbo; ?>g</span></div>
                                <div><span class="block text-[9px] text-slate-400 uppercase font-bold">Lmk</span><span class="text-xs font-black text-slate-800 dark:text-white"><?php echo $lemak; ?>g</span></div>
                                <div><span class="block text-[9px] text-slate-400 uppercase font-bold">Srt</span><span class="text-xs font-black text-slate-800 dark:text-white"><?php echo $serat; ?>g</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="col-span-full py-20 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-100 dark:bg-neutral-900 text-slate-300 dark:text-neutral-700 mb-4 border-2 border-dashed border-slate-200 dark:border-neutral-800">
                        <i class="bi bi-journal-x text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-700 dark:text-white mb-1">Menu Tidak Ditemukan</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Coba ubah tanggal pencarian Anda.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<script>
    const canvas = document.getElementById('dotsCanvas');
    const ctx = canvas.getContext('2d');
    let width, height; let mouse = { x: -1000, y: -1000 };
    const spacing = 30; const baseRadius = 1; let hoverRadius = 200; 
    function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; if (width < 768) { hoverRadius = 100; } else { hoverRadius = 200; } }
    window.addEventListener('resize', resize); resize();
    window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });
    window.addEventListener('touchmove', (e) => { if(e.touches.length > 0) { mouse.x = e.touches[0].clientX; mouse.y = e.touches[0].clientY; } });
    function isDarkMode() { return document.documentElement.classList.contains('dark'); }
    function draw() {
        ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; 
        for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) {
            const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy);
            let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); }
            ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill();
        }} requestAnimationFrame(draw);
    }
    draw();
</script>

<?php include 'layout/footer.php'; ?>