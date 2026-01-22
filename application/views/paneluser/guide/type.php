<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Default type (jaga-jaga kalau controller lupa kirim)
 */
$type = isset($type) ? $type : 'prestasi';
?>
<style>
    .summernote-content p {
        margin-bottom: 0.5rem;
    }

    .summernote-content ol,
    .summernote-content ul {
        padding-left: 1.25rem;
        margin-bottom: 0.5rem;
    }

    .summernote-content li {
        margin-bottom: 0.25rem;
    }
</style>


<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Jalur SPMB Poltekkes</h2>
    </div>
    <!-- NAV TAB -->
    <ul class="nav nav-pills mb-4 justify-content-center" role="tablist">

        <li class="nav-item" role="presentation">
            <a class="nav-link <?= $type === 'prestasi' ? 'active' : '' ?>"
                href="<?= site_url('registration_guide/type/prestasi') ?>"
                aria-current="<?= $type === 'prestasi' ? 'page' : 'false' ?>">
                Prestasi
            </a>
        </li>

        <li class="nav-item" role="presentation">
            <a class="nav-link <?= $type === 'bersama' ? 'active' : '' ?>"
                href="<?= site_url('registration_guide/type/bersama') ?>"
                aria-current="<?= $type === 'bersama' ? 'page' : 'false' ?>">
                Bersama
            </a>
        </li>

        <li class="nav-item" role="presentation">
            <a class="nav-link <?= $type === 'mandiri_rpl' ? 'active' : '' ?>"
                href="<?= site_url('registration_guide/type/mandiri_rpl') ?>"
                aria-current="<?= $type === 'mandiri_rpl' ? 'page' : 'false' ?>">
                Mandiri RPL
            </a>
        </li>

        <li class="nav-item" role="presentation">
            <a class="nav-link <?= $type === 'mandiri_reg' ? 'active' : '' ?>"
                href="<?= site_url('registration_guide/type/mandiri_reg') ?>"
                aria-current="<?= $type === 'mandiri_reg' ? 'page' : 'false' ?>">
                Mandiri Reguler
            </a>
        </li>

    </ul>

    <!-- TITLE -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Petunjuk Proses Pendaftaran</h2>
        <p class="text-muted">
            Ikuti langkah-langkah berikut untuk menyelesaikan pendaftaran peserta
            pada jalur <?= ucfirst(str_replace('_', ' ', $type)) ?>.</br>
            Pilih jalur sesuai dengan tujuan anda klik tab di atas.
        </p>
    </div>

    <!-- CONTENT -->
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <?php if (!empty($guides)): ?>
                <?php foreach ($guides as $guide): ?>
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body d-flex align-items-start">
                            <div class="me-3">
                                <div class="step-number">
                                    <?= (int) $guide->step_number ?>
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-1">
                                    <?= htmlspecialchars($guide->title, ENT_QUOTES, 'UTF-8') ?>
                                </h5>
                                <div class="mb-0 text-muted summernote-content">
                                    <?= $guide->description ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                    Petunjuk pendaftaran belum tersedia.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- CTA Section -->
<section class="cta">
    <div class="container">
        <div data-aos="fade-up">
            <h2>Bergabunglah dengan Keluarga Besar <br>Poltekkes Kemenkes Jakarta III</h2>
            <p>Wujudkan cita-cita mulia Anda menjadi tenaga kesehatan profesional yang berkompeten</p>
            <a href="https://euis.poltekkesjakarta3.ac.id/" target="_blank" class="btn btn-cta">Daftar SPMB Prestasi</a>
            <!-- <a href="https://spmb-poltekkes.kemkes.go.id/" target="_blank" class="btn btn-cta">Daftar SPMB Bersama</a> -->
            <a href="https://euis.poltekkesjakarta3.ac.id/" target="_blank" class="btn btn-cta">Daftar SPMB Mandiri RPL</a>
            <!-- <a href="https://euis.poltekkesjakarta3.ac.id/" target="_blank" class="btn btn-cta">Daftar SPMB Mandiri Reguler</a> -->
        </div>
    </div>
</section>