<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';

$query = mysqli_query($conn, "
    SELECT donasi.*, users.nama, kampanye.judul_kampanye
    FROM donasi
    JOIN users ON donasi.user_id = users.id
    JOIN kampanye ON donasi.id_kampanye = kampanye.id_kampanye
    ORDER BY donasi.created_at DESC
");
?>

<title>Admin Dashboard | Donasi</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <div class="page-heading mb-4">
                    <div class="page-heading-copy d-flex align-items-center gap-3" >
                        <span class="page-icon fs-2 text-primary">
                            <i class="bi bi-table"></i>
                        </span>
                        <div>
                            <h1 class="h3 mb-1">Data Donasi</h1>
                        </div>
                    </div>
                    <div class="heading-actions">
                        <a class="btn btn-primary btn-sm" href="cetak_donasi.php" target="_blank">
                            <i class="bi bi-printer"></i>Cetak Laporan</a>
                    </div>
                </div>
                <section class="panel mt-3">
                    <div class="panel-header">
                        <div class="d-flex flex-wrap gap-2">
                            <input class="form-control form-control-sm table-search" type="search"
                                placeholder="Cari Donasi" data-table-search="donasiTable" aria-label="Cari Donasi">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="donasiTable" data-searchable-table>
                            <thead>
                                <tr>
                                    <th scope="col">Kode Transaksi</th>
                                    <th scope="col">Donatur</th>
                                    <th scope="col">Kampanye</th>
                                    <th scope="col">Nominal</th>
                                    <th scope="col">Pesan</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Metode</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $delay = 100;
                                while ($row = mysqli_fetch_assoc($query)):
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="fw-medium"><?= $row['kode_transaksi']; ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div>
                                                    <p class="fw-semibold mb-0"><?= $row['nama']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?= $row['judul_kampanye']; ?>
                                        </td>
                                        <td class="fw-semibold text-success">
                                            Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                        </td>
                                        <td>
                                            <?= $row['pesan']; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'berhasil'): ?>
                                                <span class="badge text-bg-success">Berhasil</span>
                                            <?php elseif ($row['status'] == 'pending'): ?>
                                                <span class="badge text-bg-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-danger">Gagal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge text-bg-light border"><?= $row['metode_pembayaran']; ?></span>
                                        </td>
                                        <td><?= $row['tanggal_donasi']; ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'berhasil'): ?>
                                                <a href="invoice.php?id=<?= $row['id_donasi']; ?>"
                                                    class="btn btn-primary btn-sm" target="_blank">
                                                    <i class="bi bi-download"></i>Invoice</a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary btn-sm" disabled>Belum Tersedia</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php $delay += 100; ?>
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