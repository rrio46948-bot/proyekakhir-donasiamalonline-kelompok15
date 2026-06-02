<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';


$query = mysqli_query($conn, "
    SELECT kampanye.*, kategori.nama_kategori 
    FROM kampanye
    JOIN kategori ON kampanye.id_kategori = kategori.id_kategori
    ORDER BY kampanye.id_kampanye DESC
");
?>
<title>Admin Dashboard | Kampanye</title>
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
                                <i class="bi bi-tags-fill"></i>
                                <span>Data Kampanye</span>
                            </h2>
                            <br>
                            <a href="tambah.php" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>Tambah Kampanye</a>
                        </div>
                        <input class="form-control form-control-sm table-search" type="search"
                            placeholder="Cari Kampanye" data-table-search="ordersTable" aria-label="Search orders">
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Target Donasi</th>
                                    <th>Dana Terkumpul</th>
                                    <th>Status</th>
                                    <th>Tanggal Berakhir</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($query)):
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <img class="product-thumb rounded"
                                                src="../../assets/uploads/<?= $row['gambar']; ?>"
                                                alt="<?= $row['judul_kampanye']; ?>" style="object-fit: cover;">
                                        </td>
                                        <td>
                                            <?= $row['judul_kampanye']; ?>
                                        </td>
                                        <td>
                                            <?= $row['nama_kategori']; ?>
                                        </td>
                                        <td>
                                            Rp <?= number_format($row['target_donasi'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            Rp <?= number_format($row['dana_terkumpul'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusTampil = $row['status'];
                                            if (
                                                $row['status'] == 'aktif' &&
                                                strtotime($row['tanggal_berakhir']) < time()
                                            ) {
                                                $statusTampil = 'selesai';
                                            }
                                            ?>
                                            <?php if ($statusTampil == 'aktif'): ?>
                                                <span class="badge text-bg-success">Aktif</span>
                                            <?php elseif ($statusTampil == 'nonaktif'): ?>
                                                <span class="badge text-bg-danger">Nonaktif</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-secondary">Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $row['tanggal_berakhir']; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="edit.php?id=<?= $row['id_kampanye']; ?>"
                                                    class="btn btn-warning btn-sm rounded-pill px-3">
                                                    <i class="bi bi-pencil-square"></i>Edit</a>
                                                <a href="../../proses/kampanye/hapus.php?id=<?= $row['id_kampanye']; ?>"
                                                    class="btn btn-danger btn-sm rounded-pill px-3"
                                                    onclick="return confirm('Yakin ingin menghapus kampanye ini?')">
                                                    <i class="bi bi-trash"></i> Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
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