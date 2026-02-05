<?php
include '../config/koneksi.php';

// AMBIL DATA
$query = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY tanggal_lapor DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - SPPG Dapur Banyumanik</title>
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* RESET DASAR */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.3; background: #e5e7eb; }
        
        /* SETTING KERTAS A4 */
        .page {
            width: 21cm;
            min-height: 29.7cm;
            padding: 2cm;
            margin: 1cm auto;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* SETTING TOMBOL (Tidak ikut tercetak) */
        .action-bar {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 100;
        }
        
        .btn {
            padding: 10px 20px;
            text-decoration: none;
            font-family: sans-serif;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            border: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }

        .btn-back { background: #374151; color: white; } /* Abu Gelap */
        .btn-back:hover { background: #1f2937; }

        .btn-print { background: #2563eb; color: white; } /* Biru */
        .btn-print:hover { background: #1d4ed8; }

        /* SETTING SAAT DIPRINT (CTRL+P) */
        @media print {
            body { background: white; }
            .page { margin: 0; border: initial; border-radius: initial; width: initial; min-height: initial; box-shadow: initial; background: initial; padding: 0; }
            .no-print { display: none !important; }
            @page { size: A4; margin: 2cm; }
        }

        /* KOP SURAT */
        .header-table { width: 100%; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-cell { width: 100px; text-align: center; vertical-align: middle; }
        .logo-img { width: 90px; height: auto; }
        .text-cell { text-align: center; vertical-align: middle; }
        .instansi { font-size: 16pt; font-weight: bold; text-transform: uppercase; }
        .sub-instansi { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .alamat { font-size: 10pt; font-style: italic; }

        /* JUDUL HALAMAN */
        .judul-halaman { text-align: center; margin-bottom: 20px; }
        .judul-halaman h2 { font-size: 14pt; text-decoration: underline; margin-bottom: 5px; }

        /* TABEL DATA */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid black; padding: 6px 8px; vertical-align: top; }
        .data-table th { background-color: #f3f4f6; font-weight: bold; text-align: center; -webkit-print-color-adjust: exact; }
        
        .col-no { width: 5%; text-align: center; }
        .col-tgl { width: 15%; text-align: center; }
        .col-nama { width: 25%; }
        .col-isi { width: 40%; }
        .col-status { width: 15%; text-align: center; font-weight: bold; text-transform: uppercase; font-size: 10pt; }

        /* TANDA TANGAN */
        .ttd-container { float: right; width: 250px; text-align: center; margin-top: 30px; }
        .ttd-space { height: 70px; }
    </style>
</head>
<body>

    <div class="action-bar no-print">
        <a href="kelola_laporan.php" class="btn btn-back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-print">
            <i class="bi bi-printer-fill"></i> Cetak PDF
        </button>
    </div>

    <div class="page">
        
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="../assets/img/logo BGN.png" alt="Logo" class="logo-img">
                </td>
                <td class="text-cell">
                    <div class="instansi">Dapur Gizi Banyumanik</div>
                    <div class="sub-instansi">Sistem Pelayanan Pemenuhan Gizi</div>
                    <div class="alamat">
                        Jl. Karangrejo Raya No. 12, Banyumanik, Semarang, Jawa Tengah<br>
                        Email: info@sppg-banyumanik.id | Telp: (024) 7654-3210
                    </div>
                </td>
            </tr>
        </table>

        <div class="judul-halaman">
            <h2>LAPORAN MASUKAN & PENGADUAN</h2>
            <p>Periode Cetak: <?php echo date('d F Y'); ?></p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-tgl">Tanggal</th>
                    <th class="col-nama">Identitas Pelapor</th>
                    <th class="col-isi">Isi Laporan</th>
                    <th class="col-status">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if(mysqli_num_rows($query) > 0){
                    while($row = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                    <td class="col-no"><?php echo $no++; ?></td>
                    <td class="col-tgl">
                        <?php echo date('d/m/Y', strtotime($row['tanggal_lapor'])); ?><br>
                        <small><?php echo date('H:i', strtotime($row['tanggal_lapor'])); ?> WIB</small>
                    </td>
                    <td class="col-nama">
                        <strong><?php echo $row['nama_pelapor']; ?></strong><br>
                        <span style="font-size: 10pt; color: #555;">Kontak: <?php echo $row['kontak_pelapor']; ?></span>
                    </td>
                    <td class="col-isi">
                        <div style="font-weight: bold; margin-bottom: 4px; text-decoration: underline;">
                            <?php echo $row['judul_laporan']; ?>
                        </div>
                        <div style="font-style: italic; color: #333;">
                            "<?php echo $row['isi_laporan']; ?>"
                        </div>
                        <?php if(!empty($row['foto'])): ?>
                            <div style="font-size: 9pt; color: #666; margin-top: 4px;">[Melampirkan Foto Bukti]</div>
                        <?php endif; ?>
                    </td>
                    <td class="col-status">
                        <?php echo $row['status']; ?>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>Data Laporan Kosong.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="ttd-container">
            <p>Semarang, <?php echo date('d F Y'); ?></p>
            <p>Kepala Operasional,</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">Ibu Hartini, S.Gz</p>
            <p>NIP. 19820312 201001 2 003</p>
        </div>

    </div>

</body>
</html>