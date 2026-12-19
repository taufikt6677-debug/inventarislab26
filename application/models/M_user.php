<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

	public function cari_by_username($username)
	{
		return $this->db
			->select('id, username, password, nama_lengkap')
			->get_where('users', array('username' => $username))
			->row();
	}

	public function perbarui_password_hash($id, $password_hash)
	{
		$this->db->where('id', $id);
		return $this->db->update('users', array('password' => $password_hash));
	}
}
