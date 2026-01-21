<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load model jika diperlukan
        // $this->load->model('Analytics_model');
    }

    public function index()
    {
        // Contoh data analytic
        $data['title'] = 'Analytics Dashboard';
        // $data['analytics'] = $this->Analytics_model->get_data();

        $this->load->view('admin/analytics/index', $data);
    }

    // Tambahkan method lain sesuai kebutuhan
    public function report()
    {
        // $data['report'] = $this->Analytics_model->get_report();
        $this->load->view('admin/analytics/report');
    }
}