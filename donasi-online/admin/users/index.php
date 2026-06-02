<?php
require '../../middleware/auth_admin.php';
require '../../config/koneksi.php';

/** @var mysqli $conn */

include '../includes/header.php';

$query = mysqli_query($conn, "
    SELECT * FROM users
    ORDER BY created_at DESC
");
?>

<title>Admin Dashboard | Users</title>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>
    <?php include '../includes/sidebar.php'; ?>
    <div class="admin-main">
        <?php include '../includes/navbar.php'; ?>
        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">
                <section class="panel mt-3">
                    <div class="panel-header">
                        <div data-aos="fade-right">
                            <h2 class="h5 mb-1 section-title d-flex align-items-center gap-2">
                                <i class="bi bi-people-fill"></i>
                                <span>Data Pengguna</span>
                            </h2>
                        </div>
                        <div class="d-flex flex-wrap gap-2" data-aos="fade-left">
                            <input class="form-control form-control-sm table-search" type="search"
                                placeholder="Cari Pengguna" data-table-search="usersTable" aria-label="Cari Pengguna">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="usersTable" data-searchable-table data-aos="fade-up">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">No HP</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Tanggal Daftar</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $delay = 100;
                                while ($row = mysqli_fetch_assoc($query)):
                                    ?>
                                    <tr data-aos="fade-right" data-aos-delay="<?= $delay; ?>">
                                        <td class="fw-semibold">
                                            <?= $no++; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div>
                                                    <p class="fw-semibold mb-0"><?= $row['nama']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?= $row['email']; ?>
                                        </td>
                                        <td>
                                            <?= $row['no_hp']; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['role'] === 'admin'): ?>
                                                <span class="badge text-bg-danger">Admin</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-primary">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $row['created_at']; ?></td>
                                        <td>
                                            <?php if ($row['role'] != 'admin'): ?>
                                                <?php if ($row['status'] == 'aktif'): ?>
                                                    <a href="blokir.php?id=<?= $row['id']; ?>"
                                                        class="btn btn-danger btn-sm">Blokir</a>
                                                <?php else: ?>
                                                    <a href="aktifkan.php?id=<?= $row['id']; ?>"
                                                        class="btn btn-success btn-sm">Aktifkan</a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge text-bg-primary">Admin</span>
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