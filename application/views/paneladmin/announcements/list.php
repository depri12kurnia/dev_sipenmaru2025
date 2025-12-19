<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Manajemen Pengumuman</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pengumuman</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Alert Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle"></i> <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Button -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="<?= site_url('admin/announcements/add') ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Pengumuman
                </a>
            </div>
        </div>

        <!-- Data Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Daftar Pengumuman</h3>
                    </div>
                    <div class="card-body">
                        <table id="announcements-table" class="table table-bordered table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 30px">#</th>
                                    <th style="width: 50px">Icon</th>
                                    <th>Judul & Subtitle</th>
                                    <th style="width: 100px">Badge</th>
                                    <th style="width: 80px">Status</th>
                                    <th style="width: 60px">Order</th>
                                    <th style="width: 200px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        var table = $('#announcements-table').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= site_url('admin/announcements/ajax_list') ?>",
                "type": "POST",
                "data": {
                    "<?= $this->config->item('csrf_token_name') ?>": "<?= $this->security->get_csrf_hash() ?>"
                },
                "headers": {
                    "X-CSRF-TOKEN": "<?= $this->security->get_csrf_hash() ?>"
                }
            },
            "columnDefs": [{
                "targets": 0,
                "orderable": false
            }, {
                "targets": 1,
                "orderable": false
            }, {
                "targets": 6,
                "orderable": false
            }],
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "search": "Cari:",
                "info": "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });

    function toggle_status(id) {
        if (confirm('Ubah status pengumuman ini?')) {
            var csrfData = {};
            csrfData["<?= $this->config->item('csrf_token_name') ?>"] = "<?= $this->security->get_csrf_hash() ?>";

            $.ajax({
                url: "<?= site_url('admin/announcements/toggle_status') ?>/" + id,
                type: "POST",
                data: csrfData,
                headers: {
                    "X-CSRF-TOKEN": "<?= $this->security->get_csrf_hash() ?>"
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.status == 'success') {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                }
            });
        }
    }

    function delete_announcement(id) {
        if (confirm('Yakin ingin menghapus pengumuman ini? Tindakan ini tidak dapat dibatalkan.')) {
            var csrfData = {};
            csrfData["<?= $this->config->item('csrf_token_name') ?>"] = "<?= $this->security->get_csrf_hash() ?>";

            $.ajax({
                url: "<?= site_url('admin/announcements/delete') ?>/" + id,
                type: "POST",
                data: csrfData,
                headers: {
                    "X-CSRF-TOKEN": "<?= $this->security->get_csrf_hash() ?>"
                },
                success: function(response) {
                    var data = JSON.parse(response);
                    alert(data.message);
                    if (data.status == 'success') {
                        location.reload();
                    }
                }
            });
        }
    }
</script>