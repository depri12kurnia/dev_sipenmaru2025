<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Announcements extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_settings', 'M_log_user', 'M_announcements']);
        $this->load->library(['upload', 'form_validation', 'session', 'ion_auth']);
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
        $data['title'] = 'Manajemen Pengumuman | Admin Panel';
        $data['content'] = 'paneladmin/announcements/list';
        $this->load->view('layouts/adminlte3', $data);
    }

    public function ajax_list()
    {
        $list = $this->M_announcements->get_datatables();
        $data = array();
        $no = $_POST['start'] + 1;

        foreach ($list as $x) {
            $row = array();
            $row[] = $no++;

            // Icon
            $row[] = '<i class="' . htmlspecialchars($x->icon) . ' fa-lg text-primary"></i>';

            // Title & Subtitle
            $row[] = '<strong>' . htmlspecialchars($x->title) . '</strong><br><small class="text-muted">' . htmlspecialchars(substr($x->subtitle, 0, 50)) . '...</small>';

            // Badge
            $row[] = '<span class="badge bg-info">' . htmlspecialchars($x->badge) . '</span>';

            // Status
            $status = $x->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>';
            $row[] = $status;

            // Order
            $row[] = '<span class="badge bg-warning">' . $x->order . '</span>';

            // Actions
            $btn_edit = '<a href="' . site_url('admin/announcements/edit/' . $x->id) . '" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Edit</a> ';
            $btn_toggle = '<a href="javascript:void(0)" onclick="toggle_status(' . $x->id . ')" class="btn btn-sm btn-warning"><i class="fas fa-toggle-on"></i></a> ';
            $btn_delete = '<a href="javascript:void(0)" onclick="delete_announcement(' . $x->id . ')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</a>';

            $row[] = $btn_edit . $btn_toggle . $btn_delete;

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_announcements->count_all(),
            "recordsFiltered" => $this->M_announcements->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }

    public function add()
    {
        $data['website'] = $this->M_settings->get_all_settings();
        $data['title'] = 'Tambah Pengumuman | Admin Panel';
        $data['content'] = 'paneladmin/announcements/form';
        $data['mode'] = 'add';
        $data['max_order'] = $this->M_announcements->get_max_order();
        $this->load->view('layouts/adminlte3', $data);
    }

    public function edit($id)
    {
        $data['announcement'] = $this->M_announcements->get_by_id($id);

        if (!$data['announcement']) {
            $this->session->set_flashdata('error', 'Pengumuman tidak ditemukan');
            redirect('admin/announcements');
        }

        $data['website'] = $this->M_settings->get_all_settings();
        $data['title'] = 'Edit Pengumuman | Admin Panel';
        $data['content'] = 'paneladmin/announcements/form';
        $data['mode'] = 'edit';
        $this->load->view('layouts/adminlte3', $data);
    }

    public function save()
    {


        $this->form_validation->set_rules('title', 'Judul', 'required|min_length[3]|max_length[255]');
        $this->form_validation->set_rules('subtitle', 'Subtitle', 'required|min_length[3]');
        $this->form_validation->set_rules('badge', 'Badge', 'required|max_length[50]');
        $this->form_validation->set_rules('icon', 'Icon', 'required');
        $this->form_validation->set_rules('order', 'Order', 'numeric');

        if ($this->form_validation->run() == false) {
            $response = [
                'status' => 'error',
                'message' => validation_errors()
            ];
        } else {
            $id = $this->input->post('id');
            $mode = $this->input->post('mode');

            $data = [
                'title' => $this->input->post('title'),
                'subtitle' => $this->input->post('subtitle'),
                'description' => $this->input->post('description'),
                'badge' => $this->input->post('badge'),
                'icon' => $this->input->post('icon'),
                'order' => $this->input->post('order') ?? 0,
                'is_active' => $this->input->post('is_active') ? 1 : 0
            ];

            // Handle links
            $links = [];
            $link_titles = $this->input->post('link_title[]');
            $link_urls = $this->input->post('link_url[]');
            $link_icons = $this->input->post('link_icon[]');

            if ($link_titles && is_array($link_titles)) {
                foreach ($link_titles as $key => $title) {
                    if (!empty($title) && !empty($link_urls[$key])) {
                        $links[] = [
                            'title' => $title,
                            'url' => $link_urls[$key],
                            'icon' => $link_icons[$key] ?? 'fas fa-arrow-right'
                        ];
                    }
                }
            }

            $data['links'] = !empty($links) ? $links : null;
            $user_id = $this->session->userdata('user_id');
            if ($mode == 'add') {
                if ($this->M_announcements->insert_announcement($data)) {
                    $response = [
                        'status' => 'success',
                        'message' => 'Pengumuman berhasil ditambahkan'
                    ];
                    $this->M_log_user->save_log('Tambah Pengumuman: ' . $data['title'], $user_id);
                } else {
                    $response = [
                        'status' => 'error',
                        'message' => 'Gagal menambahkan pengumuman'
                    ];
                }
            } else {
                if ($this->M_announcements->update_announcement($id, $data)) {
                    $response = [
                        'status' => 'success',
                        'message' => 'Pengumuman berhasil diperbarui'
                    ];
                    $this->M_log_user->save_log('Edit Pengumuman: ' . $data['title'], $user_id);
                } else {
                    $response = [
                        'status' => 'error',
                        'message' => 'Gagal memperbarui pengumuman'
                    ];
                }
            }
        }

        echo json_encode($response);
    }

    public function delete($id)
    {
        $announcement = $this->M_announcements->get_by_id($id);
        $user_id = $this->session->userdata('user_id');
        if (!$announcement) {
            $response = [
                'status' => 'error',
                'message' => 'Pengumuman tidak ditemukan'
            ];
        } else {
            if ($this->M_announcements->delete_announcement($id)) {
                $response = [
                    'status' => 'success',
                    'message' => 'Pengumuman berhasil dihapus'
                ];
                $this->M_log_user->save_log('Hapus Pengumuman: ' . $announcement->title, $user_id);
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Gagal menghapus pengumuman'
                ];
            }
        }

        echo json_encode($response);
    }

    public function toggle_status($id)
    {
        if ($this->M_announcements->toggle_active($id)) {
            $response = [
                'status' => 'success',
                'message' => 'Status berhasil diubah'
            ];
            $this->M_log_user->insert_log('Toggle Status Pengumuman ID: ' . $id);
        } else {
            $response = [
                'status' => 'error',
                'message' => 'Gagal mengubah status'
            ];
        }

        echo json_encode($response);
    }
}
