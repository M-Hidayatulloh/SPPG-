<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPPG App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { primary: '#059669', dark: '#0f172a' } }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex items-center justify-center h-screen">

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100">
        <div class="p-8">
            <div class="text-center mb-8">
                <img src="assets/img/logo.png" class="h-12 w-auto mx-auto mb-4" onerror="this.style.display='none'">
                <h1 class="text-3xl font-extrabold text-dark mb-2">Selamat Datang</h1>
                <p class="text-slate-500">Masuk untuk mengakses layanan SPPG.</p>
            </div>

            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='bg-red-100 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm text-center font-bold'>Username / Password salah!</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm text-center font-bold'>Berhasil Logout.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='bg-yellow-100 text-yellow-700 px-4 py-3 rounded-xl mb-4 text-sm text-center font-bold'>Silakan Login dulu.</div>";
                } else if($_GET['pesan'] == "daftar_sukses"){
                    echo "<div class='bg-primary/20 text-primary px-4 py-3 rounded-xl mb-4 text-sm text-center font-bold border border-primary/20'>Pendaftaran Berhasil! Silakan Login.</div>";
                }
            }
            ?>

            <form action="cek_login.php" method="POST">
                <div class="mb-5">
                    <label class="block text-slate-700 text-sm font-bold mb-2 ml-1">Username</label>
                    <input type="text" name="username" class="w-full px-5 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none transition" required placeholder="Masukkan username">
                </div>
                
                <div class="mb-6">
                    <label class="block text-slate-700 text-sm font-bold mb-2 ml-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="passInput" class="w-full pl-5 pr-12 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/10 outline-none transition" required placeholder="Masukkan password">
                        
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center cursor-pointer text-slate-400 hover:text-primary transition" onclick="togglePassword()">
                            <i class="bi bi-eye-slash" id="toggleIcon"></i>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-primary hover:bg-emerald-700 text-white font-bold py-3.5 rounded-xl transition shadow-lg shadow-primary/30 transform hover:-translate-y-0.5">
                    Masuk Sekarang
                </button>
            </form>
            <br>
 <center> 
    <a href="index.php" class="text-slate-500 text-sm">Kembali ke halaman utama</a>
 </center>
</div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passInput');
            const icon = document.getElementById('toggleIcon');
            
            if (input.type === 'password') {
                input.type = 'text'; // Ubah jadi teks
                icon.classList.remove('bi-eye-slash'); // Hapus icon mata coret
                icon.classList.add('bi-eye'); // Ganti icon mata terbuka
            } else {
                input.type = 'password'; // Balikin jadi titik-titik
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>

</body>
</html>