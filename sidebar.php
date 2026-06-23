<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-menu-wrapper">
        <a href="index.php" class="menu-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="sekolah.php" class="menu-link <?= ($current_page == 'sekolah.php') ? 'active' : ''; ?>">
            <span class="nav-icon">🏛️</span> Data Sekolah
        </a>
        <a href="distribusi_logistik.php" class="menu-link <?= ($current_page == 'distribusi_logistik.php') ? 'active' : ''; ?>">
            <span class="nav-icon">🚚</span> Distribusi Sekolah
        </a>
        <a href="bahan_baku.php" class="menu-link <?= ($current_page == 'bahan_baku.php') ? 'active' : ''; ?>">
            <span class="nav-icon">📦</span> Gudang Bahan
        </a>
        <a href="manajemen_user.php" class="menu-link <?= ($current_page == 'manajemen_user.php') ? 'active' : ''; ?>">
            <span class="nav-icon">👥</span> Manajemen User
        </a>
        <a href="menu_harian.php" class="menu-link <?= ($current_page == 'menu_harian.php') ? 'active' : ''; ?>">
            <span class="nav-icon">🍽️</span> Menu Makanan
        </a>
        <a href="vendor_supplier.php" class="menu-link <?= ($current_page == 'vendor_supplier.php') ? 'active' : ''; ?>">
            <span class="nav-icon">🏢</span> Supplier Vendor
        </a>
        <a href="transaksi_stok.php" class="menu-link <?= ($current_page == 'transaksi_stok.php') ? 'active' : ''; ?>">
            <span class="nav-icon">🔄</span> Transaksi Stok
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info-box">
            <div class="user-avatar">👤</div>
            <div class="user-detail">
                <span class="user-name"><?= $_SESSION['nama'] ?? 'Admin1'; ?></span>
                <span class="user-status">● Online</span>
            </div>
        </div>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Apakah Anda ingin keluar?')">🚪 Keluar</a>
    </div>
</div>