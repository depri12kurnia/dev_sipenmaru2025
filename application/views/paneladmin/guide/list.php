<!-- Summernote -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/depri12kurnia/assetsadminlte3.2.0@19d5f7d70f5a32386894c2573713049dc9e2e5f0/plugins/summernote/summernote-bs4.min.css">

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-list-ol text-primary mr-2"></i>
                    Petunjuk Pendaftaran
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Petunjuk Pendaftaran</li>
                </ol>
            </div>
        </div>
    </div>
</div>


<section class="content">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Filter Jalur</label>
                <select id="filter_type" class="form-control form-control-sm">
                    <option value="">Semua Jalur</option>
                    <option value="prestasi">Prestasi</option>
                    <option value="bersama">Bersama</option>
                    <option value="mandiri-rpl">Mandiri RPL</option>
                    <option value="mandiri-reg">Mandiri Reguler</option>
                </select>
            </div>

            <div class="col-md-3 align-self-end">
                <button class="btn btn-info btn-sm" id="btnFilter">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button class="btn btn-secondary btn-sm" id="btnReset">
                    <i class="fas fa-sync"></i> Reset
                </button>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">
                    <i class="fas fa-table mr-2"></i> Data Petunjuk
                </h3>
                <div class="card-tools">
                    <button class="btn btn-success btn-sm" onclick="add_data()">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>
            </div>

            <div class="card-body">
                <table id="table" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="8%">Step</th>
                            <th width="15%">Jalur</th>
                            <th width="30%">Judul</th>
                            <th width="10%">Status</th>
                            <th width="12%">Dibuat</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</section>

<!-- MODAL FORM -->
<div class="modal fade" id="modal_form">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Form Petunjuk</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <form id="form">
                    <input type="hidden" name="id">

                    <div class="form-group">
                        <label>Jalur *</label>
                        <select name="type" class="form-control">
                            <option value="prestasi">Prestasi</option>
                            <option value="bersama">Bersama</option>
                            <option value="mandiri_rpl">Mandiri RPL</option>
                            <option value="mandiri_reg">Mandiri Reguler</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Urutan Step *</label>
                        <input type="number" name="step_number" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Judul *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi *</label>
                        <textarea name="description" id="description" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" onclick="save()">Simpan</button>
                <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>

        </div>
    </div>
</div>

<input type="hidden" id="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>">

<!-- JS -->
<script src="https://cdn.jsdelivr.net/gh/depri12kurnia/assetsadminlte3.2.0@19d5f7d70f5a32386894c2573713049dc9e2e5f0/plugins/summernote/summernote-bs4.min.js"></script>

<script>
    let save_method;
    let table;

    function getCsrfToken() {
        let token = document.cookie.split('; ')
            .find(row => row.startsWith('csrf_cookie_jkt3='))
            ?.split('=')[1] || '';

        // console.log("CSRF Token dari Cookie:", token); // Debug
        return token;
    }

    function getCookie(name) {
        let matches = document.cookie.match(new RegExp(
            "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
        ));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }

    $(document).ajaxSend(function(e, xhr, options) {
        let csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (csrfToken) {
            xhr.setRequestHeader('X-CSRF-Token', csrfToken);
        }
    });

    $(document).ready(function() {

        $('#description').summernote({
            height: 150
        });

        table = $('#table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "<?= site_url('admin/registration_guide/ajax_list') ?>",
                type: "POST",
                data: function(d) {
                    d.csrf_token_jkt3 = $('#csrf_token').val();
                    d.filter_type = $('#filter_type').val();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    if (jqXHR.responseJSON && jqXHR.responseJSON.message === 'Invalid CSRF Token') {
                        alert('Sesi Anda telah berakhir atau tidak valid. Silakan refresh halaman.');
                        location.reload();
                    } else {
                        console.error("AJAX error: " + textStatus + ' : ' + errorThrown);
                    }
                }
            }
        });

    });

    $('#btnFilter').click(function() {
        table.ajax.reload();
    });

    $('#btnReset').click(function() {
        $('#filter_type').val('');
        table.ajax.reload();
    });

    function add_data() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#description').summernote('reset');
        $('#modal_form').modal('show');
    }

    function edit_data(id) {
        save_method = 'update';
        $('#form')[0].reset();

        $.get("<?= site_url('admin/registration_guide/ajax_edit/') ?>" + id, function(data) {
            $('[name="id"]').val(data.id);
            $('[name="type"]').val(data.type);
            $('[name="step_number"]').val(data.step_number);
            $('[name="title"]').val(data.title);
            $('#description').summernote('code', data.description);
            $('[name="is_active"]').val(data.is_active);
            $('#modal_form').modal('show');
        }, 'json');
    }

    function save() {
        let url = save_method === 'add' ?
            "<?= site_url('admin/registration_guide/ajax_add') ?>" :
            "<?= site_url('admin/registration_guide/ajax_update') ?>";

        let formData = $('#form').serialize();
        formData += '&csrf_token_jkt3=' + $('#csrf_token').val();

        $.post(url, formData, function() {
            $('#modal_form').modal('hide');
            table.ajax.reload(null, false);
        }, 'json');
    }

    function delete_data(id) {
        if (confirm('Hapus data ini?')) {
            $.post("<?= site_url('admin/registration_guide/ajax_delete/') ?>" + id, {
                csrf_token_jkt3: $('#csrf_token').val()
            }, function() {
                table.ajax.reload(null, false);
            }, 'json');
        }
    }
</script>