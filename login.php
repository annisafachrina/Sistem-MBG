<?php
// Proteksi agar tidak muncul pesan Notice Session di pojok layar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: index.php"); 
    exit;
}

$error = false;

// Proses Verifikasi Login
if (isset($_POST['submit_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM manajemen_user WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Cek password (mendukung teks biasa atau hash)
        if ($password === $row['password'] || password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            header("Location: index.php"); 
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SPPG - Badan Gizi Nasional</title>
    <style>
        /* Pengaturan Dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Latar Belakang Biru Instansi */
        body {
            background-color: #0b409c;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* KOTAK LOGIN ABU-ABU (Sesuai Desain Menu Utama) */
        .login-card {
            background-color: #f8fafc; /* Warna Abu-abu muda khas menu utama */
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .login-card h2 {
            color: #0b409c;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .login-card p {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        /* Styling Form */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-box {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #1e293b;
            outline: none;
            transition: border-color 0.3s;
        }

        .input-box:focus {
            border-color: #0b409c;
        }

        /* Tombol Biru */
        .btn-login {
            width: 100%;
            background-color: #0b409c;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
            box-shadow: 0 4px 6px rgba(11, 64, 156, 0.2);
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #1d4ed8;
        }

        /* Notifikasi Gagal */
        .error-box {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            border-left: 4px solid #ef4444;
            text-align: left;
        }

        .footer-text {
            margin-top: 25px;
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h2>LOGIN SPPG</h2>
            <p>Badan Gizi Nasional</p>
        </div>

        <?php if ($error) : ?>
            <div class="error-box">
                ❌ Username atau Password salah!
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="input-box" placeholder="Masukkan username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="input-box" placeholder="••••••••" required>
            </div>

            <button type="submit" name="submit_login" class="btn-login">Masuk Aplikasi 🚀</button>
        </form>

        <div class="footer-text">
            Kecamatan Air Joman &copy; 2026
        </div>
    </div>

</body>
</html>