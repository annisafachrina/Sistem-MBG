<?php
include 'koneksi.php';

// Silakan ubah data di bawah ini untuk membuat user baru
$username_baru = 'operator2';
$password_asli = 'rahasia123'; 
$nama_lengkap  = 'Budi Santoso';
$role_user     = 'Operator';

// Proses enkripsi password secara aman
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

$query = "INSERT INTO manajemen_user (username, password, nama_lengkap, role) 
          VALUES ('$username_baru', '$password_hash', '$nama_lengkap', '$role_user')";

if (mysqli_query($conn, $query)) {
    echo "User baru berhasil didaftarkan! <br>";
    echo "Username: <b>$username_baru</b> <br>";
    echo "Password: <b>$password_asli</b>";
} else {
    echo "Gagal menambah user: " . mysqli_error($conn);
}
?>