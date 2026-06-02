<?php

require_once __DIR__ . '/../../config/koneksi.php';

/** @var mysqli $conn */

$queryKategori = mysqli_query($conn, "
    SELECT 
        kategori.id_kategori,
        kategori.nama_kategori,
        COUNT(kampanye.id_kampanye) as total_kampanye
    FROM kategori
    LEFT JOIN kampanye 
    ON kategori.id_kategori = kampanye.id_kategori
    GROUP BY kategori.id_kategori
");

$kategoriAktif = $_GET['kategori'] ?? '';
?>
<div class="tab-class bg-secondary p-2">
    <div class="text-center mx-auto" style="max-width: 850px;">
        <h4 class="mb-2" data-aos="fade-down">Kategori Donasi</h4>
        <ul class="nav d-flex mb-2 col-xl-10 mx-auto ">
            <div class="tab-class bg-secondary p-4 rounded">
                <ul class="nav d-flex flex-wrap gap-3 justify-content-center">
                    <li class="nav-item">
                        <a href="/donasi-amal-online/index.php#kampanye-section"
                            class="btn-hover-bg btn <?= empty($kategoriAktif) ? 'btn-primary text-white' : 'bg-white text-dark'; ?> py-2 px-4 rounded-pill"
                            data-aos="fade-up">Semua</a>
                    </li>
                    <?php if (mysqli_num_rows($queryKategori) > 0): ?>
                        <?php $delay = 100; ?>
                        <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                            <li class="nav-item" data-aos="fade-up" data-aos-delay="<?= $delay; ?>">
                                <a href="/donasi-amal-online/index.php?kategori=<?= $kategori['id_kategori']; ?>#kampanye-section"
                                    class="btn-hover-bg btn <?= $kategoriAktif == $kategori['id_kategori'] ? 'btn-primary text-white' : 'bg-white text-dark'; ?> py-2 px-4 rounded-pill">
                                    <?= $kategori['nama_kategori']; ?>
                                    (<?= $kategori['total_kampanye']; ?>)
                                </a>
                            </li>
                            <?php $delay += 100; ?>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <div class="alert alert-warning rounded-pill px-4 py-3">
                                <i class="bi bi-exclamation-circle"></i>Belum ada kampanye pada kategori ini.
                            </div>
                        </div>
                    <?php endif; ?>
                </ul>
            </div>
        </ul>
    </div>
</div>
