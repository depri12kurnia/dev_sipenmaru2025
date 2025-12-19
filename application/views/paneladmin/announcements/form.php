<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?= ($mode == 'add' ? 'Tambah' : 'Edit') ?> Pengumuman</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/announcements') ?>">Pengumuman</a></li>
                    <li class="breadcrumb-item active"><?= ($mode == 'add' ? 'Tambah' : 'Edit') ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><?= ($mode == 'add' ? 'Form Tambah' : 'Form Edit') ?> Pengumuman</h3>
                    </div>
                    <form id="announcement-form" method="POST" action="<?= site_url('admin/announcements/save') ?>">
                        <div class="card-body">
                            <?= form_hidden($this->config->item('csrf_token_name'), $this->security->get_csrf_hash()) ?>
                            <?= form_hidden('id', isset($announcement) ? $announcement->id : '') ?>
                            <?= form_hidden('mode', $mode) ?>

                            <!-- Judul -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="<?= isset($announcement) ? htmlspecialchars($announcement->title) : '' ?>"
                                    placeholder="Contoh: Pengumuman Pendaftaran" required>
                                <small class="form-text text-muted">Judul utama pengumuman yang akan ditampilkan</small>
                            </div>

                            <!-- Subtitle -->
                            <div class="mb-3">
                                <label for="subtitle" class="form-label">Subtitle <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle"
                                    value="<?= isset($announcement) ? htmlspecialchars($announcement->subtitle) : '' ?>"
                                    placeholder="Contoh: Seleksi Penerimaan Mahasiswa Baru Jalur Mandiri RPL" required>
                                <small class="form-text text-muted">Deskripsi singkat di bawah judul</small>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi (Opsional)</label>
                                <textarea class="form-control" id="description" name="description" rows="3"
                                    placeholder="Deskripsi detail pengumuman"><?= isset($announcement) ? htmlspecialchars($announcement->description) : '' ?></textarea>
                                <small class="form-text text-muted">Deskripsi tambahan jika diperlukan</small>
                            </div>

                            <!-- Badge -->
                            <div class="mb-3">
                                <label for="badge" class="form-label">Badge Label <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="badge" name="badge"
                                    value="<?= isset($announcement) ? htmlspecialchars($announcement->badge) : '' ?>"
                                    placeholder="Contoh: PENDAFTARAN" maxlength="50" required>
                                <small class="form-text text-muted">Label badge yang ditampilkan di atas judul</small>
                            </div>

                            <!-- Icon -->
                            <div class="mb-3">
                                <label for="icon" class="form-label">Icon Font Awesome <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i id="icon-preview" class="<?= isset($announcement) ? htmlspecialchars($announcement->icon) : 'fas fa-bell' ?>"></i>
                                    </span>
                                    <input type="text" class="form-control" id="icon" name="icon"
                                        value="<?= isset($announcement) ? htmlspecialchars($announcement->icon) : 'fas fa-bell' ?>"
                                        placeholder="fas fa-bell" required
                                        onchange="updateIconPreview()">
                                </div>
                                <small class="form-text text-muted">
                                    Gunakan icon dari <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                                    Contoh: fas fa-bullhorn, fas fa-graduation-cap, fas fa-bell, fas fa-arrow-right, fas fa-check-circle, fas fa-file-alt
                                </small>
                            </div>

                            <!-- Order -->
                            <div class="mb-3">
                                <label for="order" class="form-label">Urutan</label>
                                <input type="number" class="form-control" id="order" name="order" min="0"
                                    value="<?= isset($announcement) ? $announcement->order : ($max_order ?? 0) ?>">
                                <small class="form-text text-muted">Urutan tampilan di halaman (0 = pertama)</small>
                            </div>

                            <!-- Active Status -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                                        <?= !isset($announcement) || $announcement->is_active ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">
                                        Aktifkan Pengumuman
                                    </label>
                                </div>
                                <small class="form-text text-muted">Centang untuk menampilkan pengumuman di halaman depan</small>
                            </div>

                            <!-- Links Section -->
                            <div class="mb-3">
                                <label class="form-label">Link Aksi</label>
                                <div id="links-container">
                                    <?php if (isset($announcement) && !empty($announcement->links)): ?>
                                        <?php foreach ($announcement->links as $idx => $link): ?>
                                            <div class="link-item mb-2 p-3 border rounded" data-index="<?= $idx ?>">
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <label class="form-label">Judul Link</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="link_title[]" placeholder="Lihat Detail"
                                                            value="<?= htmlspecialchars($link['title']) ?>">
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <label class="form-label">URL</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="link_url[]" placeholder="https://..."
                                                            value="<?= htmlspecialchars($link['url']) ?>">
                                                    </div>
                                                    <div class="col-md-2 mb-2">
                                                        <label class="form-label">&nbsp;</label>
                                                        <button type="button" class="btn btn-sm btn-danger form-control"
                                                            onclick="removeLink(this)">Hapus</button>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label class="form-label">Icon Link (Opsional)</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="link_icon[]" placeholder="fas fa-arrow-right"
                                                            value="<?= htmlspecialchars($link['icon'] ?? 'fas fa-arrow-right') ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="link-item mb-2 p-3 border rounded" data-index="0">
                                            <div class="row">
                                                <div class="col-md-4 mb-2">
                                                    <label class="form-label">Judul Link</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="link_title[]" placeholder="Lihat Detail">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label">URL</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="link_url[]" placeholder="https://...">
                                                </div>
                                                <div class="col-md-2 mb-2">
                                                    <label class="form-label">&nbsp;</label>
                                                    <button type="button" class="btn btn-sm btn-danger form-control"
                                                        onclick="removeLink(this)">Hapus</button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label class="form-label">Icon Link (Opsional)</label>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="link_icon[]" placeholder="fas fa-arrow-right">
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-sm btn-success mt-2" onclick="addLink()">
                                    <i class="fas fa-plus"></i> Tambah Link
                                </button>
                                <small class="d-block mt-2 text-muted">Tambahkan link aksi yang akan ditampilkan di card pengumuman</small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?= ($mode == 'add' ? 'Tambah' : 'Perbarui') ?>
                            </button>
                            <a href="<?= site_url('admin/announcements') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Preview Column -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info">
                        <h3 class="card-title">Preview</h3>
                    </div>
                    <div class="card-body">
                        <!-- Preview Card -->
                        <div class="announcement-card-preview p-3 border rounded" style="background: white; border-left: 4px solid #00b9ad;">
                            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                <i id="preview-icon" class="fas fa-bell" style="font-size: 24px; color: #00b9ad; margin-right: 10px;"></i>
                                <span class="badge bg-info" id="preview-badge">BADGE</span>
                            </div>
                            <h5 id="preview-title" style="margin: 10px 0; font-weight: 600; color: #333;">Judul Pengumuman</h5>
                            <p id="preview-subtitle" style="margin: 10px 0; color: #666; font-size: 0.95rem;">Subtitle akan muncul di sini</p>
                            <div id="preview-links" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                                <a href="#" style="color: #00b9ad; text-decoration: none; margin-right: 10px;">
                                    <i class="fas fa-arrow-right"></i> Link Aksi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    let linkIndex = <?= isset($announcement) && !empty($announcement->links) ? count($announcement->links) : 1 ?>;

    function updateIconPreview() {
        const iconInput = document.getElementById('icon').value;
        const previewIcon = document.getElementById('preview-icon');
        previewIcon.className = iconInput;
    }

    function updatePreview() {
        // Update title
        document.getElementById('preview-title').textContent = document.getElementById('title').value || 'Judul Pengumuman';

        // Update subtitle
        document.getElementById('preview-subtitle').textContent = document.getElementById('subtitle').value || 'Subtitle akan muncul di sini';

        // Update badge
        document.getElementById('preview-badge').textContent = document.getElementById('badge').value || 'BADGE';

        // Update icon
        updateIconPreview();
    }

    function addLink() {
        const container = document.getElementById('links-container');
        const linkItem = document.createElement('div');
        linkItem.className = 'link-item mb-2 p-3 border rounded';
        linkItem.dataset.index = linkIndex;
        linkItem.innerHTML = `
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label">Judul Link</label>
                <input type="text" class="form-control form-control-sm" 
                       name="link_title[]" placeholder="Lihat Detail">
            </div>
            <div class="col-md-6 mb-2">
                <label class="form-label">URL</label>
                <input type="text" class="form-control form-control-sm" 
                       name="link_url[]" placeholder="https://...">
            </div>
            <div class="col-md-2 mb-2">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-sm btn-danger form-control" 
                        onclick="removeLink(this)">Hapus</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <label class="form-label">Icon Link (Opsional)</label>
                <input type="text" class="form-control form-control-sm" 
                       name="link_icon[]" placeholder="fas fa-arrow-right">
            </div>
        </div>
    `;
        container.appendChild(linkItem);
        linkIndex++;
    }

    function removeLink(button) {
        button.closest('.link-item').remove();
    }

    // Form submission
    document.getElementById('announcement-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const data = JSON.parse(response);
                if (data.status == 'success') {
                    alert(data.message);
                    window.location.href = "<?= site_url('admin/announcements') ?>";
                } else {
                    alert('Error: ' + data.message);
                }
            },
            error: function() {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        });
    });

    // Update preview on input change
    document.getElementById('title').addEventListener('input', updatePreview);
    document.getElementById('subtitle').addEventListener('input', updatePreview);
    document.getElementById('badge').addEventListener('input', updatePreview);
    document.getElementById('icon').addEventListener('change', updatePreview);

    // Initial preview update
    updatePreview();
</script>