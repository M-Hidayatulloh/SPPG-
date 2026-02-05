<?php
session_start();

// 1. CEK AKSES
if(!isset($_SESSION['status']) || $_SESSION['role'] != 'admin'){
    header("location:../login.php?pesan=akses_ditolak");
    exit();
}

include '../config/koneksi.php';

// --- LOGIKA TAMBAH USER ---
if(isset($_POST['tambah'])){
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        header("location:kelola_pengguna.php?pesan=gagal_username");
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$username', '$password', '$role')");
        if($insert){ header("location:kelola_pengguna.php?pesan=sukses_tambah"); }
    }
}

// --- LOGIKA EDIT USER ---
if(isset($_POST['edit'])){
    $id       = $_POST['id_user'];
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role     = $_POST['role'];
    
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query_update = "UPDATE users SET nama_lengkap='$nama', username='$username', password='$password', role='$role' WHERE id_user='$id'";
    } else {
        $query_update = "UPDATE users SET nama_lengkap='$nama', username='$username', role='$role' WHERE id_user='$id'";
    }

    if(mysqli_query($koneksi, $query_update)){
        header("location:kelola_pengguna.php?pesan=sukses_edit");
    }
}

// --- LOGIKA HAPUS USER ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $del = mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
    if($del){ header("location:kelola_pengguna.php?pesan=sukses_hapus"); }
}

include '../layout/header.php';
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-slate-50 dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 md:pt-32 pb-20 relative z-10">

    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 border-b border-slate-200 dark:border-neutral-800 pb-6">
        <div class="w-full md:w-auto">
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Data Pengguna</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Manajemen akses login petugas dan admin.</p>
        </div>
        <button onclick="document.getElementById('modalUser').classList.remove('hidden')" class="w-full md:w-auto bg-slate-800 hover:bg-slate-900 text-white dark:bg-white dark:text-black px-5 py-2.5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-slate-500/20">
            <i class="bi bi-plus-lg"></i> Tambah User Baru
        </button>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="mb-6">
            <?php 
            if($_GET['pesan']=="sukses_tambah"){ echo "<div class='bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Data berhasil disimpan.</div>"; }
            if($_GET['pesan']=="sukses_edit"){ echo "<div class='bg-blue-50 text-blue-700 border border-blue-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-check-circle-fill'></i> Data berhasil diperbarui.</div>"; }
            if($_GET['pesan']=="sukses_hapus"){ echo "<div class='bg-red-50 text-red-700 border border-red-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-trash-fill'></i> Data berhasil dihapus.</div>"; }
            if($_GET['pesan']=="gagal_username"){ echo "<div class='bg-amber-50 text-amber-700 border border-amber-200 px-4 py-3 rounded-lg text-sm flex items-center gap-2'><i class='bi bi-exclamation-triangle-fill'></i> Username sudah digunakan.</div>"; }
            ?>
        </div>
    <?php endif; ?>

    <?php
    $current_id = $_SESSION['id_user'];
    $query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY role ASC");
    $data_users = [];
    while($row = mysqli_fetch_assoc($query)){ $data_users[] = $row; }
    ?>

    <div class="block md:hidden space-y-4">
        <?php foreach($data_users as $row): 
            $role_label = ucwords(str_replace('_', ' ', $row['role']));
            
            // Style Role: Teks Warna Saja (Tanpa Background)
            if($row['role'] == 'admin') $role_style = "text-purple-600 dark:text-purple-400";
            elseif($row['role'] == 'pengelola_menu') $role_style = "text-blue-600 dark:text-blue-400";
            else $role_style = "text-orange-600 dark:text-orange-400";
        ?>
        <div class="bg-white dark:bg-neutral-900 border border-slate-200 dark:border-neutral-800 rounded-lg p-5 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2 text-lg">
                        <?php echo $row['nama_lengkap']; ?>
                        <?php if($row['id_user'] == $current_id) echo "<span class='text-sm text-slate-400 italic font-normal'>— Anda</span>"; ?>
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 font-mono">@<?php echo $row['username']; ?></p>
                </div>
                <span class="text-xs font-extrabold uppercase tracking-wider <?php echo $role_style; ?>">
                    <?php echo $role_label; ?>
                </span>
            </div>
            
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-neutral-800 grid grid-cols-2 gap-3">
                <button onclick="openEditModal('<?php echo $row['id_user']; ?>', '<?php echo addslashes($row['nama_lengkap']); ?>', '<?php echo $row['username']; ?>', '<?php echo $row['role']; ?>')" 
                        class="py-2.5 px-3 bg-slate-100 dark:bg-neutral-800 text-slate-600 dark:text-slate-300 rounded-lg text-xs font-bold hover:bg-slate-200 dark:hover:bg-neutral-700 transition">
                    Edit Data
                </button>
                
                <?php if($row['id_user'] != $current_id): ?>
                <a href="kelola_pengguna.php?hapus=<?php echo $row['id_user']; ?>" onclick="return confirm('Hapus data ini?')" 
                   class="py-2.5 px-3 bg-red-50 dark:bg-red-900/10 text-red-600 dark:text-red-400 rounded-lg text-xs font-bold hover:bg-red-100 dark:hover:bg-red-900/20 transition text-center">
                    Hapus
                </a>
                <?php else: ?>
                <span class="py-2.5 px-3 text-center text-xs text-slate-400 italic bg-slate-50 dark:bg-neutral-800 rounded-lg">Akun Aktif</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="hidden md:block bg-white dark:bg-neutral-900 rounded-lg shadow-sm border border-slate-200 dark:border-neutral-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-neutral-800 border-b border-slate-200 dark:border-neutral-700">
                    <tr>
                        <th class="px-8 py-5 font-bold text-slate-700 dark:text-slate-200 uppercase text-xs tracking-wider">Nama Lengkap</th>
                        <th class="px-8 py-5 font-bold text-slate-700 dark:text-slate-200 uppercase text-xs tracking-wider">Username</th>
                        <th class="px-8 py-5 font-bold text-slate-700 dark:text-slate-200 uppercase text-xs tracking-wider">Role</th>
                        <th class="px-8 py-5 font-bold text-slate-700 dark:text-slate-200 uppercase text-xs tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-neutral-800">
                    <?php foreach($data_users as $row): 
                        $role_label = ucwords(str_replace('_', ' ', $row['role']));
                        
                        // Style Role Desktop (Text Only)
                        if($row['role'] == 'admin') $role_style = "text-purple-600 dark:text-purple-400";
                        elseif($row['role'] == 'pengelola_menu') $role_style = "text-blue-600 dark:text-blue-400";
                        else $role_style = "text-orange-600 dark:text-orange-400";
                    ?>
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-neutral-800/30 transition text-slate-600 dark:text-slate-400">
                        <td class="px-8 py-5 font-bold text-slate-800 dark:text-white">
                            <?php echo $row['nama_lengkap']; ?>
                            <?php if($row['id_user'] == $current_id) echo "<span class='ml-2 text-[11px] text-slate-400 italic font-normal'>— Anda</span>"; ?>
                        </td>
                        <td class="px-8 py-5 font-mono text-slate-500 dark:text-slate-400"><?php echo $row['username']; ?></td>
                        <td class="px-8 py-5">
                            <span class="flex items-center gap-2 text-xs font-extrabold uppercase <?php echo $role_style; ?>">
                                <i class="bi bi-person-fill"></i> <?php echo $role_label; ?>
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="openEditModal('<?php echo $row['id_user']; ?>', '<?php echo addslashes($row['nama_lengkap']); ?>', '<?php echo $row['username']; ?>', '<?php echo $row['role']; ?>')" 
                                        class="px-4 py-2 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-neutral-800 dark:text-slate-300 dark:hover:bg-neutral-700 text-xs font-bold transition">
                                    Edit
                                </button>
                                
                                <?php if($row['id_user'] != $current_id): ?>
                                <a href="kelola_pengguna.php?hapus=<?php echo $row['id_user']; ?>" onclick="return confirm('Hapus permanen?')" 
                                   class="px-4 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40 text-xs font-bold transition">
                                    Hapus
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<div id="modalUser" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="document.getElementById('modalUser').classList.add('hidden')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tambah Pengguna Baru</h3>
            </div>
            <form action="" method="POST" class="p-6">
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Username</label>
                        <input type="text" name="username" required class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                        <select name="role" class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition">
                            <option value="pengelola_menu">Petugas Menu (Dapur)</option>
                            <option value="pengelola_laporan">Petugas Laporan (CS)</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalUser').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="tambah" class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg font-bold text-sm hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="document.getElementById('modalEdit').classList.add('hidden')"></div>
        <div class="inline-block align-bottom bg-white dark:bg-neutral-900 rounded-lg text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white dark:bg-neutral-900 px-6 py-5 border-b border-slate-100 dark:border-neutral-800">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Edit Data Pengguna</h3>
            </div>
            <form action="" method="POST" class="p-6">
                <input type="hidden" name="id_user" id="edit_id">
                <div class="grid gap-5 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Username</label>
                        <input type="text" name="username" id="edit_username" required class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Password Baru <span class="text-slate-400 font-normal lowercase">(opsional)</span></label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" placeholder="Kosongi jika tidak diubah">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Role</label>
                        <select name="role" id="edit_role" class="w-full px-4 py-3 border border-slate-200 rounded-lg dark:bg-neutral-800 dark:border-neutral-700 dark:text-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                            <option value="pengelola_menu">Petugas Menu (Dapur)</option>
                            <option value="pengelola_laporan">Petugas Laporan (CS)</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="edit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Canvas Animation
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();

    function openEditModal(id, nama, username, role) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_role').value = role;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>

<?php include '../layout/footer.php'; ?>