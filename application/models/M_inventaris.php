<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_inventaris extends CI_Model {

	private function filter_data($keyword, $id_kategori, $id_laboratorium, $kondisi)
	{
		if ($keyword !== NULL && trim($keyword) !== '') {
			$this->db->group_start()
				->like('b.kode_barang', $keyword)
				->or_like('b.nama_barang', $keyword)
				->or_like('b.keterangan', $keyword)
				->group_end();
		}
		if ($id_kategori !== NULL && $id_kategori !== '') {
			$this->db->where('b.id_kategori', (int) $id_kategori);
		}
		if ($id_laboratorium !== NULL && $id_laboratorium !== '') {
			$this->db->where('b.id_laboratorium', (int) $id_laboratorium);
		}
		if ($kondisi !== NULL && $kondisi !== '') {
			$this->db->where('b.kondisi_barang', $kondisi);
		}
	}

	public function hitung_data($keyword = NULL, $id_kategori = NULL, $id_laboratorium = NULL, $kondisi = NULL)
	{
		$this->db->from('inventaris_barang b');
		$this->filter_data($keyword, $id_kategori, $id_laboratorium, $kondisi);
		return $this->db->count_all_results();
	}

	public function tampil_data($keyword = NULL, $id_kategori = NULL, $id_laboratorium = NULL, $kondisi = NULL, $limit = 10, $offset = 0)
	{
		$this->db->select('b.*, k.nama_kategori, l.nama_lab');
		$this->db->from('inventaris_barang b');
		$this->db->join('kategori_barang k', 'k.id_kategori = b.id_kategori');
		$this->db->join('laboratorium l', 'l.id_laboratorium = b.id_laboratorium');
		$this->filter_data($keyword, $id_kategori, $id_laboratorium, $kondisi);
		$this->db->order_by('b.id_barang', 'DESC');
		$this->db->limit($limit, $offset);
		return $this->db->get()->result();
	}

	public function ambil_data($id)
	{
		$this->db->select('b.*, k.nama_kategori, l.nama_lab');
		$this->db->from('inventaris_barang b');
		$this->db->join('kategori_barang k', 'k.id_kategori = b.id_kategori');
		$this->db->join('laboratorium l', 'l.id_laboratorium = b.id_laboratorium');
		$this->db->where('b.id_barang', $id);
		return $this->db->get()->row();
	}

	public function tambah_data($data)
	{
		return $this->db->insert('inventaris_barang', $data);
	}

	public function ubah_data($id, $data)
	{
		$this->db->where('id_barang', $id);
		return $this->db->update('inventaris_barang', $data);
	}

	public function hapus_data($id)
	{
		return $this->db->delete('inventaris_barang', array('id_barang' => $id));
	}

	public function laporan_data($id_kategori = NULL, $id_laboratorium = NULL, $kondisi = NULL)
	{
		$this->db->select('b.*, k.nama_kategori, l.nama_lab');
		$this->db->from('inventaris_barang b');
		$this->db->join('kategori_barang k', 'k.id_kategori = b.id_kategori');
		$this->db->join('laboratorium l', 'l.id_laboratorium = b.id_laboratorium');
		if ($id_kategori !== NULL && $id_kategori !== '') {
			$this->db->where('b.id_kategori', (int) $id_kategori);
		}
		if ($id_laboratorium !== NULL && $id_laboratorium !== '') {
			$this->db->where('b.id_laboratorium', (int) $id_laboratorium);
		}
		if ($kondisi !== NULL && $kondisi !== '') {
			$this->db->where('b.kondisi_barang', $kondisi);
		}
		$this->db->order_by('l.nama_lab', 'ASC');
		$this->db->order_by('k.nama_kategori', 'ASC');
		$this->db->order_by('b.nama_barang', 'ASC');
		return $this->db->get()->result();
	}
}
