<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pensioners_copy_download extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('pension_model');
		if($this->session->userdata('language_id')){
			$this->language_id = $this->session->userdata('language_id');
		}else{
			$this->language_id = !empty($this->language_id) ? $this->language_id : 1;
		}
	}

	private function _require_verified_pensioner(){
		if (!$this->session->has_userdata('pension_auth') || $this->session->userdata('pension_otp_verified') !== TRUE) {
			redirect('pension/auth');
		}
	}

	public function index(){
		$this->_require_verified_pensioner();
		redirect('pension/pensioners_copy_download');
	}
	
	public function ppo(){
		$this->_require_verified_pensioner();
		redirect('pension/ppo_pdf');
	}
	public function fppo(){
		$this->_require_verified_pensioner();
		redirect('pension/fppo_pdf');
	}
}// End of Class
