<?php
session_start();
include '../config/koneksi.php';

// 1. CEK AKSES
// Admin boleh masuk untuk LIHAT, tapi Pengelola Menu yang boleh EDIT
if(!isset($_SESSION['status']) || !in_array($_SESSION['role'], ['admin', 'pengelola_menu'])){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

// 2. FUNGSI UPLOAD
function uploadFoto($file){
    $target_dir = "../assets/img/menu/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];
    $new_name = date('dmYHis') . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $filename);
    if(move_uploaded_file($tmp_name, $target_dir . $new_name)){ return "assets/img/menu/" . $new_name; }
    return false;
}

// --- PROSES CRUD (HANYA PENGELOLA MENU) ---
if($_SESSION['role'] == 'pengelola_menu') {
    
    // TAMBAH
    if(isset($_POST['tambah'])){
        $nama_menu  = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
        $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
        $id_sekolah = $_POST['id_sekolah'];
        $tanggal    = $_POST['tanggal_menu'];
        $kalori     = $_POST['kalori'];
        $protein    = $_POST['protein'];
        $karbo      = $_POST['karbo'];
        $lemak      = $_POST['lemak'];
        $serat      = $_POST['serat'];
        $id_penginput = $_SESSION['id_user'];

        $foto = "";
        if(!empty($_FILES['foto']['name'])){ $foto = uploadFoto($_FILES['foto']); }

        $q = "INSERT INTO menus (nama_menu, deskripsi, id_sekolah, tanggal_menu, kalori, protein, karbo, lemak, serat, foto, id_penginput) 
              VALUES ('$nama_menu', '$deskripsi', '$id_sekolah', '$tanggal', '$kalori', '$protein', '$karbo', '$lemak', '$serat', '$foto', '$id_penginput')";
        
        if(mysqli_query($koneksi, $q)){ header("Location: kelola_menu.php?pesan=sukses_tambah"); }
    }

    // EDIT
    if(isset($_POST['edit'])){
        $id         = $_POST['id_menu'];
        $nama_menu  = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
        $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
        $id_sekolah = $_POST['id_sekolah'];
        $tanggal    = $_POST['tanggal_menu'];
        $kalori     = $_POST['kalori'];
        $protein    = $_POST['protein'];
        $karbo      = $_POST['karbo'];
        $lemak      = $_POST['lemak'];
        $serat      = $_POST['serat'];

        $q_foto = "";
        if(!empty($_FILES['foto']['name'])){
            $new_foto = uploadFoto($_FILES['foto']);
            if($new_foto){
                $cek = mysqli_query($koneksi, "SELECT foto FROM menus WHERE id_menu='$id'");
                $d = mysqli_fetch_assoc($cek);
                if(!empty($d['foto']) && strpos($d['foto'], 'http') === false && file_exists("../".$d['foto'])){ unlink("../".$d['foto']); }
                $q_foto = ", foto='$new_foto'";
            }
        }

        $q = "UPDATE menus SET nama_menu='$nama_menu', deskripsi='$deskripsi', id_sekolah='$id_sekolah', tanggal_menu='$tanggal',
              kalori='$kalori', protein='$protein', karbo='$karbo', lemak='$lemak', serat='$serat' $q_foto WHERE id_menu='$id'";

        if(mysqli_query($koneksi, $q)){ header("Location: kelola_menu.php?pesan=sukses_edit"); }
    }

    // HAPUS
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        $cek = mysqli_query($koneksi, "SELECT foto FROM menus WHERE id_menu='$id'");
        $d = mysqli_fetch_assoc($cek);
        if(!empty($d['foto']) && strpos($d['foto'], 'http') === false && file_exists("../".$d['foto'])){ unlink("../".$d['foto']); }

        mysqli_query($koneksi, "DELETE FROM menus WHERE id_menu='$id'");
        header("Location: kelola_menu.php?pesan=sukses_hapus");
    }
}

include '../layout/header.php';
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-slate-50 dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-slate-200 dark:border-neutral-800 pb-6">
        <div class="w-full md:w-auto">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Kelola Menu Gizi</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Atur jadwal dan kandungan gizi menu harian.</p>
        </div>
        
        <?php if($_SESSION['role'] == 'pengelola_menu'): ?>
        <button onclick="toggleModal('modalTambah')" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-emerald-500/20">
            <i class="bi bi-plus-lg"></i> Tambah Menu
        </button>
        <?php endif; ?>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
    <div class="mb-6">
        <?php 
        if($_GET['pesan']=="sukses_tambah"){ echo "<div class='bg-green-50 text-green-700 border border-green-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Menu berhasil ditambahkan.</div>"; }
        if($_GET['pesan']=="sukses_edit"){ echo "<div class='bg-blue-50 text-blue-700 border border-blue-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Menu berhasil diperbarui.</div>"; }
        if($_GET['pesan']=="sukses_hapus"){ echo "<div class='bg-red-50 text-red-700 border border-red-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-trash-fill'></i> Menu berhasil dihapus.</div>"; }
        ?>
    </div>
    <?php endif; ?>

    <?php
    $query = "SELECT menus.*, sekolah.nama_sekolah FROM menus LEFT JOIN sekolah ON menus.id_sekolah = sekolah.id_sekolah ORDER BY tanggal_menu DESC";
    $result = mysqli_query($koneksi, $query);
    
    $sekolah_opt = mysqli_query($koneksi, "SELECT * FROM sekolah ORDER BY nama_sekolah ASC");
    $list_sekolah = [];
    while($s = mysqli_fetch_assoc($sekolah_opt)){ $list_sekolah[] = $s; }
    ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="col-span-full text-center py-12 text-slate-400 italic bg-white dark:bg-neutral-900 rounded-lg border border-slate-200 dark:border-neutral-800">Belum ada menu yang diinput.</div>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($result)): 
                $foto_db = $row['foto'];
                $img_url = "https://via.placeholder.com/400x300?text=No+Image"; 
                if(!empty($foto_db)){
                    if(strpos($foto_db, 'http') === 0){ $img_url = $foto_db; } 
                    else { $path_fisik = "../" . $foto_db; if(file_exists($path_fisik)){ $img_url = $path_fisik; } }
                }
            ?>
            <div class="bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-800 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col h-full group relative">
                <div class="h-48 w-full bg-slate-100 dark:bg-neutral-800 relative overflow-hidden">
                    <img src="<?php echo $img_url; ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.onerror=null;this.src='https://via.placeholder.com/400x300?text=Gagal+Muat';">
                    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-slate-700 shadow-sm z-10">
                        <i class="bi bi-calendar-event"></i> <?php echo date('d M Y', strtotime($row['tanggal_menu'])); ?>
                    </div>
                </div>
                
                <div class="p-5 flex flex-col flex-grow">
                    <div class="mb-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900 bg-emerald-50 dark:bg-emerald-900/20 px-2 py-1 rounded">
                            <?php echo $row['nama_sekolah'] ?? 'Sekolah Dihapus'; ?>
                        </span>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 dark:text-white mb-2 line-clamp-1" title="<?php echo $row['nama_menu']; ?>"><?php echo $row['nama_menu']; ?></h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2 h-10"><?php echo $row['deskripsi']; ?></p>
                    
                    <div class="grid grid-cols-3 gap-1 text-center text-[10px] text-slate-500 dark:text-slate-400 mb-4 bg-slate-50 dark:bg-neutral-800 p-2 rounded-lg border border-slate-100 dark:border-neutral-700 mt-auto">
                        <div><strong class="block text-slate-800 dark:text-white"><?php echo $row['kalori']; ?></strong>Kkal</div>
                        <div><strong class="block text-slate-800 dark:text-white"><?php echo $row['protein']; ?>g</strong>Prot</div>
                        <div><strong class="block text-slate-800 dark:text-white"><?php echo $row['lemak']; ?>g</strong>Lem</div>
                    </div>

                    <?php if($_SESSION['role'] == 'pengelola_menu'): ?>
                    <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100 dark:border-neutral-800">
                        <button onclick='openEditModal(<?php echo json_encode($row); ?>)' class="py-2 rounded-lg bg-slate-100 dark:bg-neutral-800 text-slate-600 dark:text-slate-300 font-bold text-xs hover:bg-slate-200 dark:hover:bg-neutral-700 transition">Edit</button>
                        <a href="kelola_menu.php?hapus=<?php echo $row['id_menu']; ?>" onclick="return confirm('Hapus menu ini?')" class="py-2 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 font-bold text-xs hover:bg-red-100 dark:hover:bg-red-900/40 transition text-center">Hapus</a>
                    </div>
                    <?php else: ?>
                    <div class="pt-2 border-t border-slate-100 dark:border-neutral-800">
                        <span class="text-[10px] text-slate-400 italic text-center block">View Only (Admin)</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php if($_SESSION['role'] == 'pengelola_menu'): ?>
<div id="modalTambah" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="toggleModal('modalTambah')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Input Menu Baru</h3>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Menu</label><input type="text" name="nama_menu" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Sekolah</label>
                            <select name="id_sekolah" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition">
                                <option value="">-- Pilih --</option>
                                <?php foreach($list_sekolah as $s): ?><option value="<?php echo $s['id_sekolah']; ?>"><?php echo $s['nama_sekolah']; ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label><input type="date" name="tanggal_menu" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Deskripsi</label><textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></textarea></div>
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kalori</label><input type="number" name="kalori" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Protein</label><input type="number" step="0.1" name="protein" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Karbo</label><input type="number" step="0.1" name="karbo" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Lemak</label><input type="number" step="0.1" name="lemak" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        </div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Serat</label><input type="number" step="0.1" name="serat" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Foto</label><input type="file" name="foto" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white text-sm transition"></div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 dark:border-neutral-800 pt-4">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-bold text-sm">Batal</button>
                    <button type="submit" name="tambah" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-bold text-sm shadow-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="toggleModal('modalEdit')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Data Menu</h3>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                <input type="hidden" name="id_menu" id="edit_id">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Menu</label><input type="text" name="nama_menu" id="edit_nama" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Sekolah</label>
                            <select name="id_sekolah" id="edit_sekolah" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition">
                                <?php foreach($list_sekolah as $s): ?><option value="<?php echo $s['id_sekolah']; ?>"><?php echo $s['nama_sekolah']; ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label><input type="date" name="tanggal_menu" id="edit_tanggal" required class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Deskripsi</label><textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></textarea></div>
                    </div>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kalori</label><input type="number" name="kalori" id="edit_kalori" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Protein</label><input type="number" step="0.1" name="protein" id="edit_protein" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Karbo</label><input type="number" step="0.1" name="karbo" id="edit_karbo" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                            <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Lemak</label><input type="number" step="0.1" name="lemak" id="edit_lemak" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        </div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Serat</label><input type="number" step="0.1" name="serat" id="edit_serat" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white transition"></div>
                        <div><label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ganti Foto (Opsional)</label><input type="file" name="foto" class="w-full px-4 py-2 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white text-sm transition"></div>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 dark:border-neutral-800 pt-4">
                    <button type="button" onclick="toggleModal('modalEdit')" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-bold text-sm">Batal</button>
                    <button type="submit" name="edit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-sm shadow-lg">Update Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    function toggleModal(id){ document.getElementById(id).classList.toggle("hidden"); }
    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id_menu;
        document.getElementById('edit_nama').value = data.nama_menu;
        document.getElementById('edit_sekolah').value = data.id_sekolah;
        document.getElementById('edit_tanggal').value = data.tanggal_menu;
        document.getElementById('edit_deskripsi').value = data.deskripsi;
        document.getElementById('edit_kalori').value = data.kalori;
        document.getElementById('edit_protein').value = data.protein;
        document.getElementById('edit_karbo').value = data.karbo;
        document.getElementById('edit_lemak').value = data.lemak;
        document.getElementById('edit_serat').value = data.serat;
        toggleModal('modalEdit');
    }
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include '../layout/footer.php'; ?>