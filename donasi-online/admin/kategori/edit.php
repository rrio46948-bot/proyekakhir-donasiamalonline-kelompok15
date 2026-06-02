<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'");
$data = mysqli_fetch_assoc($query);

include '../includes/header.php';
?>

<title>Admin Dashboard | Edit Kategori ID: <?= $data['id_kategori']; ?></title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <div class="page-heading mb-4">
                    <div class="page-heading-copy" data-aos="fade-right">
                        <span class="page-icon">
                            <i class="bi bi-tags-fill"></i>
                        </span>
                        <div>
                            <h1 class="h3 mb-1">Edit Kategori ID: <?= $data['id_kategori']; ?></h1>
                        </div>
                    </div>
                </div>
                <section class="row g-3">
                    <div class="col-12 col-xl-10 mx-auto col-xl-7">
                        <form action="../../proses/kategori/edit.php" method="POST"
                            class="panel shadow-sm border-0 p-4 rounded">
                            <input type="hidden" name="id_kategori" value="<?= $data['id_kategori']; ?>">
                            <div class="row g-3">
                                <div class="col-12" data-aos="fade-right" data-aos-delay="100">
                                    <label class="form-label">Nama Kategori</label>
                                    <input type="text" name="nama_kategori" class="form-control"
                                        value="<?= $data['nama_kategori']; ?>" required>
                                </div>
                                <div class="col-12" data-aos="fade-right" data-aos-delay="200">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control"
                                        rows="5"><?= $data['deskripsi']; ?></textarea>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="index.php" class="btn btn-light border" data-aos="fade-up" data-aos-delay="100">
                                    <i class="bi bi-arrow-left"></i>Kembali</a>
                                <button type="submit" class="btn btn-warning" data-aos="fade-up" data-aos-delay="200"><i class="bi bi-save"></i>Update
                                    Kategori</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>