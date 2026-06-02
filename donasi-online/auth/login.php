<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RuangPeduli.id</title>
    <link rel="shortcut icon" href="/donasi-amal-online/assets/user/img/logo.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/donasi-amal-online/assets/auth/css/style.css">
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center my-4">
        <div class="row auth-container g-0">
            <div class="col-lg-6 d-none d-lg-flex text-center text-dark">
                <img src="/donasi-amal-online/assets/auth/img/login.jpg" alt="Login">
            </div>
            <div class="col-lg-6 auth-form-panel">
                <div class="mb-4">
                    <h2 class="auth-title">Selamat Datang!</h2>
                    <p class="auth-subtitle">Silakan masuk ke akun donasi Anda</p>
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
                    <form action="../proses/auth/proses_login.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control py-3 rounded-3"
                                placeholder="Masukkan email" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control py-3 rounded-3"
                                placeholder="Masukkan password" required>
                        </div>
                        <div class="row g-3 mb-2">
                            <div class="col-6">
                                <button type="submit" class="btn btn-primary-custom w-100">MASUK</button>
                            </div>
                            <div class="col-6">
                                <a href="register.php" class="btn btn-outline-custom w-100">DAFTAR</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/auth.js"></script>
</body>

</html>
