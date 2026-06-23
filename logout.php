<?php
// 1. Wajib jalankan session_start() terlebih dahulu untuk mengenali session yang aktif
session_start();

// 2. Hapus semua data session yang tersimpan di server
$_SESSION = array();

// 3. Hancurkan/patahkan session login secara total
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 4. Alihkan halaman user kembali secara otomatis ke form login.php
header("Location: login.php");
exit;
?>