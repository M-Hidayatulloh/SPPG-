<?php
include 'config/koneksi.php';

echo "<h3>PEMBUATAN AKUN ADMIN & USER</h3>";

// 1. DATA AKUN BARU
$admin_user = "admin_super";
$admin_pass = md5("admin123"); // Enkripsi MD5
$admin_nama = "Super Admin";
$admin_role = "admin";

$user_user  = "pelanggan01";
$user_pass  = md5("user123");
$user_nama  = "Budi Santoso";
$user_role  = "user";

// 2. BERSIHKAN DATA LAMA (Hapus jika ada username kembar biar tidak error)
mysqli_query($koneksi, "DELETE FROM users WHERE username='$admin_user'");
mysqli_query($koneksi, "DELETE FROM users WHERE username='$user_user'");

// 3. MASUKKAN DATA BARU
$q1 = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$admin_nama', '$admin_user', '$admin_pass', '$admin_role')";
$q2 = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$user_nama', '$user_user', '$user_pass', '$user_role')";

if(mysqli_query($koneksi, $q1)){
    echo "<div style='color:green'>✅ Sukses buat akun Admin: <b>admin_super</b></div>";
} else {
    echo "<div style='color:red'>❌ Gagal Admin: ".mysqli_error($koneksi)."</div>";
}

if(mysqli_query($koneksi, $q2)){
    echo "<div style='color:blue'>✅ Sukses buat akun User: <b>pelanggan01</b></div>";
} else {
    echo "<div style='color:red'>❌ Gagal User: ".mysqli_error($koneksi)."</div>";
}

echo "<br><a href='login.php'>Login Sekarang</a>";
?>