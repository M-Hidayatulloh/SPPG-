<?php
session_start();
if(!isset($_SESSION['status']) || !in_array($_SESSION['role'], ['admin', 'pengelola_menu'])){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}
include '../config/koneksi.php';
include '../layout/header.php';

$id = $_GET['id'];
$d = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM menus WHERE id_menu='$id'"));
if(!$d){ echo "<script>window.location='kelola_menu.php';</script>"; exit(); }
?>

<div class="max-w-4xl mx-auto px-4 pt-32 pb-20">
    <a href="kelola_menu.php" class="inline-flex items-center text-slate-500 hover:text-primary mb-6 transition font-medium">
        <i class="bi bi-arrow-left mr-2"></i> Batal
    </a>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-yellow-50/50 p-8 border-b border-yellow-100">
            <h2 class="text-2xl font-bold text-dark">Edit Menu</h2>
        </div>

        <div class="p-8">
            <form action="proses_menu.php?aksi=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_menu" value="<?php echo $d['id_menu']; ?>">

                <div class="space-y-6 mb-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                        <input type="text" name="nama_menu" value="<?php echo $d['nama_menu']; ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required><?php echo $d['deskripsi']; ?></textarea>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Sajian</label>
                    <input type="date" name="tanggal_menu" value="<?php echo $d['tanggal_menu']; ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required>
                </div>

                <div class="bg-amber-50/50 p-6 rounded-2xl border border-amber-100 mb-8">
                    <h5 class="font-bold text-amber-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-lightning-charge-fill"></i> Nilai Gizi
                    </h5>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Energi (Kkal)</label>
                            <input type="number" name="kalori" value="<?php echo $d['kalori']; ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Protein (g)</label>
                            <input type="number" name="protein" value="<?php echo $d['protein']; ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Karbo (g)</label>
                            <input type="number" name="karbo" value="<?php echo isset($d['karbo']) ? $d['karbo'] : 0; ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none">
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Lemak (g)</label>
                            <input type="number" name="lemak" value="<?php echo isset($d['lemak']) ? $d['lemak'] : 0; ?>" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-green-600 uppercase mb-1 block">Serat (g)</label>
                            <input type="number" name="serat" value="<?php echo isset($d['serat']) ? $d['serat'] : 0; ?>" class="w-full px-3 py-2 rounded-lg border border-green-200 bg-green-50 focus:border-green-500 outline-none">
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Ganti Foto (Opsional)</label>
                    <?php if($d['foto'] != ""): ?>
                        <div class="mb-3 flex items-center gap-3 bg-slate-50 p-3 rounded-xl w-fit border border-slate-200">
                            <img src="<?php echo $d['foto']; ?>" class="w-16 h-16 object-cover rounded-lg">
                            <span class="text-xs font-bold text-slate-500">Foto Saat Ini</span>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="block w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition" accept=".jpg, .jpeg, .png">
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3.5 rounded-xl shadow-lg transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../layout/footer.php'; ?>