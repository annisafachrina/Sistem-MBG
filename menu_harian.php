<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- CRUD: SIMPAN MENU BARU ---
if (isset($_POST['simpan'])) {
    $nama_menu   = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kalori      = (int)$_POST['kalori'];
    $protein     = (float)$_POST['protein'];
    $karbohidrat = (float)$_POST['karbohidrat'];
    $lemak       = (float)$_POST['lemak'];

    $query = "INSERT INTO menu_makanan (nama_menu, kategori, kalori, protein, karbohidrat, lemak) 
              VALUES ('$nama_menu', '$kategori', '$kalori', '$protein', '$karbohidrat', '$lemak')";
    mysqli_query($conn, $query);
    
    // PERBAIKAN: Dialihkan ke file ini sendiri agar tidak Not Found
    header("Location: menu_harian.php");
    exit;
}

// --- CRUD: UPDATE DATA MENU ---
if (isset($_POST['update'])) {
    $id_menu     = $_POST['id_menu'];
    $nama_menu   = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kalori      = (int)$_POST['kalori'];
    $protein     = (float)$_POST['protein'];
    $karbohidrat = (float)$_POST['karbohidrat'];
    $lemak       = (float)$_POST['lemak'];

    $query = "UPDATE menu_makanan SET 
                nama_menu='$nama_menu', 
                kategori='$kategori', 
                kalori='$kalori', 
                protein='$protein', 
                karbohidrat='$karbohidrat', 
                lemak='$lemak' 
              WHERE id_menu='$id_menu'";
              
    mysqli_query($conn, $query);
    
    // PERBAIKAN: Dialihkan ke file ini sendiri agar tidak Not Found
    header("Location: menu_harian.php");
    exit;
}

// --- CRUD: HAPUS MENU ---
if (isset($_GET['hapus'])) {
    $id_menu = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM menu_makanan WHERE id_menu='$id_menu'");
    
    // PERBAIKAN: Dialihkan ke file ini sendiri agar tidak Not Found
    header("Location: menu_harian.php");
    exit;
}

// Ambil data untuk Edit jika tombol edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_menu = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM menu_makanan WHERE id_menu='$id_menu'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Makanan Gizi - SPPG</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* PERBAIKAN DESAIN: Dikembalikan ke abu-abu seirama menu utama */
        .form-panel { background: #f8fafc; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1; display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-weight: 700; color: #1e293b; font-size: 14px; }
        .form-control { padding: 10px; border: 2px solid #cbd5e1; border-radius: 6px; font-size: 14px; width: 100%; box-sizing: border-box; outline: none; background: #ffffff; }
        .form-control:focus { border-color: #0b409c; }
        .btn-primary { background: #0b409c; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; transition: background 0.2s; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-cancel { background: #64748b; color: white; text-decoration: none; padding: 12px 20px; border-radius: 6px; font-weight: bold; display: inline-block; }
        .table-panel { background: white; border-radius: 6px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        .custom-table th { background: #1e293b; color: white; padding: 12px 15px; font-weight: 600; }
        .custom-table td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; color: #475569; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-makanan { background: #ffe4e6; color: #9f1239; }
        .badge-minuman { background: #e0f2fe; color: #0369a1; }
        tr:hover { background-color: #f1f5f9; }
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
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">🥗 KELOLA RINCIAN MENU & KANDUNGAN GIZI</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Kandungan Gizi Menu' : '➕ Tambah Menu Komoditas Pangan' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_menu" value="<?= $edit_data['id_menu']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group" style="flex: 2;">
                            <label>Nama Menu / Makanan / Minuman</label>
                            <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Nasi Tim Ayam + Telur Rebus" value="<?= $edit_data['nama_menu'] ?? ''; ?>" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="Makanan" <?= isset($edit_data['kategori']) && $edit_data['kategori'] == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                                <option value="Minuman" <?= isset($edit_data['kategori']) && $edit_data['kategori'] == 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Energi (Kalori / Kcal)</label>
                            <input type="number" name="kalori" class="form-control" placeholder="Contoh: 450" value="<?= $edit_data['kalori'] ?? '0'; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Protein (Gram)</label>
                            <input type="number" step="0.01" name="protein" class="form-control" placeholder="Contoh: 18.5" value="<?= $edit_data['protein'] ?? '0.00'; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Karbohidrat (Gram)</label>
                            <input type="number" step="0.01" name="karbohidrat" class="form-control" placeholder="Contoh: 55.2" value="<?= $edit_data['karbohidrat'] ?? '0.00'; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Lemak (Gram)</label>
                            <input type="number" step="0.01" name="lemak" class="form-control" placeholder="Contoh: 12.4" value="<?= $edit_data['lemak'] ?? '0.00'; ?>" required>
                        </div>
                    </div>

                    <div style="margin-top: 20px;">
                        <button type="submit" name="<?= $edit_data ? 'update' : 'simpan' ?>" class="btn-primary">💾 Simpan Menu Gizi</button>
                        <?php if ($edit_data): ?>
                            <a href="menu_harian.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu Hidangan</th>
                            <th>Kategori</th>
                            <th>Energi</th>
                            <th>Protein</th>
                            <th>Karbohidrat</th>
                            <th>Lemak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        // PERBAIKAN: Dipastikan memanggil 'menu_makanan' sesuai isi asli database Anda
                        $query_tampil = mysqli_query($conn, "SELECT * FROM menu_makanan ORDER BY id_menu DESC");
                        while($row = mysqli_fetch_assoc($query_tampil)):
                            $cat_class = ($row['kategori'] == 'Makanan') ? 'badge-makanan' : 'badge-minuman';
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_menu']); ?></td>
                                <td><span class="badge <?= $cat_class; ?>"><?= $row['kategori']; ?></span></td>
                                <td><strong><?= $row['kalori']; ?></strong> Kcal</td>
                                <td><?= $row['protein']; ?> g</td>
                                <td><?= $row['karbohidrat']; ?> g</td>
                                <td><?= $row['lemak']; ?> g</td>
                                <td>
                                    <a href="menu_harian.php?edit=<?= $row['id_menu']; ?>" style="color:#0b409c; font-weight:bold; text-decoration:none; margin-right:10px;">Edit</a>
                                    <a href="menu_harian.php?hapus=<?= $row['id_menu']; ?>" style="color:#ef4444; font-weight:bold; text-decoration:none;" onclick="return confirm('Hapus menu hidangan gizi ini?')">Hapus</a>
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