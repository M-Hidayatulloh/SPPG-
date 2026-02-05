<?php
session_start();
if(!isset($_SESSION['status']) || !in_array($_SESSION['role'], ['admin', 'pengelola_menu'])){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}
include '../layout/header.php';
?>

<div class="max-w-4xl mx-auto px-4 pt-32 pb-20">
    <a href="kelola_menu.php" class="inline-flex items-center text-slate-500 hover:text-primary mb-6 transition font-medium">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-slate-50/50 p-8 border-b border-slate-100">
            <h2 class="text-2xl font-bold text-dark">Tambah Menu Baru</h2>
        </div>

        <div class="p-8">
            <form action="proses_menu.php?aksi=tambah" method="POST" enctype="multipart/form-data">
                
                <div class="space-y-6 mb-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                        <input type="text" name="nama_menu" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required placeholder="Contoh: Sayur Asem Jakarta">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required placeholder="Komposisi menu..."></textarea>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Sajian</label>
                    <input type="date" name="tanggal_menu" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-primary outline-none transition" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="bg-amber-50/50 p-6 rounded-2xl border border-amber-100 mb-8">
                    <h5 class="font-bold text-amber-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-lightning-charge-fill"></i> Nilai Gizi
                    </h5>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Energi (Kkal)</label>
                            <input type="number" name="kalori" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none" placeholder="0">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Protein (g)</label>
                            <input type="number" name="protein" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none" placeholder="0">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Karbohidrat (g)</label>
                            <input type="number" name="karbo" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none" placeholder="0">
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Lemak (g)</label>
                            <input type="number" name="lemak" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:border-primary outline-none" placeholder="0">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-green-600 uppercase mb-1 block">Serat (g)</label>
                            <input type="number" name="serat" class="w-full px-3 py-2 rounded-lg border border-green-200 bg-green-50 focus:border-green-500 outline-none" placeholder="0">
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Foto Makanan</label>
                    <input type="file" name="foto" class="block w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition" accept=".jpg, .jpeg, .png" required>
                </div>

                <div class="flex gap-4 pt-4 border-t border-slate-100">
                    <button type="submit" name="simpan" class="flex-1 bg-primary hover:bg-emerald-600 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary/30 transition">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include '../layout/footer.php'; ?>