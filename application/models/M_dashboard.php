<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model {

	public function ringkasan()
	{
		return array(
			'laboratorium' => (int) $this->db->count_all('laboratorium'),
			'kategori' => (int) $this->db->count_all('kategori_barang'),
			'jenis_barang' => (int) $this->db->count_all('inventaris_barang'),
			'total_unit' => (int) $this->db->select_sum('jumlah_barang')->get('inventaris_barang')->row()->jumlah_barang
		);
	}

	public function kondisi()
	{
		$this->db->select('kondisi_barang, COALESCE(SUM(jumlah_barang), 0) AS jumlah');
		$this->db->group_by('kondisi_barang');
		$rows = $this->db->get('inventaris_barang')->result();

		$result = array(
			'Baik' => 0,
			'Rusak Ringan' => 0,
			'Rusak Berat' => 0,
			'Tidak Layak Pakai' => 0
		);
		foreach ($rows as $row) {
			$result[$row->kondisi_barang] = (int) $row->jumlah;
		}
		return $result;
	}

	public function per_kategori()
	{
		$this->db->select('k.nama_kategori, COALESCE(SUM(b.jumlah_barang), 0) AS jumlah');
		$this->db->from('kategori_barang k');
		$this->db->join('inventaris_barang b', 'b.id_kategori = k.id_kategori', 'left');
		$this->db->group_by('k.id_kategori');
		$this->db->order_by('k.nama_kategori', 'ASC');
		return $this->db->get()->result();
	}

	public function inventaris_terbaru($limit = 5)
	{
		$this->db->select('b.*, k.nama_kategori, l.nama_lab');
		$this->db->from('inventaris_barang b');
		$this->db->join('kategori_barang k', 'k.id_kategori = b.id_kategori');
		$this->db->join('laboratorium l', 'l.id_laboratorium = b.id_laboratorium');
		$this->db->order_by('b.id_barang', 'DESC');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}
}
