<?php
session_start();
include '../config/koneksi.php';

// 1. CEK LOGIN & ROLE (ADMIN ONLY)
if(!isset($_SESSION['status']) || $_SESSION['status'] != 'login' || $_SESSION['role'] != 'admin'){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

// =========================================================
// FITUR SPESIAL: AUTO-ISI DATA TIM (JIKA DATABASE KOSONG)
// =========================================================
$cek_data = mysqli_query($koneksi, "SELECT * FROM tim");
if(mysqli_num_rows($cek_data) == 0){
    $sql_insert = "INSERT INTO tim (nama, jabatan, foto) VALUES 
    ('Dr. Budi Santoso', 'Koordinator Program', 'https://randomuser.me/api/portraits/men/32.jpg'),
    ('Siti Aminah, S.Gz', 'Kepala Dapur & Gizi', 'https://randomuser.me/api/portraits/women/44.jpg'),
    ('Rudi Hermawan', 'Layanan Pengaduan', 'https://randomuser.me/api/portraits/men/86.jpg')";
    
    if(mysqli_query($koneksi, $sql_insert)){
        header("Refresh:0");
    }
}

// 2. LOGIKA TAMBAH TIM
if(isset($_POST['tambah'])){
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    
    // Default Foto
    $foto = "https://ui-avatars.com/api/?name=".urlencode($nama)."&background=10b981&color=fff"; 
    
    if(!empty($_FILES['foto']['name'])){
        $filename = $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        $new_name = date('dmYHis')."_".preg_replace("/[^a-zA-Z0-9.]/", "", $filename);
        if(!is_dir("../assets/img/")) mkdir("../assets/img/"); 
        move_uploaded_file($tmp_name, "../assets/img/".$new_name);
        $foto = "assets/img/".$new_name;
    }

    $q = mysqli_query($koneksi, "INSERT INTO tim (nama, jabatan, foto) VALUES ('$nama', '$jabatan', '$foto')");
    if($q) header("Location: kelola_tim.php?pesan=sukses_tambah");
}

// 3. LOGIKA EDIT TIM (BARU)
if(isset($_POST['edit'])){
    $id      = $_POST['id_tim'];
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    
    $q_foto = ""; // Query tambahan jika ganti foto

    if(!empty($_FILES['foto']['name'])){
        $filename = $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        $new_name = date('dmYHis')."_".preg_replace("/[^a-zA-Z0-9.]/", "", $filename);
        
        if(!is_dir("../assets/img/")) mkdir("../assets/img/"); 
        
        if(move_uploaded_file($tmp_name, "../assets/img/".$new_name)){
            // Hapus foto lama jika file lokal
            $q_cek = mysqli_query($koneksi, "SELECT foto FROM tim WHERE id_tim='$id'");
            $d_cek = mysqli_fetch_assoc($q_cek);
            if(!empty($d_cek['foto']) && strpos($d_cek['foto'], 'http') === false && file_exists("../".$d_cek['foto'])){
                unlink("../".$d_cek['foto']);
            }
            $q_foto = ", foto='assets/img/$new_name'";
        }
    }

    $q = mysqli_query($koneksi, "UPDATE tim SET nama='$nama', jabatan='$jabatan' $q_foto WHERE id_tim='$id'");
    if($q) header("Location: kelola_tim.php?pesan=sukses_edit");
}

// 4. LOGIKA HAPUS TIM
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $q_cek = mysqli_query($koneksi, "SELECT foto FROM tim WHERE id_tim='$id'");
    if(mysqli_num_rows($q_cek) > 0){
        $d_cek = mysqli_fetch_assoc($q_cek);
        if(strpos($d_cek['foto'], 'http') === false && file_exists("../".$d_cek['foto'])){
            unlink("../".$d_cek['foto']);
        }
    }
    $q = mysqli_query($koneksi, "DELETE FROM tim WHERE id_tim='$id'");
    if($q) header("Location: kelola_tim.php?pesan=sukses_hapus");
}

include '../layout/header.php';
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-slate-50 dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-slate-200 dark:border-neutral-800 pb-6">
        <div class="w-full md:w-auto">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Tim SPPG</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Kelola profil tim yang tampil di halaman depan.</p>
        </div>
        <button onclick="toggleModal('modalTambah')" class="w-full md:w-auto bg-slate-800 hover:bg-slate-900 text-white dark:bg-white dark:text-black px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-slate-500/20">
            <i class="bi bi-person-plus-fill"></i> Tambah Anggota
        </button>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
    <div class="mb-6">
        <?php 
        if($_GET['pesan']=="sukses_tambah"){ echo "<div class='bg-emerald-50 text-emerald-700 px-4 py-3 rounded-lg text-sm border border-emerald-200 flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Anggota tim berhasil ditambahkan.</div>"; }
        if($_GET['pesan']=="sukses_edit"){ echo "<div class='bg-blue-50 text-blue-700 px-4 py-3 rounded-lg text-sm border border-blue-200 flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Data tim berhasil diperbarui.</div>"; }
        if($_GET['pesan']=="sukses_hapus"){ echo "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-lg text-sm border border-red-200 flex items-center gap-2'><i class='bi bi-trash-fill'></i> Data tim berhasil dihapus.</div>"; }
        ?>
    </div>
    <?php endif; ?>

    <?php
    $data_tim = [];
    $query = mysqli_query($koneksi, "SELECT * FROM tim ORDER BY id_tim ASC");
    while($row = mysqli_fetch_assoc($query)) { $data_tim[] = $row; }
    ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if(empty($data_tim)): ?>
            <div class="col-span-full text-center py-12 text-slate-400 italic bg-white dark:bg-neutral-900 rounded-xl border border-slate-200 dark:border-neutral-800">
                Belum ada anggota tim.
            </div>
        <?php else: ?>
            <?php foreach($data_tim as $d): 
                $foto_db = $d['foto'];
                $img_src = (strpos($foto_db, 'http') !== false) ? $foto_db : "../".$foto_db;
            ?>
            <div class="bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-800 rounded-xl p-6 flex flex-col items-center text-center shadow-sm hover:shadow-md transition group relative">
                
                <div class="w-24 h-24 rounded-full p-1 border border-slate-200 dark:border-neutral-700 mb-4 overflow-hidden relative shadow-sm">
                    <img src="<?php echo $img_src; ?>" class="w-full h-full object-cover rounded-full group-hover:scale-105 transition duration-500">
                </div>
                
                <h3 class="font-bold text-slate-800 dark:text-white text-lg"><?php echo $d['nama']; ?></h3>
                <p class="text-xs font-bold uppercase tracking-wide mt-1 text-emerald-600 dark:text-emerald-400 mb-4">
                    <?php echo $d['jabatan']; ?>
                </p>

                <div class="grid grid-cols-2 gap-2 w-full mt-auto">
                    <button onclick='openEditModal(<?php echo json_encode($d); ?>)' 
                            class="px-3 py-2 rounded-lg bg-slate-100 dark:bg-neutral-800 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-neutral-700 transition">
                        Edit
                    </button>
                    <a href="kelola_tim.php?hapus=<?php echo $d['id_tim']; ?>" onclick="return confirm('Hapus anggota ini?')" 
                       class="px-3 py-2 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-bold hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                        Hapus
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<div id="modalTambah" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="toggleModal('modalTambah')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tambah Anggota Tim</h3>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jabatan</label>
                        <input type="text" name="jabatan" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 transition" placeholder="Contoh: Ahli Gizi">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white text-sm focus:outline-none focus:border-emerald-500 transition">
                        <p class="text-[10px] text-slate-400 mt-1">*Jika kosong, otomatis pakai inisial.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="tambah" class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="toggleModal('modalEdit')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Data Tim</h3>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="p-6">
                <input type="hidden" name="id_tim" id="edit_id">
                
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Jabatan</label>
                        <input type="text" name="jabatan" id="edit_jabatan" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white text-sm focus:outline-none focus:border-blue-500 transition">
                        <p class="text-[10px] text-slate-400 mt-1">*Biarkan kosong jika tidak ingin mengganti foto.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('modalEdit')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="edit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(id){ document.getElementById(id).classList.toggle("hidden"); }
    
    // Fungsi Buka Modal Edit & Isi Data
    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id_tim;
        document.getElementById('edit_nama').value = data.nama;
        document.getElementById('edit_jabatan').value = data.jabatan;
        toggleModal('modalEdit');
    }

    // Canvas Animation
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include '../layout/footer.php'; ?>