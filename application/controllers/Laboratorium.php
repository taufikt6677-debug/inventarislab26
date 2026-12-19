<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laboratorium extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->cek_login();
		$this->load->model('M_laboratorium');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$keyword = $this->input->get('q', TRUE);
		$data['keyword'] = $keyword;
		$data['laboratorium'] = $this->M_laboratorium->tampil_data($keyword);
		$data['page_title'] = 'Data Laboratorium';
		$data['page_description'] = 'Kelola data laboratorium';
		$data['page_active'] = 'laboratorium';
		$this->load->view('laboratorium/v_tampil', $data);
	}

	public function tambah()
	{
		$data['page_title'] = 'Tambah Laboratorium';
		$data['page_description'] = 'Tambahkan data laboratorium baru';
		$data['page_active'] = 'laboratorium';
		$this->load->view('laboratorium/v_tambah', $data);
	}

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$this->form_validation->set_rules(
			'kode_lab',
			'Kode Laboratorium',
			'required|trim|max_length[20]|is_unique[laboratorium.kode_lab]'
		);
		$this->form_validation->set_rules(
			'nama_lab',
			'Nama Laboratorium',
			'required|trim|max_length[100]'
		);
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim');

		if ($this->form_validation->run() === FALSE) {
			$this->load->view('laboratorium/v_tambah');
			return;
		}

		$data = array(
			'kode_lab' => $this->input->post('kode_lab', TRUE),
			'nama_lab' => $this->input->post('nama_lab', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE)
		);

		if ($this->M_laboratorium->tambah_data($data)) {
			$this->session->set_flashdata('success', 'Data laboratorium berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', 'Data laboratorium gagal ditambahkan.');
		}

		redirect('Laboratorium');
	}

	public function edit($id = NULL)
	{
		$id = (int) $id;
		$lab = $this->M_laboratorium->ambil_data($id);

		if (!$lab) {
			show_404();
		}

		$data['lab'] = $lab;
		$data['page_title'] = 'Edit Laboratorium';
		$data['page_description'] = 'Perbarui data laboratorium';
		$data['page_active'] = 'laboratorium';
		$this->load->view('laboratorium/v_edit', $data);
	}

	public function update($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		$lab = $this->M_laboratorium->ambil_data($id);

		if (!$lab) {
			show_404();
		}

		$this->form_validation->set_rules(
			'kode_lab',
			'Kode Laboratorium',
			'required|trim|max_length[20]|callback_kode_lab_unik[' . $id . ']'
		);
		$this->form_validation->set_rules(
			'nama_lab',
			'Nama Laboratorium',
			'required|trim|max_length[100]'
		);
		$this->form_validation->set_rules('keterangan', 'Keterangan', 'trim');

		if ($this->form_validation->run() === FALSE) {
			$data['lab'] = $lab;
			$this->load->view('laboratorium/v_edit', $data);
			return;
		}

		$data = array(
			'kode_lab' => $this->input->post('kode_lab', TRUE),
			'nama_lab' => $this->input->post('nama_lab', TRUE),
			'keterangan' => $this->input->post('keterangan', TRUE)
		);

		if ($this->M_laboratorium->ubah_data($id, $data)) {
			$this->session->set_flashdata('success', 'Data laboratorium berhasil diperbarui.');
		} else {
			$this->session->set_flashdata('error', 'Data laboratorium gagal diperbarui.');
		}

		redirect('Laboratorium');
	}

	public function kode_lab_unik($kode, $id)
	{
		$kode = trim($kode);
		$this->db->where('kode_lab', $kode);
		$this->db->where('id_laboratorium !=', (int) $id);
		$exists = $this->db->get('laboratorium')->row();

		if ($exists) {
			$this->form_validation->set_message(
				'kode_lab_unik',
				'Kode laboratorium sudah digunakan.'
			);
			return FALSE;
		}

		return TRUE;
	}

	public function hapus($id = NULL)
	{
		if ($this->input->method() !== 'post') {
			show_404();
		}

		$id = (int) $id;
		if ($this->M_laboratorium->ambil_data($id) === NULL) {
			show_404();
		}

		$jumlah = $this->M_laboratorium->jumlah_penggunaan($id);
		if ($jumlah > 0) {
			$this->session->set_flashdata(
				'error',
				'Laboratorium tidak dapat dihapus karena masih digunakan oleh ' . $jumlah . ' data inventaris.'
			);
			redirect('Laboratorium');
		}

		if ($this->M_laboratorium->hapus_data($id)) {
			$this->session->set_flashdata('success', 'Data laboratorium berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error', 'Data laboratorium gagal dihapus.');
		}

		redirect('Laboratorium');
	}
}