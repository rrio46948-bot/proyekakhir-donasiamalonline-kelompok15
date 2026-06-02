<?php
session_start();
require '../config/koneksi.php';

/** @var mysqli $conn */

$id_donasi = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT donasi.*, kampanye.judul_kampanye, users.nama, users.email
    FROM donasi
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    JOIN users ON donasi.user_id = users.id
    WHERE donasi.id_donasi='$id_donasi'
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Invoice tidak ditemukan.");
}

if (
    $data['status'] == 'pending'
    && strtotime($data['expired_at']) <= time()
) {

    mysqli_query($conn, "
        UPDATE donasi
        SET status='gagal'
        WHERE id_donasi='{$data['id_donasi']}'
    ");

    $data['status'] = 'gagal';
}

include '../user/includes/header.php';
?>

<body>
    <?php include '../user/includes/navbar.php'; ?>
    <div class="container py-5 mt-5">
        <div class="contact p-5">
            <div class="card shadow p-4">
                <h2>Invoice Donasi</h2>
                <hr>

                <p><span class="fw-bold text-dark">Kode Transaksi:</span>
                    <span class="fw-semibold text-dark"><?= $data['kode_transaksi']; ?></span>
                </p>
                <p><span class="fw-bold text-dark">Nama Donatur:</span>
                    <span class="fw-semibold text-dark"><?= $data['nama']; ?></span>
                </p>
                <p><span class="fw-bold text-dark">Email:</span>
                    <span class="fw-semibold text-dark"><?= $data['email']; ?></span>
                </p>
                <p><span class="fw-bold text-dark">Kampanye:</span>
                    <span class="fw-semibold text-dark"><?= $data['judul_kampanye']; ?></span>
                </p>
                <p><span class="fw-bold text-dark">Tanggal:</span>
                    <span class="fw-semibold text-dark">
                        <?= date('d M Y H:i', strtotime($data['tanggal_donasi'])); ?>
                    </span>
                </p>
                <?php
                $badgeClass = 'bg-warning text-dark';

                if ($data['status'] == 'berhasil') {
                    $badgeClass = 'bg-success';
                }

                if ($data['status'] == 'gagal') {
                    $badgeClass = 'bg-danger';
                }
                ?>

                <p>
                    <span class="fw-bold text-dark">Status:</span>
                    <span class="badge <?= $badgeClass; ?> px-3 py-2 rounded-pill">
                        <?= ucfirst($data['status']); ?>
                    </span>
                </p>
                <?php if ($data['status'] == 'pending'): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-clock-history"></i>
                        <p><span class="fw-bold text-dark">Sisa waktu pembayaran:</span>
                        <span id="countdown"></span>
                    </div>
                <?php endif; ?>
                <div class="bg-light rounded p-3 mb-3">
                    <small class="text-muted">Total Pembayaran</small>
                    <h2 class="text-success fw-bold mb-0">Rp <?= number_format($data['nominal'], 0, ',', '.'); ?></h2>
                </div>
                <hr>
                <h4>Pilih Metode Pembayaran</h4>
                <form action="callback.php" method="GET">
                    <input type="hidden" name="id" value="<?= $data['id_donasi']; ?>">
                    <input type="hidden" name="status" value="berhasil">
                    <div class="alert alert-light border mt-4">
                        <i class="bi bi-shield-check text-success"></i>Pembayaran aman dan diverifikasi otomatis oleh
                        sistem.
                    </div>
                    <div class="mb-3">
                        <label>Metode Pembayaran</label>
                        <div class="payment-methods">
                            <label class="payment-card">
                                <input type="radio" name="metode" value="QRIS" checked>
                                <div class="payment-content">
                                    <h6>QRIS</h6>
                                    <img src="../assets/user/img/qris.jpg" width="100">
                                    <div>
                                        <small>Scan QR code payment</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="metode" value="BCA Virtual Account">
                                <div class="payment-content">
                                    <h6>BCA Virtual Account</h6>
                                    <img src="../assets/user/img/bca.jpg" width="100">
                                    <div>
                                        <small>Virtual Account</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="metode" value="BNI Virtual Account">
                                <div class="payment-content">
                                    <h6>BNI Virtual Account</h6>
                                    <img src="../assets/user/img/bni.jpg" width="100">
                                    <div>
                                        <small>Virtual Account</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="metode" value="Mandiri Virtual Account">
                                <div class="payment-content">
                                    <h6>Mandiri Virtual Account</h6>
                                    <img src="../assets/user/img/mandiri.jpg" width="100">
                                    <div>
                                        <small>Virtual Account</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="metode" value="GoPay">
                                <div class="payment-content">
                                    <h6>GoPay</h6>
                                    <img src="../assets/user/img/gopay.jpg" width="100">
                                    <div>
                                        <small>E-wallet payment</small>
                                    </div>
                                </div>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="metode" value="Dana">
                                <div class="payment-content">
                                    <h6>Dana</h6>
                                    <img src="../assets/user/img/dana.jpg" width="100">
                                    <div>
                                        <small>E-wallet payment</small>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <?php if ($data['status'] == 'pending'): ?>
                        <button type="submit" class="btn btn-success w-100">Bayar</button>
                    </form>
                    <a href="callback.php?id=<?= $data['id_donasi']; ?>&status=gagal"
                        class="btn btn-outline-danger w-100 mt-3">Batalkan Pembayaran</a>
                <?php else: ?>
                    </form>
                    <div class="alert alert-info mt-3">
                        <strong>Status:</strong> <?= ucfirst($data['status']); ?><br>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include '../user/includes/footer.php'; ?>
    <script>
        const expiredAt =
            new Date("<?= date('Y-m-d H:i:s', strtotime($data['expired_at'])); ?>").getTime();
        const countdown = document.getElementById("countdown");
        if (countdown) {
            const timer = setInterval(function () {
                const now = new Date().getTime();
                const distance = expiredAt - now;
                if (distance <= 0) {
                    clearInterval(timer);
                    countdown.innerHTML = "Waktu habis";
                    window.location.href =
                        "callback.php?id=<?= $data['id_donasi']; ?>&status=gagal";
                    return;
                }
                const minutes =
                    Math.floor(distance / (1000 * 60));
                const seconds =
                    Math.floor((distance % (1000 * 60)) / 1000);
                countdown.innerHTML =
                    minutes + " menit " + seconds + " detik";
            }, 1000);
        }
    </script>
</body>