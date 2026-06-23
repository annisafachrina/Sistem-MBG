<?php
// Pastikan session_start() aktif di file koneksi atau di awal halaman
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// Ambil nama petugas dari session login Anda
$nama_petugas = $_SESSION['nama_lengkap'] ?? 'Administrator Utama';

// --- PROSES INPUT MUTASI STOK ---
if (isset($_POST['proses_transaksi'])) {
    $id_bahan        = (int)$_POST['id_bahan'];
    $jenis_transaksi = mysqli_real_escape_string($conn, $_POST['jenis_transaksi']);
    $kuantitas       = (int)$_POST['kuantitas'];
    $keterangan      = mysqli_real_escape_string($conn, $_POST['keterangan']);

    if ($id_bahan > 0 && $kuantitas > 0) {
        // Cek stok saat ini
        $cek_bahan = mysqli_query($conn, "SELECT nama_bahan, stok_sekarang FROM bahan_baku WHERE id_bahan = $id_bahan");
        $data_bahan = mysqli_fetch_assoc($cek_bahan);

        if ($data_bahan) {
            $stok_saat_ini = $data_bahan['stok_sekarang'];
            $nama_bahan    = $data_bahan['nama_bahan'];

            // Proteksi stok minus jika transaksi keluar
            if ($jenis_transaksi == 'Keluar' && $stok_saat_ini < $kuantitas) {
                echo "<script>alert('Gagal! Stok $nama_bahan tidak mencukupi. Sisa stok: $stok_saat_ini'); window.location='transaksi_stok.php';</script>";
                exit;
            }

            // Hitung kalkulasi stok baru
            $stok_baru = ($jenis_transaksi == 'Masuk') ? ($stok_saat_ini + $kuantitas) : ($stok_saat_ini - $kuantitas);

            // Update stok fisik di gudang
            mysqli_query($conn, "UPDATE bahan_baku SET stok_sekarang = $stok_baru WHERE id_bahan = $id_bahan");

            // SIMPAN KE LOG: Menggunakan kolom waktu_rekam dan petugas sesuai database baru
            $query_log = "INSERT INTO transaksi_stok (id_bahan, jenis_transaksi, kuantitas, keterangan, petugas) 
                          VALUES ($id_bahan, '$jenis_transaksi', $kuantitas, '$keterangan', '$nama_petugas')";
            mysqli_query($conn, $query_log);

            header("Location: transaksi_stok.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi & Mutasi Stok - SPPG</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-panel { background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-weight: 700; color: #334155; font-size: 14px; }
        .form-control { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; width: 100%; box-sizing: border-box; }
        .btn-primary { background: #0b409c; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .table-panel { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .custom-table th { background: #0b409c; color: white; padding: 12px 15px; }
        .custom-table td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; }
        .badge-masuk { background: #e6f4ea; color: #137333; font-weight: bold; padding: 4px 8px; border-radius: 4px; display: inline-block; }
        .badge-keluar { background: #fce8e6; color: #c5221f; font-weight: bold; padding: 4px 8px; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header-bar">
        <div class="header-title">SPPG KECAMATAN AIR JOMAN</div>
        <div>BADAN GIZI NASIONAL</div>
    </div>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="content">
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">🔄 LOG MUTASI & TRANSAKSI STOK</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;">Input Mutasi Keluar / Masuk</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Pilih Bahan Baku</label>
                        <select name="id_bahan" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $bahan_query = mysqli_query($conn, "SELECT id_bahan, nama_bahan, satuan, stok_sekarang FROM bahan_baku ORDER BY nama_bahan ASC");
                            while($b = mysqli_fetch_assoc($bahan_query)):
                            ?>
                                <option value="<?= $b['id_bahan']; ?>">
                                    <?= htmlspecialchars($b['nama_bahan']); ?> (Sisa Stok: <?= $b['stok_sekarang']; ?> <?= htmlspecialchars($b['satuan']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Transaksi</label>
                        <select name="jenis_transaksi" class="form-control" required>
                            <option value="Masuk">Masuk (Penambahan Stok)</option>
                            <option value="Keluar">Keluar (Pengurangan / Distribusi)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kuantitas (Jumlah)</label>
                        <input type="number" name="kuantitas" class="form-control" placeholder="Jumlah porsi/kg" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Keterangan Tambahan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Kirim ke SD 01 / Restok mingguan">
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" name="proses_transaksi" class="btn-primary">Proses Transaksi Stok</button>
                    </div>
                </form>
            </div>

            <h3 style="margin-bottom: 15px; color: #334155;">📋 Riwayat Aktivitas Logistik</h3>
            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Waktu Rekam</th>
                            <th>Bahan Baku</th>
                            <th>Jenis</th>
                            <th>Kuantitas</th>
                            <th>Petugas / Operator</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $log_query = mysqli_query($conn, "
                            SELECT t.*, b.nama_bahan, b.satuan 
                            FROM transaksi_stok t 
                            JOIN bahan_baku b ON t.id_bahan = b.id_bahan 
                            ORDER BY t.id_transaksi DESC
                        ");
                        
                        if (mysqli_num_rows($log_query) == 0):
                        ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94a3b8; font-style: italic;">Belum ada riwayat transaksi logistik.</td>
                            </tr>
                        <?php 
                        endif;
                        
                        while($row = mysqli_fetch_assoc($log_query)):
                            // PENGINGAT: Sekarang waktu_rekam dan petugas terbaca aman tanpa error
                            $waktu_indo = date('d-M-Y H:i', strtotime($row['waktu_rekam'])) . ' WIB';
                            $is_masuk = ($row['jenis_transaksi'] == 'Masuk');
                        ?>
                            <tr>
                                <td style="color: #64748b;"><?= $waktu_indo; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_bahan']); ?></td>
                                <td>
                                    <span class="<?= $is_masuk ? 'badge-masuk' : 'badge-keluar'; ?>">
                                        <?= $is_masuk ? '➕ Masuk' : '➖ Keluar'; ?>
                                    </span>
                                </td>
                                <td><strong><?= $row['kuantitas']; ?></strong> <?= htmlspecialchars($row['satuan']); ?></td>
                                <td><span style="color: #334155; font-weight: 500;">👤 <?= htmlspecialchars($row['petugas']); ?></span></td>
                                <td style="color: #64748b; font-style: italic;"><?= htmlspecialchars($row['keterangan']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>