<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';

$id = $_GET['id'];

$kampanye = mysqli_query($conn, "SELECT * FROM kampanye WHERE id_kampanye='$id'");
$data = mysqli_fetch_assoc($kampanye);

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<title>Admin Dashboard | Edit Kampanye id: <?= $data['id_kampanye']; ?></title>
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
                            <i class="bi bi-megaphone-fill"></i>
                        </span>
                        <div>
                            <h1 class="h3 mb-1">Edit Kampanye ID: <?= $data['id_kampanye']; ?></h1>
                        </div>
                    </div>
                </div>
                <section class="row g-3">
                    <div class="col-12 col-xl-10 mx-auto col-xl-8">
                        <form action="../../proses/kampanye/edit.php" method="POST" enctype="multipart/form-data"
                            class="panel shadow-sm border-0 p-4 rounded">
                            <input type="hidden" name="id_kampanye" value="<?= $data['id_kampanye']; ?>">
                            <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">
                            <div class="row g-3">
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Kategori</label>
                                    <select name="id_kategori" class="form-select" required>
                                        <?php while ($row = mysqli_fetch_assoc($kategori)): ?>

                                            <option value="<?= $row['id_kategori']; ?>"
                                                <?= $row['id_kategori'] == $data['id_kategori'] ? 'selected' : ''; ?>>

                                                <?= $row['nama_kategori']; ?>

                                            </option>

                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Judul Kampanye</label>
                                    <input type="text" name="judul_kampanye" class="form-control"
                                        value="<?= $data['judul_kampanye']; ?>" required>
                                </div>
                                <div class="col-12" data-aos="fade-right">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="5"
                                        required><?= $data['deskripsi']; ?></textarea>
                                </div>
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Target Donasi</label>
                                    <input type="number" name="target_donasi" class="form-control"
                                        value="<?= $data['target_donasi']; ?>" required>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif
                                        </option>
                                        <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                    </select>
                                </div>
                                <div class="col-md-6" data-aos="fade-right">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control"
                                        value="<?= $data['tanggal_mulai']; ?>" required>
                                </div>
                                <div class="col-md-6" data-aos="fade-left">
                                    <label class="form-label">Tanggal Berakhir</label>
                                    <input type="date" name="tanggal_berakhir" class="form-control"
                                        value="<?= $data['tanggal_berakhir']; ?>" required>
                                </div>
                                <div class="col-12" data-aos="fade-right">
                                    <label class="form-label">Gambar Baru (Opsional)</label>
                                    <input type="file" name="gambar" class="form-control">
                                    <div class="mt-3">
                                        <img src="../../assets/uploads/<?= $data['gambar']; ?>"
                                            class="rounded shadow-sm border" width="140" style="object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="index.php" class="btn btn-light border" data-aos="fade-up" data-aos-delay="100">
                                    <i class="bi bi-arrow-left"></i>Kembali</a>
                                <button type="submit" class="btn btn-warning" data-aos="fade-up" data-aos-delay="200">
                                    <i class="bi bi-save"></i>Update Kampanye</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>