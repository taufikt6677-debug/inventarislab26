<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_laboratorium extends CI_Model {

	public function ambil_semua()
	{
		$this->db->order_by('nama_lab', 'ASC');
		return $this->db->get('laboratorium')->result();
	}

	public function tampil_data($keyword = NULL)
	{
		if ($keyword !== NULL && trim($keyword) !== '') {
			$this->db->group_start()
				->like('kode_lab', $keyword)
				->or_like('nama_lab', $keyword)
				->or_like('keterangan', $keyword)
				->group_end();
		}

		$this->db->order_by('id_laboratorium', 'DESC');
		return $this->db->get('laboratorium')->result();
	}

	public function ambil_data($id)
	{
		return $this->db->get_where('laboratorium', array('id_laboratorium' => $id))->row();
	}

	public function tambah_data($data)
	{
		return $this->db->insert('laboratorium', $data);
	}

	public function ubah_data($id, $data)
	{
		$this->db->where('id_laboratorium', $id);
		return $this->db->update('laboratorium', $data);
	}

	public function jumlah_penggunaan($id)
	{
		return $this->db->where('id_laboratorium', $id)
			->count_all_results('inventaris_barang');
	}

	public function hapus_data($id)
	{
		return $this->db->delete('laboratorium', array('id_laboratorium' => $id));
	}
}
