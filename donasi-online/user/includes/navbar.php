<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

$profilePages = ['profil.php'];
?>
<div id="spinner"
    class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
    <div class="spinner-grow text-primary" role="status"></div>
</div>
<div class="container-fluid fixed-top px-0">
    <div class="container px-0">
        <nav class="navbar navbar-light bg-light navbar-expand-xl">
            <a href="/donasi-amal-online/index.php#banner" class="navbar-brand ms-4">
                <h1 class="text-primary display-6">RuangPeduli.id</h1>
            </a>
            <button class="navbar-toggler py-2 px-3 me-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="fa fa-bars text-primary"></span>
            </button>
            <div class="collapse navbar-collapse bg-light" id="navbarCollapse">
                <div class="navbar-nav ms-auto">
                    <a href="/donasi-amal-online/index.php#banner"
                        class="nav-item nav-link <?= ($current_page == 'index.php' && $current_folder == 'donasi-online') ? 'active' : ''; ?>">Home</a>
                    <a href="/donasi-amal-online/kampanye.php"
                        class="nav-item nav-link <?= ($current_page == 'kampanye.php') ? 'active' : ''; ?>">Kampanye</a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a class="nav-link" href="/donasi-amal-online/auth/login.php">Login</a>
                        <a class="nav-link" href="/donasi-amal-online/auth/register.php">Register</a>
                    <?php else: ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link <?= in_array($current_page, $profilePages) ? 'active' : ''; ?>"
                                data-bs-toggle="dropdown"><?= $_SESSION['nama']; ?></i><i
                                    class="bi bi-caret-down-fill ms-2"></i></a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                <a href="/donasi-amal-online/user/profil.php" class="dropdown-item">Profil</a>
                                <a href="/donasi-amal-online/auth/logout.php" class="dropdown-item">Logout</a>
                            </div>
                        </div>
                        <a class="nav-item nav-link <?= ($current_page == 'riwayat_donasi.php') ? 'active' : ''; ?>"
                            href="/donasi-amal-online/user/riwayat_donasi.php">Riwayat</a>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a class="nav-item nav-link  <?= ($current_folder == 'admin') ? 'active' : ''; ?>"
                            href="/donasi-amal-online/admin/index.php">Admin Panel</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</div>
