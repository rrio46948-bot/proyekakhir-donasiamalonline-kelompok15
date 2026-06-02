<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>
<title>Admin Dashboard | Tambah Kampanye</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <div class="page-heading mb-4">
                    <div class="page-heading-copy" data-aos="fade-right">
                        <span class="page-icon"><i class="bi bi-megaphone-fill"></i></span>
                        <div>
                            <h1 class="h3 mb-1">Tambah Kampanye</h1>
                        </div>
                    </div>
                </div>
                <section class="row g-3">
                    <div class="col-12 col-xl-10 mx-auto col-xl-7">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <?= $_SESSION['error']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <?= $_SESSION['success']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>

                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        <form action="../../proses/kampanye/tambah.php" method="POST" enctype="multipart/form-data"
                            class="panel needs-validation p-4 shadow-sm border-0 rounded" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Kategori</label>
                                    <select name="id_kategori" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php while ($row = mysqli_fetch_assoc($kategori)): ?>
                                            <option value="<?= $row['id_kategori']; ?>">
                                                <?= $row['nama_kategori']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <div class="invalid-feedback">Pilih kategori kampanye.</div>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Judul Kampanye</label>
                                    <input type="text" name="judul_kampanye" class="form-control" required>
                                    <div class="invalid-feedback">Judul kampanye wajib diisi.</div>
                                </div>
                                <div class="col-12" data-aos="fade-right">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
                                    <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                                </div>
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Target Donasi</label>
                                    <input type="number" name="target_donasi" class="form-control" min="1" required>
                                    <div class="invalid-feedback">Masukkan target donasi yang valid.</div>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control" required>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Tanggal Berakhir</label>
                                    <input type="date" name="tanggal_berakhir" class="form-control" required>
                                </div>
                                <div class="col-12" data-aos="fade-right">
                                    <label class="form-label">Gambar Kampanye</label>
                                    <input type="file" name="gambar" class="form-control" required>
                                    <div class="invalid-feedback">Upload gambar kampanye.</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="index.php" class="btn btn-light border" data-aos="fade-up"
                                    data-aos-delay="100"><i class="bi bi-arrow-left"></i>Kembali</a>
                                <button class="btn btn-primary" type="submit" data-aos="fade-up" data-aos-delay="200"><i
                                        class="bi bi-save"></i>Simpan Kampanye</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>