<?php
session_start();
// HANYA ADMIN YANG BOLEH AKSES
if(!isset($_SESSION['status']) || $_SESSION['role'] != 'admin'){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

include '../config/koneksi.php';
include '../layout/header.php';

// LOGIKA TAMBAH USER (Satu file agar ringkas)
if(isset($_POST['tambah_user'])){
    $nama = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $password = md5($_POST['password']); // Enkripsi MD5 standar
    $role = $_POST['role'];

    // Cek username kembar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>window.location='kelola_user.php?pesan=gagal_username';</script>";
    } else {
        mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama','$username','$password','$role')");
        echo "<script>window.location='kelola_user.php?pesan=sukses_tambah';</script>";
    }
}

// LOGIKA HAPUS USER
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    // Cegah hapus diri sendiri
    if($_SESSION['id_user'] == $id){
        echo "<script>alert('Tidak bisa menghapus akun sendiri!'); window.location='kelola_user.php';</script>";
    } else {
        mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
        echo "<script>window.location='kelola_user.php?pesan=sukses_hapus';</script>";
    }
}
?>

<div class="max-w-6xl mx-auto px-4 pt-32 pb-20">
    <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-dark">Manajemen Pengguna</h2>
            <p class="text-slate-500 text-sm">Kelola akun Admin, Petugas Gizi, dan CS Laporan.</p>
        </div>
        <button onclick="document.getElementById('modalUser').classList.remove('hidden')" class="bg-primary hover:bg-emerald-700 text-white px-5 py-2.5 rounded-full font-bold shadow-lg shadow-primary/30 transition flex items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Tambah Akun
        </button>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="mb-8 transition-all duration-500 ease-in-out">
            <?php 
            if($_GET['pesan']=="sukses_tambah"){
                echo "<div class='bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl font-bold text-sm flex items-center gap-3 shadow-sm'>
                    <div class='w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center'><i class='bi bi-check-lg text-lg'></i></div>
                    <span>Akun pengguna berhasil dibuat!</span>
                </div>";
            }
            if($_GET['pesan']=="sukses_hapus"){
                echo "<div class='bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl font-bold text-sm flex items-center gap-3 shadow-sm'>
                    <div class='w-8 h-8 bg-red-100 rounded-full flex items-center justify-center'><i class='bi bi-trash3-fill text-sm'></i></div>
                    <span>Akun pengguna telah dihapus.</span>
                </div>";
            }
            if($_GET['pesan']=="gagal_username"){
                echo "<div class='bg-amber-50 border border-amber-200 text-amber-700 p-4 rounded-xl font-bold text-sm flex items-center gap-3 shadow-sm'>
                    <div class='w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center'><i class='bi bi-exclamation-triangle-fill text-sm'></i></div>
                    <span>Gagal! Username sudah digunakan.</span>
                </div>";
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-8 py-4 font-bold text-slate-800 uppercase text-xs">Nama Lengkap</th>
                    <th class="px-8 py-4 font-bold text-slate-800 uppercase text-xs">Username</th>
                    <th class="px-8 py-4 font-bold text-slate-800 uppercase text-xs">Role</th>
                    <th class="px-8 py-4 font-bold text-slate-800 uppercase text-xs text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php
                $users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY role ASC");
                while($u = mysqli_fetch_assoc($users)){
                    // Warna badge role
                    $role_bg = "bg-slate-100 text-slate-600";
                    if($u['role']=='admin') $role_bg = "bg-purple-100 text-purple-700";
                    if($u['role']=='pengelola_menu') $role_bg = "bg-orange-100 text-orange-700";
                    if($u['role']=='pengelola_laporan') $role_bg = "bg-blue-100 text-blue-700";
                ?>
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-8 py-5 font-bold text-slate-700"><?php echo $u['nama_lengkap']; ?></td>
                    <td class="px-8 py-5"><?php echo $u['username']; ?></td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase <?php echo $role_bg; ?>">
                            <?php echo str_replace('_', ' ', $u['role']); ?>
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <?php if($u['username'] != $_SESSION['username']): // Gak boleh hapus diri sendiri ?>
                        <a href="?hapus=<?php echo $u['id_user']; ?>" onclick="return confirm('Hapus user ini?')" class="text-red-500 hover:text-red-700 font-bold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg border border-red-100 transition text-xs">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                        <?php else: ?>
                            <span class="text-xs text-slate-400 italic">Akun Anda</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalUser" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900 bg-opacity-75" onclick="document.getElementById('modalUser').classList.add('hidden')"></div>
        <div class="bg-white rounded-2xl shadow-xl transform transition-all sm:max-w-lg w-full relative z-10 p-8">
            <h3 class="text-2xl font-bold text-slate-800 mb-6">Tambah Pengguna Baru</h3>
            <form method="POST">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Username</label>
                        <input type="text" name="username" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Role / Jabatan</label>
                        <select name="role" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary outline-none bg-white">
                            <option value="admin">Super Admin</option>
                            <option value="pengelola_menu">Petugas Gizi (Chef)</option>
                            <option value="pengelola_laporan">Petugas Pengaduan</option>
                            <option value="user">User Umum (Siswa/Ortu)</option>
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex gap-3">
                    <button type="button" onclick="document.getElementById('modalUser').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" name="tambah_user" class="flex-1 bg-primary text-white py-3 rounded-xl font-bold hover:bg-emerald-600 transition">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layout/footer.php'; ?>