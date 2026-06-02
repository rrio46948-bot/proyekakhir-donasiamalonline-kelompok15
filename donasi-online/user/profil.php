<?php
require '../middleware/auth_user.php';
require '../config/koneksi.php';

/** @var mysqli $conn */

include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$data = mysqli_fetch_assoc($query);
?>

<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid bg-light py-5">
        <div class="container py-5">
            <div class="contact p-5 rounded shadow-sm">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h1 class="display-5 fw-bold">Profil Saya</h1>
                    <h4 class="fw-semibold">Kelola informasi akun anda disini.</h4></div>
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
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <form action="../proses/user/edit_profil.php" method="POST" data-aos="fade-up">
                            <input type="hidden" name="id" value="<?= $data['id']; ?>">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control border-0 shadow-sm py-3 px-4"
                                        value="<?= $data['nama']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control border-0 shadow-sm py-3 px-4"
                                        value="<?= $data['email']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No HP</label>
                                    <input type="text" name="no_hp" class="form-control border-0 shadow-sm py-3 px-4"
                                        value="<?= $data['no_hp']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="password"
                                        class="form-control border-0 shadow-sm py-3 px-4"
                                        placeholder="Kosongkan jika tidak diubah">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Alamat</label>
                                    <textarea name="alamat" class="form-control border-0 shadow-sm py-3 px-4"
                                        rows="5"><?= $data['alamat']; ?></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button class="btn-hover-bg btn btn-primary py-3 px-5 rounded-pill" type="submit">
                                        <i class="bi bi-save me-2"></i>Update Profil</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>