<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }

// LOGIKA PATH
$in_subfolder = false;
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) {
    $in_subfolder = true;
}

// --- FUNGSI ANTI-ERROR ---
if (!function_exists('url')) {
    function url($path, $in_subfolder) { 
        return $in_subfolder ? "../" . $path : $path; 
    }
}

if (!function_exists('isActive')) {
    function isActive($target_file) {
        $current_file = basename($_SERVER['PHP_SELF']);
        if ($current_file == $target_file) {
            return "bg-slate-900 text-white dark:bg-white dark:text-black shadow-md transform scale-105 pointer-events-none";
        } else {
            return "text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-slate-100 dark:hover:bg-neutral-800";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPG - Dapur Banyumanik</title>
    
    <?php $path_logo = $in_subfolder ? "../assets/img/logo.png" : "assets/img/logo.png"; ?>
    <link rel="icon" type="image/png" href="<?php echo $path_logo; ?>">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { primary: '#10b981', dark: '#0f172a' },
                    fontFamily: { 'sans': ['Plus Jakarta Sans', 'Inter', 'sans-serif'] },
                    animation: { 'slide-down': 'slideDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards', 'fade-in': 'fadeIn 0.5s ease-out forwards' },
                    keyframes: { slideDown: { '0%': { transform: 'translateY(-100%)' }, '100%': { transform: 'translateY(0)' } }, fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } } }
                }
            }
        }
    </script>
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-black text-slate-800 dark:text-slate-200 antialiased flex flex-col min-h-screen overflow-x-hidden selection:bg-emerald-500 selection:text-white">

    <nav class="fixed top-0 left-0 right-0 z-50 flex justify-center px-4 pt-4 md:pt-6 pointer-events-none animate-slide-down">
        
        <div class="pointer-events-auto w-full max-w-6xl bg-white/80 dark:bg-neutral-900/80 backdrop-blur-xl border border-white/50 dark:border-white/10 shadow-xl shadow-slate-200/50 dark:shadow-black/50 rounded-full pl-6 pr-3 py-3 flex justify-between items-center transition-all duration-300">
            
            <a href="<?php echo url('index.php', $in_subfolder); ?>" class="flex items-center gap-3 group mr-auto shrink-0 relative py-1">
                <div class="absolute inset-0 bg-emerald-400 blur-xl opacity-0 group-hover:opacity-30 transition duration-500 rounded-full"></div>
                <img src="<?php echo url('assets/img/logo BGNN.png', $in_subfolder); ?>" alt="Logo" class="h-8 md:h-9 w-auto object-contain group-hover:rotate-6 transition-transform duration-500"> 
                <div class="flex flex-col justify-center">
                    <span class="font-extrabold text-lg leading-none text-slate-900 dark:text-white tracking-tight">SPPG</span>
                    <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-500 leading-none mt-0.5 tracking-widest uppercase">Banyumanik</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-1 bg-slate-100/80 dark:bg-white/5 rounded-full p-1.5 border border-slate-200/50 dark:border-white/5 mx-6">
                
                <?php if(isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                    
                    <?php $role = $_SESSION['role']; ?>

                    <?php if($role == 'admin'): ?>
                        <a href="<?php echo url('admin/index.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('index.php'); ?>">Dashboard</a>
                    <?php endif; ?>
                    
                    <?php if($role == 'admin'): ?>
                        <a href="<?php echo url('admin/kelola_pengguna.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('kelola_pengguna.php'); ?>">Users</a>
                        <a href="<?php echo url('admin/kelola_tim.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('kelola_tim.php'); ?>">Tim SPPG</a>
                    <?php endif; ?>

                    <?php if($role == 'admin' || $role == 'pengelola_menu'): ?>
                        <a href="<?php echo url('admin/kelola_sekolah.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('kelola_sekolah.php'); ?>">Sekolah</a>
                        <a href="<?php echo url('admin/kelola_menu.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('kelola_menu.php'); ?>">Menu</a>
                    <?php endif; ?>
                    
                    <?php if($role == 'admin' || $role == 'pengelola_laporan'): ?>
                        <a href="<?php echo url('admin/kelola_laporan.php', $in_subfolder); ?>" class="px-5 py-2 rounded-full text-xs font-bold transition-all duration-300 ease-out <?php echo isActive('kelola_laporan.php'); ?>">Laporan</a>
                    <?php endif; ?>

                <?php else: ?>
                    
                    <?php 
                        // --- LOGIKA TOMBOL HOME & MENU (JS SCROLLSPY) ---
                        // Kita hapus isActive() PHP di sini agar JS bisa mengambil alih
                        // Kita beri ID khusus untuk dimanipulasi JS
                        
                        $is_home_page = (basename($_SERVER['PHP_SELF']) == 'index.php');
                        $menu_link = $is_home_page ? '#menu' : url('index.php#menu', $in_subfolder);
                        
                        // Default Style (Netral, nanti JS yang warnai)
                        $base_style = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300";
                    ?>

                    <a href="<?php echo url('index.php', $in_subfolder); ?>" id="nav-link-home" class="<?php echo $base_style; ?>">Home</a>
                    <a href="<?php echo $menu_link; ?>" id="nav-link-menu" class="<?php echo $base_style; ?>">Menu Hari Ini</a>
                    
                    <a href="<?php echo url('user/buat_laporan.php', $in_subfolder); ?>" class="<?php echo $base_style . ' ' . isActive('buat_laporan.php'); ?>">Lapor</a>
                
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button id="theme-toggle" class="w-10 h-10 rounded-full bg-slate-50 dark:bg-white/5 text-slate-500 dark:text-yellow-400 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-white/10 transition-all duration-300 border border-slate-200 dark:border-white/5 shadow-sm">
                    <i id="theme-toggle-dark-icon" class="bi bi-moon-stars-fill hidden text-xs md:text-sm"></i>
                    <i id="theme-toggle-light-icon" class="bi bi-sun-fill hidden text-xs md:text-sm"></i>
                </button>

                <?php if(isset($_SESSION['status']) && $_SESSION['status'] == 'login'): ?>
                    <a href="<?php echo url('logout.php', $in_subfolder); ?>" class="hidden lg:flex px-5 py-2.5 bg-slate-900 dark:bg-white text-white dark:text-black rounded-full text-xs font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition items-center gap-2 hover:bg-red-600 hover:text-white dark:hover:bg-red-600 dark:hover:text-white">Keluar <i class="bi bi-box-arrow-right"></i></a>
                <?php else: ?>
                    <a href="<?php echo url('login.php', $in_subfolder); ?>" 
                       class="hidden lg:flex items-center gap-2 px-6 py-2.5 rounded-full text-xs font-bold transition-all hover:-translate-y-0.5 shadow-lg shadow-slate-500/20 bg-slate-800 hover:bg-slate-900 text-white dark:bg-white dark:text-black">
                        Login Admin
                    </a>
                <?php endif; ?>
               
                <button onclick="toggleSidebar()" class="lg:hidden w-10 h-10 rounded-full bg-slate-100 dark:bg-white/10 text-slate-800 dark:text-white flex items-center justify-center active:scale-95 transition">
                    <i class="bi bi-list text-xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 z-[60] hidden backdrop-blur-sm transition-opacity opacity-0"></div>
    <div id="mobileSidebar" class="fixed top-0 right-0 w-[85%] max-w-[300px] h-full bg-white dark:bg-neutral-900 z-[70] transform translate-x-full transition-transform duration-300 shadow-2xl flex flex-col border-l border-slate-100 dark:border-neutral-800">
        <div class="p-6 border-b border-slate-100 dark:border-neutral-800 flex justify-between items-center bg-slate-50/50 dark:bg-black/20">
            <div>
                <span class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest block mb-1">Navigasi</span>
                <h2 class="font-bold text-xl text-slate-900 dark:text-white">Menu Utama</h2>
            </div>
            <button onclick="toggleSidebar()" class="w-8 h-8 rounded-full bg-slate-200 dark:bg-neutral-800 text-slate-500 hover:text-red-500 flex items-center justify-center">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="p-4 flex-1 overflow-y-auto space-y-2">
            <?php 
            if(isset($_SESSION['status']) && $_SESSION['status'] == 'login'): 
                $role = $_SESSION['role'];
            ?>
                <?php if($role == 'admin'): ?>
                <a href="<?php echo url('admin/index.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                    <i class="bi bi-grid-1x2-fill text-emerald-500"></i> Dashboard
                </a>
                <?php endif; ?>
                
                <?php if($role == 'admin'): ?>
                    <a href="<?php echo url('admin/kelola_pengguna.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                        <i class="bi bi-person-badge-fill text-purple-500"></i> Kelola Users
                    </a>
                    <a href="<?php echo url('admin/kelola_tim.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                        <i class="bi bi-people-fill text-purple-500"></i> Tim SPPG
                    </a>
                <?php endif; ?>

                <?php if($role == 'admin' || $role == 'pengelola_menu'): ?>
                    <a href="<?php echo url('admin/kelola_sekolah.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                        <i class="bi bi-building-fill text-blue-500"></i> Data Sekolah
                    </a>
                    <a href="<?php echo url('admin/kelola_menu.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                        <i class="bi bi-egg-fried text-orange-500"></i> Menu Gizi
                    </a>
                <?php endif; ?>

                <?php if($role == 'admin' || $role == 'pengelola_laporan'): ?>
                    <a href="<?php echo url('admin/kelola_laporan.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-700 dark:text-slate-300 transition">
                        <i class="bi bi-envelope-paper-fill text-amber-500"></i> Laporan
                    </a>
                <?php endif; ?>

                <div class="border-t border-slate-100 dark:border-neutral-800 my-2"></div>
                
                <a href="<?php echo url('logout.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl bg-red-50 dark:bg-red-900/10 text-red-600 dark:text-red-400 font-bold mt-2 hover:bg-red-600 hover:text-white dark:hover:bg-red-600 dark:hover:text-white transition">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>

            <?php else: ?>
                
                <a href="<?php echo url('index.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-white/10 dark:text-white font-bold transition">
                    <i class="bi bi-house-door-fill text-emerald-500"></i> Home
                </a>
                <a href="<?php echo url('index.php#menu', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-600 dark:text-slate-400 transition">
                    <i class="bi bi-calendar-check text-slate-400"></i> Menu Hari Ini
                </a>
                <a href="<?php echo url('user/buat_laporan.php', $in_subfolder); ?>" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-slate-50 dark:hover:bg-neutral-800 font-bold text-slate-600 dark:text-slate-400 transition">
                    <i class="bi bi-chat-left-text text-slate-400"></i> Lapor / Saran
                </a>
                
                <div class="mt-8 pt-6 border-t border-slate-100 dark:border-neutral-800">
                    <a href="<?php echo url('login.php', $in_subfolder); ?>" class="flex items-center justify-center gap-2 w-full py-4 bg-slate-900 dark:bg-white dark:text-black text-white text-sm font-bold rounded-2xl shadow-xl">
                        <i class="bi bi-shield-lock-fill"></i> Login Admin
                    </a>
                </div>

            <?php endif; ?>
        </div>
    </div>

    <script>
        // --- LOGIKA SCROLLSPY (JS MENGGANTIKAN PHP ACTIVE) ---
        const navHome = document.getElementById('nav-link-home');
        const navMenu = document.getElementById('nav-link-menu');
        
        // Class untuk kondisi Aktif & Tidak Aktif
        const activeClass = "bg-slate-900 text-white dark:bg-white dark:text-black shadow-md transform scale-105";
        const inactiveClass = "text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-slate-100 dark:hover:bg-neutral-800";

        function updateNav() {
            // Jika elemen tidak ada (misal di halaman admin), stop
            if (!navHome || !navMenu) return;

            // Cek apakah kita ada di halaman index.php?
            const path = window.location.pathname;
            const isIndex = path.includes("index.php") || path.endsWith("/");

            if (isIndex) {
                const menuSection = document.getElementById('menu');
                // Jika section menu ada & posisi scroll sudah mencapainya
                if (menuSection && window.scrollY >= (menuSection.offsetTop - 150)) {
                    // MENU AKTIF
                    navMenu.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + activeClass;
                    navHome.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + inactiveClass;
                } else {
                    // HOME AKTIF
                    navHome.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + activeClass;
                    navMenu.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + inactiveClass;
                }
            } else {
                // Di halaman lain (misal buat_laporan.php), matikan keduanya atau buat inactive
                navHome.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + inactiveClass;
                navMenu.className = "px-6 py-2 rounded-full text-xs font-bold transition-all duration-300 " + inactiveClass;
            }
        }

        // Jalankan saat scroll & saat load
        window.addEventListener('scroll', updateNav);
        window.addEventListener('load', updateNav);

        // --- Logic Sidebar Mobile & Theme (Bawaan) ---
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const body = document.body;

        function toggleSidebar() {
            if (sidebar.classList.contains('translate-x-full')) {
                sidebar.classList.remove('translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
                body.classList.add('overflow-hidden');
            } else {
                sidebar.classList.add('translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
                body.classList.remove('overflow-hidden');
            }
        }

        var themeToggleBtn = document.getElementById('theme-toggle');
        var darkIcon = document.getElementById('theme-toggle-dark-icon');
        var lightIcon = document.getElementById('theme-toggle-light-icon');

        if (document.documentElement.classList.contains('dark')) {
            lightIcon.classList.remove('hidden');
        } else {
            darkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
    <main class="flex-grow">