<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->cek_login();
		$this->load->model('M_dashboard');
	}

	public function index()
	{
		$data['page_title'] = 'Dashboard';
		$data['page_description'] = 'Ringkasan aset dan perlengkapan laboratorium';
		$data['page_active'] = 'dashboard';
		$data['ringkasan'] = $this->M_dashboard->ringkasan();
		$data['kondisi'] = $this->M_dashboard->kondisi();
		$data['per_kategori'] = $this->M_dashboard->per_kategori();
		$data['terbaru'] = $this->M_dashboard->inventaris_terbaru();
		$this->load->view('dashboard/index', $data);
	}
}
