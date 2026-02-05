<?php
session_start();
if($_SESSION['status'] != "login" || $_SESSION['role'] != "admin"){
    header("location:../login.php?pesan=belum_login");
    exit();
}

include '../config/koneksi.php';

// Ambil ID dan Status baru dari URL (Link tombol tadi)
$id = $_GET['id'];
$status_baru = $_GET['status']; // Bisa 'disetujui' atau 'ditolak'

// Update Database
$query = "UPDATE laporan SET status='$status_baru' WHERE id_laporan='$id'";

if(mysqli_query($koneksi, $query)){
    echo "<script>alert('Status laporan berhasil diubah!'); window.location='kelola_laporan.php';</script>";
} else {
    echo "<script>alert('Gagal mengubah status!'); window.location='kelola_laporan.php';</script>";
}
?>