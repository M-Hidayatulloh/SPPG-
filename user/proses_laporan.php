<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['kirim'])){
    
    // 1. TANGKAP OPSI IDENTITAS
    $pilihan_identitas = $_POST['pilihan_identitas']; 
    
    if($pilihan_identitas == 'anonim'){
        $nama   = 'Anonim';
        $kontak = '-';
    } else {
        $nama   = htmlspecialchars($_POST['nama_pelapor']);
        $kontak = htmlspecialchars($_POST['kontak_pelapor']);
    }

    // 2. TANGKAP DATA UTAMA
    // 'jenis_laporan' (Saran/Komplain) untuk warna badge di admin
    $jenis_laporan = $_POST['jenis_laporan']; 
    $topik         = $_POST['topik'];
    $judul_input   = htmlspecialchars($_POST['judul']);
    $isi           = htmlspecialchars($_POST['isi']);

    // Gabungkan Topik ke Judul (Contoh: [Porsi] Nasi Sedikit)
    $judul_final = "[$topik] " . $judul_input;

    // 3. GENERATE TIKET
    $tiket = "TIKET-" . date('ymd') . "-" . rand(100,999);

    // 4. UPLOAD FOTO (LOKAL)
    $foto_db = ""; 
    // Kita tetap ambil dari $_FILES['foto_bukti'] karena di form name-nya 'foto_bukti'
    if(!empty($_FILES['foto_bukti']['name'])){
        $nama_file   = $_FILES['foto_bukti']['name'];
        $tmp_file    = $_FILES['foto_bukti']['tmp_name'];
        $tipe_file   = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $valid_ext   = ['jpg', 'jpeg', 'png'];

        if(in_array($tipe_file, $valid_ext)){
            $folder_tujuan = "../assets/img/laporan/";
            if(!is_dir($folder_tujuan)){ mkdir($folder_tujuan, 0777, true); }
            
            $nama_baru = "lap_" . time() . "_" . uniqid() . "." . $tipe_file;
            
            if(move_uploaded_file($tmp_file, $folder_tujuan . $nama_baru)){
                // Path relatif
                $foto_db = "assets/img/laporan/" . $nama_baru;
            }
        }
    }

    // 5. INSERT KE DATABASE (FIXED)
    // Perubahan: Kolom target diganti jadi 'foto' (bukan foto_bukti)
    $query = "INSERT INTO laporan (nomor_tiket, nama_pelapor, kontak_pelapor, jenis_laporan, judul_laporan, isi_laporan, foto, tanggal_lapor, status) 
              VALUES ('$tiket', '$nama', '$kontak', '$jenis_laporan', '$judul_final', '$isi', '$foto_db', NOW(), 'pending')";

    if(mysqli_query($koneksi, $query)){
        header("location:buat_laporan.php?tiket=$tiket");
    } else {
        echo "<h3>Gagal Mengirim Laporan!</h3>";
        echo "Pesan Error Database: " . mysqli_error($koneksi);
        echo "<br><br><a href='buat_laporan.php'>Kembali</a>";
    }

} else {
    header("location:buat_laporan.php");
    exit();
}
?>