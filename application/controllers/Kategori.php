<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->cek_login();
		$this->load->model('M_kategori');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['keyword'] = $this->input->get('q', TRUE);
		$data['kategori'] = $this->M_kategori->tampil_data($data['keyword']);
		$data['page_title'] = 'Kategori Barang';
		$data['page_description'] = 'Kelola kategori barang inventaris';
		$data['page_active'] = 'kategori';
		$this->load->view('kategori/v_tampil', $data);
	}

	public function tambah()
	{
		$data['page_title'] = 'Tambah Kategori';
		$data['page_description'] = 'Tambahkan kategori barang baru';
		$data['page_active'] = 'kategori';
		$this->load->view('kategori/v_tambah', $data);
	}

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$this->atur_validasi();
		if ($this->form_validation->run() === FALSE) {
			$this->load->view('kategori/v_tambah');
			return;
		}

		$data = $this->ambil_data_form();
		if ($this->M_kategori->tambah_data($data)) {
			$this->session->set_flashdata('success', 'Kategori barang berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', 'Kategori barang gagal ditambahkan.');
		}

		redirect('Kategori');
	}

	public function edit($id = NULL)
	{
		$id = (int) $id;
		$kategori = $this->M_kategori->ambil_data($id);
		if (!$kategori) {
			show_404();
		}

		$data['kategori'] = $kategori;
		$data['page_title'] = 'Edit Kategori';
		$data['page_description'] = 'Perbarui data kategori barang';
		$data['page_active'] = 'kategori';
		$this->load->view('kategori/v_edit', $data);
	}

	public function update($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		$kategori = $this->M_kategori->ambil_data($id);
		if (!$kategori) {
			show_404();
		}

		$this->atur_validasi($id);
		if ($this->form_validation->run() === FALSE) {
			$data['kategori'] = $kategori;
			$this->load->view('kategori/v_edit', $data);
			return;
		}

		if ($this->M_kategori->ubah_data($id, $this->ambil_data_form())) {
			$this->session->set_flashdata('success', 'Kategori barang berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Kategori barang gagal diperbarui.');
		}

		redirect('Kategori');
	}

	public function hapus($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		if ($this->M_kategori->ambil_data($id) === NULL) {
			show_404();
		}

		$jumlah = $this->M_kategori->jumlah_penggunaan($id);
		if ($jumlah > 0) {
			$this->session->set_flashdata(
				'error',
				'Kategori tidak dapat dihapus karena masih digunakan oleh ' . $jumlah . ' data inventaris.'
			);
			redirect('Kategori');
		}

		if ($this->M_kategori->hapus_data($id)) {
			$this->session->set_flashdata('success', 'Kategori barang berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error', 'Kategori barang gagal dihapus.');
		}

		redirect('Kategori');
	}

	public function kode_kategori_unik($kode, $id)
	{
		$this->db->where('kode_kategori', trim($kode));
		$this->db->where('id_kategori !=', (int) $id);
		$exists = $this->db->get('kategori_barang')->row();

		if ($exists) {
			$this->form_validation->set_message('kode_kategori_unik', 'Kode kategori sudah digunakan.');
			return FALSE;
		}

		return TRUE;
	}

	private function atur_validasi($id = NULL)
	{
		$kode_rule = 'required|trim|max_length[20]';
		$kode_rule .= $id === NULL
			? '|is_unique[kategori_barang.kode_kategori]'
			: '|callback_kode_kategori_unik[' . (int) $id . ']';

		$this->form_validation->set_rules('kode_kategori', 'Kode Kategori', $kode_rule);
		$this->form_validation->set_rules(
			'nama_kategori',
			'Nama Kategori',
			'required|trim|max_length[100]'
		);
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim');
	}

	private function ambil_data_form()
	{
		return array(
			'kode_kategori' => $this->input->post('kode_kategori', TRUE),
			'nama_kategori' => $this->input->post('nama_kategori', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE)
		);
	}
}
