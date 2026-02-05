<?php
session_start();

// 1. CEK LOGIN & ROLE
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../login.php?pesan=belum_login"); exit();
}
if($_SESSION['role'] == "user"){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

include '../config/koneksi.php';

// --- HANDLER AJAX UPDATE STATUS ---
if(isset($_POST['ajax_update'])){
    $id = $_POST['id_sekolah'];
    $st = $_POST['status'];
    
    $update = mysqli_query($koneksi, "UPDATE sekolah SET status_pengiriman='$st' WHERE id_sekolah='$id'");
    
    if($update){ echo "success"; } else { echo "error"; }
    exit();
}

include '../layout/header.php'; 

// HITUNG STATISTIK
$jml_menu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM menus"))['t'];
$jml_sekolah = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM sekolah"))['t'];
$jml_petugas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM users WHERE role != 'user'"))['t'];
$jml_laporan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM laporan"))['t'];

$role_display = ucwords(str_replace('_', ' ', $_SESSION['role']));
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-slate-50 dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div id="toast" class="fixed top-28 left-1/2 transform -translate-x-1/2 -translate-y-32 opacity-0 z-[100] transition-all duration-500 pointer-events-none">
    <div class="bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-8 py-5 rounded-2xl shadow-2xl flex items-center gap-5 border border-slate-100 dark:border-slate-700 min-w-[350px]">
        <div id="toastIconBox" class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
            <i id="toastIcon" class="bi bi-check-lg text-2xl text-emerald-600 dark:text-emerald-400"></i>
        </div>
        <div>
            <h4 id="toastTitle" class="font-bold text-lg leading-tight">Berhasil!</h4>
            <p id="toastMsg" class="text-slate-500 dark:text-slate-400 text-sm mt-1">Status pengiriman diperbarui.</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">
    
    <div class="mb-10 border-b border-slate-200 dark:border-neutral-800 pb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 dark:text-white tracking-tight">Dashboard</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm font-medium">
                Halo, <span class="text-emerald-600 dark:text-emerald-400"><?php echo $role_display; ?></span>. Selamat datang kembali.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-neutral-800 flex items-center justify-between group hover:border-emerald-500/50 dark:hover:border-emerald-500 hover:shadow-lg dark:hover:shadow-emerald-500/10 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Menu</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white"><?php echo $jml_menu; ?></h3>
            </div>
            <div class="w-12 h-12 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl group-hover:scale-110 transition duration-300"><i class="bi bi-egg-fried"></i></div>
        </div>

        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-neutral-800 flex items-center justify-between group hover:border-blue-500/50 dark:hover:border-blue-500 hover:shadow-lg dark:hover:shadow-blue-500/10 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Mitra Sekolah</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white"><?php echo $jml_sekolah; ?></h3>
            </div>
            <div class="w-12 h-12 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl group-hover:scale-110 transition duration-300"><i class="bi bi-building"></i></div>
        </div>

        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-neutral-800 flex items-center justify-between group hover:border-purple-500/50 dark:hover:border-purple-500 hover:shadow-lg dark:hover:shadow-purple-500/10 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Petugas</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white"><?php echo $jml_petugas; ?></h3>
            </div>
            <div class="w-12 h-12 rounded-lg bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xl group-hover:scale-110 transition duration-300"><i class="bi bi-people-fill"></i></div>
        </div>

        <div class="bg-white dark:bg-neutral-900 p-6 rounded-xl shadow-sm border border-slate-200 dark:border-neutral-800 flex items-center justify-between group hover:border-amber-500/50 dark:hover:border-amber-500 hover:shadow-lg dark:hover:shadow-amber-500/10 transition-all duration-300">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Laporan Masuk</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-white"><?php echo $jml_laporan; ?></h3>
            </div>
            <div class="w-12 h-12 rounded-lg bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl group-hover:scale-110 transition duration-300"><i class="bi bi-envelope-paper-fill"></i></div>
        </div>
    </div>

    <div class="bg-white dark:bg-neutral-900 rounded-xl shadow-sm border border-slate-200 dark:border-neutral-800 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-neutral-800 bg-slate-50/50 dark:bg-neutral-900 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h3 class="font-bold text-slate-800 dark:text-white">Status Pengiriman Hari Ini</h3>
            <div class="flex gap-3 text-[10px] font-bold uppercase tracking-wide">
                <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400"><span class="w-2 h-2 rounded-full bg-slate-400"></span> Menunggu</div>
                <div class="flex items-center gap-1 text-amber-600 dark:text-amber-400"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Proses</div>
                <div class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Terkirim</div>
            </div>
        </div>

        <?php 
        $data_sekolah = [];
        $q_sekolah = mysqli_query($koneksi, "SELECT * FROM sekolah ORDER BY nama_sekolah ASC");
        while($row = mysqli_fetch_assoc($q_sekolah)) { $data_sekolah[] = $row; }
        
        $consistent_dropdown_class = "bg-white border-2 border-slate-200 text-slate-700 hover:border-slate-300 focus:border-slate-400 focus:ring-4 focus:ring-slate-100 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200 dark:hover:border-slate-600 dark:focus:ring-slate-800";
        ?>

        <div class="block md:hidden">
            <?php if(empty($data_sekolah)): ?>
                <div class="p-8 text-center text-slate-400 text-sm italic">Belum ada data sekolah.</div>
            <?php else: ?>
                <div class="divide-y divide-slate-100 dark:divide-neutral-800">
                <?php foreach($data_sekolah as $s): $st = $s['status_pengiriman'] ?? 'Menunggu'; ?>
                    <div class="p-5">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-slate-800 dark:text-white"><?php echo $s['nama_sekolah']; ?></h4>
                            <span class="text-xs text-slate-400 font-mono"><?php echo $s['kontak_sekolah']; ?></span>
                        </div>
                        <div class="relative w-full">
                            <select onchange="updateStatus(this, '<?php echo $s['id_sekolah']; ?>')" 
                                    class="w-full appearance-none pl-3 pr-8 py-2.5 rounded-lg text-xs font-bold uppercase cursor-pointer outline-none transition shadow-sm <?php echo $consistent_dropdown_class; ?>">
                                <option value="Menunggu" <?php if($st=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                                <option value="Proses" <?php if($st=='Proses') echo 'selected'; ?>>Proses</option>
                                <option value="Terkirim" <?php if($st=='Terkirim') echo 'selected'; ?>>Terkirim</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                <i class="bi bi-chevron-down text-xs"></i>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 truncate"><i class="bi bi-geo-alt mr-1"></i> <?php echo $s['alamat_sekolah']; ?></p>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                <thead class="bg-slate-50 dark:bg-neutral-800 border-b border-slate-200 dark:border-neutral-800 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-6 py-4">Nama Sekolah</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4 w-48">Kontak</th>
                        <th class="px-6 py-4 text-right w-56">Status Pengiriman</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-neutral-800">
                    <?php if(empty($data_sekolah)): ?>
                        <tr><td colspan="4" class="text-center py-8 text-slate-400 italic">Belum ada data sekolah.</td></tr>
                    <?php else: ?>
                        <?php foreach($data_sekolah as $s): $st = $s['status_pengiriman'] ?? 'Menunggu'; ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-neutral-800/50 transition">
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white"><?php echo $s['nama_sekolah']; ?></td>
                            <td class="px-6 py-4 truncate max-w-xs"><?php echo $s['alamat_sekolah']; ?></td>
                            <td class="px-6 py-4 font-mono text-xs"><?php echo $s['kontak_sekolah']; ?></td>
                            <td class="px-6 py-4 text-right">
                                <div class="relative inline-block w-full">
                                    <select onchange="updateStatus(this, '<?php echo $s['id_sekolah']; ?>')" 
                                            class="w-full appearance-none pl-4 pr-9 py-2 rounded-lg font-bold text-[11px] uppercase cursor-pointer outline-none transition shadow-sm <?php echo $consistent_dropdown_class; ?>">
                                        <option value="Menunggu" <?php if($st=='Menunggu') echo 'selected'; ?>>Menunggu</option>
                                        <option value="Proses" <?php if($st=='Proses') echo 'selected'; ?>>Proses</option>
                                        <option value="Terkirim" <?php if($st=='Terkirim') echo 'selected'; ?>>Terkirim</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <i class="bi bi-caret-down-fill text-xs"></i>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    // AJAX UPDATE STATUS
    function updateStatus(el, idSekolah) {
        const val = el.value;
        const text = el.options[el.selectedIndex].text;
        
        // Visual Feedback (Loading)
        el.style.opacity = '0.7';
        el.disabled = true;

        const formData = new FormData();
        formData.append('ajax_update', '1');
        formData.append('id_sekolah', idSekolah);
        formData.append('status', val);

        fetch('index.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            el.style.opacity = '1';
            el.disabled = false;
            
            if(data.trim() === 'success') {
                showToast("Status Diubah: " + text, false);
            } else {
                showToast("Gagal mengubah status!", true);
            }
        })
        .catch(err => {
            console.error(err);
            el.style.opacity = '1';
            el.disabled = false;
            showToast("Error Koneksi", true);
        });
    }

    // FUNGSI TOAST
    function showToast(msg, isError) {
        const toast = document.getElementById('toast');
        const title = document.getElementById('toastTitle');
        const message = document.getElementById('toastMsg');
        const iconBox = document.getElementById('toastIconBox');
        const icon = document.getElementById('toastIcon');

        message.innerText = msg;

        if(isError) {
            title.innerText = "Gagal!";
            iconBox.className = "w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0";
            icon.className = "bi bi-x-lg text-2xl text-red-600 dark:text-red-400";
        } else {
            title.innerText = "Berhasil!";
            iconBox.className = "w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0";
            icon.className = "bi bi-check-lg text-2xl text-emerald-600 dark:text-emerald-400";
        }

        toast.classList.remove('-translate-y-32', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');

        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('-translate-y-32', 'opacity-0');
        }, 2500);
    }

    // Canvas Animation
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d');
    let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; 
    function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; }
    window.addEventListener('resize', resize); resize();
    window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });
    function isDarkMode() { return document.documentElement.classList.contains('dark'); }
    function draw() {
        ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; 
        for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) {
            const dx = mouse.x - x; const dy = mouse.y - y; const dist = Math.sqrt(dx*dx + dy*dy);
            let r = baseRadius; if (dist < hoverRadius) { r = 1 + (3.5 - 1) * (1 - dist / hoverRadius); }
            ctx.beginPath(); ctx.arc(x, y, r, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${dist < hoverRadius ? 0.8 : 0.2})`; ctx.fill();
        }} requestAnimationFrame(draw);
    }
    draw();
</script>

<?php include '../layout/footer.php'; ?>