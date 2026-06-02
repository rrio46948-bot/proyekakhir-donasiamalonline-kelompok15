<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';

$totalDonasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM donasi
"));

$totalBerhasil = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(nominal) as total FROM donasi
    WHERE status='berhasil'
"));

$totalPending = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM donasi
    WHERE status='pending'
"));

$totalGagal = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM donasi
    WHERE status='gagal'
"));

$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM users
    WHERE role='user'
"));

$totalKampanye = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM kampanye
"));

$revenueQuery = mysqli_query($conn, "
    SELECT 
        MONTH(tanggal_donasi) as bulan,
        SUM(nominal) as total
    FROM donasi
    WHERE status='berhasil'
    GROUP BY MONTH(tanggal_donasi)
");

$dataRevenue = array_fill(1, 12, 0);

while ($row = mysqli_fetch_assoc($revenueQuery)) {
    $dataRevenue[$row['bulan']] = (int) $row['total'];
}

$campaignQuery = mysqli_query($conn, "
    SELECT
        kampanye.judul_kampanye,
        SUM(donasi.nominal) as total
    FROM donasi
    JOIN kampanye
        ON kampanye.id_kampanye = donasi.id_kampanye
    WHERE donasi.status='berhasil'
    GROUP BY kampanye.id_kampanye
    ORDER BY total DESC
    LIMIT 5
");

$topCampaigns = [];

while ($row = mysqli_fetch_assoc($campaignQuery)) {
    $topCampaigns[] = $row;
}

$campaignLabels = [];
$campaignTotals = [];

foreach ($topCampaigns as $item) {

    $campaignLabels[] = mb_strimwidth(
        $item['judul_kampanye'],
        0,
        28,
        '...'
    );

    $campaignTotals[] = (int) $item['total'];
}

$totalSemua = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(nominal) as total
    FROM donasi
    WHERE status='berhasil'
"))['total'];

?>

<title>Admin Dashboard | Laporan</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <div class="page-heading mb-4">
                    <div class="page-heading-copy d-flex align-items-center gap-3" data-aos="fade-right">
                        <span class="page-icon fs-2 text-primary">
                            <i class="bi bi-bar-chart-fill"></i>
                        </span>
                        <div>
                            <h1 class="h3 mb-1">Laporan Sistem Donasi</h1>
                        </div>
                    </div>
                    <div class="heading-actions" data-aos="fade-left">
                        <a class="btn btn-primary btn-sm" href="cetak.php" target="_blank">
                            <i class="bi bi-printer"></i>Cetak Laporan</a>
                    </div>
                </div>
                <section class="row g-3 mt-1">
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up">
                        <article class="metric-card metric-primary p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">
                                    Total Donasi
                                </span>
                                <span class="metric-icon">
                                    <i class="bi bi-heart-fill"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-2 fw-bold">
                                <?= $totalDonasi['total']; ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Total transaksi donasi
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="100">
                        <article class="metric-card metric-success p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Dana Berhasil</span>
                                <span class="metric-icon"><i class="bi bi-cash-stack"></i></span>
                            </div>
                            <div class="metric-value fs-4 fw-bold">
                                Rp
                                <?= number_format($totalBerhasil['total'] ?? 0, 0, ',', '.'); ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Total dana berhasil masuk
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="200">
                        <article class="metric-card metric-warning p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">
                                    Total User
                                </span>
                                <span class="metric-icon">
                                    <i class="bi bi-people-fill"></i>
                                </span>
                            </div>
                            <div class="metric-value fs-2 fw-bold">
                                <?= $totalUser['total']; ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Total semua pengguna
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="300">
                        <article class="metric-card metric-info p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Total Kampanye</span>
                                <span class="metric-icon"><i class="bi bi-megaphone-fill"></i></span>
                            </div>
                            <div class="metric-value fs-2 fw-bold"><?= $totalKampanye['total']; ?></div>
                            <div class="metric-meta text-muted">Kampanye aktif & selesai</div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="400">
                        <article class="metric-card metric-secondary p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Pending</span>
                                <span class="metric-icon"><i class="bi bi-hourglass-split"></i></span>
                            </div>
                            <div class="metric-value fs-2 fw-bold">
                                <?= $totalPending['total']; ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Transaksi menunggu pembayaran
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-xl-4" data-aos="fade-up" data-aos-delay="500">
                        <article class="metric-card metric-danger p-4 shadow-sm rounded">
                            <div class="metric-top d-flex justify-content-between align-items-center">
                                <span class="metric-label">Gagal</span>
                                <span class="metric-icon"><i class="bi bi-x-circle-fill"></i></span>
                            </div>
                            <div class="metric-value fs-2 fw-bold">
                                <?= $totalGagal['total']; ?>
                            </div>
                            <div class="metric-meta text-muted">
                                Transaksi gagal diproses
                            </div>
                        </article>
                    </div>
                </section>
                <section class="row g-3 mt-1">
                    <div class="col-12 col-xl-8" data-aos="fade-right">
                        <div class="panel h-100">
                            <div class="panel-header">
                                <div>
                                    <h2 class="h5 mb-1 section-title"><i class="bi bi-bar-chart-line"
                                            aria-hidden="true"></i><span>Donasi Tahun 2026</span></h2>
                                    <p class="text-muted mb-0">Total donasi per bulan sepanjang tahun 2026.</p>
                                </div>
                            </div>
                            <div style="height: 320px;">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 col-xl-4" data-aos="fade-left">
                        <div class="panel h-100">
                            <div class="panel-header">
                                <div>
                                    <h2 class="h5 mb-1 section-title"><i class="bi bi-pie-chart"
                                            aria-hidden="true"></i><span>Donasi Kampanye</span></h2>
                                    <p class="text-muted mb-0">Top 5 total donasi dari setiap kampanye.</p>
                                </div>
                            </div>
                            <div class="top-campaign-wrapper">
                                <div class="top-campaign-list">
                                    <?php
                                    $rank = 1;
                                    $maxNominal = $topCampaigns[0]['total'] ?? 1;
                                    foreach ($topCampaigns as $kampanye):
                                        $persen = ($kampanye['total'] / $maxNominal) * 100;
                                        ?>
                                        <div class="campaign-item">
                                            <div class="campaign-header">
                                                <span class="rank rank-<?= $rank ?>"><?= $rank ?></span>
                                                <span class="campaign-title"><?= $kampanye['judul_kampanye'] ?></span>
                                                <span class="campaign-total">
                                                    Rp. <?= number_format($kampanye['total'], 0, ',', '.') ?>
                                                </span>
                                            </div>
                                            <div class="progress mb-2">
                                                <div class="progress-bar" style="width: <?= $persen ?>%"></div>
                                            </div>
                                        </div>
                                        <?php
                                        $rank++;
                                    endforeach;
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
        <script>
            const isDark =
                document.documentElement.getAttribute('data-theme') === 'dark';
            const chartTextColor =
                isDark ? '#ffffff' : '#212529';
            const gridColor =
                isDark
                    ? 'rgba(255,255,255,.08)'
                    : 'rgba(0,0,0,.08)';
            const revenueCtx = document.getElementById('revenueChart');
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: [
                        'Jan', 'Feb', 'Mar', 'Apr',
                        'May', 'Jun', 'Jul', 'Aug',
                        'Sep', 'Oct', 'Nov', 'Dec'
                    ],
                    datasets: [{
                        label: 'Total Donasi',
                        data: <?= json_encode(array_values($dataRevenue)); ?>,
                        borderRadius: 12,
                        backgroundColor: '#4f8cff'
                    }]
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#cbd5e1'
                        }
                    },
                    y: {
                        ticks: {
                            color: '#cbd5e1',
                            callback: function (value) {
                                return 'Rp ' + (value / 1000000) + 'jt';
                            }
                        }
                    }
                }
            });
        </script>
        <?php
        $campaignColors = [];
        foreach ($campaignLabels as $key => $value) {
            $campaignColors[] =
                "hsl(" . (($key * 360) / count($campaignLabels)) . ", 70%, 60%)";
        }
        ?>
        <script>
            const campaignCtx = document.getElementById('campaignChart');
            new Chart(campaignCtx, {
                type: 'bar',
                indexAxis: 'y',
                data: {
                    labels: <?= json_encode($campaignLabels); ?>,
                    datasets: [{
                        data: <?= json_encode($campaignTotals); ?>,
                        backgroundColor: <?= json_encode($campaignColors); ?>
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#fff'
                            }
                        }
                    }
                }
            });
        </script>
    </div>
</div>