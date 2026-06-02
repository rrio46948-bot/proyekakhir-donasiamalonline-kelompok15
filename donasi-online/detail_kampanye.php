<?php
require 'config/koneksi.php';

/** @var mysqli $conn */

$slug = $_GET['slug'] ?? '';

$query = mysqli_query($conn, "
    SELECT kampanye.*, kategori.nama_kategori
    FROM kampanye
    JOIN kategori ON kampanye.id_kategori = kategori.id_kategori
    WHERE kampanye.slug='$slug'
");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Kampanye tidak ditemukan.");
}

include 'user/includes/header.php';
$progress = 0;
if ($data['target_donasi'] > 0) {
    $progress = ($data['dana_terkumpul'] / $data['target_donasi']) * 100;
}
$kampanyeBerakhir = strtotime($data['tanggal_berakhir']) < time();

$kampanyeNonaktif =
    $data['status'] == 'nonaktif';
?>
<body>
    <?php include 'user/includes/navbar.php'; ?>
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="contact p-4 p-lg-5 rounded">
                <div class="text-center mb-5" data-aos="fade-up">
                    <h5 class="text-uppercase text-primary fw-bold">Sisihkan Hartamu Untuk:</h5>
                    <h1 class="fw-bold"><?= $data['judul_kampanye']; ?></h1>
                    <p class="text-muted">Sedikit bagimu sangat berarti bagi mereka yang membutuhkan.</p>
                </div>
                <div class="row g-5">
                    <div class="col-lg-8">
                        <div class="bg-white shadow-sm rounded overflow-hidden" data-aos="fade-right">
                            <img src="assets/uploads/<?= $data['gambar']; ?>" class="img-fluid w-100"
                                alt="<?= $data['judul_kampanye']; ?>" style="height: 450px; object-fit: cover;">
                            <div class="p-4 p-lg-5">
                                <span class="badge bg-primary px-3 py-2 mb-3">
                                    <?= $data['nama_kategori']; ?>
                                </span>
                                <h2 class="fw-bold mb-3"><?= $data['judul_kampanye']; ?></h2>
                                <div class="d-flex align-items-center text-muted mb-4">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    <?= $data['tanggal_mulai']; ?> - <?= $data['tanggal_berakhir']; ?>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small class="fw-semibold">Progress Donasi</small>
                                        <small class="fw-bold text-primary"><?= round($progress); ?>%</small>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 12px;">
                                        <div class="progress-bar bg-primary"
                                            style="width: <?= min($progress, 100); ?>%"></div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="bg-light rounded p-3">
                                            <small class="text-muted d-block mb-2">Dana Terkumpul</small>
                                            <h5 class="fw-bold text-success mb-0">Rp
                                                <?= number_format($data['dana_terkumpul'], 0, ',', '.'); ?>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bg-light rounded p-3">
                                            <small class="text-muted d-block mb-2">Target Donasi</small>
                                            <h5 class="fw-bold text-primary mb-0">Rp
                                                <?= number_format($data['target_donasi'], 0, ',', '.'); ?>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h4 class="fw-bold mb-3">Tentang Kampanye</h4>
                                <p class="text-muted lh-lg"><?= nl2br($data['deskripsi']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="bg-white shadow-sm rounded p-4 sticky-top" style="top: 120px;" data-aos="fade-left">
                            <h4 class="fw-bold mb-4">Donasi Sekarang</h4>
                            <?php if ($kampanyeNonaktif): ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-x-circle text-danger" style="font-size:4rem;"></i>
                                    <h5 class="mt-3 text-danger fw-bold">Kampanye Dinonaktifkan</h5>
                                    <p class="text-muted mb-0">Kampanye ini sedang dinonaktifkan oleh admin dan tidak
                                        menerima donasi saat ini.</p>
                                </div>
                            <?php elseif ($kampanyeBerakhir): ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-calendar-x text-danger" style="font-size: 4rem;"></i>
                                    <h5 class="mt-3 text-danger fw-bold">Kampanye Sudah Berakhir</h5>
                                    <p class="text-muted mb-0">Masa penggalangan dana telah selesai. Kampanye ini sudah
                                        tidak menerima donasi baru.</p>
                                </div>
                            <?php elseif (isset($_SESSION['user_id'])): ?>
                                <form action="proses/donasi/buat_donasi.php" method="POST">
                                    <input type="hidden" name="id_kampanye" value="<?= $data['id_kampanye']; ?>">
                                    <input type="hidden" name="slug" value="<?= $data['slug']; ?>">
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Nominal Donasi</label>
                                        <input type="number" name="nominal" class="form-control py-3"
                                            placeholder="Contoh: 50000" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Pesan / Doa</label>
                                        <textarea name="pesan" class="form-control py-3" rows="5"
                                            placeholder="Tuliskan doa atau dukungan..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100 py-3 fw-semibold rounded-pill">
                                        <i class="bi bi-heart-fill me-2"></i>Lanjut Pembayaran
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="text-center">
                                    <p class="text-muted mb-4">Login terlebih dahulu untuk melakukan donasi.</p>
                                    <a href="auth/login.php" class="btn btn-primary w-100 py-3 rounded-pill">Login
                                        Sekarang</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <div class="text-center mb-5" data-aos="fade-up">
                        <h2 class="fw-bold">Doa & Dukungan Donatur</h2>
                        <p class="text-muted">Pesan dukungan dari para donatur untuk kampanye ini.</p>
                    </div>
                    <div class="row g-4">
                        <?php
                        $queryPesan = mysqli_query($conn, "
                            SELECT donasi.*, users.nama
                            FROM donasi
                            JOIN users 
                            ON donasi.user_id = users.id
                            WHERE donasi.id_kampanye = '{$data['id_kampanye']}'
                            AND donasi.status = 'berhasil'
                            AND donasi.pesan IS NOT NULL
                            AND donasi.pesan != ''
                            ORDER BY donasi.created_at DESC
                        ");
                        ?>
                        <?php if (mysqli_num_rows($queryPesan) > 0): ?>
                            <?php while ($pesan = mysqli_fetch_assoc($queryPesan)): ?>
                                <div class="col-md-6" data-aos="fade-up">
                                    <div class="bg-white shadow-sm rounded p-4 h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($pesan['nama']); ?></h5>
                                                <small
                                                    class="text-muted"><?= date('d M Y H:i', strtotime($pesan['tanggal_donasi'])); ?></small>
                                            </div>
                                            <span class="badge bg-success px-3 py-2">Rp
                                                <?= number_format($pesan['nominal'], 0, ',', '.'); ?></span>
                                        </div>
                                        <p class="text-muted mb-0 lh-lg">"<?= nl2br(htmlspecialchars($pesan['pesan'])); ?>"</p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-warning text-center rounded-pill py-3">
                                    <i class="bi bi-chat-dots me-2"></i>Belum ada pesan dari donatur.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'user/includes/footer.php'; ?>
</body>