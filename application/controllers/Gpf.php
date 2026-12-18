<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gpf extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('gpf_model');
		if($this->session->userdata('language_id')){
			$this->language_id = $this->session->userdata('language_id');
		}else{
			$this->language_id = !empty($this->language_id) ? $this->language_id : 1;
		}
		
	}
	public function login(){
		if($this->session->userdata('subscribers_data')){
			//redirect('subs/dashboard');
		}
		$this->load->view('layout/header');
		$this->load->view('pages/gpf/login');
		$this->load->view('layout/footer');
	}
	public function final_payment_cases(){
		$this->load->helper('security');
		$this->load->library('Rate_limiter');
		$this->load->model('audit_model');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['row'] = array();
		$data['error'] = '';
		$data['gpf_ac_no'] = '';
		$subs = $this->session->userdata('subscribers_data');
		$data['is_authenticated_subscriber'] = !empty($subs);
		if ($this->input->post()) {
			$ip = $this->input->ip_address();
			if (!$data['is_authenticated_subscriber'] && !$this->rate_limiter->is_allowed('gpf_final_payment_lookup', $ip, 10, 300)) {
				$data['error'] = 'Too many lookup requests. Please wait a few minutes and try again.';
			} else {
				if (!$data['is_authenticated_subscriber']) {
					$this->rate_limiter->hit('gpf_final_payment_lookup', $ip, 300);
				}
				$this->form_validation->set_rules('gpf_ac_no', 'GPF A/c Number', 'trim|required|max_length[40]|xss_clean');
				if (!$data['is_authenticated_subscriber']) {
					$this->form_validation->set_rules('c_image', 'Image Code', 'trim|required|xss_clean', array('required' => 'Please write image code'));
				}
				if ($this->form_validation->run() == FALSE) {
					$data['error'] = validation_errors();
				} elseif (!$data['is_authenticated_subscriber'] && !verify_captcha($this->input->post('c_image'))) {
					$data['error'] = $this->lang->line('image_code_not_matched');
				} else {
					$ac_no = strtoupper(trim((string) $this->input->post('gpf_ac_no', true)));
					$data['gpf_ac_no'] = $ac_no;
					$row = $this->gpf_model->search_user_case_status($ac_no);
					if (!empty($row) && !$data['is_authenticated_subscriber']) {
						// Mask personal name for unauthenticated status checks while keeping case status readable.
						$parts = preg_split('/\s+/', trim((string) $row['subs_name']));
						$masked = array();
						foreach ($parts as $p) {
							$len = strlen($p);
							$masked[] = $len <= 2 ? str_repeat('*', $len) : substr($p, 0, 1) . str_repeat('*', max(1, $len - 2)) . substr($p, -1);
						}
						$row['subs_name'] = implode(' ', $masked);
					}
					$data['row'] = $row;
					$actor = !empty($subs['subs_id']) ? (string) $subs['subs_id'] : 'PUBLIC';
					$this->audit_model->log('GPF_FINAL_PAYMENT_LOOKUP', $actor, 'GPF', 'gpf_final_payment', $ac_no);
				}
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('layout/header');
		$this->load->view('pages/gpf/final_payment_cases',$data);
		$this->load->view('layout/footer');
	}
	
}// End of Class
