<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

	function __construct() {
		parent::__construct();
		if (!$this->session->userdata('admin_details')) {
			redirect(ADMIN_BASE_URL.'adminlogin');
		}
		$admin = $this->session->userdata('admin_details');
		if (empty($admin['admin_type_name']) || strtolower($admin['admin_type_name']) !== 'superadmin') {
			show_error('Unauthorized access.', 403);
		}
	}

	public function index()
	{
		$this->load->view('admin');
	}
}
