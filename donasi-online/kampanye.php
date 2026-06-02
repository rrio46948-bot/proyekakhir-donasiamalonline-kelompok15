<?php
require 'config/koneksi.php';

/** @var mysqli $conn */

include 'user/includes/header.php';

$query = mysqli_query($conn, "
    SELECT kampanye.*, kategori.nama_kategori
    FROM kampanye
    JOIN kategori ON kampanye.id_kategori = kategori.id_kategori
    WHERE kampanye.status='aktif'
    ORDER BY kampanye.created_at DESC
");
?>

<body>
    <?php include 'user/includes/navbar.php'; ?>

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
                                    <small class="text-white"><i class="fas fa-chart-bar text-primary me-2"></i>Target: Rp
                                        <?= number_format($row['target_donasi'], 0, ',', '.'); ?>
                                    </small>
                                    <small class="text-white"><i class="fa fa-thumbs-up text-primary me-2"></i>Raised: Rp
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
            </div>
        </div>
    </div>

    <?php include 'user/includes/footer.php'; ?>
</body>