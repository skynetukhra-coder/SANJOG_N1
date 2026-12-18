<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Profile extends MY_Controller {

	function __construct() {
        parent::__construct();
        $this->load->model('user_model');	
		$this->load->helper('security');	
	}
	public function index(){
		if(!$this->session->has_userdata('admin_details')){
			redirect(ADMIN_BASE_URL);
		}
		$this->load->library('form_validation');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['errors'] = '';
		$admin_details  = $this->session->userdata('admin_details');
		$id = $admin_details['id'];
		$data['row'] = $this->user_model->getAdminById($id);
		if($this->input->post()){
			$this->form_validation->set_rules('name', 'Name', 'trim|xss_clean|required|max_length[100]|regex_match[/^[a-zA-Z. ]+$/]',array('regex_match' => '%s has disallowed charecter.'));
			$this->form_validation->set_rules('email', 'Email', 'trim|xss_clean|required|valid_email|callback_member_email_check',array('required' => 'You must provide a %s.'));
			if ($this->form_validation->run() == FALSE){
				$this->session->set_flashdata('error',validation_errors());
			}else{
				// Add records
				$update = array(
							'admin_name'		=> $this->input->post('name',true),
							'admin_email'		=> $this->input->post('email',true),
				);
				
				if(!empty($id)){
					$result = $this->user_model->updateAdmin($id,$update);
					$admin_data = array(
								'id'	=> $data['row']['admin_id'],
								'name'	=> $this->input->post('name',true),
								'admin_type_id'		=> $data['row']['admin_type_id'],
								'admin_type_name'	=> $data['row']['admin_type_name'],
								'login_token'		=> $admin_details['login_token'] ?? ($data['row']['login_token'] ?? null),
					);
					$this->session->set_userdata('admin_details',$admin_data);
					$this->session->set_flashdata('success','Successfully updated.');
				}
			}
		}
		if (empty($data['row']['mfa_enabled']) && class_exists('TotpMfaService')) {
			$setupSecret = (string)$this->session->userdata('admin_mfa_setup_secret');
			if ($setupSecret === '') {
				$setupSecret = TotpMfaService::generateSecret(32);
				$this->session->set_userdata('admin_mfa_setup_secret', $setupSecret);
			}
			$accountLabel = (string)($data['row']['admin_username'] ?? $data['row']['admin_email'] ?? ('admin_' . $id));
			$uri = TotpMfaService::getProvisioningUri($accountLabel, $setupSecret);
			$data['mfa_setup_secret'] = $setupSecret;
			$data['mfa_provisioning_uri'] = $uri;
			try {
				$this->load->library('ci_qrcode');
				$pngBytes = QRcode::png($uri, false, 'M', 4, 2);
				$data['mfa_qr_data_uri'] = 'data:image/png;base64,' . base64_encode($pngBytes);
			} catch (\Throwable $e) {
				$data['mfa_qr_data_uri'] = '';
			}
		}
		$this->load->view('agadmin/layout/header');
		$this->load->view('agadmin/pages/profile',$data);
		$this->load->view('agadmin/layout/footer');
	}
	public function enable_mfa(){
		if(!$this->session->has_userdata('admin_details')){
			redirect(ADMIN_BASE_URL);
		}
		$this->_require_post_method();
		$admin_details = $this->session->userdata('admin_details');
		$id = $admin_details['id'];
		$secret = (string)$this->session->userdata('admin_mfa_setup_secret');
		$code = trim((string)$this->input->post('totp_code', TRUE));
		if ($secret === '' || !class_exists('TotpMfaService') || !TotpMfaService::verifyCode($secret, $code, 1)) {
			$this->session->set_flashdata('error', 'Invalid 6-digit authenticator verification code.');
			redirect(ADMIN_BASE_URL . 'profile');
			return;
		}
		$plainCodes = array();
		$hashedCodes = array();
		for ($i = 0; $i < 8; $i++) {
			$plain = strtoupper(bin2hex(random_bytes(4)));
			$plainCodes[] = $plain;
			$hashedCodes[] = password_hash($plain, PASSWORD_DEFAULT);
		}
		$this->user_model->updateAdmin($id, array(
			'mfa_enabled'      => 1,
			'mfa_secret'       => $secret,
			'mfa_backup_codes' => json_encode($hashedCodes),
		));
		$this->session->unset_userdata('admin_mfa_setup_secret');
		$this->session->set_flashdata('mfa_backup_codes', $plainCodes);
		$this->audit_model->log('MFA_ENABLED', 'admin', $admin_details['name'] ?? $id, 'admin', $id, 'SUCCESS');
		$this->session->set_flashdata('success', 'Two-Factor Authentication (TOTP MFA) is now enabled. Save your backup codes immediately.');
		redirect(ADMIN_BASE_URL . 'profile');
	}
	public function disable_mfa(){
		if(!$this->session->has_userdata('admin_details')){
			redirect(ADMIN_BASE_URL);
		}
		$this->_require_post_method();
		$admin_details = $this->session->userdata('admin_details');
		$id = $admin_details['id'];
		$row = $this->user_model->getAdminById($id);
		$currentPass = (string)$this->input->post('current_password', FALSE);
		if ($currentPass === '' || !$this->user_model->checkPasswordHashMatched($currentPass, (string)($row['admin_password'] ?? ''), $id)) {
			$this->session->set_flashdata('error', 'Valid current password is required to disable 2FA.');
			redirect(ADMIN_BASE_URL . 'profile');
			return;
		}
		$this->user_model->updateAdmin($id, array(
			'mfa_enabled'      => 0,
			'mfa_secret'       => null,
			'mfa_backup_codes' => null,
		));
		$this->session->unset_userdata('admin_mfa_setup_secret');
		$this->audit_model->log('MFA_DISABLED', 'admin', $admin_details['name'] ?? $id, 'admin', $id, 'SUCCESS');
		$this->session->set_flashdata('success', 'Two-Factor Authentication has been disabled.');
		redirect(ADMIN_BASE_URL . 'profile');
	}
	public function change_password(){
		if(!$this->session->has_userdata('admin_details')){
			redirect(ADMIN_BASE_URL);
		}
		$this->load->library('form_validation');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['errors'] = '';
		$admin_details  = $this->session->userdata('admin_details');
		$id = $admin_details['id'];
		$data['row'] = $this->user_model->getAdminById($id);
		if($this->input->post()){
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[30]',array('required' => 'You must provide a %s.'));
			$this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
			if ($this->form_validation->run() == FALSE){
				$this->session->set_flashdata('error',validation_errors());
			}else{
				$oldPass = (string)$this->input->post('old_password', FALSE);
				$rawPass = (string)$this->input->post('password', FALSE);
				if ($oldPass === '' || !$this->user_model->checkPasswordHashMatched($oldPass, (string)($data['row']['admin_password'] ?? ''), $id)) {
					$this->audit_model->log('PASSWORD_CHANGE_FAILED', 'admin', $admin_details['name'] ?? $id, 'admin', $id, 'FAILURE', array('reason' => 'Invalid current password'));
					$this->session->set_flashdata('error', 'Current password is required and must match.');
					redirect(ADMIN_BASE_URL . 'profile/change_password');
					return;
				}
				$passErr = validate_PASS($rawPass);
				if ($passErr !== '') {
					$this->session->set_flashdata('error', $passErr);
				} else if (!empty($id)) {
					$password = $this->user_model->generatePasswordHash($rawPass);
					$update['admin_password'] = $password;
					$this->user_model->updateAdmin($id,$update);
					$this->audit_model->log('PASSWORD_CHANGE', 'admin', $admin_details['name'] ?? $id, 'admin', $id, 'SUCCESS');
					$this->session->set_flashdata('success','Successfully updated.');
				}
			}
		}
		$this->load->view('agadmin/layout/header');
		$this->load->view('agadmin/pages/change_password',$data);
		$this->load->view('agadmin/layout/footer');
	}
	function member_email_check($str){
		$admin_details  = $this->session->userdata('admin_details');
		$id = $admin_details['id'];
		if($id){ // edit
			$res = $this->db->where('record_type','ADMIN')->where('admin_email',$str)->where('COALESCE(legacy_id, id) !=', (int)$id, false)->get('admin_users');
			if($res->num_rows() > 0){
			 	$this->form_validation->set_message('member_email_check', $str.' already exists! use another.');
          		return FALSE;
			}else{
				return true;
			}
		}else{
			$res = $this->db->get_where('admin_users',array('record_type'=>'ADMIN','admin_email'=>$str));
			if($res->num_rows() > 0){
			 	$this->form_validation->set_message('member_email_check', $str.' already exists! use another.');
          		return FALSE;
			}else{
				return true;
			}
		}
		
	}
} // End of Class
