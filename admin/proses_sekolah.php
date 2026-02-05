<?php
session_start();
if($_SESSION['role'] != 'admin'){
    header("location:../login.php"); exit();
}

$file_json = '../data_sekolah.json';

// Baca Data Lama
$json_content = file_exists($file_json) ? file_get_contents($file_json) : "[]";
$data_sekolah = json_decode($json_content, true);

// --- 1. TAMBAH SEKOLAH ---
if(isset($_POST['tambah'])){
    $baru = [
        "id" => uniqid(), // ID Unik
        "nama" => htmlspecialchars($_POST['nama']),
        "alamat" => htmlspecialchars($_POST['alamat']),
        "siswa" => (int)$_POST['siswa'],
        "status" => $_POST['status']
    ];

    $data_sekolah[] = $baru;
    file_put_contents($file_json, json_encode($data_sekolah, JSON_PRETTY_PRINT));
    header("location:index.php?pesan=sekolah_tambah");
}

// --- 2. UPDATE STATUS (BARU) ---
if(isset($_POST['update_status'])){
    $id_target = $_POST['id'];
    $status_baru = $_POST['status'];

    // Loop array & ubah status yang ID-nya cocok
    foreach($data_sekolah as &$sekolah){
        if($sekolah['id'] == $id_target){
            $sekolah['status'] = $status_baru;
            break; // Stop loop jika ketemu
        }
    }
    unset($sekolah); // Lepas referensi memori

    // Simpan kembali ke JSON
    file_put_contents($file_json, json_encode($data_sekolah, JSON_PRETTY_PRINT));
    header("location:index.php?pesan=status_updated");
}

// --- 3. HAPUS SEKOLAH ---
if(isset($_GET['hapus_id'])){
    $id_hapus = $_GET['hapus_id'];
    
    // Filter array (Buang data yang ID-nya cocok)
    $data_baru = array_filter($data_sekolah, function($item) use ($id_hapus){
        return $item['id'] != $id_hapus;
    });

    // Re-index array
    $data_baru = array_values($data_baru);

    file_put_contents($file_json, json_encode($data_baru, JSON_PRETTY_PRINT));
    header("location:index.php?pesan=sekolah_hapus");
}
?>