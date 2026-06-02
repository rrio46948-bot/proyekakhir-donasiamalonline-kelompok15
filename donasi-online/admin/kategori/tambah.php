<?php
require '../../middleware/auth_admin.php';
include '../includes/header.php';
?>

<title>Admin Dashboard | Tambah Kategori</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?= $_SESSION['success']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?= $_SESSION['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <div class="page-heading mb-4" data-aos="fade-right">
                    <div class="page-heading-copy">
                        <span class="page-icon"><i class="bi bi-tags-fill"></i></span>
                        <div>
                            <h1 class="h3 mb-1">Tambah Kategori</h1>
                        </div>
                    </div>
                </div>
                <section class="row g-3">
                    <div class="col-12 col-xl-10 mx-auto col-xl-7">
                        <form action="../../proses/kategori/tambah.php" method="POST"
                            class="panel needs-validation p-4 shadow-sm border-0 rounded" novalidate>
                            <div class="row g-3">
                                <div class="col-12" data-aos="fade-right" data-aos-delay="100">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="nama_kategori" class="form-control"
                                        placeholder="Masukkan nama kategori" required>
                                    <div class="invalid-feedback">Nama kategori wajib diisi.</div>
                                </div>
                                <div class="col-12" data-aos="fade-right" data-aos-delay="200">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="5"
                                        placeholder="Masukkan deskripsi kategori" required></textarea>
                                        <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="index.php" class="btn btn-light border" data-aos="fade-up"
                                    data-aos-delay="100">
                                    <i class="bi bi-arrow-left"></i>Kembali</a>
                                <button class="btn btn-primary" type="submit" data-aos="fade-up" data-aos-delay="200"><i
                                        class="bi bi-save"></i>Simpan Kategori</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>