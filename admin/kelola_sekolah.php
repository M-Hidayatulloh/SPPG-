<?php
session_start();
include '../config/koneksi.php';

// CEK LOGIN
if(!isset($_SESSION['status']) || $_SESSION['status'] != 'login'){
    header("location:../login.php"); exit();
}

// PROSES CRUD (HANYA ADMIN)
if($_SESSION['role'] == 'admin') {
    if(isset($_POST['tambah'])){
        $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $kontak = mysqli_real_escape_string($koneksi, $_POST['kontak']);
        $q = mysqli_query($koneksi, "INSERT INTO sekolah (nama_sekolah, alamat_sekolah, kontak_sekolah) VALUES ('$nama', '$alamat', '$kontak')");
        if($q) { header("Location: kelola_sekolah.php?pesan=sukses_tambah"); }
    }
    if(isset($_POST['edit'])){
        $id     = $_POST['id_sekolah'];
        $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $kontak = mysqli_real_escape_string($koneksi, $_POST['kontak']);
        $q = mysqli_query($koneksi, "UPDATE sekolah SET nama_sekolah='$nama', alamat_sekolah='$alamat', kontak_sekolah='$kontak' WHERE id_sekolah='$id'");
        if($q) { header("Location: kelola_sekolah.php?pesan=sukses_edit"); }
    }
    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        $q = mysqli_query($koneksi, "DELETE FROM sekolah WHERE id_sekolah='$id'");
        if($q) { header("Location: kelola_sekolah.php?pesan=sukses_hapus"); }
    }
}

include '../layout/header.php';
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-slate-50 dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-slate-200 dark:border-neutral-800 pb-6">
        <div class="w-full md:w-auto">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Data Sekolah MBG</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Daftar sekolah penerima manfaat.</p>
        </div>
        
        <?php if($_SESSION['role'] == 'admin'): ?>
        <button onclick="toggleModal('modalTambah')" class="w-full md:w-auto bg-slate-800 hover:bg-slate-900 text-white dark:bg-white dark:text-black px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-slate-500/20">
            <i class="bi bi-plus-lg"></i> Tambah Sekolah
        </button>
        <?php endif; ?>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
    <div class="mb-6">
        <?php 
        if($_GET['pesan']=="sukses_tambah"){ echo "<div class='bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Data sekolah berhasil disimpan.</div>"; }
        if($_GET['pesan']=="sukses_edit"){ echo "<div class='bg-blue-50 text-blue-700 border border-blue-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Data sekolah berhasil diperbarui.</div>"; }
        if($_GET['pesan']=="sukses_hapus"){ echo "<div class='bg-red-50 text-red-700 border border-red-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-trash-fill'></i> Data sekolah berhasil dihapus.</div>"; }
        ?>
    </div>
    <?php endif; ?>

    <?php
    $no = 1;
    $data_sekolah = [];
    $query = mysqli_query($koneksi, "SELECT * FROM sekolah ORDER BY nama_sekolah ASC");
    while($row = mysqli_fetch_assoc($query)) { $data_sekolah[] = $row; }
    ?>

    <div class="block md:hidden space-y-4">
        <?php if(empty($data_sekolah)): ?>
            <div class="text-center py-8 text-slate-400 text-sm italic">Belum ada data sekolah.</div>
        <?php else: ?>
            <?php foreach($data_sekolah as $d): ?>
            <div class="bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-800 rounded-lg p-5 shadow-sm">
                <div class="mb-3">
                    <h4 class="font-bold text-slate-800 dark:text-white text-lg leading-tight"><?php echo $d['nama_sekolah']; ?></h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 leading-relaxed flex items-start gap-2">
                        <i class="bi bi-geo-alt text-slate-400 mt-0.5"></i> 
                        <span><?php echo $d['alamat_sekolah']; ?></span>
                    </p>
                    <p class="text-sm font-bold text-slate-600 dark:text-slate-300 mt-2 flex items-center gap-2">
                        <i class="bi bi-telephone text-emerald-500"></i> <?php echo $d['kontak_sekolah']; ?>
                    </p>
                </div>

                <?php if($_SESSION['role'] == 'admin'): ?>
                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100 dark:border-neutral-800">
                    <button onclick="openEditModal('<?php echo $d['id_sekolah']; ?>', '<?php echo addslashes($d['nama_sekolah']); ?>', '<?php echo addslashes($d['alamat_sekolah']); ?>', '<?php echo $d['kontak_sekolah']; ?>')" 
                            class="py-2 px-3 bg-slate-50 dark:bg-neutral-800 text-slate-600 dark:text-slate-300 rounded-lg text-xs font-bold hover:bg-slate-100 dark:hover:bg-neutral-700 transition">
                        Edit Data
                    </button>
                    <a href="kelola_sekolah.php?hapus=<?php echo $d['id_sekolah']; ?>" onclick="return confirm('Hapus sekolah ini?')" 
                       class="py-2 px-3 bg-red-50 dark:bg-red-900/10 text-red-600 dark:text-red-400 rounded-lg text-xs font-bold hover:bg-red-100 dark:hover:bg-red-900/20 transition text-center">
                        Hapus
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="hidden md:block bg-white dark:bg-neutral-900 rounded-lg shadow-sm border border-slate-200 dark:border-neutral-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-neutral-800 border-b border-slate-200 dark:border-neutral-700 text-xs uppercase text-slate-500 font-bold">
                    <tr>
                        <th class="px-8 py-4 w-16">No</th>
                        <th class="px-8 py-4">Nama Sekolah</th>
                        <th class="px-8 py-4">Alamat</th>
                        <th class="px-8 py-4">Kontak</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <th class="px-8 py-4 text-right">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-neutral-800">
                    <?php if(empty($data_sekolah)): ?>
                        <tr><td colspan="5" class="text-center py-12 text-slate-400 italic">Belum ada data sekolah.</td></tr>
                    <?php else: ?>
                        <?php foreach($data_sekolah as $d): ?>
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-neutral-800/30 transition text-slate-600 dark:text-slate-400">
                            <td class="px-8 py-4 text-slate-400 font-mono"><?php echo $no++; ?></td>
                            <td class="px-8 py-4 font-bold text-slate-800 dark:text-white"><?php echo $d['nama_sekolah']; ?></td>
                            <td class="px-8 py-4"><?php echo $d['alamat_sekolah']; ?></td>
                            <td class="px-8 py-4 font-mono text-xs text-slate-500"><?php echo $d['kontak_sekolah']; ?></td>
                            
                            <?php if($_SESSION['role'] == 'admin'): ?>
                            <td class="px-8 py-4 text-right">
                                <div class="flex justify-end gap-2 opacity-100">
                                    <button onclick="openEditModal('<?php echo $d['id_sekolah']; ?>', '<?php echo addslashes($d['nama_sekolah']); ?>', '<?php echo addslashes($d['alamat_sekolah']); ?>', '<?php echo $d['kontak_sekolah']; ?>')" 
                                            class="px-4 py-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-neutral-800 dark:text-slate-300 dark:hover:bg-neutral-700 text-xs font-bold transition">
                                        Edit
                                    </button>
                                    <a href="kelola_sekolah.php?hapus=<?php echo $d['id_sekolah']; ?>" onclick="return confirm('Yakin ingin menghapus? Data menu terkait juga akan hilang.')" 
                                       class="px-4 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40 text-xs font-bold transition">
                                        Hapus
                                    </a>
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

<?php if($_SESSION['role'] == 'admin'): ?>
<div id="modalTambah" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="toggleModal('modalTambah')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tambah Sekolah Baru</h3>
            </div>
            <form action="" method="POST" class="p-6">
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Sekolah</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" required rows="2" class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kontak (Telp/HP)</label>
                        <input type="text" name="kontak" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('modalTambah')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="tambah" class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition">Simpan Data</button>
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
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Data Sekolah</h3>
            </div>
            <form action="" method="POST" class="p-6">
                <input type="hidden" name="id_sekolah" id="edit_id">
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Sekolah</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" id="edit_alamat" required rows="2" class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Kontak (Telp/HP)</label>
                        <input type="text" name="kontak" id="edit_kontak" required class="w-full px-4 py-3 border border-slate-200 rounded-xl dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('modalEdit')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="edit" class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    function toggleModal(modalID){
        document.getElementById(modalID).classList.toggle("hidden");
    }

    function openEditModal(id, nama, alamat, kontak) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_alamat').value = alamat;
        document.getElementById('edit_kontak').value = kontak;
        toggleModal('modalEdit');
    }
    
    // Canvas Animation (Standard across pages)
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include '../layout/footer.php'; ?>