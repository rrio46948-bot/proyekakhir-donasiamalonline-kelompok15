<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));
?>
<div class="sidebar-backdrop" data-sidebar-close></div>

<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
    <div class="sidebar-header">
        <a class="brand-mark" href="/donasi-amal-online/admin/index.php" aria-label="adminHMD dashboard">
            <span class="brand-icon"><i class="bi bi-person-workspace" aria-hidden="true"></i></span>
            <span class="brand-copy">
                <span class="brand-title">Admin Dashboard</span>
            </span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <a class="nav-link <?= ($current_page == 'index.php' && $current_folder == 'admin') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/index.php" aria-current="page">
            <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'kampanye') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/kampanye/index.php">
            <span class="nav-icon"><i class="bi bi-tags-fill" aria-hidden="true"></i></span>
            <span class="nav-text">Kampanye</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'kategori') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/kategori/index.php">
            <span class="nav-icon"><i class="bi bi-bookmark" aria-hidden="true"></i></span>
            <span class="nav-text">Kategori</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'donasi') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/donasi/index.php">
            <span class="nav-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
            <span class="nav-text">Donasi</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'users') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/users/index.php">
            <span class="nav-icon"><i class="bi bi-people-fill" aria-hidden="true"></i></span>
            <span class="nav-text">Users</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'laporan') ? 'active' : ''; ?>" href="/donasi-amal-online/admin/laporan/index.php">
            <span class="nav-icon"><i class="bi bi-bar-chart-fill" aria-hidden="true"></i></span>
            <span class="nav-text">Laporan</span>
        </a>
        <a class="nav-link <?= ($current_folder == 'homepage') ? 'active' : ''; ?>" href="/donasi-amal-online/index.php">
            <span class="nav-icon"><i class="bi bi-house" aria-hidden="true"></i></span>
            <span class="nav-text">Homepage</span>
        </a>
    </nav>
</aside>
