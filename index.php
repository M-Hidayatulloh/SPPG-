<?php 
include 'config/koneksi.php'; 
include 'layout/header.php'; 
?>

<div class="fixed inset-0 -z-20 transition-colors duration-300 bg-white dark:bg-black"></div>
<canvas id="dotsCanvas" class="fixed inset-0 -z-10 h-full w-full"></canvas>

<section class="relative pt-32 pb-20 lg:pt-40 overflow-hidden">
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-emerald-200/40 dark:bg-emerald-500/20 rounded-full blur-3xl animate-pulse -z-10"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-blue-200/40 dark:bg-blue-600/20 rounded-full blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 grid lg:grid-cols-2 gap-12 items-center relative z-10">
        <div class="text-center lg:text-left order-2 lg:order-1">
            <div class="inline-flex items-center gap-2 bg-white/80 dark:bg-neutral-900/80 backdrop-blur border border-slate-200 dark:border-neutral-800 rounded-full px-4 py-1.5 mb-6 shadow-sm">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                </span>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">Menu: <?php echo date('d M Y'); ?></span>
            </div>
            
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-slate-900 dark:text-white leading-tight mb-6">
                Gizi Cukup,<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-400 dark:from-emerald-400 dark:to-teal-300">Generasi Maju.</span>
            </h1>
            
            <p class="text-lg text-slate-600 dark:text-slate-400 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0 font-medium">
                Platform digital pemantauan dan distribusi makan bergizi gratis untuk sekolah-sekolah di Kecamatan Banyumanik.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="#menu" class="bg-slate-900 dark:bg-white text-white dark:text-black px-8 py-4 rounded-xl font-bold hover:bg-slate-800 dark:hover:bg-slate-200 transition flex items-center justify-center gap-2 shadow-lg hover:-translate-y-1 transform duration-200">
                    Lihat Menu <i class="bi bi-arrow-right"></i>
                </a>
                <a href="#lokasi" class="bg-white/50 dark:bg-neutral-900/50 backdrop-blur text-slate-700 dark:text-white border border-slate-200 dark:border-neutral-700 px-8 py-4 rounded-xl font-bold hover:bg-white dark:hover:bg-neutral-800 transition flex items-center justify-center gap-2">
                    <i class="bi bi-geo-alt"></i> Cek Lokasi
                </a>
            </div>
        </div>

        <div class="relative order-1 lg:order-2">
            <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white dark:border-neutral-800 transform rotate-2 hover:rotate-0 transition duration-500 group">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     class="w-full h-[300px] lg:h-[500px] object-cover transition duration-700 group-hover:scale-105">
                
                <div class="absolute bottom-6 left-6 bg-white/90 dark:bg-neutral-900/90 backdrop-blur-md p-4 rounded-2xl shadow-lg border border-white/50 dark:border-neutral-700 hidden md:flex items-center gap-4">
                    <div class="bg-emerald-100 dark:bg-emerald-500/20 p-3 rounded-full text-emerald-600 dark:text-emerald-400">
                        <i class="bi bi-shield-check-fill text-xl"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-slate-800 dark:text-white text-sm">Terverifikasi</h6>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Ahli Gizi Tersertifikasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="menu" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white">Menu Sehat Hari Ini</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Disiapkan segar untuk sekolah penerima manfaat.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $today = date('Y-m-d');
            $q_menu = mysqli_query($koneksi, "SELECT * FROM menus WHERE tanggal_menu = '$today'");
            
            if(mysqli_num_rows($q_menu) > 0){
                while($menu = mysqli_fetch_assoc($q_menu)){
                    $foto_db = $menu['foto'];
                    if (filter_var($foto_db, FILTER_VALIDATE_URL)) { $foto = $foto_db; } 
                    else { $foto = (!empty($foto_db)) ? $foto_db : ""; }
                    
                    $sekolah = !empty($menu['sekolah_penerima']) ? $menu['sekolah_penerima'] : "SDN Banyumanik 01";
                    
                    $energi  = isset($menu['kalori']) ? $menu['kalori'] : 0;
                    $protein = isset($menu['protein']) ? $menu['protein'] : 0;
                    $karbo   = isset($menu['karbo']) ? $menu['karbo'] : 0;
                    $lemak   = isset($menu['lemak']) ? $menu['lemak'] : 0;
                    $serat   = isset($menu['serat']) ? $menu['serat'] : 0;
            ?>
                <div class="group bg-white dark:bg-neutral-900 rounded-3xl overflow-hidden border border-slate-100 dark:border-neutral-800 shadow-lg hover:shadow-2xl dark:shadow-emerald-900/20 transition-all duration-300 flex flex-col h-full relative">
                    
                    <div class="h-64 overflow-hidden relative shrink-0">
                        <?php if(!empty($foto)): ?>
                            <img src="<?php echo $foto; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <?php else: ?>
                            <div class="w-full h-full bg-slate-100 dark:bg-neutral-800 flex items-center justify-center text-slate-300 dark:text-neutral-600"><i class="bi bi-image text-4xl"></i></div>
                        <?php endif; ?>
                        
                        <div class="absolute top-4 left-4 bg-white/90 dark:bg-black/80 backdrop-blur px-3 py-1.5 rounded-lg text-xs font-bold text-slate-800 dark:text-white shadow-sm flex items-center gap-1">
                            <i class="bi bi-building-fill text-emerald-500"></i> <?php echo $sekolah; ?>
                        </div>

                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6 pt-12">
                            <h3 class="text-xl font-bold text-white leading-tight"><?php echo $menu['nama_menu']; ?></h3>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex gap-2 mb-4 text-[10px] font-bold text-slate-500 dark:text-slate-400">
                            <span class="bg-slate-100 dark:bg-neutral-800 px-2 py-1 rounded"><?php echo $energi; ?> Kkal</span>
                            <span class="bg-slate-100 dark:bg-neutral-800 px-2 py-1 rounded"><?php echo $protein; ?>g Prot</span>
                        </div>

                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2 leading-relaxed flex-1 italic">"<?php echo $menu['deskripsi']; ?>"</p>
                        
                        <button onclick='openModalGizi(<?php echo json_encode($menu); ?>)' class="w-full py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 font-bold text-xs hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition mb-6 flex items-center justify-center gap-2">
                            <i class="bi bi-eye-fill"></i> Lihat Detail Gizi
                        </button>

                        <div class="mt-auto pt-4 border-t border-slate-100 dark:border-neutral-800">
                            <p class="text-xs font-bold text-slate-400 uppercase mb-3 text-center">Beri Penilaian</p>
                            <input type="hidden" id="rating-value-<?php echo $menu['id_menu']; ?>" value="0">
                            
                            <div class="flex justify-center gap-2 text-xl cursor-pointer mb-4" id="stars-<?php echo $menu['id_menu']; ?>">
                                <?php for($i=1; $i<=5; $i++): ?>
                                <i class="bi bi-star text-slate-300 hover:text-yellow-400 transition" onclick="setRating(<?php echo $i; ?>, <?php echo $menu['id_menu']; ?>)"></i>
                                <?php endfor; ?>
                            </div>

                            <div class="space-y-2">
                                <input type="text" id="name-<?php echo $menu['id_menu']; ?>" placeholder="Nama Kamu (Opsional)" class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 text-xs focus:ring-1 focus:ring-emerald-500 outline-none dark:text-white">
                                <textarea id="comment-<?php echo $menu['id_menu']; ?>" placeholder="Tulis ulasanmu disini..." rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-neutral-800 border border-slate-200 dark:border-neutral-700 text-xs focus:ring-1 focus:ring-emerald-500 outline-none dark:text-white resize-none"></textarea>
                            </div>

                            <button onclick="kirimUlasan(<?php echo $menu['id_menu']; ?>)" class="w-full mt-3 bg-slate-900 dark:bg-white text-white dark:text-black py-2 rounded-lg text-xs font-bold hover:bg-emerald-600 dark:hover:bg-slate-200 transition">
                                Kirim Ulasan
                            </button>
                        </div>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="col-span-full text-center py-16 bg-white/50 dark:bg-neutral-900/50 backdrop-blur rounded-3xl border-2 border-dashed border-slate-200 dark:border-neutral-700">
                    <h3 class="text-lg font-bold text-slate-700 dark:text-slate-200">Belum Ada Menu</h3>
                    <p class="text-slate-500 dark:text-slate-500">Menu untuk tanggal <?php echo date('d M Y'); ?> belum dirilis.</p>
                </div>
            <?php } ?>
        </div> 
        
        <div class="text-center mt-16">
            <a href="riwayat_menu.php" class="inline-flex items-center gap-3 px-8 py-4 bg-white dark:bg-neutral-900 text-slate-700 dark:text-slate-300 font-bold rounded-full hover:bg-slate-50 dark:hover:bg-neutral-800 border border-slate-200 dark:border-neutral-700 transition transform hover:-translate-y-1 shadow-md">
                <i class="bi bi-clock-history text-lg"></i> Lihat Riwayat Menu
            </a>
        </div>
    </div>
</section>

<section id="tim" class="py-24 relative overflow-hidden bg-slate-50/50 dark:bg-black/20">
    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-emerald-600 dark:text-emerald-400 font-bold tracking-widest uppercase text-xs bg-emerald-100 dark:bg-emerald-900/30 px-4 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-800 shadow-sm">Tim Profesional</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white mt-4 mb-4">Pengelola Dapur Sehat</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php
            $cek_tabel = mysqli_query($koneksi, "SHOW TABLES LIKE 'tim'");
            if(mysqli_num_rows($cek_tabel) > 0) {
                $q_tim = mysqli_query($koneksi, "SELECT * FROM tim");
                while($t = mysqli_fetch_assoc($q_tim)){
                    $foto_tim = !empty($t['foto']) ? $t['foto'] : "https://ui-avatars.com/api/?name=".urlencode($t['nama'])."&background=10b981&color=fff&size=256";
            ?>
                <div class="group text-center">
                    <div class="relative w-48 h-48 mx-auto mb-6 transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 rounded-full border-2 border-dashed border-emerald-300 dark:border-emerald-700 animate-[spin_10s_linear_infinite]"></div>
                        <div class="absolute inset-2 rounded-full bg-emerald-50 dark:bg-neutral-800"></div>
                        <img src="<?php echo $foto_tim; ?>" class="absolute inset-3 w-[calc(100%-1.5rem)] h-[calc(100%-1.5rem)] rounded-full object-cover shadow-xl border-4 border-white dark:border-neutral-800">
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white"><?php echo $t['nama']; ?></h3>
                    <p class="text-emerald-500 dark:text-emerald-400 text-xs font-bold uppercase tracking-widest mb-3"><?php echo $t['jabatan']; ?></p>
                </div>
            <?php 
                } 
            } else { echo "<p class='col-span-3 text-center text-slate-500'>Data tim belum tersedia.</p>"; }
            ?>
        </div>
    </div>
</section>

<section id="aduan" class="py-20 bg-white dark:bg-neutral-900 border-t border-slate-100 dark:border-neutral-800">
    <div class="max-w-5xl mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Pantau Aduan Masyarakat</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1">Transparansi status laporan dan tindak lanjut.</p>
        </div>

        <?php
        $q_aduan = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY tanggal_lapor DESC LIMIT 10");
        $data_aduan = [];
        while($row = mysqli_fetch_assoc($q_aduan)) { $data_aduan[] = $row; }
        $total_data = count($data_aduan);
        ?>

        <div class="block md:hidden space-y-4">
            <?php 
            if($total_data > 0):
                foreach($data_aduan as $index => $aduan):
                    $hidden_class = ($index >= 3) ? 'hidden aduan-item-hidden' : '';
                    
                    // STATUS
                    $status_text = $aduan['status'];
                    $status_class = "bg-slate-100 text-slate-600 dark:bg-neutral-800 dark:text-slate-400";
                    if($aduan['status'] == 'disetujui' || $aduan['status'] == 'selesai') $status_class = "bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400";
                    elseif($aduan['status'] == 'ditolak') $status_class = "bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400";
                    elseif($aduan['status'] == 'proses') $status_class = "bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400";

                    // KATEGORI
                    $kat_text = $aduan['jenis_laporan'];
                    $kat_icon = (strtolower($kat_text) == 'saran') ? "bi-lightbulb" : "bi-exclamation-triangle";
                    $kat_class = (strtolower($kat_text) == 'saran') 
                        ? "text-emerald-700 bg-emerald-50 border border-emerald-200 dark:text-emerald-300 dark:bg-emerald-900/40 dark:border-emerald-800"
                        : "text-rose-700 bg-rose-50 border border-rose-200 dark:text-rose-300 dark:bg-rose-900/40 dark:border-rose-800";
            ?>
            <div class="bg-white dark:bg-neutral-900 p-5 rounded-2xl border border-slate-200 dark:border-neutral-800 shadow-sm <?php echo $hidden_class; ?>">
                <div class="flex justify-between items-start mb-3">
                    <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 dark:bg-neutral-800 px-2 py-1 rounded">#<?php echo $aduan['nomor_tiket']; ?></span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                </div>
                
                <div class="mb-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold mb-2 <?php echo $kat_class; ?>">
                        <i class="bi <?php echo $kat_icon; ?>"></i> <?php echo $kat_text; ?>
                    </span>
                    <p class="text-sm text-slate-700 dark:text-slate-300 italic">"<?php echo nl2br($aduan['isi_laporan']); ?>"</p>
                </div>

                <?php if(!empty($aduan['tanggapan'])): ?>
                <div class="mt-3 pl-3 border-l-2 border-emerald-500 bg-emerald-50 dark:bg-emerald-900/10 p-3 rounded-r-lg">
                    <span class="text-[10px] font-bold text-emerald-600 block mb-1 uppercase"><i class="bi bi-reply-fill"></i> Balasan Petugas:</span>
                    <p class="text-xs text-slate-700 dark:text-slate-300"><?php echo $aduan['tanggapan']; ?></p>
                </div>
                <?php endif; ?>

                <p class="text-xs text-slate-400 dark:text-slate-500 mt-3 flex items-center gap-2 border-t border-slate-100 dark:border-neutral-800 pt-2">
                    <i class="bi bi-calendar-event"></i> <?php echo date('d M Y, H:i', strtotime($aduan['tanggal_lapor'])); ?>
                </p>
            </div>
            <?php endforeach; else: ?>
                <div class="text-center py-8 text-slate-400 text-sm">Belum ada laporan masuk.</div>
            <?php endif; ?>
        </div>

        <div class="hidden md:block overflow-hidden rounded-2xl shadow-sm border border-slate-200 dark:border-neutral-800">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 dark:bg-neutral-800 text-xs uppercase font-bold text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-4 w-40">Info Tiket</th>
                        <th class="px-6 py-4">Isi Laporan & Balasan</th>
                        <th class="px-6 py-4 w-40 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-neutral-800 bg-white dark:bg-neutral-900">
                    <?php 
                    if($total_data > 0):
                        foreach($data_aduan as $index => $aduan):
                            $hidden_class = ($index >= 3) ? 'hidden aduan-item-hidden' : '';
                            
                            // Status Badge
                            $status_badge = "bg-slate-100 text-slate-600 dark:bg-neutral-800 dark:text-slate-400";
                            if($aduan['status'] == 'disetujui' || $aduan['status'] == 'selesai') $status_badge = "bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400";
                            elseif($aduan['status'] == 'ditolak') $status_badge = "bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400";
                            elseif($aduan['status'] == 'proses') $status_badge = "bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400";

                            // Kategori
                            $kat = $aduan['jenis_laporan'];
                            $badge_kat = (strtolower($kat) == 'saran') 
                                ? 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-300 dark:bg-emerald-900/40 dark:border-emerald-800' 
                                : 'text-rose-700 bg-rose-50 border-rose-200 dark:text-rose-300 dark:bg-rose-900/40 dark:border-rose-800';
                            $icon_k = (strtolower($kat) == 'saran') ? "bi-lightbulb-fill" : "bi-exclamation-triangle-fill";
                    ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-neutral-800/50 transition <?php echo $hidden_class; ?>">
                        <td class="px-6 py-5 align-top">
                            <div class="font-mono font-bold text-slate-700 dark:text-slate-300 mb-1">#<?php echo $aduan['nomor_tiket']; ?></div>
                            <div class="text-xs text-slate-400"><?php echo date('d M Y', strtotime($aduan['tanggal_lapor'])); ?></div>
                            <div class="text-[10px] text-slate-400"><?php echo date('H:i', strtotime($aduan['tanggal_lapor'])); ?> WIB</div>
                        </td>
                        <td class="px-6 py-5 align-top">
                            <span class='inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase mb-2 border <?php echo $badge_kat; ?>'>
                                <i class="bi <?php echo $icon_k; ?>"></i> <?php echo $kat; ?>
                            </span>
                            <p class="text-slate-700 dark:text-slate-300 italic mb-3">"<?php echo nl2br($aduan['isi_laporan']); ?>"</p>
                            
                            <?php if(!empty($aduan['tanggapan'])): ?>
                            <div class="flex gap-3 p-3 bg-emerald-50 dark:bg-emerald-900/10 rounded-lg border border-emerald-100 dark:border-emerald-900/20">
                                <div class="shrink-0 text-emerald-600"><i class="bi bi-reply-fill text-xl"></i></div>
                                <div>
                                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 block uppercase mb-1">Tanggapan Petugas</span>
                                    <p class="text-sm text-slate-700 dark:text-slate-300"><?php echo $aduan['tanggapan']; ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-5 align-top text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase inline-block <?php echo $status_badge; ?>">
                                <?php echo $aduan['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan='3' class='text-center py-8 text-slate-400'>Belum ada laporan masuk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($total_data > 3): ?>
        <div class="text-center mt-6">
            <button onclick="toggleAduan()" id="btn-toggle-aduan" class="text-sm font-bold text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition flex items-center justify-center gap-2 mx-auto bg-slate-50 dark:bg-neutral-800 px-6 py-2 rounded-full border border-slate-200 dark:border-neutral-700 hover:border-emerald-500">
                Lihat Lebih Banyak <i class="bi bi-chevron-down"></i>
            </button>
        </div>
        <?php endif; ?>

        <div class="text-center mt-8">
            <a href="user/buat_laporan.php" class="inline-flex items-center gap-2 text-emerald-600 font-bold hover:underline text-sm">
                <i class="bi bi-pencil-square"></i> Ajukan Laporan Baru
            </a>
        </div>
    </div>
</section>

<section id="ulasan" class="py-20 relative bg-slate-50 dark:bg-neutral-900/30 border-t border-slate-200 dark:border-neutral-800">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center justify-between mb-12 gap-6">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Ulasan Terbaru</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-1">Apa kata mereka tentang menu hari ini?</p>
            </div>
            
            <div class="flex items-center gap-6 bg-white dark:bg-neutral-900 p-4 rounded-2xl shadow-sm border border-slate-200 dark:border-neutral-800">
                <div class="text-center">
                    <span class="block text-3xl font-black text-slate-900 dark:text-white">4.8</span>
                    <div class="flex text-yellow-400 text-xs gap-0.5">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                    </div>
                </div>
                <div class="h-10 w-px bg-slate-200 dark:bg-neutral-700"></div>
                <div class="text-sm">
                    <span class="block font-bold text-slate-700 dark:text-slate-300">Sangat Puas</span>
                    <span class="text-slate-400 text-xs">dari 120+ Ulasan</span>
                </div>
            </div>
        </div>

        <div id="ulasan-container" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8"></div>

        <div class="text-center hidden" id="btn-container-ulasan">
            <button onclick="toggleAllReviews()" id="btn-toggle-ulasan" class="inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-neutral-900 text-slate-600 dark:text-slate-300 text-sm font-bold rounded-full border border-slate-200 dark:border-neutral-700 hover:bg-slate-50 dark:hover:bg-neutral-800 transition shadow-sm">
                Lihat Semua Ulasan <i class="bi bi-chevron-down"></i>
            </button>
        </div>
    </div>
</section>

<section id="lokasi" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Lokasi & Kontak</h2>
        </div>
        <div class="bg-white dark:bg-neutral-900 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-black/50 overflow-hidden border border-slate-100 dark:border-neutral-800 flex flex-col lg:flex-row h-auto lg:h-[500px]">
            
            <div class="w-full lg:w-1/3 p-8 md:p-12 flex flex-col justify-center bg-white dark:bg-neutral-900 relative z-10 order-2 lg:order-1">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Dapur Banyumanik</h3>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">Jl. Karangrejo Raya No. 12,<br>Banyumanik, Kota Semarang</p>
                </div>
                
                <div class="space-y-4">
                    <a href="tel:+622476543210" class="flex items-center gap-4 hover:bg-slate-50 dark:hover:bg-neutral-800 p-2 rounded-xl transition">
                        <div class="w-10 h-10 rounded-full bg-slate-50 dark:bg-neutral-800 flex items-center justify-center text-slate-400 dark:text-slate-500"><i class="bi bi-telephone-fill"></i></div>
                        <div><p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Telepon</p><p class="text-sm font-bold text-slate-700 dark:text-slate-200">(024) 7654-3210</p></div>
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-4 hover:bg-slate-50 dark:hover:bg-neutral-800 p-2 rounded-xl transition">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400"><i class="bi bi-whatsapp"></i></div>
                        <div><p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">WhatsApp</p><p class="text-sm font-bold text-emerald-600 dark:text-emerald-400">Chat Admin</p></div>
                    </a>
                    <a href="mailto:info@sppg.id" class="flex items-center gap-4 hover:bg-slate-50 dark:hover:bg-neutral-800 p-2 rounded-xl transition">
                        <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400"><i class="bi bi-envelope-fill"></i></div>
                        <div><p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Email</p><p class="text-sm font-bold text-blue-600 dark:text-blue-400">info@sppg.id</p></div>
                    </a>
                </div>
            </div>
            
            <div class="w-full lg:w-2/3 h-64 lg:h-full relative order-1 lg:order-2">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.4314064664113!2d110.40519231127531!3d-7.0758788693278225!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708900374480b9%3A0x2c153099f25a0a19!2sSPPG%20Dapur%20Banyumanik!5e0!3m2!1sid!2sid!4v1770254444635!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<div id="modalGizi" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeModalGizi()"></div>
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white dark:bg-neutral-900 w-full max-w-md rounded-3xl p-8 relative z-10 shadow-2xl animate-fade-in border border-slate-100 dark:border-neutral-800">
            <button onclick="closeModalGizi()" class="absolute top-4 right-4 text-slate-400 hover:text-red-500 w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 dark:bg-neutral-800 transition"><i class="bi bi-x-lg"></i></button>
            
            <h3 id="modalTitle" class="text-2xl font-extrabold text-slate-900 dark:text-white mb-2 pr-8">Nama Menu</h3>
            <p class="text-emerald-500 text-xs font-bold uppercase tracking-widest mb-6 border-b border-slate-100 dark:border-neutral-800 pb-2">Informasi Nilai Gizi Per Porsi</p>
            
            <div class="grid grid-cols-2 gap-4 text-center">
                <div class="bg-orange-50 dark:bg-orange-900/20 p-4 rounded-2xl border border-orange-100 dark:border-orange-800 col-span-2 flex flex-col items-center justify-center">
                    <span class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mb-2"><i class="bi bi-lightning-charge-fill"></i></span>
                    <span class="block text-xs font-bold text-orange-600 dark:text-orange-400 uppercase">Energi Total</span>
                    <span class="text-3xl font-black text-slate-800 dark:text-white mt-1"><span id="modalKalori">0</span> <span class="text-base font-bold">Kkal</span></span>
                </div>
                <div class="bg-slate-50 dark:bg-neutral-800 p-4 rounded-xl border border-slate-100 dark:border-neutral-700">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">Protein</span>
                    <span id="modalProtein" class="text-xl font-extrabold text-slate-800 dark:text-white">0g</span>
                </div>
                <div class="bg-slate-50 dark:bg-neutral-800 p-4 rounded-xl border border-slate-100 dark:border-neutral-700">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">Karbohidrat</span>
                    <span id="modalKarbo" class="text-xl font-extrabold text-slate-800 dark:text-white">0g</span>
                </div>
                <div class="bg-slate-50 dark:bg-neutral-800 p-4 rounded-xl border border-slate-100 dark:border-neutral-700">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">Lemak</span>
                    <span id="modalLemak" class="text-xl font-extrabold text-slate-800 dark:text-white">0g</span>
                </div>
                <div class="bg-slate-50 dark:bg-neutral-800 p-4 rounded-xl border border-slate-100 dark:border-neutral-700">
                    <span class="block text-[10px] uppercase font-bold text-slate-400">Serat</span>
                    <span id="modalSerat" class="text-xl font-extrabold text-slate-800 dark:text-white">0g</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- 1. MODAL GIZI LOGIC ---
    function openModalGizi(data) {
        document.getElementById('modalTitle').innerText = data.nama_menu;
        document.getElementById('modalKalori').innerText = data.kalori;
        document.getElementById('modalProtein').innerText = data.protein + 'g';
        document.getElementById('modalKarbo').innerText = data.karbo + 'g';
        document.getElementById('modalLemak').innerText = data.lemak + 'g';
        document.getElementById('modalSerat').innerText = data.serat + 'g';
        document.getElementById('modalGizi').classList.remove('hidden');
    }
    function closeModalGizi() {
        document.getElementById('modalGizi').classList.add('hidden');
    }

    // --- 2. ADUAN TOGGLE LOGIC ---
    let isAduanOpen = false;
    function toggleAduan() {
        const items = document.querySelectorAll('.aduan-item-hidden');
        const btn = document.getElementById('btn-toggle-aduan');
        isAduanOpen = !isAduanOpen;
        items.forEach(item => {
            item.classList.toggle('hidden');
        });
        if (isAduanOpen) {
            btn.innerHTML = 'Tampilkan Sedikit <i class="bi bi-chevron-up"></i>';
        } else {
            btn.innerHTML = 'Lihat Lebih Banyak <i class="bi bi-chevron-down"></i>';
            document.getElementById('aduan').scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    }

    // --- 3. RATING & ULASAN LOGIC (LocalStorage) ---
    const defaultReviews = [
        { name: "Andi Saputra", rating: 5, comment: "Enak banget menunya!", avatarName: "Andi+S" },
        { name: "Siti Aminah", rating: 5, comment: "Gizi seimbang, mantap.", avatarName: "Siti+A" },
        { name: "Budi Guru", rating: 4, comment: "Porsi pas untuk anak.", avatarName: "Budi+G" }
    ];
    let isExpanded = false;

    function setRating(val, id) {
        document.getElementById('rating-value-' + id).value = val;
        const container = document.getElementById('stars-' + id);
        const stars = container.getElementsByTagName('i');
        for (let i = 0; i < stars.length; i++) {
            if (i < val) {
                stars[i].classList.remove('bi-star', 'text-slate-300');
                stars[i].classList.add('bi-star-fill', 'text-yellow-400');
            } else {
                stars[i].classList.remove('bi-star-fill', 'text-yellow-400');
                stars[i].classList.add('bi-star', 'text-slate-300');
            }
        }
    }

    function kirimUlasan(id) {
        const rating = document.getElementById('rating-value-' + id).value;
        const nameInput = document.getElementById('name-' + id).value;
        const commentInput = document.getElementById('comment-' + id).value;
        
        const isDark = document.documentElement.classList.contains('dark');
        const swalBg = isDark ? '#171717' : '#ffffff';
        const swalColor = isDark ? '#f1f5f9' : '#334155';

        if (rating == 0) {
            Swal.fire({ icon: 'warning', title: 'Rating Kosong', text: 'Klik bintang dulu ya!', confirmButtonColor: '#f59e0b', background: swalBg, color: swalColor });
            return;
        }
        
        const name = nameInput.trim() !== "" ? nameInput : "Warga Sekolah";
        const comment = commentInput.trim() !== "" ? commentInput : "Tidak ada komentar.";

        const newReview = {
            name: name,
            rating: parseInt(rating),
            comment: comment,
            avatarName: encodeURIComponent(name),
            date: new Date().toLocaleDateString('id-ID')
        };

        let reviews = JSON.parse(localStorage.getItem('sppg_reviews')) || [];
        reviews.unshift(newReview); 
        localStorage.setItem('sppg_reviews', JSON.stringify(reviews));

        loadReviews();
        
        document.getElementById('name-' + id).value = '';
        document.getElementById('comment-' + id).value = '';
        setRating(0, id); 
        
        Swal.fire({ icon: 'success', title: 'Terima Kasih!', text: 'Ulasan terkirim.', confirmButtonColor: '#10b981', timer: 1500, showConfirmButton: false, background: swalBg, color: swalColor });
        document.getElementById('ulasan').scrollIntoView({behavior: 'smooth'});
    }

    function loadReviews() {
        const container = document.getElementById('ulasan-container');
        const btnContainer = document.getElementById('btn-container-ulasan');
        const btnToggle = document.getElementById('btn-toggle-ulasan');

        const localReviews = JSON.parse(localStorage.getItem('sppg_reviews')) || [];
        const allReviews = [...localReviews, ...defaultReviews];

        const limit = 3;
        const total = allReviews.length;
        let reviewsToShow = isExpanded ? allReviews : allReviews.slice(0, limit);

        if (isExpanded) btnToggle.innerHTML = 'Tampilkan Sedikit <i class="bi bi-chevron-up"></i>';
        else btnToggle.innerHTML = 'Lihat Semua Ulasan <i class="bi bi-chevron-down"></i>';

        let html = '';
        reviewsToShow.forEach(rev => {
            let starsHtml = '';
            for(let i=1; i<=5; i++) {
                starsHtml += i <= rev.rating ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
            }
            const isNew = localReviews.some(r => r.comment === rev.comment && r.name === rev.name);
            const badgeNew = isNew ? '<div class="absolute top-4 right-4 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded">Baru</div>' : '';

            html += `
                <div class="bg-white dark:bg-neutral-900 p-6 rounded-3xl border border-slate-100 dark:border-neutral-800 shadow-sm relative hover:border-emerald-200 dark:hover:border-emerald-900/50 transition duration-300">
                    <i class="bi bi-quote absolute top-6 right-6 text-4xl text-slate-100 dark:text-neutral-800 -z-0"></i>
                    ${badgeNew}
                    <div class="flex items-center gap-3 mb-4 relative z-10">
                        <img src="https://ui-avatars.com/api/?name=${rev.avatarName}&background=random" class="w-10 h-10 rounded-full shadow-sm">
                        <div>
                            <h5 class="font-bold text-slate-800 dark:text-white text-sm">${rev.name}</h5>
                            <div class="flex text-yellow-400 text-[10px] gap-0.5">${starsHtml}</div>
                        </div>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 text-sm italic relative z-10">"${rev.comment}"</p>
                </div>
            `;
        });

        container.innerHTML = html;
        if (total > limit) btnContainer.classList.remove('hidden');
        else btnContainer.classList.add('hidden');
    }

    function toggleAllReviews() {
        isExpanded = !isExpanded;
        loadReviews();
    }

    document.addEventListener('DOMContentLoaded', loadReviews);

    // --- 4. CANVAS ANIMATION ---
    const canvas = document.getElementById('dotsCanvas'); const ctx = canvas.getContext('2d'); let width, height; let mouse = { x: -1000, y: -1000 }; const spacing = 30; const baseRadius = 1; let hoverRadius = 200; function resize() { width = canvas.width = window.innerWidth; height = canvas.height = window.innerHeight; if (width < 768) { hoverRadius = 100; } else { hoverRadius = 200; } } window.addEventListener('resize', resize); resize(); window.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; }); window.addEventListener('touchmove', (e) => { if(e.touches.length > 0) { mouse.x = e.touches[0].clientX; mouse.y = e.touches[0].clientY; } }); function isDarkMode() { return document.documentElement.classList.contains('dark'); } function draw() { ctx.clearRect(0, 0, width, height); const isDark = isDarkMode(); const dotColor = isDark ? '255, 255, 255' : '16, 185, 129'; for (let x = 0; x < width; x += spacing) { for (let y = 0; y < height; y += spacing) { const dx = mouse.x - x; const dy = mouse.y - y; const distance = Math.sqrt(dx * dx + dy * dy); let radius = baseRadius; if (distance < hoverRadius) { radius = 1 + (3.5 - 1) * (1 - distance / hoverRadius); } ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fillStyle = `rgba(${dotColor}, ${distance < hoverRadius ? 0.8 : 0.2})`; ctx.fill(); }} requestAnimationFrame(draw); } draw();
</script>

<?php include 'layout/footer.php'; ?>