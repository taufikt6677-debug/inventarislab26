<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventaris extends MY_Controller {

	private $kondisi = array('Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Layak Pakai');

	public function __construct()
	{
		parent::__construct();
		$this->cek_login();
		$this->load->model(array('M_inventaris', 'M_kategori', 'M_laboratorium'));
		$this->load->library(array('form_validation', 'pagination'));
	}

	public function index()
	{
		$keyword = $this->input->get('q', TRUE);
		$id_kategori = $this->input->get('kategori', TRUE);
		$id_laboratorium = $this->input->get('laboratorium', TRUE);
		$kondisi = $this->input->get('kondisi', TRUE);
		$page = max(1, (int) $this->input->get('page'));
		$limit = 10;
		$offset = ($page - 1) * $limit;

		$total = $this->M_inventaris->hitung_data($keyword, $id_kategori, $id_laboratorium, $kondisi);
		$query = http_build_query(array(
			'q' => $keyword,
			'kategori' => $id_kategori,
			'laboratorium' => $id_laboratorium,
			'kondisi' => $kondisi
		));

		$config['base_url'] = site_url('Inventaris') . '?' . $query;
		$config['total_rows'] = $total;
		$config['per_page'] = $limit;
		$config['page_query_string'] = TRUE;
		$config['query_string_segment'] = 'page';
		$config['use_page_numbers'] = TRUE;
		$config['full_tag_open'] = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close'] = '</span></li>';
		$config['num_tag_open'] = '<li class="page-item">';
		$config['num_tag_close'] = '</li>';
		$config['attributes'] = array('class' => 'page-link');
		$this->pagination->initialize($config);

		$data['keyword'] = $keyword;
		$data['filter_kategori'] = $id_kategori;
		$data['filter_laboratorium'] = $id_laboratorium;
		$data['filter_kondisi'] = $kondisi;
		$data['kategori'] = $this->M_kategori->ambil_semua();
		$data['laboratorium'] = $this->M_laboratorium->ambil_semua();
		$data['kondisi_list'] = $this->kondisi;
		$data['barang'] = $this->M_inventaris->tampil_data($keyword, $id_kategori, $id_laboratorium, $kondisi, $limit, $offset);
		$data['pagination'] = $this->pagination->create_links();
		$data['nomor'] = $offset + 1;
		$data['page_title'] = 'Inventaris Barang';
		$data['page_description'] = 'Kelola dan pantau aset laboratorium';
		$data['page_active'] = 'inventaris';
		$this->load->view('inventaris/v_tampil', $data);
	}

	public function tambah()
	{
		$data['kategori'] = $this->M_kategori->ambil_semua();
		$data['laboratorium'] = $this->M_laboratorium->ambil_semua();
		$data['kondisi_list'] = $this->kondisi;
		$data['page_title'] = 'Tambah Barang';
		$data['page_description'] = 'Tambahkan data barang inventaris';
		$data['page_active'] = 'inventaris';
		$this->load->view('inventaris/v_tambah', $data);
	}

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$this->atur_validasi();
		if ($this->form_validation->run() === FALSE) {
			$this->tambah();
			return;
		}

		if ($this->M_inventaris->tambah_data($this->ambil_data_form())) {
			$this->session->set_flashdata('success', 'Data barang berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', 'Data barang gagal ditambahkan.');
		}

		redirect('Inventaris');
	}

	public function detail($id = NULL)
	{
		$barang = $this->M_inventaris->ambil_data((int) $id);
		if (!$barang) {
			show_404();
		}
		$data = array(
			'barang' => $barang,
			'page_title' => 'Detail Barang',
			'page_description' => 'Informasi lengkap barang inventaris',
			'page_active' => 'inventaris'
		);
		$this->load->view('inventaris/v_detail', $data);
	}

	public function edit($id = NULL)
	{
		$barang = $this->M_inventaris->ambil_data((int) $id);
		if (!$barang) {
			show_404();
		}

		$data['barang'] = $barang;
		$data['kategori'] = $this->M_kategori->ambil_semua();
		$data['laboratorium'] = $this->M_laboratorium->ambil_semua();
		$data['kondisi_list'] = $this->kondisi;
		$data['page_title'] = 'Edit Barang';
		$data['page_description'] = 'Perbarui data barang inventaris';
		$data['page_active'] = 'inventaris';
		$this->load->view('inventaris/v_edit', $data);
	}

	public function update($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		$barang = $this->M_inventaris->ambil_data($id);
		if (!$barang) {
			show_404();
		}

		$this->atur_validasi($id);
		if ($this->form_validation->run() === FALSE) {
			$this->edit($id);
			return;
		}

		if ($this->M_inventaris->ubah_data($id, $this->ambil_data_form())) {
			$this->session->set_flashdata('success', 'Data barang berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Data barang gagal diperbarui.');
		}

		redirect('Inventaris');
	}

	public function hapus($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		if ($this->M_inventaris->ambil_data($id) === NULL) {
			show_404();
		}

		if ($this->M_inventaris->hapus_data($id)) {
			$this->session->set_flashdata('success', 'Data barang berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error', 'Data barang gagal dihapus.');
		}

		redirect('Inventaris');
	}

	public function kode_barang_unik($kode, $id)
	{
		$this->db->where('kode_barang', trim($kode));
		$this->db->where('id_barang !=', (int) $id);
		if ($this->db->get('inventaris_barang')->row()) {
			$this->form_validation->set_message('kode_barang_unik', 'Kode barang sudah digunakan.');
			return FALSE;
		}
		return TRUE;
	}

	public function kategori_valid($id)
	{
		$exists = $this->db->get_where('kategori_barang', array('id_kategori' => (int) $id))->row();
		if (!$exists) {
			$this->form_validation->set_message('kategori_valid', 'Kategori barang tidak valid.');
			return FALSE;
		}
		return TRUE;
	}

	public function laboratorium_valid($id)
	{
		$exists = $this->db->get_where('laboratorium', array('id_laboratorium' => (int) $id))->row();
		if (!$exists) {
			$this->form_validation->set_message('laboratorium_valid', 'Laboratorium tidak valid.');
			return FALSE;
		}
		return TRUE;
	}

	public function tanggal_valid($tanggal)
	{
		$bagian = explode('-', $tanggal);
		if (count($bagian) !== 3 || !checkdate((int) $bagian[1], (int) $bagian[2], (int) $bagian[0])) {
			$this->form_validation->set_message('tanggal_valid', 'Tanggal pendataan tidak valid.');
			return FALSE;
		}
		return TRUE;
	}

	private function atur_validasi($id = NULL)
	{
		$kode_rule = 'required|trim|max_length[30]';
		$kode_rule .= $id === NULL
			? '|is_unique[inventaris_barang.kode_barang]'
			: '|callback_kode_barang_unik[' . (int) $id . ']';

		$this->form_validation->set_rules('kode_barang', 'Kode Barang', $kode_rule);
		$this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim|max_length[100]');
		$this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer|callback_kategori_valid');
		$this->form_validation->set_rules('id_laboratorium', 'Laboratorium', 'required|integer|callback_laboratorium_valid');
		$this->form_validation->set_rules('jumlah_barang', 'Jumlah Barang', 'required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('kondisi_barang', 'Kondisi Barang', 'required|in_list[' . implode(',', $this->kondisi) . ']');
		$this->form_validation->set_rules('tanggal_pendataan', 'Tanggal Pendataan', 'required|exact_length[10]|callback_tanggal_valid');
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim');
	}

	private function ambil_data_form()
	{
		return array(
			'kode_barang' => $this->input->post('kode_barang', TRUE),
			'nama_barang' => $this->input->post('nama_barang', TRUE),
			'id_kategori' => (int) $this->input->post('id_kategori', TRUE),
			'id_laboratorium' => (int) $this->input->post('id_laboratorium', TRUE),
			'jumlah_barang' => (int) $this->input->post('jumlah_barang', TRUE),
			'kondisi_barang' => $this->input->post('kondisi_barang', TRUE),
			'tanggal_pendataan' => $this->input->post('tanggal_pendataan', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE)
		);
	}
}
