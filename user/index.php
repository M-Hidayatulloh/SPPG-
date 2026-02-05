<?php
session_start();

// LOGIKA USER:
// Cek Login? HARUS SUDAH.
// Cek Role? HARUS 'user'.
// Jika bukan user (misal admin nyasar kesini), boleh ditendang atau dibiarkan (tergantung kebijakan).
// Kode di bawah ini hanya membolehkan role 'user'.

if($_SESSION['status'] != "login" || $_SESSION['role'] != "user"){
    header("location:../login.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';
include '../layout/header.php';

$id_saya = $_SESSION['id_user'];
$nama_lengkap = $_SESSION['nama_lengkap'];
$nama_depan = strtok($nama_lengkap, " ");

// 1. LOGIK SAPAAN & BACKGROUND (WARNA LEBIH SOFT)
date_default_timezone_set('Asia/Jakarta');
$jam = date('H');

// Default Variables
$sapaan = "Halo";
$bg_banner = "bg-gradient-to-r from-primary-600 to-teal-500"; 
$text_banner = "text-white";
$icon = "bi-emoji-smile";

if ($jam >= 4 && $jam < 11) {
    $sapaan = "Selamat Pagi";
    // Pagi: Kuning ke Oranye Lembut
    $bg_banner = "bg-gradient-to-r from-amber-100 to-orange-100"; 
    $text_banner = "text-amber-800";
    $icon = "bi-cup-hot-fill";
} elseif ($jam >= 11 && $jam < 15) {
    $sapaan = "Selamat Siang";
    // Siang: Biru Langit Segar
    $bg_banner = "bg-gradient-to-r from-sky-100 to-blue-100";
    $text_banner = "text-sky-800";
    $icon = "bi-sun-fill";
} elseif ($jam >= 15 && $jam < 18) {
    $sapaan = "Selamat Sore";
    // Sore: Ungu/Senja Tenang
    $bg_banner = "bg-gradient-to-r from-violet-100 to-fuchsia-100"; 
    $text_banner = "text-violet-800";
    $icon = "bi-sunset-fill";
} else {
    $sapaan = "Selamat Malam";
    // Malam: Deep Indigo (Bukan Hitam/Merah Gelap) -> Lebih Elegan
    $bg_banner = "bg-gradient-to-r from-indigo-900 to-purple-900"; 
    $text_banner = "text-indigo-100";
    $icon = "bi-moon-stars-fill";
}

// 2. LOGIK TIPS GIZI RANDOM
$tips_gizi = [
    "Minum air putih 8 gelas sehari membantu konsentrasi belajar.",
    "Sarapan dengan protein tinggi membuat kenyang lebih lama.",
    "Warna-warni sayuran di piringmu menandakan kekayaan vitamin.",
    "Kurangi gula, tambah senyum! Manisnya alami lebih sehat.",
    "Ikan mengandung Omega-3 yang bagus untuk kecerdasan otak."
];
$tips_hari_ini = $tips_gizi[array_rand($tips_gizi)];

?>   

<div class="max-w-5xl mx-auto px-4 pt-32 pb-24">

    <!-- === SECTION 1: PERSONAL BANNER === -->
    <div class="rounded-[2.5    rem] p-8 md:p-10 mb-10 shadow-xl shadow-slate-200/50 <?php echo $bg_banner; ?> relative overflow-hidden group transition-all duration-500">
        
        <!-- Hiasan Abstrak -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white opacity-20 rounded-full blur-3xl group-hover:scale-125 transition duration-1000"></div>
        <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-2 <?php echo $text_banner; ?> opacity-80 font-bold uppercase tracking-wider text-xs">
                    <i class="bi <?php echo $icon; ?>"></i> <?php echo date('l, d F Y'); ?>
                </div>
                <h1 class="text-3xl md:text-5xl font-black <?php echo $text_banner; ?> mb-3 leading-tight tracking-tight">
                    <?php echo $sapaan; ?>,<br><?php echo $nama_depan; ?>!
                </h1>
                <p class="<?php echo $text_banner; ?> font-medium text-lg opacity-90 max-w-lg leading-relaxed">
                    "<?php echo $tips_hari_ini; ?>"
                </p>
            </div>

            <!-- Tombol Aksi -->
            <a href="buat_laporan.php" class="bg-white/90 backdrop-blur-sm text-dark hover:text-primary px-8 py-4 rounded-2xl font-bold shadow-lg shadow-black/5 hover:shadow-xl hover:-translate-y-1 transition flex items-center gap-3 whitespace-nowrap group-btn">
                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary text-xl group-btn-hover:scale-110 transition">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <span>Tulis Laporan</span>
            </a>
        </div>
    </div>

    <!-- === SECTION 2: CONTENT GRID === -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: STATUS & INFO -->
        <div class="space-y-6">
            
            <!-- Card Profil -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-2xl font-bold text-slate-400 border-2 border-white shadow-sm">
                    <?php echo substr($nama_depan, 0, 1); ?>
                </div>
                <div>
                    <h5 class="font-bold text-dark text-lg"><?php echo $nama_lengkap; ?></h5>
                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold border border-emerald-100">User Aktif</span>
                </div>
            </div>

            <!-- Menu Pintas -->
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
                <h4 class="font-bold text-dark mb-4 text-sm uppercase tracking-wide text-slate-400">Pintasan</h4>
                <div class="grid grid-cols-2 gap-3">
                    <a href="../index.php#menu" class="p-4 bg-slate-50 rounded-2xl text-center hover:bg-primary hover:text-white transition group border border-slate-100 hover:border-primary">
                        <i class="bi bi-egg-fried text-2xl mb-2 block text-slate-400 group-hover:text-white transition"></i>
                        <span class="text-xs font-bold">Lihat Menu</span>
                    </a>
                    <a href="https://wa.me/" class="p-4 bg-slate-50 rounded-2xl text-center hover:bg-emerald-500 hover:text-white transition group border border-slate-100 hover:border-emerald-500">
                        <i class="bi bi-whatsapp text-2xl mb-2 block text-slate-400 group-hover:text-white transition"></i>
                        <span class="text-xs font-bold">Bantuan</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: TIMELINE RIWAYAT -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-8 min-h-[500px]">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="font-bold text-xl text-dark flex items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i> Riwayat Aktivitas
                    </h3>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-full">Terbaru</div>
                </div>

                <div class="relative border-l-2 border-slate-100 ml-3 space-y-10 pb-4">
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM laporan WHERE id_user='$id_saya' ORDER BY tanggal_lapor DESC");
                    
                    if(mysqli_num_rows($query) > 0){
                        while($data = mysqli_fetch_assoc($query)){
                            
                            // === PERUBAHAN WARNA DISINI (SOFT PALETTE) ===
                            $dot_color = "bg-slate-300";
                            $status_text = "text-slate-500";
                            $bg_card = "bg-slate-50";
                            $border_card = "border-slate-100";
                            
                            if($data['status'] == 'pending'){
                                // Kuning/Emas Lembut
                                $dot_color = "bg-amber-400";
                                $status_text = "text-amber-600";
                                $bg_card = "bg-amber-50/60";
                                $border_card = "border-amber-100";
                            } elseif($data['status'] == 'disetujui'){
                                // Hijau Emerald Segar
                                $dot_color = "bg-emerald-500";
                                $status_text = "text-emerald-600";
                                $bg_card = "bg-emerald-50/60";
                                $border_card = "border-emerald-100";
                            } elseif($data['status'] == 'ditolak'){
                                // GANTI MERAH -> ROSE (PINK KEMERAHAN) BIAR GAK GALAK
                                $dot_color = "bg-rose-400"; 
                                $status_text = "text-rose-600";
                                $bg_card = "bg-rose-50/60";
                                $border_card = "border-rose-100";
                            }
                    ?>
                    <!-- Item Timeline -->
                    <div class="relative pl-8 group">
                        <!-- Dot di garis -->
                        <div class="absolute -left-[9px] top-6 w-4 h-4 rounded-full <?php echo $dot_color; ?> border-4 border-white shadow-sm group-hover:scale-125 transition duration-300"></div>
                        
                        <!-- Konten Card -->
                        <div class="<?php echo $bg_card; ?> border <?php echo $border_card; ?> p-6 rounded-2xl hover:shadow-md transition duration-300 relative">
                            
                            <!-- Header Card -->
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-[10px] font-extrabold <?php echo $status_text; ?> uppercase tracking-widest bg-white/60 px-2 py-1 rounded">
                                    <?php echo ucfirst($data['status']); ?>
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    <?php echo date('d M • H:i', strtotime($data['tanggal_lapor'])); ?>
                                </span>
                            </div>
                            
                            <h5 class="font-bold text-dark text-lg mb-2 leading-tight"><?php echo $data['judul_laporan']; ?></h5>
                            
                            <p class="text-slate-600 text-sm leading-relaxed opacity-90">
                                "<?php echo $data['isi_laporan']; ?>"
                            </p>
                        </div>
                    </div>
                    <?php 
                        } 
                    } else {
                        // KOSONG STATE
                        echo '
                        <div class="text-center py-12 pl-4">
                            <div class="inline-block p-6 rounded-full bg-slate-50 mb-4 border border-slate-100">
                                <i class="bi bi-journal-x text-4xl text-slate-300"></i>
                            </div>
                            <h4 class="font-bold text-slate-700">Belum Ada Riwayat</h4>
                            <p class="text-slate-400 text-sm mt-1 max-w-xs mx-auto">Aktivitas laporanmu akan muncul di sini.</p>
                        </div>';
                    }
                    ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../layout/footer.php'; ?>