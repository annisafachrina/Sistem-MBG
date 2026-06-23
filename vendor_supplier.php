<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- CRUD: SIMPAN VENDOR BARU ---
if (isset($_POST['simpan'])) {
    $nama_vendor   = mysqli_real_escape_string($conn, $_POST['nama_vendor']);
    $kontak_vendor = mysqli_real_escape_string($conn, $_POST['kontak_vendor']);
    $alamat_vendor = mysqli_real_escape_string($conn, $_POST['alamat_vendor']);

    $query = "INSERT INTO vendor_supplier (nama_vendor, kontak_vendor, alamat_vendor) VALUES ('$nama_vendor', '$kontak_vendor', '$alamat_vendor')";
    mysqli_query($conn, $query);
    header("Location: vendor_supplier.php");
    exit;
}

// --- CRUD: UPDATE DATA VENDOR ---
if (isset($_POST['update'])) {
    $id_vendor     = $_POST['id_vendor'];
    $nama_vendor   = mysqli_real_escape_string($conn, $_POST['nama_vendor']);
    $kontak_vendor = mysqli_real_escape_string($conn, $_POST['kontak_vendor']);
    $alamat_vendor = mysqli_real_escape_string($conn, $_POST['alamat_vendor']);

    $query = "UPDATE vendor_supplier SET nama_vendor='$nama_vendor', kontak_vendor='$kontak_vendor', alamat_vendor='$alamat_vendor' WHERE id_vendor='$id_vendor'";
    mysqli_query($conn, $query);
    header("Location: vendor_supplier.php");
    exit;
}

// --- CRUD: HAPUS VENDOR ---
if (isset($_GET['hapus'])) {
    $id_vendor = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM vendor_supplier WHERE id_vendor='$id_vendor'");
    header("Location: vendor_supplier.php");
    exit;
}

// Ambil data untuk Edit jika tombol edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_vendor = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM vendor_supplier WHERE id_vendor='$id_vendor'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Supplier Vendor - SPPG</title>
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
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">🏢 KELOLA REKANAN SUPPLIER / VENDOR</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Data Vendor' : '➕ Tambah Mitra Vendor / Supplier Baru' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_vendor" value="<?= $edit_data['id_vendor']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Perusahaan / Vendor</label>
                        <input type="text" name="nama_vendor" class="form-control" placeholder="Contoh: PT. Maju Jaya Logistik atau CV. Pangan Makmur" value="<?= $edit_data['nama_vendor'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kontak Penganggung Jawab / No. HP</label>
                        <input type="text" name="kontak_vendor" class="form-control" placeholder="Contoh: 081234567890 (Budi)" value="<?= $edit_data['kontak_vendor'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Alamat Kantor / Gudang Vendor</label>
                        <textarea name="alamat_vendor" class="form-control" rows="3" placeholder="Contoh: Jl. Industri No. 4, Kota Medan" style="resize: vertical; font-family: inherit;"><?= $edit_data['alamat_vendor'] ?? ''; ?></textarea>
                    </div>
                    <div style="margin-top: 20px;">
                        <button type="submit" name="<?= $edit_data ? 'update' : 'simpan' ?>" class="btn-primary">💾 Simpan Vendor</button>
                        <?php if ($edit_data): ?>
                            <a href="vendor_supplier.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID Vendor</th>
                            <th>Nama Mitra Perusahaan</th>
                            <th>Kontak Logistik</th>
                            <th>Alamat Operasional</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM vendor_supplier ORDER BY id_vendor DESC");
                        while($row = mysqli_fetch_assoc($query)):
                        ?>
                            <tr>
                                <td><strong>#<?= $row['id_vendor']; ?></strong></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_vendor']); ?></td>
                                <td><?= $row['kontak_vendor'] ? htmlspecialchars($row['kontak_vendor']) : '<em style="color:#94a3b8;">Tidak ada</em>'; ?></td>
                                <td><?= $row['alamat_vendor'] ? nl2br(htmlspecialchars($row['alamat_vendor'])) : '<em style="color:#94a3b8;">Tidak ada</em>'; ?></td>
                                <td>
                                    <a href="vendor_supplier.php?edit=<?= $row['id_vendor']; ?>" style="color:#0b409c; font-weight:bold; text-decoration:none; margin-right:10px;">Edit</a>
                                    <a href="vendor_supplier.php?hapus=<?= $row['id_vendor']; ?>" style="color:#ef4444; font-weight:bold; text-decoration:none;" onclick="return confirm('Hapus data mitra vendor ini?')">Hapus</a>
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