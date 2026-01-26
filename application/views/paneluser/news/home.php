<style>
    .download-hero {
        background: linear-gradient(135deg, #00B9AD 0%, #60C0D0 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
    }

    .download-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .download-hero p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .facility-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
    }

    .download-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
    }

    .download-card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .download-icon {
        font-size: 1.5rem;
        color: #667eea;
        margin-right: 15px;
    }

    .download-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .download-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .badge-category {
        background: #e3f2fd;
        color: #60C0D0;
    }

    .badge-type {
        background: #f3e5f5;
        color: #00B9AD;
    }

    .download-date {
        color: #999;
        font-size: 0.9rem;
    }

    .download-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .btn-download {
        background: linear-gradient(135deg, #00B9AD 0%, #60C0D0 100%);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-download:hover {
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-view {
        background: #f0f0f0;
        border: 1px solid #e0e0e0;
        color: #333;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .btn-view:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .modal-body-content {
        max-height: 600px;
        overflow: auto;
    }

    .modal-body-content iframe,
    .modal-body-content embed,
    .modal-body-content img {
        width: 100%;
        border-radius: 8px;
    }

    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .facility-image {
        height: 220px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }

    .facility-image::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 50%;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
    }

    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
        z-index: 2;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .featured-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(45deg, #FFD700, #FFA500);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.75em;
        font-weight: 600;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .facility-content {
        padding: 25px;
    }

    .facility-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: var(--text-dark);
        line-height: 1.4;
    }

    .facility-subtitle {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .facility-description {
        color: var(--text-muted);
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .facility-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid var(--border-light);
    }

    .read-more-btn {
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .read-more-btn:hover {
        color: var(--secondary-color);
        text-decoration: none;
        transform: translateX(3px);
    }

    .sidebar-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border: 1px solid var(--border-light);
    }

    .sidebar-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-item,
    .facility-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .category-item:last-child,
    .facility-item:last-child {
        border-bottom: none;
    }

    .category-item:hover,
    .facility-item:hover {
        padding-left: 10px;
    }

    .category-link,
    .facility-link {
        color: var(--text-dark);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        transition: all 0.3s ease;
    }

    .category-link:hover,
    .facility-link:hover {
        color: var(--primary-color);
        text-decoration: none;
    }

    .count-badge {
        background: var(--bg-light);
        color: var(--text-muted);
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .search-form {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    .search-input {
        border: 2px solid var(--border-light);
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        width: 100%;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 185, 173, 0.1);
    }

    .search-btn {
        background: var(--primary-color);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 15px;
    }

    .search-btn:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
    }

    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
    }

    .filter-btn {
        padding: 8px 16px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 20px;
        color: #333;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: #667eea;
        border-color: #667eea;
        color: white;
        text-decoration: none;
    }

    .search-box {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .search-box input {
        border: 2px solid #f0f0f0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.95rem;
    }

    .search-box input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
    }

    .empty-icon {
        font-size: 4rem;
        color: #ddd;
        margin-bottom: 20px;
    }

    .pagination-info {
        background: var(--bg-light);
        padding: 15px 20px;
        border-radius: 10px;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.9rem;
        margin: 30px 0;
    }

    .no-facilities {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    @media (max-width: 768px) {
        .download-hero h1 {
            font-size: 1.8rem;
        }

        .filter-buttons {
            justify-content: center;
        }

        .download-actions {
            justify-content: flex-start;
        }
    }
</style>


<!-- Hero Section -->
<div class="download-hero">
    <div class="container">
        <div class="text-center">
            <h1>
                <i class="fas fa-fas fa-newspaper me-3"></i>
                Berita Terbaru
            </h1>
            <p>Akses berita terbaru seputar informasi SPMB Poltekkes Jakarta III</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <!-- Berita List -->
        <div class="download-container">
            <?php if (!empty($get_featured_news)): ?>
                <?php foreach ($get_featured_news as $index => $news): ?>
                    <?php if ($index < 6): ?> <div class="download-card">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-newspaper me-2 download-icon"></i>
                                        <div class="flex-grow-1">
                                            <div class="download-title">
                                                <?= htmlspecialchars($news->title) ?>
                                            </div>
                                            <div class="download-date">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?= date('d M Y H:i', strtotime($news->published_at)) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="download-actions">
                                        <a href="<?= site_url('news/detail/' . $news->slug) ?>" title="Lihat Berita" class="btn btn-download btn-sm">
                                            <i class="fas fa-eye me-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h4>Belum Ada Berita</h4>
                    <p class="text-muted">Saat ini belum ada berita yang dipublikasikan.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($get_featured_news) || (!empty($latest_news) && count($latest_news) >= 3)): ?>
            <div class="empty-state">

                <a href="<?= base_url('news') ?>" class="btn btn-download">
                    <i class="fas fa-refresh me-2"></i>Lihat Semua Berita
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>