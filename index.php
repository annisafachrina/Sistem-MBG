<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama - SPPG Kecamatan Air Joman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header-bar" style="display: flex; justify-content: space-between; align-items: center; padding: 5px 25px; height: 60px;">
    <div class="header-title" style="font-size: 25px;" >SPPG KECAMATAN AIR JOMAN</div>
    
    <div style="display: flex; align-items: center; gap: 10px; color: white; height: 100%;">
        <img src="logoaja.png" alt="Logo" style="height: 70px; width: auto; object-fit: contain; margin-right: -18px;">
        
        <div style="text-align: left; line-height: 1.2; margin-left: -15px;" >
            <div style="font-weight: 800; font-size: 14px; letter-spacing: 0.3px;">BADAN GIZI NASIONAL</div>
            <div style="font-size: 11px; font-weight: 600; opacity: 0.9; letter-spacing: 0.5px;">KECAMATAN AIR JOMAN</div>
        </div>
    </div>
</div>
    
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="content">
            <div style="text-align: center; color:#64748b; font-weight: 600; letter-spacing: 1px; margin-bottom: 5px;">
                KECAMATAN AIR JOMAN
            </div>
            <h1 class="page-title">PILIH TABEL DATA MANAGEMENT</h1>
            
            <div class="dashboard-grid">
                <a href="sekolah.php" class="card-menu">
                    <div class="card-icon">🏛️</div>
                    <h3>Data Sekolah</h3>
                    <p>Kelola database instansi sekolah penerima manfaat beserta jumlah siswa penerima bantuan.</p>
                </a>

                <a href="distribusi_logistik.php" class="card-menu">
                    <div class="card-icon">🚚</div>
                    <h3>Distribusi Sekolah</h3>
                    <p>Pantau rincian status pengiriman dan drop-off logistik pangan ke setiap unit sekolah target.</p>
                </a>

                <a href="bahan_baku.php" class="card-menu">
                    <div class="card-icon">📦</div>
                    <h3>Gudang Bahan</h3>
                    <p>Pantau sisa kapasitas kapasitas stok logistik gudang makanan dan limit minimum bahan baku baku.</p>
                </a>
                
                <a href="manajemen_user.php" class="card-menu">
                    <div class="card-icon">👥</div>
                    <h3>Manajemen User</h3>
                    <p>Atur hak akses pengguna sistem, pendaftaran operator baru, beserta proteksi akun data password.</p>
                </a>

                <a href="menu_harian.php" class="card-menu">
                    <div class="card-icon">🍽️</div>
                    <h3>Menu Makanan</h3>
                    <p>Kelola rincian kalori, protein, karbohidrat, serta lemak dari komoditas makanan gizi seimbang.</p>
                </a>

                <a href="vendor_supplier.php" class="card-menu">
                    <div class="card-icon">🏢</div>
                    <h3>Supplier Vendor</h3>
                    <p>Kelola daftar perusahaan rekanan pengirim, kontak logistik, dan data supplier komoditas.</p>
                </a>
                
                <a href="transaksi_stok.php" class="card-menu">
                    <div class="card-icon">🔄</div>
                    <h3>Transaksi Stok</h3>
                    <p>Catat mutasi barang masuk dan keluar, kuantitas, waktu real-time, serta penanggung jawab.</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>