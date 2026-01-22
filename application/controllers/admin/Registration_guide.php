<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Registration_guide extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_settings', 'M_log_user', 'M_registration_guide']);
        $this->load->library(['form_validation', 'session', 'ion_auth']);
        $this->load->helper(['url', 'form', 'text', 'file']);

        if (!$this->ion_auth->logged_in()) {
            redirect('auth/login');
        }

        if (!$this->ion_auth->in_group('admin')) {
            redirect('page_errors');
        }
    }
    public function index()
    {
        $data['website'] = $this->M_settings->get_all_settings();
        $data['title'] = 'Manajemen Petunjuk Pendaftaran | Admin Panel';
        $data['content'] = 'paneladmin/guide/list';
        $this->load->view('layouts/adminlte3', $data);
    }

    /* =========================
     * DATATABLES LIST
     * ========================= */
    public function ajax_list()
    {
        $this->validate_csrf();

        $filter_type = $this->input->post('filter_type'); // ⬅️ AMBIL FILTER

        $list = $this->M_registration_guide->get_datatables($filter_type);

        $list = $this->M_registration_guide->get_datatables();
        $data = [];
        $start = isset($_POST['start']) ? (int) $_POST['start'] : 0;
        $no = $start + 1;

        foreach ($list as $g) {

            $row = [];
            $row[] = $no++;
            $row[] = '<span class="badge badge-secondary">' . $g->step_number . '</span>';
            $row[] = '<span class="badge badge-info text-uppercase">' . $g->type . '</span>';
            $row[] = '<strong>' . htmlspecialchars($g->title) . '</strong>';
            $row[] = $g->is_active
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-danger">Nonaktif</span>';
            $row[] = date('d/m/Y', strtotime($g->created_at));
            $row[] = '
                <div class="btn-group">
                    <button class="btn btn-warning btn-sm" onclick="edit_data(' . $g->id . ')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="delete_data(' . $g->id . ')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>';

            $data[] = $row;
        }

        echo json_encode([
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $this->M_registration_guide->count_all(),
            "recordsFiltered" => $this->M_registration_guide->count_filtered(),
            "data"            => $data,
            "csrf_token"      => $this->security->get_csrf_hash()
        ]);
    }

    /* =========================
     * ADD
     * ========================= */
    public function ajax_add()
    {
        $this->validate_csrf();
        $this->_validate();

        $data = [
            'step_number' => $this->input->post('step_number', TRUE),
            'type'        => $this->input->post('type', TRUE),
            'title'       => $this->input->post('title', TRUE),
            'description' => $this->input->post('description'),
            'is_active'   => $this->input->post('is_active')
        ];

        $this->M_registration_guide->insert($data);

        $user = $this->ion_auth->user()->row();
        $this->M_log_user->save_log($user->id, 'Add Registration Guide');

        echo json_encode([
            "status" => TRUE,
            "csrf_token" => $this->security->get_csrf_hash()
        ]);
    }

    /* =========================
     * EDIT
     * ========================= */
    public function ajax_edit($id)
    {
        echo json_encode($this->M_registration_guide->get_by_id($id));
    }

    /* =========================
     * UPDATE
     * ========================= */
    public function ajax_update()
    {
        $this->validate_csrf();
        $this->_validate();

        $id = $this->input->post('id');

        $data = [
            'step_number' => $this->input->post('step_number', TRUE),
            'type'        => $this->input->post('type', TRUE),
            'title'       => $this->input->post('title', TRUE),
            'description' => $this->input->post('description'),
            'is_active'   => $this->input->post('is_active')
        ];

        $this->M_registration_guide->update($id, $data);

        $user = $this->ion_auth->user()->row();
        $this->M_log_user->save_log($user->id, 'Update Registration Guide');

        echo json_encode([
            "status" => TRUE,
            "csrf_token" => $this->security->get_csrf_hash()
        ]);
    }

    /* =========================
     * DELETE
     * ========================= */
    public function ajax_delete($id)
    {
        $this->validate_csrf();

        if (!$this->M_registration_guide->get_by_id($id)) {
            echo json_encode(["status" => FALSE, "message" => "Data tidak ditemukan"]);
            exit;
        }

        $this->M_registration_guide->delete($id);

        $user = $this->ion_auth->user()->row();
        $this->M_log_user->save_log($user->id, 'Delete Registration Guide');

        echo json_encode([
            "status" => TRUE,
            "csrf_token" => $this->security->get_csrf_hash()
        ]);
    }

    /* =========================
     * VALIDATION
     * ========================= */
    private function _validate()
    {
        $data = ['status' => TRUE, 'inputerror' => [], 'error_string' => []];

        if (!$this->input->post('step_number')) {
            $data['inputerror'][] = 'step_number';
            $data['error_string'][] = 'Step wajib diisi';
            $data['status'] = FALSE;
        }

        if (!in_array($this->input->post('type'), ['prestasi', 'bersama', 'mandiri_rpl', 'mandiri_reg'])) {
            $data['inputerror'][] = 'type';
            $data['error_string'][] = 'Jalur tidak valid';
            $data['status'] = FALSE;
        }

        if (!$this->input->post('title')) {
            $data['inputerror'][] = 'title';
            $data['error_string'][] = 'Judul wajib diisi';
            $data['status'] = FALSE;
        }

        if (!$this->input->post('description')) {
            $data['inputerror'][] = 'description';
            $data['error_string'][] = 'Deskripsi wajib diisi';
            $data['status'] = FALSE;
        }

        if ($data['status'] === FALSE) {
            echo json_encode($data);
            exit;
        }
    }

    /* =========================
     * CSRF VALIDATOR (FINAL)
     * ========================= */
    private function validate_csrf()
    {
        $csrf_token = $this->input->server('HTTP_X_CSRF_TOKEN');
        $valid_token = $this->security->get_csrf_hash();

        if (!$csrf_token || $csrf_token !== $valid_token) {
            echo json_encode([
                'status' => FALSE,
                'message' => 'Invalid CSRF Token'
            ]);
            exit;
        }
    }
}
