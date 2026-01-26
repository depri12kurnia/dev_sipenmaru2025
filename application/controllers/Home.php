<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_settings');
		$this->load->model('M_prodi');
		$this->load->model('M_news');
		$this->load->model('M_sliders');
		$this->load->model('M_facilities');
		$this->load->model('M_announcements');
		$this->load->model('M_pengumuman');
		$this->load->helper(['text', 'url']);

		// Check if lang parameter is set
		if ($this->input->get('lang')) {
			$lang = $this->input->get('lang');
			$supported_langs = ['id', 'en', 'english', 'indonesian'];

			if (in_array($lang, $supported_langs)) {
				// Map short codes to full language codes
				$lang_map = [
					'id' => 'indonesian',
					'en' => 'english',
					'english' => 'english',
					'indonesian' => 'indonesian'
				];

				$full_lang = $lang_map[$lang];
				$this->session->set_userdata('site_lang', $full_lang);
				$this->config->set_item('language', $full_lang);
			}
		}
	}

	public function index()
	{
		$data['website'] = $this->M_settings->get_all_settings();
		$data['title'] = 'SPMB Poltekkes Kemenkes Jakarta III';

		// Data Pengumuman untuk homepage
		$data['announcements'] = $this->M_announcements->get_for_display();
		// Data Program Studi untuk homepage
		$data['program_studi_featured'] = $this->M_prodi->get_featured(3); // 3 program studi featured
		$data['program_studi_all'] = $this->M_prodi->get_all_active(); // Semua program studi aktif
		$data['program_studi_by_jenjang'] = [
			'D3' => $this->M_prodi->get_by_jenjang('D3', 5),
			'Sarjana Terapan' => $this->M_prodi->get_by_jenjang('Sarjana Terapan', 5),
			'PROFESI' => $this->M_prodi->get_by_jenjang('PROFESI', 5)
		];

		// Statistik untuk counter section
		$data['stats'] = [
			'total_prodi' => $this->M_prodi->count_active(),
			'total_mahasiswa' => $this->M_prodi->sum_mahasiswa_aktif(),
			'total_alumni' => $this->M_prodi->sum_alumni(),
			'rata_akreditasi_a' => $this->M_prodi->count_akreditasi_a()
		];

		// Data berita untuk homepage
		$data['get_featured_news'] = $this->M_news->get_featured_news(5); // 3 berita unggulan
		$data['latest_news'] = $this->M_news->get_latest_news(6); // 6 berita terbaru

		// Data slider untuk homepage
		$data['sliders'] = $this->M_sliders->get_active_sliders();

		// Data fasilitas untuk homepage
		$data['featured_facilities'] = $this->M_facilities->get_featured_facilities(6);
		$data['facility_categories'] = $this->M_facilities->get_categories();
		$data['pengumuman'] = $this->M_pengumuman->get_for_display(5);

		$data['content'] = 'paneluser/home';
		$this->load->view('layouts/user_layout', $data);
	}

	// Halaman detail program studi
	public function program_studi($slug = null)
	{
		if (!$slug) {
			// Tampilkan daftar semua program studi
			$data['website'] = $this->M_settings->get_all_settings();
			$data['title'] = 'Program Studi';
			$data['program_studi_all'] = $this->M_prodi->get_all_active();
			$data['program_studi_by_jenjang'] = [
				'D3' => $this->M_prodi->get_by_jenjang('D3'),
				'S1' => $this->M_prodi->get_by_jenjang('S1'),
				'PROFESI' => $this->M_prodi->get_by_jenjang('PROFESI')
			];

			$this->load->view('program_studi/index', $data);
		} else {
			// Tampilkan detail program studi berdasarkan slug
			$prodi = $this->M_prodi->get_by_slug($slug);

			if (!$prodi) {
				show_404();
			}

			$data['website'] = $this->M_settings->get_all_settings();
			$data['title'] = $prodi->nama_prodi . ' - SPMB Poltekkes Kemenkes Jakarta';
			$data['prodi'] = $prodi;
			$data['related_prodi'] = $this->M_prodi->get_related($prodi->jenjang, $prodi->id, 3);

			$this->load->view('program_studi/detail', $data);
		}
	}

	// AJAX endpoint untuk search program studi
	public function search_prodi()
	{
		$keyword = $this->input->post('keyword');
		$jenjang = $this->input->post('jenjang');

		$results = $this->M_prodi->search_public($keyword, $jenjang);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($results));
	}
}
