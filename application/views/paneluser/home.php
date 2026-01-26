<!-- Hero Section -->
<section id="home" class="hero hero-slider" role="region" aria-label="Hero Slider">
    <?php if (!empty($sliders)): ?>
        <!-- Slider Background Images -->
        <div class="hero-slides" role="img" aria-live="polite" aria-atomic="true">
            <?php foreach ($sliders as $index => $slider): ?>
                <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>"
                    style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('<?= !empty($slider->image) ? base_url('public/uploads/sliders/' . $slider->image) : base_url('assets/img/hero-bg.jpg') ?>');">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-7 col-md-8">
                                <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                                    <h1><?= !empty($slider->title) ? htmlspecialchars($slider->title) : 'Fakultas Kesehatan' ?></h1>
                                    <p>Membangun generasi tenaga kesehatan profesional yang kompeten dan berjiwa sosial tinggi. Bergabunglah dengan kami untuk memberikan pelayanan kesehatan terbaik bagi masyarakat!</p>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-4 d-none d-md-block">
                                <div class="hero-decoration" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                                    <div class="decoration-icon">
                                        <i class="fas fa-user-nurse"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Slider Controls -->
        <?php if (count($sliders) > 1): ?>
            <div class="hero-controls" role="group" aria-label="Slider Navigation">
                <button class="hero-control hero-prev" aria-label="Previous slide" title="Previous slide">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button class="hero-control hero-next" aria-label="Next slide" title="Next slide">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Slider Indicators -->
            <div class="hero-indicators" role="group" aria-label="Slide indicators">
                <?php foreach ($sliders as $index => $slider): ?>
                    <button class="hero-indicator <?= $index === 0 ? 'active' : '' ?>"
                        aria-label="Go to slide <?= $index + 1 ?>"
                        title="Slide <?= $index + 1 ?>: <?= htmlspecialchars($slider->title) ?>">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?> <?php else: ?>
        <!-- Default Hero when no slider data -->
        <div class="hero-slide active" style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('<?= base_url('assets/img/hero-bg.jpg') ?>');">
            <div class="container h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-lg-7 col-md-8">
                        <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                            <h1>Fakultas Kesehatan</h1>
                            <p>Membangun generasi tenaga kesehatan profesional yang kompeten dan berjiwa sosial tinggi. Bergabunglah dengan kami untuk memberikan pelayanan kesehatan terbaik bagi masyarakat!</p>
                            <div class="hero-buttons">
                                <a href="#programs" class="btn btn-hero btn-primary">Daftar Sekarang</a>
                                <a href="#news" class="btn btn-hero btn-outline">Info Pendaftaran</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-4 d-none d-md-block">
                        <div class="hero-decoration" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                            <div class="decoration-icon">
                                <i class="fas fa-user-nurse"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Hero Slider Assets -->
<link rel="stylesheet" href="<?= base_url('assets/css/hero-slider.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/hero-gradients.css') ?>">
<script src="<?= base_url('assets/js/hero-slider.js') ?>"></script>

<!-- Announcements Section -->
<?php include('announcement-section.php'); ?>

<!-- Programs Section -->
<section id="programs" class="programs">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Program Studi Unggulan</h2>
            <p>Program studi berkualitas dengan akreditasi A yang mempersiapkan tenaga kesehatan profesional dan kompeten</p>
        </div>

        <div class="row g-4">
            <?php if (!empty($program_studi_featured)): ?>
                <?php foreach ($program_studi_featured as $index => $prodi): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card" data-aos="fade-up" data-aos-delay="<?= ($index + 1) * 100 ?>" style="--theme-color: <?= $prodi->warna ?>">
                            <div class="program-icon" style="background: linear-gradient(135deg, <?= $prodi->warna ?>20, <?= $prodi->warna ?>40); color: <?= $prodi->warna ?>;">
                                <i class="<?= $prodi->icon ?>"></i>
                            </div>
                            <div class="program-jenjang">
                                <span class="badge" style="background-color: <?= $prodi->warna ?>;"><?= $prodi->jenjang ?></span>
                                <?php if ($prodi->akreditasi): ?>
                                    <span class="badge bg-success ms-1">Akreditasi <?= $prodi->akreditasi ?></span>
                                <?php endif; ?>
                            </div>
                            <h4 class="program-title"><?= $prodi->nama_prodi ?></h4>
                            <div class="program-gelar mb-2">
                                <small class="text-muted"><i class="fas fa-graduation-cap me-1"></i>Gelar: <?= $prodi->gelar ?></small>
                            </div>
                            <p class="program-description">
                                <?= $prodi->deskripsi ?>
                            </p>
                            <div class="program-meta">
                                <div class="meta-item">
                                    <i class="fas fa-clock me-1"></i>
                                    <small><?= $prodi->durasi_studi ?> Semester</small>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-award me-1"></i>
                                    <small><?= $prodi->sks_total ?> SKS</small>
                                </div>
                            </div>
                            <a href="<?= site_url('program-studi/' . $prodi->slug) ?>" class="program-link">
                                Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default programs jika tidak ada data -->
                <div class="col-lg-4 col-md-6">
                    <div class="program-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="program-icon" style="background: linear-gradient(135deg, #E8717A20, #E8717A40); color: #E8717A;">
                            <i class="fas fa-user-nurse"></i>
                        </div>
                        <div class="program-jenjang">
                            <span class="badge" style="background-color: #E8717A;">S1</span>
                            <span class="badge bg-success ms-1">Akreditasi A</span>
                        </div>
                        <h4 class="program-title">Keperawatan</h4>
                        <div class="program-gelar mb-2">
                            <small class="text-muted"><i class="fas fa-graduation-cap me-1"></i>Gelar: S.Kep</small>
                        </div>
                        <p class="program-description">Program Studi Keperawatan yang menghasilkan perawat profesional dengan kompetensi klinis dan kepemimpinan yang unggul.</p>
                        <div class="program-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock me-1"></i>
                                <small>8 Semester</small>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-award me-1"></i>
                                <small>144 SKS</small>
                            </div>
                        </div>
                        <a href="#" class="program-link">
                            Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="program-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="program-icon" style="background: linear-gradient(135deg, #F4A7B920, #F4A7B940); color: #F4A7B9;">
                            <i class="fas fa-baby"></i>
                        </div>
                        <div class="program-jenjang">
                            <span class="badge" style="background-color: #F4A7B9;">D3</span>
                            <span class="badge bg-success ms-1">Akreditasi A</span>
                        </div>
                        <h4 class="program-title">Kebidanan</h4>
                        <div class="program-gelar mb-2">
                            <small class="text-muted"><i class="fas fa-graduation-cap me-1"></i>Gelar: A.Md.Keb</small>
                        </div>
                        <p class="program-description">Program Diploma Kebidanan yang mempersiapkan bidan kompeten dalam pelayanan kesehatan ibu dan anak.</p>
                        <div class="program-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock me-1"></i>
                                <small>6 Semester</small>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-award me-1"></i>
                                <small>108 SKS</small>
                            </div>
                        </div>
                        <a href="#" class="program-link">
                            Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="program-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="program-icon" style="background: linear-gradient(135deg, #00B9AD20, #00B9AD40); color: #00B9AD;">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div class="program-jenjang">
                            <span class="badge" style="background-color: #00B9AD;">Profesi</span>
                            <span class="badge bg-success ms-1">Akreditasi A</span>
                        </div>
                        <h4 class="program-title">Profesi Ners</h4>
                        <div class="program-gelar mb-2">
                            <small class="text-muted"><i class="fas fa-graduation-cap me-1"></i>Gelar: Ns.</small>
                        </div>
                        <p class="program-description">Program Profesi untuk lulusan S1 Keperawatan menjadi perawat profesional berlisensi dan bersertifikat.</p>
                        <div class="program-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock me-1"></i>
                                <small>2 Semester</small>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-award me-1"></i>
                                <small>36 SKS</small>
                            </div>
                        </div>
                        <a href="#" class="program-link">
                            Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($program_studi_all) && count($program_studi_all) > 3): ?>
            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
                <a href="<?= site_url('program-studi') ?>" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-graduation-cap me-2"></i>Lihat Semua Program Studi
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>



<!-- News Section -->
<section id="news" class="news">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Berita & Pengumuman</h2>
            <p>Update terbaru seputar berita dan pengumuman SPMB Poltekkes Kemenkes Jakarta III</p>
        </div>

        <div class="row g-4">
            <!-- Berita (Left Column) -->
            <div class="col-lg-6 col-md-6">
                <div class="program-card" data-aos="fade-up" data-aos-delay="200">
                    <?php $this->load->view('paneluser/news/home'); ?>
                </div>
            </div>

            <!-- Pengumuman (Right Column) -->
            <div class="col-lg-6 col-md-6">
                <div class="program-card" data-aos="fade-up" data-aos-delay="200">


                    <!-- Pengumuman -->
                    <!-- Hero Section -->
                    <div class="download-hero">
                        <div class="container">
                            <div class="text-center">
                                <h1>
                                    <i class="fas fa-fas fa-bullhorn me-3"></i>
                                    Pengumuman
                                </h1>
                                <p>Akses pengumuman seputar informasi SPMB Poltekkes Jakarta III</p>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <section class="py-5">
                        <div class="container">
                            <!-- Pengumuman List -->
                            <div class="download-container">
                                <?php if (isset($pengumuman) && !empty($pengumuman)): ?>
                                    <?php foreach ($pengumuman as $pengumuman_item): ?>
                                        <div class="download-card">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <div class="d-flex align-items-start">
                                                        <i class="fas fa-file-pdf download-icon"></i>
                                                        <div class="flex-grow-1">
                                                            <div class="download-title">
                                                                <?= htmlspecialchars($pengumuman_item->name) ?>
                                                            </div>
                                                            <div class="download-date">
                                                                <i class="fas fa-calendar me-1"></i>
                                                                <?= date('d M Y H:i', strtotime($pengumuman_item->created_at)) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="download-actions">
                                                        <a href="<?= base_url('pengumuman/download/' . $pengumuman_item->id) ?>" title="Unduh File" class="btn btn-download btn-sm">
                                                            <i class="fas fa-download me-1"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-view btn-sm" title="Lihat File" data-bs-toggle="modal" data-bs-target="#viewModal" onclick="viewFile(<?= $pengumuman_item->id ?>, '<?= htmlspecialchars($pengumuman_item->name) ?>')">
                                                            <i class="fas fa-eye me-1"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    <!-- Pagination -->
                                    <?php if (isset($pagination) && !empty($pagination)): ?>
                                        <div class="d-flex justify-content-center mt-5">
                                            <?= $pagination ?>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-inbox"></i>
                                        </div>
                                        <h4 class="text-muted mb-2">Tidak ada file download</h4>
                                        <p class="text-muted mb-4">Maaf, tidak ada file yang sesuai dengan filter Anda. Silakan coba filter lain atau kembali lagi nanti.</p>
                                        <a href="<?= base_url('pengumuman') ?>" class="btn btn-download">
                                            <i class="fas fa-refresh me-2"></i>Lihat Semua Pengumuman
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="empty-state">
                                    <a href="<?= base_url('pengumuman') ?>" class="btn btn-download">
                                        <i class="fas fa-refresh me-2"></i>Lihat Semua Pengumuman
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- End Pengumuman -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA Section -->
<section class="cta">
    <div class="container">
        <div data-aos="fade-up">
            <h2>Bergabunglah dengan Keluarga Besar <br>Poltekkes Kemenkes Jakarta III</h2>
            <p>Wujudkan cita-cita mulia Anda menjadi tenaga kesehatan profesional yang berkompeten</p>
            <a href="<?php echo site_url('registration_guide'); ?>" class="btn btn-cta">Daftar Sekarang</a>
        </div>
    </div>
</section>

<!-- View File Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">
                    <i class="fas fa-file-pdf me-2"></i>
                    <span id="fileName">Lihat File</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-body-content" id="fileContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Memuat file...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="downloadLink" class="btn btn-download">
                    <i class="fas fa-download me-2"></i>Download
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function viewFile(fileId, fileName) {
        // Update modal title
        document.getElementById('fileName').textContent = fileName;
        const downloadLink = document.getElementById('downloadLink');
        // Ensure the link opens in a new tab to avoid modal interference
        downloadLink.setAttribute('target', '_blank');
        downloadLink.setAttribute('rel', 'noopener');
        // Set the href to the server download endpoint
        downloadLink.href = '<?= base_url('downloads/download/') ?>' + fileId;

        // Robust click handler to avoid modal interference and JS errors
        downloadLink.onclick = function(e) {
            e.preventDefault();
            const url = downloadLink.href;
            if (!url || url === '#') {
                return;
            }
            try {
                window.open(url, '_blank', 'noopener');
            } catch (err) {
                console.error('Download Error:', err);
                window.location.href = url;
            }
        };

        // Load file content via AJAX
        fetch('<?= base_url('pengumuman/view_ajax/') ?>' + fileId)
            .then(response => response.json())
            .then(data => {
                const fileContent = document.getElementById('fileContent');

                if (data.success) {
                    const ext = data.file_extension.toLowerCase();

                    if (ext === 'pdf') {
                        fileContent.innerHTML = `<embed src="${data.file_url}" type="application/pdf" style="width: 100%; height: 600px;" />`;
                    } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                        fileContent.innerHTML = `<img src="${data.file_url}" alt="${fileName}" />`;
                    } else if (ext === 'txt') {
                        fileContent.innerHTML = `<iframe src="${data.file_url}" style="width: 100%; height: 500px; border: none;"></iframe>`;
                    } else {
                        fileContent.innerHTML = `
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Format tidak didukung</strong>
                                <p class="mb-0">File dengan format .${ext} tidak dapat ditampilkan di browser. Silakan download file untuk membukanya.</p>
                            </div>
                        `;
                    }
                } else {
                    fileContent.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Error</strong>
                            <p class="mb-0">${data.message}</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('fileContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error</strong>
                        <p class="mb-0">Gagal memuat file: ${error.message}</p>
                    </div>
                `;
            });
    }
</script>