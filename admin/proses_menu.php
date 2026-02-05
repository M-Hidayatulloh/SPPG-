<?php
session_start();
include '../config/koneksi.php';

// 1. CEK HAK AKSES
if(!isset($_SESSION['status']) || !in_array($_SESSION['role'], ['admin', 'pengelola_menu'])){
    header("location:../login.php?pesan=akses_ditolak"); exit();
}

// 2. FUNGSI UPLOAD FOTO (LOCAL STORAGE)
function uploadFoto($file){
    $target_dir = "../assets/img/menu/";
    // Buat folder jika belum ada
    if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }

    $filename = $file['name'];
    $tmp_name = $file['tmp_name'];
    $new_name = date('dmYHis') . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $filename);
    
    if(move_uploaded_file($tmp_name, $target_dir . $new_name)){
        return "assets/img/menu/" . $new_name;
    }
    return false;
}

// ==========================================
// 3. EKSEKUSI DATABASE
// ==========================================

// --- TAMBAH MENU ---
if(isset($_POST['tambah'])){
    $nama_menu  = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $id_sekolah = $_POST['id_sekolah']; // Wajib ada
    $tanggal    = $_POST['tanggal_menu'];
    
    // Gizi
    $kalori  = !empty($_POST['kalori']) ? $_POST['kalori'] : 0;
    $protein = !empty($_POST['protein']) ? $_POST['protein'] : 0;
    $karbo   = !empty($_POST['karbo']) ? $_POST['karbo'] : 0;
    $lemak   = !empty($_POST['lemak']) ? $_POST['lemak'] : 0;
    $serat   = !empty($_POST['serat']) ? $_POST['serat'] : 0;

    $id_penginput = $_SESSION['id_user'];

    // Upload Foto
    $foto = "";
    if(!empty($_FILES['foto']['name'])){
        $foto = uploadFoto($_FILES['foto']);
    }

    $q = "INSERT INTO menus (nama_menu, deskripsi, id_sekolah, tanggal_menu, kalori, protein, karbo, lemak, serat, foto, id_penginput) 
          VALUES ('$nama_menu', '$deskripsi', '$id_sekolah', '$tanggal', '$kalori', '$protein', '$karbo', '$lemak', '$serat', '$foto', '$id_penginput')";
    
    if(mysqli_query($koneksi, $q)){
        header("Location: kelola_menu.php?pesan=sukses_tambah");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// --- EDIT MENU ---
elseif(isset($_POST['edit'])){
    $id         = $_POST['id_menu'];
    $nama_menu  = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $id_sekolah = $_POST['id_sekolah'];
    $tanggal    = $_POST['tanggal_menu'];
    
    $kalori  = $_POST['kalori'];
    $protein = $_POST['protein'];
    $karbo   = $_POST['karbo'];
    $lemak   = $_POST['lemak'];
    $serat   = $_POST['serat'];

    $q_foto = "";
    if(!empty($_FILES['foto']['name'])){
        $new_foto = uploadFoto($_FILES['foto']);
        if($new_foto){
            // Hapus foto lama
            $cek = mysqli_query($koneksi, "SELECT foto FROM menus WHERE id_menu='$id'");
            $d = mysqli_fetch_assoc($cek);
            if(!empty($d['foto']) && file_exists("../".$d['foto'])) unlink("../".$d['foto']);
            
            $q_foto = ", foto='$new_foto'";
        }
    }

    $q = "UPDATE menus SET 
          nama_menu='$nama_menu', deskripsi='$deskripsi', id_sekolah='$id_sekolah', tanggal_menu='$tanggal',
          kalori='$kalori', protein='$protein', karbo='$karbo', lemak='$lemak', serat='$serat' $q_foto
          WHERE id_menu='$id'";

    if(mysqli_query($koneksi, $q)){
        header("Location: kelola_menu.php?pesan=sukses_edit");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

// --- HAPUS MENU ---
elseif(isset($_GET['hapus'])){ // Menggunakan GET karena link hapus
    $id = $_GET['hapus'];
    
    $cek = mysqli_query($koneksi, "SELECT foto FROM menus WHERE id_menu='$id'");
    $d = mysqli_fetch_assoc($cek);
    if(!empty($d['foto']) && file_exists("../".$d['foto'])){ unlink("../".$d['foto']); }

    if(mysqli_query($koneksi, "DELETE FROM menus WHERE id_menu='$id'")){
        header("Location: kelola_menu.php?pesan=sukses_hapus");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

else {
    header("location:kelola_menu.php");
}
?>