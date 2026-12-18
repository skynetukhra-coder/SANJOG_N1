<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Press_release extends MY_Controller {
	function __construct(){
		parent::__construct();
		if($this->session->userdata('language_id')){
			$this->language_id = $this->session->userdata('language_id');
		}else{
			$this->language_id = !empty($this->language_id) ? $this->language_id : 1;
		}
	}
	public function index(){
		$this->load->view('layout/header');
		$this->load->view('pages/press_release');
		$this->load->view('layout/footer');
	}

}// End of Class
