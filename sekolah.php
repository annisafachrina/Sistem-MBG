<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- CRUD: SIMPAN DATA BARU ---
if (isset($_POST['simpan'])) {
    $nama_sekolah   = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $alamat_sekolah = mysqli_real_escape_string($conn, $_POST['alamat_sekolah']);
    $jumlah_siswa   = (int)$_POST['jumlah_siswa'];

    $query = "INSERT INTO data_sekolah (nama_sekolah, alamat_sekolah, jumlah_siswa) VALUES ('$nama_sekolah', '$alamat_sekolah', '$jumlah_siswa')";
    mysqli_query($conn, $query);
    header("Location: sekolah.php");
    exit;
}

// --- CRUD: UPDATE DATA ---
if (isset($_POST['update'])) {
    $id_sekolah     = $_POST['id_sekolah'];
    $nama_sekolah   = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $alamat_sekolah = mysqli_real_escape_string($conn, $_POST['alamat_sekolah']);
    $jumlah_siswa   = (int)$_POST['jumlah_siswa'];

    $query = "UPDATE data_sekolah SET nama_sekolah='$nama_sekolah', alamat_sekolah='$alamat_sekolah', jumlah_siswa='$jumlah_siswa' WHERE id_sekolah='$id_sekolah'";
    mysqli_query($conn, $query);
    header("Location: sekolah.php");
    exit;
}

// --- CRUD: HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id_sekolah = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM data_sekolah WHERE id_sekolah='$id_sekolah'");
    header("Location: sekolah.php");
    exit;
}

// Ambil data untuk Edit jika tombol edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_sekolah = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM data_sekolah WHERE id_sekolah='$id_sekolah'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah - SPPG</title>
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
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">🏛️ DATABASE INSTANSI DATA SEKOLAH</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Data Sekolah' : '➕ Tambah Sekolah Penerima Manfaat' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_sekolah" value="<?= $edit_data['id_sekolah']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" class="form-control" placeholder="Contoh: SD Negeri 0134 Punggulan" value="<?= $edit_data['nama_sekolah'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat Sekolah</label>
                        <input type="text" name="alamat_sekolah" class="form-control" placeholder="Contoh: Jl. Protokol Kec. Air Joman" value="<?= $edit_data['alamat_sekolah'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Siswa Penerima Bantuan</label>
                        <input type="number" name="jumlah_siswa" class="form-control" placeholder="Contoh: 180" value="<?= $edit_data['jumlah_siswa'] ?? ''; ?>" required>
                    </div>
                    <div style="margin-top: 20px;">
                        <button type="submit" name="<?= $edit_data ? 'update' : 'simpan' ?>" class="btn-primary">💾 Simpan Data</button>
                        <?php if ($edit_data): ?>
                            <a href="sekolah.php" class="btn-cancel">Batal</a>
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
                            <th>Alamat Lokasi</th>
                            <th>Jumlah Paket / Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // Query diurutkan berdasarkan id_sekolah milik database Anda
                        $query = mysqli_query($conn, "SELECT * FROM data_sekolah ORDER BY id_sekolah DESC");
                        while($row = mysqli_fetch_assoc($query)):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_sekolah']); ?></td>
                                <td><?= htmlspecialchars($row['alamat_sekolah']); ?></td>
                                <td><strong><?= $row['jumlah_siswa']; ?></strong> Anak / Paket</td>
                                <td>
                                    <a href="sekolah.php?edit=<?= $row['id_sekolah']; ?>" style="color:#0b409c; font-weight:bold; text-decoration:none; margin-right:10px;">Edit</a>
                                    <a href="sekolah.php?hapus=<?= $row['id_sekolah']; ?>" style="color:#ef4444; font-weight:bold; text-decoration:none;" onclick="return confirm('Hapus data sekolah ini?')">Hapus</a>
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