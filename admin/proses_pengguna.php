<?php
session_start();

// HANYA ADMIN
if(!isset($_SESSION['status']) || $_SESSION['role'] != 'admin'){
    header("location:../login.php"); exit();
}

include '../config/koneksi.php';

// --- TAMBAH USER ---
if(isset($_POST['tambah'])){
    $nama = htmlspecialchars($_POST['nama']);
    $user = htmlspecialchars($_POST['username']);
    $role = $_POST['role'];
    $pass = $_POST['password'];

    // 1. Cek Username Kembar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$user'");
    if(mysqli_num_rows($cek) > 0){
        header("location:kelola_pengguna.php?pesan=gagal_username");
        exit();
    }

    // 2. Hash Password (Keamanan)
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

    // 3. Simpan
    $query = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass_hash', '$role')";
    
    if(mysqli_query($koneksi, $query)){
        header("location:kelola_pengguna.php?pesan=sukses_tambah");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// --- HAPUS USER ---
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    
    // Cegah Admin hapus diri sendiri (Safety)
    if($id == $_SESSION['id_user']){
        header("location:kelola_pengguna.php?pesan=gagal_hapus_diri");
        exit();
    }

    mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
    header("location:kelola_pengguna.php?pesan=sukses_hapus");
}
?>