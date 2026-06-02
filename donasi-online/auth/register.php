<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RuangPeduli.id</title>
    <link rel="shortcut icon" href="/donasi-amal-online/assets/user/img/logo.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/donasi-amal-online/assets/auth/css/style.css">
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center my-4">
        <div class="row auth-container g-0">
            <div class="col-lg-6 d-none d-lg-flex text-center text-dark">
                <div class="position-relative z-1 max-width-350">
                    <img width="115%" src="/donasi-amal-online/assets/auth/img/register.jpg" alt="Register">
                </div>
            </div>
            <div class="col-lg-6 auth-form-panel">
                <div class="mb-2">
                    <h2 class="auth-title">Register</h2>
                    <p class="auth-subtitle">Buat akun baru untuk mulai berdonasi</p>
                </div>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['error']; ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?= $_SESSION['success']; ?>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <form action="../proses/auth/proses_register.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control py-3 rounded-3"
                                placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control py-3 rounded-3"
                                placeholder="Masukkan email" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control py-3 rounded-3"
                                placeholder="Masukkan password" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">No HP</label>
                            <input type="text" name="no_hp" class="form-control py-3 rounded-3"
                                placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="4"
                                placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary-custom w-100">DAFTAR</button>
                        </div>
                        <div class="col-6">
                            <a href="login.php" class="btn btn-outline-custom w-100">LOGIN</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="/donasi-amal-online/assets/auth/js/auth.js"></script>
</body>

</html>
