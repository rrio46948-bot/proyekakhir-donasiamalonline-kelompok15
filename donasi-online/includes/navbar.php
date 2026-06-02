<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/donasi-amal-online/index.php">
            Donasi Online
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/donasi-amal-online/index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/donasi-amal-online/kampanye.php">Kampanye</a>
                </li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning"
                           href="/donasi-amal-online/admin/index.php">
                           Admin Panel
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">

                <?php if (!isset($_SESSION['user_id'])) : ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/donasi-amal-online/auth/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/donasi-amal-online/auth/register.php">
                            Register
                        </a>
                    </li>

                <?php else : ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/donasi-amal-online/user/dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/donasi-amal-online/user/riwayat_donasi.php">
                            Riwayat
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/donasi-amal-online/user/profil.php">
                            Profil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger"
                           href="/donasi-amal-online/auth/logout.php">
                           Logout
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>
