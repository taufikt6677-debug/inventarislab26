<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller {

	private $kondisi = array('Baik', 'Rusak Ringan', 'Rusak Berat', 'Tidak Layak Pakai');

	public function __construct()
	{
		parent::__construct();
		$this->cek_login();
		$this->load->model(array('M_inventaris', 'M_kategori', 'M_laboratorium'));
	}

	public function index()
	{
		$id_kategori = $this->input->get('kategori', TRUE);
		$id_laboratorium = $this->input->get('laboratorium', TRUE);
		$kondisi = $this->input->get('kondisi', TRUE);

		$data['kategori'] = $this->M_kategori->ambil_semua();
		$data['laboratorium'] = $this->M_laboratorium->ambil_semua();
		$data['kondisi_list'] = $this->kondisi;
		$data['filter_kategori'] = $id_kategori;
		$data['filter_laboratorium'] = $id_laboratorium;
		$data['filter_kondisi'] = $kondisi;
		$data['barang'] = $this->M_inventaris->laporan_data($id_kategori, $id_laboratorium, $kondisi);
		$data['total_unit'] = 0;
		foreach ($data['barang'] as $row) {
			$data['total_unit'] += (int) $row->jumlah_barang;
		}
		$data['page_title'] = 'Laporan Inventaris';
		$data['page_description'] = 'Lihat dan cetak laporan inventaris barang';
		$data['page_active'] = 'laporan';
		$this->load->view('laporan/v_tampil', $data);
	}

	public function cetak()
	{
		$id_kategori = $this->input->get('kategori', TRUE);
		$id_laboratorium = $this->input->get('laboratorium', TRUE);
		$kondisi = $this->input->get('kondisi', TRUE);

		$data['kategori'] = $this->M_kategori->ambil_semua();
		$data['laboratorium'] = $this->M_laboratorium->ambil_semua();
		$data['filter_kategori'] = $id_kategori;
		$data['filter_laboratorium'] = $id_laboratorium;
		$data['filter_kondisi'] = $kondisi;
		$data['barang'] = $this->M_inventaris->laporan_data($id_kategori, $id_laboratorium, $kondisi);
		$data['total_unit'] = 0;
		foreach ($data['barang'] as $row) {
			$data['total_unit'] += (int) $row->jumlah_barang;
		}
		$this->load->view('laporan/v_cetak', $data);
	}
}
