<?php 
// Mengaktifkan session php
session_start();
 
// Menghubungkan dengan koneksi
include 'config/koneksi.php';
 
// Menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = md5($_POST['password']); // Pastikan pakai md5 atau password_verify sesuai database kamu
 
// Menyeleksi data admin dengan username dan password yang sesuai
$login = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username' AND password='$password'");
 
// Menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);
 
if($cek > 0){
	$data = mysqli_fetch_assoc($login);
 
    // SIMPAN DATA PENTING KE SESSION
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $data['nama_lengkap']; // Penting buat dashboard
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['status'] = "login";
    $_SESSION['role'] = $data['role']; // INI KUNCINYA!
 
	// CEK ROLE & REDIRECT
	if($data['role'] == "user"){
        // User Biasa -> Ke Folder User
		header("location:user/index.php");
 
	} else if($data['role'] == "admin" || $data['role'] == "pengelola_menu" || $data['role'] == "pengelola_laporan"){
        // Tim Admin/Pengelola -> Ke Folder Admin
		header("location:admin/index.php");
 
	} else {
        // Role tidak dikenali
		header("location:login.php?pesan=gagal");
	}
    
}else{
	header("location:login.php?pesan=gagal");
}
?>