<?php
session_start();

// 1. CEK HAK AKSES
if(!isset($_SESSION['status']) || !in_array($_SESSION['role'], ['admin', 'pengelola_laporan'])){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

include '../config/koneksi.php';

// --- PROSES CRUD (HANYA PENGELOLA LAPORAN) ---
if($_SESSION['role'] == 'pengelola_laporan') {
    
    // AJAX UPDATE
    if(isset($_POST['ajax_update_status'])){
        $id = htmlspecialchars($_POST['id_laporan']);
        $status = htmlspecialchars($_POST['status']);
        $update = mysqli_query($koneksi, "UPDATE laporan SET status='$status' WHERE id_laporan='$id'");
        if($update){ echo "success"; } else { echo "error"; }
        exit(); 
    }

    // SIMPAN BALASAN
    if(isset($_POST['kirim_tanggapan'])){
        $id = htmlspecialchars($_POST['id_laporan']);
        $tanggapan = htmlspecialchars($_POST['tanggapan']);
        $id_petugas = $_SESSION['id_user'];
        $q = mysqli_query($koneksi, "UPDATE laporan SET tanggapan='$tanggapan', id_petugas='$id_petugas' WHERE id_laporan='$id'");
        if($q){ header("Location: kelola_laporan.php?pesan=sukses_balas"); }
    }

    // HAPUS
    if(isset($_GET['hapus'])){
        $id = htmlspecialchars($_GET['hapus']);
        $cek = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id_laporan='$id'");
        $data = mysqli_fetch_assoc($cek);
        $file_foto = isset($data['foto']) ? $data['foto'] : (isset($data['foto_bukti']) ? $data['foto_bukti'] : '');
        if(!empty($file_foto) && file_exists("../".$file_foto)){ unlink("../".$file_foto); }
        mysqli_query($koneksi, "DELETE FROM laporan WHERE id_laporan='$id'");
        header("Location: kelola_laporan.php?pesan=sukses_hapus");
        exit();
    }
}

include '../layout/header.php';

// AMBIL DATA
$data_laporan = [];
$query = mysqli_query($koneksi, "SELECT laporan.*, users.nama_lengkap as nama_petugas FROM laporan LEFT JOIN users ON laporan.id_petugas=users.id_user ORDER BY tanggal_lapor DESC");
if (!$query) { die("Query Error: " . mysqli_error($koneksi)); }
while($row = mysqli_fetch_assoc($query)){ $data_laporan[] = $row; }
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
            <p id="toastMsg" class="text-slate-500 dark:text-slate-400 text-sm mt-1">Status laporan diperbarui.</p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-slate-200 dark:border-neutral-800 pb-6">
        <div class="w-full md:w-auto">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Daftar Aduan Masuk</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Pantau saran & komplain untuk peningkatan kualitas gizi.</p>
        </div>
        <a href="cetak_laporan.php" target="_blank" class="w-full md:w-auto bg-slate-800 hover:bg-slate-900 text-white dark:bg-white dark:text-black px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-slate-500/20"><i class="bi bi-printer-fill"></i> Cetak PDF</a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:hidden">
        <?php if(empty($data_laporan)): ?>
            <div class="text-center py-10 text-slate-400 italic bg-white dark:bg-neutral-900 rounded-lg border border-slate-200 dark:border-neutral-800">Belum ada laporan masuk.</div>
        <?php else: ?>
            <?php foreach($data_laporan as $row): 
                $st = strtolower($row['status']);
                $foto_db = isset($row['foto']) ? $row['foto'] : (isset($row['foto_bukti']) ? $row['foto_bukti'] : '');
                $foto_path = "../" . $foto_db;
                $jenis = strtolower($row['jenis_laporan'] ?? 'saran');
                $jenis_class = ($jenis == 'komplain' || $jenis == 'keluhan') ? 'text-red-600' : 'text-blue-600';
                
                // STATUS BADGE COLOR LOGIC
                $st_bg = "";
                if($st == 'pending') $st_bg = "text-amber-500";
                elseif($st == 'disetujui' || $st == 'selesai') $st_bg = "text-emerald-500";
                elseif($st == 'ditolak') $st_bg = "text-red-500";
            ?>
            <div class="bg-white dark:bg-neutral-900 rounded-lg border border-slate-200 dark:border-neutral-800 p-5 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-bold text-slate-800 dark:text-white"><?php echo $row['nama_pelapor']; ?></h4>
                        <span class="text-xs text-slate-400 font-mono"><?php echo date('d M Y, H:i', strtotime($row['tanggal_lapor'])); ?></span>
                    </div>
                    <?php if($_SESSION['role'] != 'pengelola_laporan'): ?>
                        <span class="text-xs font-bold uppercase <?php echo $st_bg; ?>"><?php echo $row['status']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <span class="text-xs font-extrabold uppercase <?php echo $jenis_class; ?> tracking-wider mb-1 block"><?php echo $row['jenis_laporan'] ?? 'Saran'; ?></span>
                    <p class="text-sm text-slate-600 dark:text-slate-300 italic bg-slate-50 dark:bg-neutral-800/50 p-3 rounded-lg border border-slate-100 dark:border-neutral-700">"<?php echo nl2br($row['isi_laporan']); ?>"</p>
                    <?php if(!empty($row['tanggapan'])): ?>
                    <div class="mt-2 pl-3 border-l-2 border-emerald-500"><span class="text-[10px] font-bold text-emerald-600 block mb-1 uppercase">Balasan Petugas:</span><p class="text-xs text-slate-600 dark:text-slate-400"><?php echo $row['tanggapan']; ?></p></div>
                    <?php endif; ?>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-neutral-800">
                    <div class="flex items-center gap-2">
                        <?php if(!empty($foto_db)): ?>
                            <button onclick="lihatFoto('<?php echo $foto_path; ?>')" class="text-xs font-bold text-blue-600 flex items-center gap-1 hover:underline"><i class="bi bi-eye"></i> Bukti</button>
                        <?php else: ?>
                            <span class="text-xs text-slate-400 italic">Tanpa Foto</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-2">
                        <?php if($_SESSION['role'] == 'pengelola_laporan'): ?>
                            <button onclick='openModalBalas(<?php echo $row["id_laporan"]; ?>, <?php echo json_encode($row["tanggapan"] ?? ""); ?>)' class="p-2 text-slate-400 hover:text-blue-600 transition flex items-center justify-center"><i class="bi bi-chat-left-text text-lg"></i></button>
                            <div class="relative">
                                <select onchange="updateStatusLaporan(this, '<?php echo $row['id_laporan']; ?>')" class="appearance-none pl-3 pr-8 py-2 bg-white dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 rounded-lg text-xs font-bold uppercase cursor-pointer text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-100 shadow-sm transition">
                                    <option value="pending" <?php if($st=='pending') echo 'selected'; ?>>Pending</option>
                                    <option value="disetujui" <?php if($st=='disetujui'||$st=='selesai') echo 'selected'; ?>>Selesai</option>
                                    <option value="ditolak" <?php if($st=='ditolak') echo 'selected'; ?>>Ditolak</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-400"><i class="bi bi-chevron-down text-[10px]"></i></div>
                            </div>
                            <a href="kelola_laporan.php?hapus=<?php echo $row['id_laporan']; ?>" onclick="return confirm('Hapus permanen?')" class="p-2 text-slate-400 hover:text-red-600 transition flex items-center justify-center"><i class="bi bi-trash text-lg"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="hidden md:block bg-white dark:bg-neutral-900 rounded-lg shadow-sm border border-slate-200 dark:border-neutral-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                <thead class="bg-slate-50 dark:bg-neutral-800 border-b border-slate-200 dark:border-neutral-700 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-6 py-4 w-32">Tanggal</th>
                        <th class="px-6 py-4 w-48">Pelapor</th>
                        <th class="px-6 py-4 w-32">Kategori</th>
                        <th class="px-6 py-4">Detail Laporan</th>
                        <th class="px-6 py-4 text-center w-24">Bukti</th>
                        <th class="px-6 py-4 text-center w-48">Status</th>
                        <?php if($_SESSION['role'] == 'pengelola_laporan'): ?>
                        <th class="px-6 py-4 text-right w-32">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-neutral-800">
                    <?php if(empty($data_laporan)): ?>
                        <tr><td colspan="7" class="text-center py-12 text-slate-400 italic">Belum ada laporan masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach($data_laporan as $row): 
                            $st = strtolower($row['status']);
                            $foto_db = isset($row['foto']) ? $row['foto'] : (isset($row['foto_bukti']) ? $row['foto_bukti'] : '');
                            $foto_path = "../" . $foto_db;
                            $jenis = strtolower($row['jenis_laporan'] ?? 'saran');
                            $jenis_class = ($jenis == 'komplain' || $jenis == 'keluhan') ? 'text-red-600' : 'text-blue-600';
                            
                            // STATUS BADGE COLOR LOGIC (ADMIN VIEW)
                            $st_class = "text-slate-500";
                            if($st == 'pending') $st_class = "text-amber-600 font-bold";
                            elseif($st == 'disetujui' || $st == 'selesai') $st_class = "text-emerald-600 font-bold";
                            elseif($st == 'ditolak') $st_class = "text-red-600 font-bold";
                        ?>
                        <tr class="hover:bg-slate-50 dark:hover:bg-neutral-800/50 transition">
                            <td class="px-6 py-4 align-top whitespace-nowrap">
                                <span class="font-bold text-slate-800 dark:text-white block"><?php echo date('d M Y', strtotime($row['tanggal_lapor'])); ?></span>
                                <span class="text-xs text-slate-400 font-mono"><?php echo date('H:i', strtotime($row['tanggal_lapor'])); ?></span>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <div class="font-bold text-slate-800 dark:text-white text-sm"><?php echo $row['nama_pelapor']; ?></div>
                                <div class="text-xs text-slate-500 mt-0.5 font-mono"><?php echo $row['kontak_pelapor']; ?></div>
                            </td>
                            <td class="px-6 py-4 align-top"><span class="text-xs font-extrabold uppercase <?php echo $jenis_class; ?>"><?php echo $row['jenis_laporan'] ?? 'Saran'; ?></span></td>
                            <td class="px-6 py-4 align-top">
                                <div class="font-bold text-slate-800 dark:text-white text-xs uppercase mb-1"><?php echo $row['judul_laporan']; ?></div>
                                <p class="text-slate-600 dark:text-slate-300 italic text-xs leading-relaxed">"<?php echo nl2br($row['isi_laporan']); ?>"</p>
                                <?php if(!empty($row['tanggapan'])): ?>
                                <div class="mt-2 p-2 bg-slate-50 dark:bg-neutral-800 border border-slate-100 dark:border-neutral-700 rounded-lg">
                                    <div class="text-[10px] font-bold text-emerald-600 uppercase mb-1 flex items-center gap-1"><i class="bi bi-check-all"></i> Dibalas oleh: <?php echo $row['nama_petugas'] ?? 'Petugas'; ?></div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300"><?php echo $row['tanggapan']; ?></p>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 align-top text-center">
                                <?php if(!empty($foto_db)): ?>
                                    <div class="relative group w-10 h-10 mx-auto cursor-pointer" onclick="lihatFoto('<?php echo $foto_path; ?>')">
                                        <img src="<?php echo $foto_path; ?>" class="w-full h-full object-cover rounded-lg border border-slate-200 bg-slate-50">
                                        <div class="absolute inset-0 bg-black/50 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-200"><i class="bi bi-eye-fill text-white"></i></div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-slate-300 italic">No Img</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 align-top text-center">
                                <?php if($_SESSION['role'] == 'pengelola_laporan'): ?>
                                    <div class="relative inline-block w-full">
                                        <select onchange="updateStatusLaporan(this, '<?php echo $row['id_laporan']; ?>')" class="w-full appearance-none pl-3 pr-8 py-2 bg-white dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 hover:border-slate-300 rounded-lg text-xs font-bold uppercase cursor-pointer text-slate-600 dark:text-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-100 transition shadow-sm">
                                            <option value="pending" <?php if($st=='pending') echo 'selected'; ?>>Pending</option>
                                            <option value="disetujui" <?php if($st=='disetujui'||$st=='selesai') echo 'selected'; ?>>Selesai</option>
                                            <option value="ditolak" <?php if($st=='ditolak') echo 'selected'; ?>>Ditolak</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400"><i class="bi bi-chevron-down text-[10px]"></i></div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs font-extrabold uppercase <?php echo $st_class; ?>"><?php echo $st; ?></span>
                                <?php endif; ?>
                            </td>
                            <?php if($_SESSION['role'] == 'pengelola_laporan'): ?>
                            <td class="px-6 py-4 align-top text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button onclick='openModalBalas(<?php echo $row["id_laporan"]; ?>, <?php echo json_encode($row["tanggapan"] ?? ""); ?>)' class="w-8 h-8 rounded-lg text-slate-400 hover:text-blue-600 transition flex items-center justify-center" title="Balas"><i class="bi bi-chat-left-text-fill"></i></button>
                                    <a href="kelola_laporan.php?hapus=<?php echo $row['id_laporan']; ?>" onclick="return confirm('Hapus permanen?')" class="w-8 h-8 rounded-lg text-slate-400 hover:text-red-600 transition flex items-center justify-center" title="Hapus"><i class="bi bi-trash-fill"></i></a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalBalas" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="document.getElementById('modalBalas').classList.add('hidden')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-4 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Berikan Tanggapan</h3>
            </div>
            <form action="" method="POST" class="p-6">
                <input type="hidden" name="id_laporan" id="balas_id">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Isi Balasan</label>
                    <textarea name="tanggapan" id="balas_text" rows="5" class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 transition" placeholder="Tulis balasan untuk pelapor..."></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalBalas').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="kirim_tanggapan" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition">Kirim Balasan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalFoto" class="fixed inset-0 z-[100] hidden" role="dialog">
    <div class="fixed inset-0 bg-black/90 backdrop-blur-sm transition-opacity" onclick="tutupFoto()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4 pointer-events-none">
        <div class="relative max-w-4xl w-full h-auto flex items-center justify-center pointer-events-auto">
            <button onclick="tutupFoto()" class="absolute -top-12 right-0 w-10 h-10 bg-white/10 hover:bg-white/20 text-white rounded-full flex items-center justify-center transition backdrop-blur-sm"><i class="bi bi-x-lg"></i></button>
            <img id="imgPreview" src="" class="max-w-full max-h-[80vh] rounded-lg shadow-2xl">
        </div>
    </div>
</div>

<script>
    function updateStatusLaporan(el, idLaporan) {
        const val = el.value; const text = el.options[el.selectedIndex].text; el.style.opacity = '0.5'; el.disabled = true;
        const formData = new FormData(); formData.append('ajax_update_status', '1'); formData.append('id_laporan', idLaporan); formData.append('status', val);
        fetch('kelola_laporan.php', { method: 'POST', body: formData }).then(res => res.text()).then(data => { el.style.opacity = '1'; el.disabled = false; if(data.trim() === 'success') { showToast("Status Diubah: " + text, false); } else { showToast("Gagal update status!", true); } }).catch(err => { el.style.opacity = '1'; el.disabled = false; showToast("Error koneksi", true); });
    }
    function showToast(msg, isError) {
        const toast = document.getElementById('toast'); const message = document.getElementById('toastMsg'); const title = document.getElementById('toastTitle'); const iconBox = document.getElementById('toastIconBox'); const icon = document.getElementById('toastIcon');
        message.innerText = msg;
        if(isError) { title.innerText = "Gagal!"; iconBox.className = "w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0"; icon.className = "bi bi-x-lg text-2xl text-red-600 dark:text-red-400"; } else { title.innerText = "Berhasil!"; iconBox.className = "w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0"; icon.className = "bi bi-check-lg text-2xl text-emerald-600 dark:text-emerald-400"; }
        toast.classList.remove('-translate-y-32', 'opacity-0'); toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => { toast.classList.remove('translate-y-0', 'opacity-100'); toast.classList.add('-translate-y-32', 'opacity-0'); }, 2500);
    }
    function lihatFoto(src) { document.getElementById('imgPreview').src = src; document.getElementById('modalFoto').classList.remove('hidden'); }
    function tutupFoto() { document.getElementById('modalFoto').classList.add('hidden'); }
    function openModalBalas(id, text) { document.getElementById('balas_id').value = id; document.getElementById('balas_text').value = text; document.getElementById('modalBalas').classList.remove('hidden'); }
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include '../layout/footer.php'; ?>