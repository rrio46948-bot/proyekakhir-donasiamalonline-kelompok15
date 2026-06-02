<?php
/** @var mysqli $conn */

$user_id = $_SESSION['user_id'];

$queryDonasi = mysqli_query($conn, "SELECT COUNT(*) as total_donasi FROM donasi WHERE user_id='$user_id'");
$dataDonasi = mysqli_fetch_assoc($queryDonasi);

$queryNominal = mysqli_query($conn, "SELECT SUM(nominal) as total_nominal FROM donasi WHERE user_id='$user_id' AND status='berhasil'");
$dataNominal = mysqli_fetch_assoc($queryNominal);

$queryCampaign = mysqli_query($conn, "
    SELECT COUNT(DISTINCT id_kampanye) as total_campaign
    FROM donasi
    WHERE user_id='$user_id'
");
$dataCampaign = mysqli_fetch_assoc($queryCampaign);
$queryBerhasil = mysqli_query($conn, "
    SELECT COUNT(*) as total_berhasil
    FROM donasi
    WHERE user_id='$user_id'
    AND status='berhasil'
");
$dataBerhasil = mysqli_fetch_assoc($queryBerhasil);

?>

<body>
    <div class="container-fluid causes py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5" style="max-width: 800px;" data-aos="fade-up">
                <h1 class="mb-4">Halo, <?= $_SESSION['nama']; ?></h1>
                <p class="mb-0">Terima kasih telah menjadi bagian dari kebaikan. Setiap donasi yang kamu berikan sangat
                    berarti bagi mereka yang membutuhkan.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="causes-item">
                        <div class="causes-content p-4 text-center">
                            <i class="fas fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                            <h3><span data-toggle="counter-up"><?= $dataDonasi['total_donasi']; ?></span></h3>
                            <p class="mb-0 text-muted">Total Donasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="causes-item">
                        <div class="causes-content p-4 text-center">
                            <i class="fas fa-wallet fa-3x text-success mb-3"></i>
                            <h3 class="text-success">Rp 
                                <span data-toggle="counter-up"><?= round($dataNominal['total_nominal'] ?? 0); ?></span></h3>
                            <p class="mb-0 text-muted">Total Nominal</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="causes-item">
                        <div class="causes-content p-4 text-center">
                            <i class="fas fa-bullhorn fa-3x text-warning mb-3"></i>
                            <h3>
                                <span data-toggle="counter-up"><?= $dataCampaign['total_campaign']; ?></span>
                            </h3>
                            <p class="mb-0 text-muted">Kampanye Didukung</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="causes-item">
                        <div class="causes-content p-4 text-center">
                            <i class="fas fa-check-circle fa-3x text-info mb-3"></i>
                            <h3><span data-toggle="counter-up"><?= $dataBerhasil['total_berhasil']; ?></span></h3>
                            <p class="mb-0 text-muted">Donasi Berhasil</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="d-flex flex-wrap gap-3  align-items-center justify-content-center">
                <a class="btn-hover-bg btn btn-primary text-white py-2 px-4" href="user/riwayat_donasi.php"
                    data-aos="fade-up"><i class="fas fa-history me-2"></i>Riwayat Donasi</a>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <script>
        $('[data-toggle="counter-up"]').counterUp({
            delay: 10,
            time: 1500
        });
    </script>
</body>