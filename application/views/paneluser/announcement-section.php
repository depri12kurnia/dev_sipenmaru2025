<!-- Announcements Section -->
<section id="announcements" class="announcements">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Pengumuman Penting</h2>
            <p>Informasi terkini dan pengumuman penting untuk calon mahasiswa baru</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($announcements)): ?>
                <?php foreach ($announcements as $index => $announcement): ?>
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>">
                        <div class="announcement-card">
                            <div class="announcement-icon">
                                <i class="<?= htmlspecialchars($announcement->icon) ?>"></i>
                            </div>
                            <span class="announcement-badge"><?= htmlspecialchars($announcement->badge) ?></span>
                            <h4 class="announcement-title"><?= htmlspecialchars($announcement->title) ?></h4>
                            <p class="announcement-subtitle"><?= htmlspecialchars($announcement->subtitle) ?></p>

                            <!-- <?php if (!empty($announcement->description)): ?>
                                <div class="announcement-meta">
                                    <?= htmlspecialchars(character_limiter($announcement->description, 30)) ?>
                                </div>
                            <?php endif; ?> -->

                            <div class="announcement-items">
                                <?php
                                $items = !empty($announcement->description)
                                    ? array_filter(array_map('trim', explode("\n", $announcement->description)))
                                    : [];

                                if (empty($items) && !empty($announcement->subtitle)):
                                    $items = [htmlspecialchars($announcement->subtitle)];
                                endif;
                                ?>
                                <?php if (!empty($items)): ?>
                                    <?php foreach (array_slice($items, 0, 3) as $item): ?>
                                        <div class="announcement-item">
                                            <?= htmlspecialchars($item) ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($announcement->links)): ?>
                                <div class="announcement-actions">
                                    <?php
                                    $links = is_array($announcement->links)
                                        ? $announcement->links
                                        : json_decode($announcement->links, true);
                                    ?>
                                    <?php if (!empty($links)): ?>
                                        <?php foreach (array_slice($links, 0, 2) as $link): ?>
                                            <a href="<?= htmlspecialchars($link['url']) ?>"
                                                class="announcement-link"
                                                <?= (strpos($link['url'], 'http') === 0 ? 'target="_blank"' : '') ?>>
                                                <i class="<?= htmlspecialchars($link['icon'] ?? 'fas fa-arrow-right') ?>"></i>
                                                <?= htmlspecialchars($link['title']) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default announcements jika tidak ada data -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="announcement-card">
                        <div class="announcement-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <span class="announcement-badge">PENGUMUMAN</span>
                        <h4 class="announcement-title">Pengumuman Pendaftaran</h4>
                        <p class="announcement-subtitle">Seleksi Penerimaan Mahasiswa Baru</p>
                        <div class="announcement-meta">
                            <i class="fas fa-calendar-alt"></i>
                            Periode Pendaftaran Terbuka
                        </div>
                        <div class="announcement-items">
                            <div class="announcement-item">
                                Poltekkes Kemenkes Jakarta III
                            </div>
                            <div class="announcement-item">
                                Tahun Akademik 2024/2025
                            </div>
                            <div class="announcement-item">
                                Jalur Masuk: Mandiri RPL
                            </div>
                        </div>
                        <div class="announcement-actions">
                            <a href="<?= site_url('akademik') ?>" class="announcement-link">
                                <i class="fas fa-arrow-right"></i>
                                Lihat Detail Pendaftaran
                            </a>
                            <a href="<?= site_url('persyaratan') ?>" class="announcement-link">
                                <i class="fas fa-file-alt"></i>
                                Lihat Persyaratan
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="announcement-card">
                        <div class="announcement-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span class="announcement-badge">PROGRAM STUDI</span>
                        <h4 class="announcement-title">Program Studi Unggulan</h4>
                        <p class="announcement-subtitle">Daftar Program Studi dengan Akreditasi A</p>
                        <div class="announcement-meta">
                            <i class="fas fa-university"></i>
                            Tersedia 5+ Program Studi
                        </div>
                        <div class="announcement-items">
                            <div class="announcement-item">
                                S1 Keperawatan
                            </div>
                            <div class="announcement-item">
                                D3 Kebidanan
                            </div>
                            <div class="announcement-item">
                                Program Profesi Ners
                            </div>
                        </div>
                        <div class="announcement-actions">
                            <a href="<?= site_url('program-studi') ?>" class="announcement-link">
                                <i class="fas fa-arrow-right"></i>
                                Lihat Semua Program
                            </a>
                            <a href="<?= site_url('akademik/persyaratan') ?>" class="announcement-link">
                                <i class="fas fa-check-circle"></i>
                                Syarat Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="announcement-card">
                        <div class="announcement-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <span class="announcement-badge">INFORMASI</span>
                        <h4 class="announcement-title">Update SPMB Terbaru</h4>
                        <p class="announcement-subtitle">Portal Pendaftaran SPMB Bersama dan SPMB Prestasi</p>
                        <div class="announcement-meta">
                            <i class="fas fa-info-circle"></i>
                            Informasi Lengkap Tersedia
                        </div>
                        <div class="announcement-items">
                            <div class="announcement-item">
                                SPMB Bersama Kemenkes
                            </div>
                            <div class="announcement-item">
                                SPMB Prestasi Mandiri
                            </div>
                            <div class="announcement-item">
                                Jalur RPL dan Non-RPL
                            </div>
                        </div>
                        <div class="announcement-actions">
                            <a href="https://spmb-poltekkes.kemkes.go.id/" target="_blank" class="announcement-link">
                                <i class="fas fa-external-link-alt"></i>
                                Portal SPMB Bersama
                            </a>
                            <a href="https://euis.poltekkesjakarta3.ac.id/" target="_blank" class="announcement-link">
                                <i class="fas fa-external-link-alt"></i>
                                Portal SPMB Prestasi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>