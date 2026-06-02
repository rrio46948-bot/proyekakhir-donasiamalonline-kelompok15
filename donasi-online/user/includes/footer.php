<?php

/** @var mysqli $conn */

$pendingDonasi = null;

if (isset($_SESSION['user_id'])) {
    $idUser = $_SESSION['user_id'];
    $q = mysqli_query($conn, "
    SELECT COUNT(*) as total_pending
    FROM donasi
    WHERE user_id='$idUser'
    AND status='pending'
    AND expired_at > NOW()
");
    $pendingDonasi = mysqli_fetch_assoc($q);
}
?>

<body>
    <div class="container-fluid footer bg-dark text-body py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="mb-4 text-white">Tentang RuangPeduli.id</h4>
                        <p class="mb-4">RuangPeduli.id adalah platform donasi online yang membantu masyarakat
                            menyalurkan bantuan secara aman, transparan, dan terpercaya.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4 text-white">Navigasi</h4>
                        <a href="/donasi-amal-online/index.php#banner"><i class="fas fa-angle-right me-2"></i> Home</a>
                        <a href="/donasi-amal-online/index.php#about"><i class="fas fa-angle-right me-2"></i> Tentang
                            Kami</a>
                        <a href="/donasi-amal-online/kampanye.php"><i class="fas fa-angle-right me-2"></i> Kampanye</a>
                        <a href="/donasi-amal-online/index.php#donasi"><i class="fas fa-angle-right me-2"></i> Donasi</a>
                        <a href="/donasi-amal-online/user/riwayat_donasi.php"><i class="fas fa-angle-right me-2"></i> Riwayat
                            Donasi</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Kontak</h5>
                    <p><i class="fas fa-envelope me-2 text-primary"></i>support@ruangpeduli.id</p>
                    <p><i class="fas fa-phone me-2 text-primary"></i>0812-3456-7890</p>
                    <p><i class="fas fa-map-marker-alt me-2 text-primary"></i>Surabaya, Indonesia</p>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <h5 class="text-white mb-4">Statistik</h5>
                    <div class="mb-3">
                        <div class="counter-counting">
                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">100</span>
                            <span class="h1 fw-bold text-primary">+</span>
                            <p class="mb-0">Kampanye Sosial</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="counter-counting">
                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">250</span>
                            <span class="h1 fw-bold text-primary">+</span>
                            <p class="mb-0">Donatur Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-4 text-center text-md-start mb-md-0">
                    <span class="text-body"><a href="#"><i
                                class="fas fa-copyright text-light me-2"></i>RuangPeduli.id</a>
                        <?= date('Y'); ?> Semua Hak Dilindungi.</span>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/donasi-amal-online/assets/user/lib/easing/easing.min.js"></script>
    <script src="/donasi-amal-online/assets/user/lib/waypoints/waypoints.min.js"></script>
    <script src="/donasi-amal-online/assets/user/lib/counterup/counterup.min.js"></script>
    <script src="/donasi-amal-online/assets/user/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/donasi-amal-online/assets/user/lib/lightbox/js/lightbox.min.js"></script>
    <script src="/donasi-amal-online/assets/user/js/main.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const progressBars = document.querySelectorAll('.progress-bar');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const bar = entry.target;
                        const percent = bar.getAttribute('data-percent');
                        bar.style.width = percent + '%';
                        observer.unobserve(bar);
                    }
                });
            }, {
                threshold: 0.5
            });
            progressBars.forEach(bar => {
                observer.observe(bar);
            });
        });
    </script>
    <script>
        AOS.init({
            duration: 1200,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>
    <?php if ($pendingDonasi && $pendingDonasi['total_pending'] > 0): ?>
        <div id="pending-widget">
            <div class="pending-time"> <?= $pendingDonasi['total_pending']; ?> Pending</div>
            <div class="small text-white">Pembayaran belum diselesaikan</div>
            <a href="/donasi-amal-online/user/riwayat_donasi.php" class="btn btn-light btn-sm mt-2">Lihat Tagihan</a>
        </div>
    <?php endif; ?>
</body>
