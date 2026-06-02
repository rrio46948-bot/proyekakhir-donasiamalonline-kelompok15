<?php
require 'config/koneksi.php';

/** @var mysqli $conn */
include 'user/includes/header.php';

$kategori = $_GET['kategori'] ?? '';
if ($kategori != '') {
    $query = mysqli_query($conn, "
        SELECT * FROM kampanye
        WHERE id_kategori = '$kategori'
        ORDER BY id_kampanye DESC
    ");
} else {
    $query = mysqli_query($conn, "
        SELECT * FROM kampanye
        ORDER BY id_kampanye DESC
    ");
}
$testimoni = mysqli_query($conn, "
    SELECT 
        donasi.nominal,
        donasi.pesan,
        donasi.tanggal_donasi,
        users.nama,
        kampanye.judul_kampanye
    FROM donasi
    JOIN users 
        ON donasi.user_id = users.id
    JOIN kampanye 
        ON donasi.id_kampanye = kampanye.id_kampanye
    WHERE donasi.status='berhasil'
    AND donasi.pesan IS NOT NULL
    AND donasi.pesan != ''
    ORDER BY donasi.created_at DESC
    LIMIT 6
");
?>

<body>
    <?php include 'user/includes/navbar.php'; ?>
    <div id="banner">
        <?php include 'user/includes/banner.php'; ?>
    </div>
    <div id="about">
        <?php include 'user/includes/about.php'; ?>
    </div>
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php include 'user/dashboard.php'; ?>
    <?php endif; ?>

    <div class="container-fluid causes py-5" id="donasi">
        <div class="text-center mx-auto pb-5" style="max-width: 850px;" data-aos="fade-up" id="kampanye-section">
            <h5 class="text-uppercase text-primary">Donasi Online</h5>
            <h1 class="mb-2">Bersama Kita Bantu Sesama</h1>
            <p class="mb-0 text-muted"> Donasi aman, transparan, dan terpercaya untuk membantu masyarakat yang
                membutuhkan melalui berbagai kampanye sosial.</p>
        </div>
        <?php include 'user/includes/menu_kategori.php'; ?>
        <div class="container-fluid causes py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5" style="max-width: 850px;" data-aos="fade-up">
                    <h5 class="text-uppercase text-primary">Donasi Online</h5>
                    <h1 class="mb-2">Bersama Kita Bantu Sesama</h1>
                    <p class="mb-0 text-muted"> Donasi aman, transparan, dan terpercaya untuk membantu masyarakat yang
                        membutuhkan melalui berbagai kampanye sosial.</p>
                </div>
                <div class="row g-4">
                    <?php $delay = 200; ?>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <?php
                            $persen = 0;
                            if ($row['target_donasi'] > 0) {
                                $persen = ($row['dana_terkumpul'] / $row['target_donasi']) * 100;
                            }
                            if ($persen > 100) {
                                $persen = 100;
                            }
                            ?>
                            <div class="col-lg-6 col-xl-3 d-flex">
                                <div class="causes-item d-flex flex-column w-100" data-aos="fade-up"
                                    data-aos-delay="<?= $delay; ?>">
                                    <div class="causes-img">
                                        <img src="assets/uploads/<?= $row['gambar']; ?>" class="img-fluid w-100"
                                            alt="<?= $row['judul_kampanye']; ?>" style="height: 240px; object-fit: cover;">
                                        <div class="causes-link pb-2 px-3">
                                            <small class="text-white"><i class="fas fa-chart-bar text-primary me-2"></i>Target:
                                                Rp
                                                <?= number_format($row['target_donasi'], 0, ',', '.'); ?>
                                            </small>
                                            <small class="text-white"><i class="fa fa-thumbs-up text-primary me-2"></i>Raised:
                                                Rp
                                                <?= number_format($row['dana_terkumpul'], 0, ',', '.'); ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" data-percent="<?= round($persen); ?>"
                                            style="width: 0%; transition: 3s;" aria-valuenow="<?= $persen; ?>" aria-valuemin="0"
                                            aria-valuemax="100">
                                            <span><?= round($persen); ?>%</span>
                                        </div>
                                    </div>
                                    <div class="causes-content p-4 d-flex flex-column flex-grow-1">
                                        <h4 class="mb-3">
                                            <?= $row['judul_kampanye']; ?>
                                        </h4>
                                        <p class="mb-4">
                                            <?= mb_strimwidth($row['deskripsi'], 0, 80, '...'); ?>
                                        </p>
                                        <div class="mt-auto">
                                    <a class="btn-hover-bg btn btn-primary text-white py-2 px-3"
                                        href="detail_kampanye.php?slug=<?= $row['slug']; ?>"></i>Donasi</a>
                                </div>
                                    </div>
                                </div>
                            </div>
                            <?php $delay += 200; ?>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                            <h4 class="mb-3">Belum Ada Kampanye</h4>
                            <p class="text-muted">Saat ini belum ada kampanye yang tersedia.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-5">
                    <a class="btn-hover-bg btn btn-primary text-white py-2 px-4" href="kampanye.php">Lihat Donasi
                        Lainnya</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid event py-2">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 800px;" data-aos="fade-down">
                <h1 class="mb-2">Testimoni</h1>
            </div>
            <div class="event-carousel owl-carousel">
                <?php while ($row = mysqli_fetch_assoc($testimoni)): ?>
                    <div class="event-item h-100">
                        <div class="event-content p-4 h-100 d-flex flex-column">
                            <h4 class="mb-2"><?= $row['judul_kampanye']; ?></h4>
                            <span class="text-body">
                                <i class="fas fa-user me-2 mb-3"></i>
                                <?= $row['nama']; ?>
                            </span>
                            <p class="mb-4">"<?= mb_strimwidth($row['pesan'], 0, 120, '...'); ?>"</p>
                            <div class="d-flex flex-column gap-2 mt-auto">
                                <span class="text-body">
                                    <i class="fas fa-coins me-2"></i>Donasi: Rp
                                    <?= number_format($row['nominal'], 0, ",", "."); ?>
                                </span>
                                <span class="text-body">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <?= date('d M Y', strtotime($row['tanggal_donasi'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <?php include 'user/includes/footer.php'; ?>
</body>