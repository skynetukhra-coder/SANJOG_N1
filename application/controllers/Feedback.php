<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback extends MY_Controller {
	public function index(){
		$this->load->helper('security');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['error'] = '';
		
		$data['user'] = array();
		if($this->input->get('ref') && $this->input->get('ref')=='remove'){
			$this->session->unset_userdata('user_details_for_feedback');
		}
		if($this->session->has_userdata('user_details_for_feedback')){
			$data['user'] = $this->session->userdata('user_details_for_feedback');
		}
		if($this->input->post()){
			$this->load->library('Rate_limiter');
			$rateKey = $this->rate_limiter->key('feedback_submit', $this->input->ip_address());
			if (!$this->rate_limiter->is_allowed($rateKey, 5, 600)) {
				$data['error'] = 'Too many feedback submissions. Please wait a few minutes before submitting again.';
			} else {
				$this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[100]|xss_clean');
				$this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|max_length[15]|xss_clean');
				$this->form_validation->set_rules('feed', 'Feedback', 'trim|required|max_length[500]|xss_clean');
				$this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean',array('required'=> 'Please write image code'));
				if ($this->form_validation->run() == FALSE){
				   $data['error'] = validation_errors();
				}else{
					if(!verify_captcha($this->input->post('c_image',true))){
						$data['error'] = $this->lang->line('image_code_not_matched');
					}else{
						$this->rate_limiter->hit($rateKey, 600);
						$this->session->unset_userdata('user_details_for_feedback');
						$is_sebmited = $this->common_model->submit_feedback();
						if($is_sebmited){
							$this->audit_model->log('FEEDBACK_SUBMIT', 'public', $this->input->post('mobile', true), 'citizen', null, 'SUCCESS');
							$this->session->set_flashdata('success',$this->lang->line('thank_you_for_feedback'));
						}else{
							$this->session->set_flashdata('error',$this->lang->line('feedback_already_given_err'));
						}
						redirect('feedback'); 
					}
				}
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('layout/header');
		$this->load->view('pages/feedback',$data);
		$this->load->view('layout/footer');
	}
}
