<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- CRUD: SIMPAN USER BARU ---
if (isset($_POST['simpan'])) {
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password agar aman
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role         = mysqli_real_escape_string($conn, $_POST['role']);

    // Cek apakah username sudah terdaftar
    $cek_username = mysqli_query($conn, "SELECT username FROM manajemen_user WHERE username='$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        echo "<script>alert('Username sudah digunakan! Gunakan username lain.'); window.location='manajemen_user.php';</script>";
        exit;
    }

    $query = "INSERT INTO manajemen_user (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama_lengkap', '$role')";
    mysqli_query($conn, $query);
    header("Location: manajemen_user.php");
    exit;
}

// --- CRUD: UPDATE DATA USER ---
if (isset($_POST['update'])) {
    $id_user      = $_POST['id_user'];
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role         = mysqli_real_escape_string($conn, $_POST['role']);

    // Jika ganti password
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE manajemen_user SET username='$username', password='$password', nama_lengkap='$nama_lengkap', role='$role' WHERE id_user='$id_user'";
    } else {
        // Jika password dikosongkan (tidak ingin diubah)
        $query = "UPDATE manajemen_user SET username='$username', nama_lengkap='$nama_lengkap', role='$role' WHERE id_user='$id_user'";
    }

    mysqli_query($conn, $query);
    header("Location: manajemen_user.php");
    exit;
}

// --- CRUD: HAPUS USER ---
if (isset($_GET['hapus'])) {
    $id_user = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM manajemen_user WHERE id_user='$id_user'");
    header("Location: manajemen_user.php");
    exit;
}

// Ambil data untuk Edit jika tombol edit diklik
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_user = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM manajemen_user WHERE id_user='$id_user'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User - SPPG</title>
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
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #dbeafe; color: #1e40af; }
        .badge-operator { background: #fef08a; color: #854d0e; }
        .badge-gudang { background: #dcfce7; color: #166534; }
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
            <h1 class="page-title" style="text-align: left; margin-bottom: 20px;">👥 MANAJEMEN HAK AKSES USER</h1>
            
            <div class="form-panel">
                <h3 style="margin-bottom: 15px; color: #0b409c;"><?= $edit_data ? '✏️ Edit Akses User' : '➕ Daftarkan Operator / User Baru' ?></h3>
                <form action="" method="POST">
                    <?php if ($edit_data): ?>
                        <input type="hidden" name="id_user" value="<?= $edit_data['id_user']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Ahmad Subarjo" value="<?= $edit_data['nama_lengkap'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Contoh: ahmad123" value="<?= $edit_data['username'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password <?= $edit_data ? '<span style="font-weight:normal; color:#64748b;">(Kosongkan jika tidak ingin diubah)</span>' : '' ?></label>
                        <input type="password" name="password" class="form-control" placeholder="<?= $edit_data ? 'Masukkan password baru saja' : 'Buat password login' ?>" <?= $edit_data ? '' : 'required' ?>>
                    </div>
                    <div class="form-group">
                        <label>Hak Akses (Role)</label>
                        <select name="role" class="form-control" required>
                            <option value="Admin" <?= isset($edit_data['role']) && $edit_data['role'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="Operator" <?= isset($edit_data['role']) && $edit_data['role'] == 'Operator' ? 'selected' : '' ?>>Operator</option>
                            <option value="Gudang" <?= isset($edit_data['role']) && $edit_data['role'] == 'Gudang' ? 'selected' : '' ?>>Gudang</option>
                        </select>
                    </div>
                    <div style="margin-top: 20px;">
                        <button type="submit" name="<?= $edit_data ? 'update' : 'simpan' ?>" class="btn-primary">💾 Simpan User</button>
                        <?php if ($edit_data): ?>
                            <a href="manajemen_user.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="table-panel">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Hak Akses (Role)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($conn, "SELECT * FROM manajemen_user ORDER BY id_user DESC");
                        while($row = mysqli_fetch_assoc($query)):
                            // Logika badge warna role
                            $badge_class = 'badge-operator';
                            if ($row['role'] == 'Admin') $badge_class = 'badge-admin';
                            if ($row['role'] == 'Gudang') $badge_class = 'badge-gudang';
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="font-weight: bold; color: #0b409c;"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td>@<?= htmlspecialchars($row['username']); ?></td>
                                <td><span class="badge <?= $badge_class; ?>"><?= $row['role']; ?></span></td>
                                <td>
                                    <a href="manajemen_user.php?edit=<?= $row['id_user']; ?>" style="color:#0b409c; font-weight:bold; text-decoration:none; margin-right:10px;">Edit</a>
                                    <a href="manajemen_user.php?hapus=<?= $row['id_user']; ?>" style="color:#ef4444; font-weight:bold; text-decoration:none;" onclick="return confirm('Hapus user ini? Pengguna tidak akan bisa login kembali.')">Hapus</a>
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