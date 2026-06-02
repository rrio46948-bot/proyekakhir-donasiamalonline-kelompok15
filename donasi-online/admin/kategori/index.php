<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';
include '../includes/header.php';
/** @var mysqli $conn */

$query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<title>Admin Dashboard | Kategori</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <section class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title d-flex align-items-center gap-2">
                                <i class="bi bi-bookmark"></i>
                                <span>Data Kategori</span>
                            </h2>
                            <br>
                            <a href="tambah.php" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>Tambah Kategori</a>
                        </div>
                        <input class="form-control form-control-sm table-search" type="search"
                            placeholder="Cari Kategori" data-table-search="kategoriTable" aria-label="Search kategori">
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="kategoriTable" data-searchable-table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $delay = 100;
                                while ($row = mysqli_fetch_assoc($query)):
                                    ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <?= $no++; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-medium">
                                                    <?= $row['nama_kategori']; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-muted">
                                            <?= $row['deskripsi']; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-end">
                                                <a href="edit.php?id=<?= $row['id_kategori']; ?>"
                                                    class="btn btn-warning btn-sm rounded-pill px-3">
                                                    <i class="bi bi-pencil-square"></i>Edit</a>
                                                <a href="../../proses/kategori/hapus.php?id=<?= $row['id_kategori']; ?>"
                                                    class="btn btn-danger btn-sm rounded-pill px-3"
                                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    <i class="bi bi-trash"></i>Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $delay += 100 ?>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
        <?php include '../includes/footer.php'; ?>
    </div>
</div>