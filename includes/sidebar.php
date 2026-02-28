<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['user_role'];
?>
<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-header">
        <h2><?php echo APP_NAME; ?></h2>
    </div>
    
    <ul class="sidebar-nav">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
        </li>
        
        <?php if ($role === 'admin' || $role === 'kasir'): ?>
        <li class="nav-item">
            <a href="penjualan.php" class="nav-link <?php echo ($current_page == 'penjualan.php') ? 'active' : ''; ?>">
                <i class="fas fa-cash-register"></i> Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="laporan_penjualan.php" class="nav-link <?php echo ($current_page == 'laporan_penjualan.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> Laporan Penjualan
            </a>
        </li>
        <?php endif; ?>
        
        <?php if ($role === 'admin'): ?>
        <li class="nav-item">
            <a href="mainan.php" class="nav-link <?php echo ($current_page == 'mainan.php') ? 'active' : ''; ?>">
                <i class="fas fa-gamepad"></i> Mainan
            </a>
        </li>
        <li class="nav-item">
            <a href="customer.php" class="nav-link <?php echo ($current_page == 'customer.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Customer
            </a>
        </li>
        <li class="nav-item">
            <a href="pembelian.php" class="nav-link <?php echo ($current_page == 'pembelian.php') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i> Pembelian
            </a>
        </li>
        <li class="nav-item">
            <a href="stok.php" class="nav-link <?php echo ($current_page == 'stok.php') ? 'active' : ''; ?>">
                <i class="fas fa-boxes"></i> Manajemen Stok
            </a>
        </li>
        <li class="nav-item">
            <a href="kategori.php" class="nav-link <?php echo ($current_page == 'kategori.php') ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i> Kategori Mainan
            </a>
        </li>
        <li class="nav-item">
            <a href="vendor.php" class="nav-link <?php echo ($current_page == 'vendor.php') ? 'active' : ''; ?>">
                <i class="fas fa-building"></i> Vendor
            </a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link <?php echo ($current_page == 'users.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-cog"></i> Manajemen User
            </a>
        </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a href="logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>
