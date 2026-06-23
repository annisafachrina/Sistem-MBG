<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- PROSES CRUD SIMPAN DATA (CREATE) ---
if (isset($_POST['simpan_distribusi'])) {
    $nama_sekolah  = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $logistik_pangan = mysqli_real_escape_string($conn, $_POST['logistik_pangan']);
    $status_kirim    = mysqli_real_escape_string($conn, $_POST['status_kirim']);
    $tanggal_kirim   = mysqli_real_escape_string($conn, $_POST['tanggal_kirim']);

    $query = "INSERT INTO distribusi_logistik (nama_sekolah, logistik_pangan, status_kirim, tanggal_kirim) 
              VALUES ('$nama_sekolah', '$logistik_pangan', '$status_kirim', '$tanggal_kirim')";
    mysqli_query($conn, $query);
    header("Location: distribusi_logistik.php");
    exit;
}

// --- PROSES CRUD UPDATE DATA (UPDATE) ---
if (isset($_POST['update_distribusi'])) {
    $id              = $_POST['id'];
    $nama_sekolah  = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $logistik_pangan = mysqli_real_escape_string($conn, $_POST['logistik_pangan']);
    $status_kirim    = mysqli_real_escape_string($conn, $_POST['status_kirim']);
    $tanggal_kirim   = mysqli_real_escape_string($conn, $_POST['tanggal_kirim']);

    $query = "UPDATE distribusi_logistik SET 
              nama_sekolah='$nama_sekolah', logistik_pangan='$logistik_pangan', 
              status_kirim='$status_kirim', tanggal_kirim='$tanggal_kirim' WHERE id='$id'";
    mysqli_query($conn, $query);
    header("Location: distribusi_logistik.php");
    exit;
}

// --- PROSES CRUD HAPUS DATA (DELETE) ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM distribusi_logistik WHERE id='$id'");
    header("Location: distribusi_logistik.php");
    exit;
}

// Ambil data untuk Edit (jika tombol edit diklik)
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM distribusi_logistik WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distribusi Sekolah - SPPG Kecamatan Air Joman</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Desain Form & Tabel Rapi Standar Aplikasi Anda */
        .form-panel { background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-weight: 700; color: #334155; font-size: 14px; }
        .form-control { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; width: 100%; box-sizing: border-box; }
        .btn-primary { background: #0b409c; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px; }
        .btn-primary:hover { background: #1565c0; }
        .btn-cancel { background: #64748b; color: white; text-decoration: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; font-size: 14px; display: inline-block; text-align: center; }
        
        .table-panel { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .custom-table th { background: #0b409c; color: white; padding: 12px 15px; font-weight: 600; }
        .custom-table td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; color: #334155; }
        .custom-table tr:hover { background: #f8fafc; }
        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 11px; }
        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-done { background: #d1fae5; color: #065f46; }
        .btn-edit { color: #0b409c; text-decoration: none; font-weight: bold; margin-right: 10px; }
        .btn-delete { color: #ef4444; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header-bar">
        <div class="header-title">SPPG KECAMATAN AIR JOMAN</div>
        <div style="font-weight: bold;">BADAN GIZI NASIONAL</div>
    </div>
    
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        
        <div class="content">
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">📦 MANAJEMEN DISTRIBUSI LOGISTIK SEKOLAH</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Data Distribusi' : '➕ Tambah Drop-off Logistik Baru' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Unit Sekolah</label>
                        <input type="text" name="nama_sekolah" class="form-control" placeholder="Contoh: SMP.1 Punggulan" value="<?= $edit_data['nama_sekolah'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Komoditas / Logistik Pangan Yang Dikirim</label>
                        <input type="text" name="logistik_pangan" class="form-control" placeholder="Contoh: 150 Porsi Nasi Ayam + Susu UHT" value="<?= $edit_data['logistik_pangan'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Status Pengiriman</label>
                        <select name="status_kirim" class="form-control" required>
                            <option value="Pending" <?= (isset($edit_data['status_kirim']) && $edit_data['status_kirim'] == 'Pending') ? 'selected' : ''; ?>>⏳ Dalam Perjalanan (Pending)</option>
                            <option value="Selesai" <?= (isset($edit_data['status_kirim']) && $edit_data['status_kirim'] == 'Selesai') ? 'selected' : ''; ?>>✅ Diterima Sekolah (Selesai)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Drop-off</label>
                        <input type="date" name="tanggal_kirim" class="form-control" value="<?= $edit_data['tanggal_kirim'] ?? date('Y-m-d'); ?>" required>
                    </div>

                    <div style="margin-top: 20px;">
                        <?php if ($edit_data): ?>
                            <button type="submit" name="update_distribusi" class="btn-primary">💾 Simpan Perubahan</button>
                            <a href="distribusi_logistik.php" class="btn-cancel">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="simpan_distribusi" class="btn-primary">🚀 Daftarkan Drop-off Logistik</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sekolah</th>
                            <th>Detail Logistik Pangan</th>
                            <th>Tanggal Pengiriman</th>
                            <th>Status Drop-off</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($conn, "SELECT * FROM distribusi_logistik ORDER BY id DESC");
                        if (mysqli_num_rows($query) == 0):
                        ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #64748b;">Belum ada riwayat distribusi tercatat hari ini.</td>
                            </tr>
                        <?php
                        else:
                            while($row = mysqli_fetch_assoc($query)):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_sekolah']); ?></td>
                                <td><?= htmlspecialchars($row['logistik_pangan']); ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_kirim'])); ?></td>
                                <td>
                                    <?php if ($row['status_kirim'] == 'Selesai'): ?>
                                        <span class="badge badge-done">✅ Sukses</span>
                                    <?php else: ?>
                                        <span class="badge badge-pending">⏳ Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="distribusi_logistik.php?edit=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="distribusi_logistik.php?hapus=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Hapus data pengiriman ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        endif; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>