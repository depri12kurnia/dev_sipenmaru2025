<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Registration_guide extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_registration_guide');
        $this->load->model('M_prodi', 'm_prodi');
        $this->load->helper(['url']);
    }

    /**
     * Default → redirect ke mandiri
     */
    public function index()
    {
        redirect('registration_guide/type/prestasi');
    }

    /**
     * Petunjuk berdasarkan type
     * @param string $type (prestasi|bersama|mandiri)
     */
    public function type($type = 'prestasi')
    {
        // Validasi type
        if (!in_array($type, ['prestasi', 'bersama', 'mandiri_rpl', 'mandiri_reg'])) {
            show_404();
        }

        $data['type']   = $type;
        $data['guides'] = $this->M_registration_guide->get_by_type($type);
        $data['program_studi_all'] = $this->m_prodi->get_all_active(20);

        // Judul dinamis
        $title_map = [
            'prestasi' => 'Petunjuk Pendaftaran Jalur Prestasi',
            'bersama'  => 'Petunjuk Pendaftaran Jalur Bersama',
            'mandiri_rpl'  => 'Petunjuk Pendaftaran Jalur Mandiri RPL',
            'mandiri_reg'  => 'Petunjuk Pendaftaran Jalur Mandiri Reguler'
        ];

        $data['title'] = $title_map[$type];

        $data['content'] = 'paneluser/guide/type';
        $this->load->view('layouts/user_layout', $data);
    }
}
