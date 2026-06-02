<?php
require '../middleware/auth_user.php';
require '../config/koneksi.php';

/** @var mysqli $conn */

include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT donasi.*, kampanye.judul_kampanye
    FROM donasi
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    WHERE donasi.user_id='$user_id'
    ORDER BY donasi.created_at DESC
");
?>

<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="contact p-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h5 class="text-primary text-uppercase">Aktivitas Saya</h5>
                    <h1 class="display-5 fw-bold">Riwayat Donasi Saya</h1>
                    <p class="text-muted">Semua transaksi donasi yang pernah kamu lakukan akan tampil di halaman ini.
                    </p>
                </div>
                <?php
                if (isset($_SESSION['success'])) {
                    echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
                    unset($_SESSION['success']);
                }
                if (isset($_SESSION['error'])) {
                    echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
                    unset($_SESSION['error']);
                }
                ?>

                <div class="bg-white shadow-sm rounded-4 p-4 mt-4" data-aos="fade-up">
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Transaksi</th>
                                        <th>Kampanye</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Invoice</th>
                                        <th>Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($query)):
                                        ?>
                                        <tr>
                                            <td>
                                                <?= $no++; ?>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-dark">
                                                    <?= $row['kode_transaksi']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= $row['judul_kampanye']; ?>
                                            </td>
                                            <td class="fw-bold text-success">Rp
                                                <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                            </td>
                                            <td>
                                                <?php if ($row['status'] == 'berhasil'): ?>
                                                    <span class="badge bg-success px-3 py-2 rounded-pill">Berhasil</span>
                                                <?php elseif ($row['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning text-white px-3 py-2 rounded-pill">Pending</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger px-3 py-2 rounded-pill">Gagal</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('d M Y', strtotime($row['tanggal_donasi'])); ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?= date('H:i', strtotime($row['tanggal_donasi'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if ($row['status'] == 'berhasil'): ?>
                                                    <a href="invoice.php?id=<?= $row['id_donasi']; ?>"
                                                        class="btn btn-warning btn-sm px-3 rounded-pill text-white"
                                                        target="_blank"><i class="bi bi-printer me-2"></i>Cetak</a>
                                                <?php else: ?>
                                                    <button class="btn btn-outline-dark btn-sm px-3 rounded-pill" disabled>Belum
                                                        Tersedia</button>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="../pembayaran/invoice.php?id=<?= $row['id_donasi']; ?>"
                                                    class="btn btn-primary btn-sm text-white py-2 px-4">Lihat</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-5"> 
                                <i class="bi bi-receipt-cutoff text-primary"style="font-size: 80px;"></i>
                                <h3 class="mt-4 fw-bold"> Belum Ada Riwayat Donasi </h3>
                                <p class="text-muted mb-4"> Kamu belum pernah melakukan donasi. Yuk mulai berbagi kebaikan
                                    sekarang!!</p> 
                                    <a href="../kampanye.php"
                                    class="btn btn-primary px-4 py-3 rounded-pill"> <i class="bi bi-heart-fill me-2"></i>
                                    Donasi Sekarang </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>