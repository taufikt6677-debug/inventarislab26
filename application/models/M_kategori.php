<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

	public function ambil_semua()
	{
		$this->db->order_by('nama_kategori', 'ASC');
		return $this->db->get('kategori_barang')->result();
	}

	public function tampil_data($keyword = NULL)
	{
		if ($keyword !== NULL && trim($keyword) !== '') {
			$this->db->group_start()
				->like('kode_kategori', $keyword)
				->or_like('nama_kategori', $keyword)
				->or_like('keterangan', $keyword)
				->group_end();
		}

		$this->db->order_by('id_kategori', 'DESC');
		return $this->db->get('kategori_barang')->result();
	}

	public function ambil_data($id)
	{
		return $this->db->get_where('kategori_barang', array('id_kategori' => $id))->row();
	}

	public function tambah_data($data)
	{
		return $this->db->insert('kategori_barang', $data);
	}

	public function ubah_data($id, $data)
	{
		$this->db->where('id_kategori', $id);
		return $this->db->update('kategori_barang', $data);
	}

	public function jumlah_penggunaan($id)
	{
		return $this->db->where('id_kategori', $id)
			->count_all_results('inventaris_barang');
	}

	public function hapus_data($id)
	{
		return $this->db->delete('kategori_barang', array('id_kategori' => $id));
	}
}
