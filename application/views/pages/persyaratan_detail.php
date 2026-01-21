<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4" data-aos="fade-up">
                    <i class="<?= !empty($item->icon) ? $item->icon : 'fas fa-university' ?> me-3"></i>
                    <?= htmlspecialchars($item->title) ?>
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="100">
                    Informasi lengkap mengenai sistem akademik dan kebijakan pendidikan di Fakultas Kesehatan
                </p>
                <div class="d-flex justify-content-center gap-3" data-aos="fade-up" data-aos-delay="200">
                    <span class="badge bg-white text-primary px-3 py-2">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <?= date('d M Y', strtotime($item->created_at ?? date('Y-m-d'))) ?>
                    </span>
                    <span class="badge bg-white text-primary px-3 py-2">
                        <i class="fas fa-graduation-cap me-2"></i>persyaratan
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Academic Content Page -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Content -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <?php if (!empty($item->content)): ?>
                        <div class="content-body">
                            <?= $item->content ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Konten sedang dalam tahap pengembangan. Silakan kembali lagi nanti.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Navigation to other persyaratan pages -->
            <?php if (!empty($persyaratan_menu) && count($persyaratan_menu) > 1): ?>
                <div class="mt-5">
                    <h4 class="mb-3">Halaman persyaratan Lainnya</h4>
                    <div class="row">
                        <?php foreach ($persyaratan_menu as $menu_item): ?>
                            <?php if ($menu_item->slug !== $item->slug): // Don't show current page
                            ?>
                                <div class="col-md-6 mb-3">
                                    <a href="<?= site_url('persyaratan/' . $menu_item->slug) ?>"
                                        class="card text-decoration-none h-100 shadow-sm border-0 hover-card">
                                        <div class="card-body d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="<?= !empty($menu_item->icon) ? $menu_item->icon : 'fas fa-file-alt' ?> 
                                                          text-primary fa-2x"></i>
                                            </div>
                                            <div>
                                                <h6 class="card-title mb-1 text-dark"><?= htmlspecialchars($menu_item->title) ?></h6>
                                                <small class="text-muted">Klik untuk melihat detail</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Back to Home -->
            <div class="text-center mt-5">
                <a href="<?= site_url('/') ?>" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<section class="cta">
    <div class="container">
        <div data-aos="fade-up">
            <h2>Bergabunglah dengan Keluarga Besar <br>Poltekkes Kemenkes Jakarta III</h2>
            <p>Wujudkan cita-cita mulia Anda menjadi tenaga kesehatan profesional yang berkompeten</p>
            <a href="https://euis.poltekkesjakarta3.ac.id/" target="_blank" class="btn btn-cta">Daftar SPMB Prestasi</a>
            <a href="https://spmb-poltekkes.kemkes.go.id/" target="_blank" class="btn btn-cta">Daftar SPMB Bersama</a>
        </div>
    </div>
</section>

<style>
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .content-body {
        font-size: 1.06rem;
        line-height: 1.8;
        color: #334155;
        /* slate-700 */
    }

    /* Better vertical rhythm */
    .content-body>*:first-child {
        margin-top: 0;
    }

    .content-body>*:last-child {
        margin-bottom: 0;
    }

    .content-body h1,
    .content-body h2,
    .content-body h3 {
        color: #2c3e50;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .content-body h1 {
        font-size: 2rem;
    }

    .content-body h2 {
        font-size: 1.6rem;
    }

    .content-body h3 {
        font-size: 1.35rem;
    }

    .content-body h4 {
        font-size: 1.15rem;
    }

    .content-body h5 {
        font-size: 1.05rem;
    }

    .content-body h6 {
        font-size: 0.95rem;
        letter-spacing: .2px;
    }

    /* Optional accent for subsection headings */
    .content-body h2 {
        border-left: 4px solid #22c55e1a;
        padding-left: 12px;
    }

    .content-body ul,
    .content-body ol {
        padding-left: 1.4rem;
        margin-bottom: 1.1rem;
    }

    .content-body li {
        margin-bottom: 0.4rem;
    }

    .content-body ul ul,
    .content-body ol ol {
        margin-top: .4rem;
    }

    .content-body p {
        margin-bottom: 1.2rem;
        text-align: justify;
    }

    .content-body a {
        color: #0ea5e9;
        text-decoration: none;
    }

    .content-body a:hover {
        color: #0284c7;
        text-decoration: underline;
    }

    .content-body strong {
        color: #1f2937;
    }

    .content-body em {
        color: #475569;
    }

    .content-body hr {
        border: 0;
        border-top: 1px solid #e5e7eb;
        margin: 1.75rem 0;
    }

    /* Code blocks */
    .content-body code {
        background: #f1f5f9;
        padding: .15rem .35rem;
        border-radius: 4px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }

    .content-body pre {
        background: #0b1020;
        color: #e2e8f0;
        padding: 1rem;
        border-radius: 10px;
        overflow: auto;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .05);
    }

    .content-body pre code {
        background: transparent;
        padding: 0;
        color: inherit;
    }

    /* Polished table styles for persyaratan content */
    .content-body table {
        width: 100%;
        border-collapse: separate !important;
        border-spacing: 0;
        background: #fff;
        border: 1px solid #e5e7eb;
        /* subtle outer border */
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
        margin: 1rem 0 1.5rem;
    }

    .content-body thead th {
        padding: 16px 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #2c3e50;
        background: #f8f9fa;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }

    .content-body tbody td {
        padding: 12px 14px;
        color: #2c3e50;
        vertical-align: top;
    }

    /* row separators only (no inner grid) */
    .content-body tbody tr:not(:last-child) td {
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* Ensure separators even if content lacks <tbody> */
    .content-body tr+tr td,
    .content-body tr+tr th {
        border-top: 1px solid #e5e7eb !important;
    }

    /* Vertical column separators */
    .content-body table td+td,
    .content-body table th+th {
        border-left: 1px solid #e5e7eb !important;
    }

    /* Avoid double border directly under headers */
    .content-body thead+tbody tr:first-child td,
    .content-body thead+tbody tr:first-child th {
        border-top: none !important;
    }

    /* Optional helper: show vertical column lines when desired */
    .content-body table.table-vertical td+td,
    .content-body table.table-vertical th+th {
        border-left: 1px solid #e5e7eb !important;
    }

    .content-body table.table-vertical thead th {
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* emphasize the first column */
    .content-body th:first-child,
    .content-body td:first-child {
        width: 35%;
        font-weight: 600;
    }

    /* Lists inside table cells: clean bullets and spacing */
    .content-body table td ul,
    .content-body table td ol {
        margin: 0.2rem 0;
        padding-left: 1.2rem;
    }

    .content-body table td ul {
        list-style: none;
        padding-left: 0;
    }

    .content-body table td ul li {
        position: relative;
        padding-left: 1rem;
        margin: .4rem 0;
    }

    .content-body table td ul li::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #94a3b8;
        position: absolute;
        left: .4rem;
        top: 0.95em;
        transform: translateY(-50%);
    }

    /* Media within content */
    .content-body img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .06);
    }

    .content-body figure {
        margin: 1.2rem 0;
    }

    .content-body figcaption {
        color: #64748b;
        font-size: .9rem;
        text-align: center;
        margin-top: .5rem;
    }

    /* responsive horizontal scroll on small screens */
    @media (max-width: 576px) {
        .content-body table {
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
        }

        .content-body thead th,
        .content-body tbody td {
            padding: 14px 16px;
        }
    }
</style>