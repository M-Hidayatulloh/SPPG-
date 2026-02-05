# SPPG - Dapur Banyumanik 🍱

**"Gizi Cukup, Generasi Maju."**

**SPPG** adalah platform digital untuk pemantauan dan distribusi makanan bergizi gratis bagi sekolah-sekolah di Kecamatan Banyumanik. Sistem ini dirancang untuk memastikan transparansi menu, memberikan informasi nilai gizi, mengelola distribusi, serta menampung aspirasi masyarakat melalui fitur pelaporan yang responsif.

## 🌟 Fitur Utama

### 🏠 Publik (Warga Sekolah & Umum)
- **Menu Sehat Hari Ini**: Menampilkan menu makanan harian lengkap dengan foto menarik, deskripsi, dan informasi sekolah penerima.
- **Informasi Nilai Gizi**: Transparansi detail gizi per porsi (Energi, Protein, Karbohidrat, Lemak, Serat).
- **Rating & Ulasan**: Fitur interaktif untuk memberikan rating bintang dan komentar terhadap sajian menu.
- **Riwayat Menu**: Akses arsip menu makanan yang telah disajikan pada tanggal-tanggal sebelumnya.
- **Tim Profesional**: Profil tim ahli gizi dan pengelola dapur yang bertugas.
- **Pantau Lokasi**: Integrasi peta lokasi dapur/pusat distribusi.
- **Layanan & Pantau Aduan**: 
  - Mengirimkan kritik, sasaran, atau laporan.
  - Memantau status tindak lanjut aduan secara *real-time* (Selesai, Proses, Ditolak).

### 🛡️ Admin / Pengelola
- **Dashboard Statistik**: Ringkasan data operasional harian.
- **Manajemen Menu**: Tambah, edit, dan jadwalkan menu makanan harian beserta data gizinya.
- **Manajemen Sekolah**: Pengelolaan data sekolah penerima manfaat program.
- **Manajemen Tim**: Pengelolaan profil staff dan jabatan tim dapur.
- **Manajemen Laporan**: Verifikasi, respon, dan update status laporan dari masyarakat.
- **Manajemen Pengguna**: Pengaturan akun akses untuk administrator dan petugas.

## 🛠️ Teknologi yang Digunakan

Aplikasi ini dibangun dengan teknologi web modern yang ringan dan cepat:

- **Bahasa Pemrograman**: PHP (Native)
- **Database**: MySQL
- **Frontend Structure**: HTML5
- **Styling**: [Tailwind CSS](https://tailwindcss.com/) (menggunakan CDN & Konfigurasi Script)
- **Interactivity**: Vanilla JavaScript
- **Icons**: [Bootstrap Icons](https://icons.getbootstrap.com/)
- **Fonts**: [Plus Jakarta Sans](https://fonts.google.com/)
- **Notifications**: [SweetAlert2](https://sweetalert2.github.io/)

## 🚀 Instalasi & Persiapan

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal (Localhost):

1.  **Persiapkan Lingkungan Server**
    Pastikan Anda telah menginstal web server lokal seperti XAMPP (Windows), MAMP (Mac), atau LAMP stack. Pastikan PHP dan MySQL berjalan.

2.  **Clone / Salin Direktori**
    Letakkan folder proyek `web SPPG` ini ke dalam direktori root server Anda (biasanya `htdocs` untuk XAMPP).
    ```
    c:\xampp\htdocs\web SPPG\
    ```

3.  **Konfigurasi Database**
    - Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Buat database baru (misalnya: `db_sppg`).
    - Periksa folder `config/koneksi.php` untuk menyesuaikan kredensial koneksi database:
      ```php
      $host = "localhost";
      $user = "root";      // Default XAMPP user
      $password = "";      // Default XAMPP password (kosong)
      $database = "db_sppg"; // Sesuaikan dengan nama DB Anda
      ```
    - Jika tersedia file `.sql` di dalam folder, import file tersebut ke database yang baru dibuat.

4.  **Jalankan Aplikasi**
    Buka browser dan kunjungi alamat:
    `http://localhost/web SPPG/`

## 📂 Struktur Direktori

```
web SPPG/
├── admin/            # Panel kontrol administrator (Dashboard, Manajemen CRUD)
├── assets/           # Penyimpanan aset statis (Logo, Gambar ilustrasi)
├── config/           # Konfigurasi koneksi database
├── layout/           # Komponen tampilan berulang (Header, Footer)
├── user/             # Halaman fitur khusus pengguna (Form Laporan, dll)
├── uploads/          # Direktori penyimpanan upload gambar (Menu, Tim)
├── index.php         # Halaman Utama (Landing Page)
├── login.php         # Halaman Login Admin
├── riwayat_menu.php  # Halaman Arsip Menu
└── README.md         # Dokumentasi Proyek
```

## 🔒 Akun Default (Jika Ada)
*(Sesuaikan bagian ini dengan data dummy database Anda jika diperlukan)*
- **Admin**: `admin` / `admin` (Contoh)