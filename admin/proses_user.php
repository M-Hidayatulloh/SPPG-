<?php
session_start();
include '../config/koneksi.php';

// Cek hak akses
if($_SESSION['role'] != "admin"){
    header("location:../index.php"); exit();
}

$aksi = isset($_REQUEST['aksi']) ? $_REQUEST['aksi'] : '';

// --- TAMBAH USER ---
if($aksi == "tambah"){
    $nama     = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $password = md5($_POST['password']); // Enkripsi MD5
    $role     = $_POST['role'];

    // Cek username kembar
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        header("location:kelola_user.php?pesan=username_ada");
    } else {
        $query = "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";
        if(mysqli_query($koneksi, $query)){
            header("location:kelola_user.php?pesan=sukses_tambah");
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }

// --- HAPUS USER ---
} elseif($aksi == "hapus"){
    $id = $_GET['id'];
    
    // Cegah hapus diri sendiri (Extra Security)
    if($id == $_SESSION['id_user']){
        header("location:kelola_user.php?pesan=gagal_hapus_diri");
        exit();
    }

    mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");
    header("location:kelola_user.php?pesan=sukses_hapus");
}
?>