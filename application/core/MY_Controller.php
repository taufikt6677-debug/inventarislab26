<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	protected function cek_login()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect('Auth/login');
			exit;
		}
	}

	protected function redirect_sudah_login()
	{
		if ($this->session->userdata('logged_in')) {
			redirect('Dashboard');
			exit;
		}
	}
}
