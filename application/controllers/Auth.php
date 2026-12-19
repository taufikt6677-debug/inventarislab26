<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('M_user');
		$this->load->library('form_validation');
	}

	public function login()
	{
		$this->redirect_sudah_login();
		$this->load->view('auth/v_login');
	}

	public function proses_login()
	{
		$this->redirect_sudah_login();

		if ($this->input->method() !== 'post') {
			show_404();
		}

		$this->form_validation->set_rules(
			'username',
			'Username',
			'required|trim|max_length[50]'
		);
		$this->form_validation->set_rules(
			'password',
			'Password',
			'required|max_length[255]'
		);

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Username dan password wajib diisi.');
			redirect('Auth/login');
		}

		$username = $this->input->post('username', TRUE);
		$password = $this->input->post('password');
		$user = $this->M_user->cari_by_username($username);

		if (!$user) {
			$this->session->set_flashdata('error', 'Username atau password salah.');
			redirect('Auth/login');
		}

		$password_valid = FALSE;
		if (substr((string) $user->password, 0, 4) === '$2y$'
			|| substr((string) $user->password, 0, 4) === '$2b$'
			|| substr((string) $user->password, 0, 4) === '$2a$') {
			$password_valid = password_verify($password, $user->password);
		} else {
			$password_valid = hash_equals((string) $user->password, $password);
		}

		if (!$password_valid) {
			$this->session->set_flashdata('error', 'Username atau password salah.');
			redirect('Auth/login');
		}

		if (substr((string) $user->password, 0, 4) !== '$2y$'
			&& substr((string) $user->password, 0, 4) !== '$2b$'
			&& substr((string) $user->password, 0, 4) !== '$2a$') {
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$this->M_user->perbarui_password_hash($user->id, $hash);
		}

		$this->session->sess_regenerate(TRUE);
		$this->session->set_userdata(array(
			'id' => (int) $user->id,
			'username' => $user->username,
			'nama_lengkap' => $user->nama_lengkap,
			'logged_in' => TRUE
		));

		redirect('Dashboard');
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('Auth/login');
	}
}
