<?php
// Cek apakah session sudah aktif, jika belum baru jalankan session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Koneksi ke database sistem_sppg
$conn = mysqli_connect("localhost", "root", "", "sistem_sppg");

// Cek jika koneksi gagal
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>