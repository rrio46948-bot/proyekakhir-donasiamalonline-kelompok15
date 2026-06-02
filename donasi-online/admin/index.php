<?php
require '../middleware/auth_admin.php';
require '../config/koneksi.php';
/** @var mysqli $conn */
include 'includes/header.php';



$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM users WHERE role='user'
"));

$totalKampanye = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM kampanye
"));

$totalDonasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM donasi
"));

$totalDana = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(nominal) as total FROM donasi WHERE status='berhasil'
"));

?>

<title>Admin Dashboard</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include 'includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include 'includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <div class="page-heading mb-4">
                    <div class="page-heading-copy d-flex align-items-center gap-3" data-aos="fade-right">
                        <span class="page-icon fs-2 text-primary">
                            <i class="bi bi-speedometer2"></i>
                        </span>
                        <div>
                            <h1 class="h3 mb-1">Dashboard Admin</h1>
                            <p class="text-muted mb-0">Selamat datang, <?= $_SESSION['nama']; ?>!</p>
                        </div>
                    </div>
                </div>
                <section class="row g-3 mt-1">
                    <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up">
                        <article class="metric-card metric-primary p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Total User</span>
                                <span class="metric-icon">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-2 fw-bold"><?= $totalUser['total']; ?></div>
                            <div class="metric-meta text-muted">Total semua pengguna</div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
                        <article class="metric-card metric-success p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Total Kampanye</span>
                                <span class="metric-icon">
                                    <i class="bi bi-megaphone-fill"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-2 fw-bold"><?= $totalKampanye['total']; ?></div>
                            <div class="metric-meta text-muted">Kampanye aktif & selesai</div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
                        <article class="metric-card metric-warning p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Total Donasi</span>
                                <span class="metric-icon">
                                    <i class="bi bi-heart-fill"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-2 fw-bold"><?= $totalDonasi['total']; ?></div>
                            <div class="metric-meta text-muted">Total transaksi donasi</div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
                        <article class="metric-card metric-danger p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Total Dana</span>
                                <span class="metric-icon">
                                    <i class="bi bi-cash-stack"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-4 fw-bold">
                                Rp <?= number_format($totalDana['total'] ?? 0, 0, ',', '.'); ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Total dana masuk
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </main>
        <?php include 'includes/footer.php'; ?>
    </div>
</div>