<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- CRUD: SIMPAN DATA BARU ---
if (isset($_POST['simpan'])) {
    $nama_bahan    = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $stok_sekarang = (int)$_POST['stok_sekarang'];
    $satuan        = mysqli_real_escape_string($conn, $_POST['satuan']);
    $id_vendor     = !empty($_POST['id_vendor']) ? (int)$_POST['id_vendor'] : "NULL";

    $query = "INSERT INTO bahan_baku (nama_bahan, stok_sekarang, satuan, id_vendor) VALUES ('$nama_bahan', '$stok_sekarang', '$satuan', $id_vendor)";
    mysqli_query($conn, $query);
    header("Location: bahan_baku.php");
    exit;
}

// --- CRUD: UPDATE DATA ---
if (isset($_POST['update'])) {
    $id_bahan      = $_POST['id_bahan'];
    $nama_bahan    = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $stok_sekarang = (int)$_POST['stok_sekarang'];
    $satuan        = mysqli_real_escape_string($conn, $_POST['satuan']);
    $id_vendor     = !empty($_POST['id_vendor']) ? (int)$_POST['id_vendor'] : "NULL";

    $query = "UPDATE bahan_baku SET nama_bahan='$nama_bahan', stok_sekarang='$stok_sekarang', satuan='$satuan', id_vendor=$id_vendor WHERE id_bahan='$id_bahan'";
    mysqli_query($conn, $query);
    header("Location: bahan_baku.php");
    exit;
}

// --- CRUD: HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id_bahan = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM bahan_baku WHERE id_bahan='$id_bahan'");
    header("Location: bahan_baku.php");
    exit;
}

// Ambil data untuk Edit jika tombol edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_bahan = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_bahan='$id_bahan'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gudang Bahan Baku - SPPG</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-panel { background: white; padding: 25px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-weight: 700; color: #334155; font-size: 14px; }
        .form-control { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; width: 100%; box-sizing: border-box; }
        .btn-primary { background: #0b409c; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-cancel { background: #64748b; color: white; text-decoration: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; display: inline-block; }
        .table-panel { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .custom-table th { background: #0b409c; color: white; padding: 12px 15px; }
        .custom-table td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; }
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
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">📦 GUDANG LOGISTIK BAHAN BAKU</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Bahan Baku' : '➕ Tambah Stok Bahan Baku' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_bahan" value="<?= $edit_data['id_bahan']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Bahan Baku</label>
                        <input type="text" name="nama_bahan" class="form-control" placeholder="Contoh: Beras Premium, Daging Sapi" value="<?= $edit_data['nama_bahan'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Sekarang</label>
                        <input type="number" name="stok_sekarang" class="form-control" placeholder="Contoh: 150" value="<?= $edit_data['stok_sekarang'] ?? '0'; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="Contoh: Kg, Liter, Karung" value="<?= $edit_data['satuan'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>ID Vendor / Supplier (Opsional)</label>
                        <input type="number" name="id_vendor" class="form-control" placeholder="Contoh: 1" value="<?= $edit_data['id_vendor'] ?? ''; ?>">
                    </div>
                    <div style="margin-top: 20px;">
                        <button type="submit" name="<?= $edit_data ? 'update' : 'simpan' ?>" class="btn-primary">💾 Simpan Logistik</button>
                        <?php if ($edit_data): ?>
                            <a href="bahan_baku.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Bahan</th>
                            <th>Stok Persediaan</th>
                            <th>Satuan</th>
                            <th>ID Supplier</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($conn, "SELECT * FROM bahan_baku ORDER BY id_bahan DESC");
                        while($row = mysqli_fetch_assoc($query)):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_bahan']); ?></td>
                                <td><strong><?= $row['stok_sekarang']; ?></strong></td>
                                <td><span style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-size: 12px;"><?= htmlspecialchars($row['satuan']); ?></span></td>
                                <td><?= $row['id_vendor'] ? $row['id_vendor'] : '<em style="color:#94a3b8;">Belum Set</em>'; ?></td>
                                <td>
                                    <a href="bahan_baku.php?edit=<?= $row['id_bahan']; ?>" style="color:#0b409c; font-weight:bold; text-decoration:none; margin-right:10px;">Edit</a>
                                    <a href="bahan_baku.php?hapus=<?= $row['id_bahan']; ?>" style="color:#ef4444; font-weight:bold; text-decoration:none;" onclick="return confirm('Hapus bahan baku ini dari gudang?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>