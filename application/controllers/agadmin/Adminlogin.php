<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Adminlogin extends MY_Controller {

	/**
	 * Login Page for Administrator.
	 */
	function __construct() {
        parent::__construct();
        $this->load->model('user_model');	
		$this->load->helper('security');	
	}
	public function index(){
		if($this->session->userdata('admin_details')){
			redirect(ADMIN_BASE_URL.'dashboard');
		}
		$this->load->library('form_validation');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['errors'] = '';
		if($this->input->post()){
			$this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean');
			$this->form_validation->set_rules('password', 'Password', 'required',array('required' => 'You must provide a %s.') );
			if ($this->form_validation->run() == FALSE){
				$data['errors'] = validation_errors();
			}else{
				if(!verify_captcha($this->input->post('c_image',true))){
					$data['errors'] = 'Image code not matched!';
				}else{
					$username = $this->input->post('username',true);
					$rateKey = $this->rate_limiter->key('login_admin', $username);
					if (!$this->rate_limiter->is_allowed($rateKey)) {
						$lockoutSec = $this->rate_limiter->get_lockout_seconds($rateKey);
						$lockoutMin = max(1, ceil($lockoutSec / 60));
						$this->audit_model->log('LOGIN_BLOCKED', 'admin', $username, 'admin', null, 'BLOCKED', array('reason' => 'Rate limit exceeded', 'lockout_seconds' => $lockoutSec));
						$data['errors'] = "<p>Too many failed login attempts. Please wait {$lockoutMin} minute(s) before trying again.</p>";
					} else {
						// Check username
						$result = $this->user_model->getAdminByUsername($username);
						if(empty($result)){
							$this->rate_limiter->hit($rateKey);
							$this->audit_model->log('LOGIN_FAILED', 'admin', $username, 'admin', null, 'FAILURE', array('reason' => 'Username not found'));
							$data['errors'] = '<p>Username and password not matched</p>';
						}else{
							// check password
							$hash = $result['admin_password'];
							$password = (string)$this->input->post('password', FALSE);
							$is_matched = $this->user_model->checkPasswordHashMatched($password,$hash,$result['admin_id']);
							$status = strtolower($result['admin_status']);
							if(!$is_matched){
								$this->rate_limiter->hit($rateKey);
								$this->audit_model->log('LOGIN_FAILED', 'admin', $username, 'admin', null, 'FAILURE', array('reason' => 'Wrong password'));
								$data['errors'] = '<p>Username and password not matched</p>';
							}else if($status != 'active'){
								$this->audit_model->log('LOGIN_BLOCKED', 'admin', $username, 'admin', null, 'BLOCKED', array('reason' => 'Account inactive: '.$status));
								$data['errors'] = '<p>Your account is '.ucfirst($status).'</p>';
							}else{
								$this->rate_limiter->reset($rateKey);
								if (!empty($result['mfa_enabled']) && !empty($result['mfa_secret'])) {
									$this->session->set_userdata('admin_mfa_pending', array(
										'id'              => $result['admin_id'],
										'username'        => $username,
										'name'            => $result['admin_name'],
										'admin_type_id'   => $result['admin_type_id'],
										'admin_type_name' => $result['admin_type_name'],
										'expires_at'      => time() + 300,
									));
									$this->audit_model->log('LOGIN_MFA_CHALLENGE', 'admin', $username, 'admin', $result['admin_id'], 'SUCCESS');
									redirect(ADMIN_BASE_URL . 'mfa-verify');
									return;
								}
								$this->_complete_admin_login($result, $username);
								$this->session->set_flashdata('success','Successfully logged in.');
								redirect(ADMIN_BASE_URL.'dashboard');
							}
						}
					}
				}				
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('agadmin/layout/login_header');
		$this->load->view('agadmin/pages/login',$data);
		$this->load->view('agadmin/layout/login_footer');
	}
	public function forgotpassword(){
		if($this->session->userdata('admin_details')){
			redirect(ADMIN_BASE_URL.'dashboard');
		}
		$this->load->library('form_validation');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['errors'] = '';
		if($this->input->post()){
			$this->form_validation->set_rules('uname_or_email', 'Username or Email', 'trim|required|xss_clean');
			if ($this->form_validation->run() == FALSE){
				$data['errors'] = validation_errors();
			}
			else{
				if(!verify_captcha($this->input->post('c_image',true))){
					$data['errors'] = 'Image code not matched!';
				}
				else{
					$uname_or_email = $this->input->post('uname_or_email',true);
					$rateKey = $this->rate_limiter->key('forgot_admin', $uname_or_email);
					if (!$this->rate_limiter->is_allowed($rateKey, 3)) {
						$data['errors'] = '<p>Too many password reset requests. Please try again later.</p>';
					} else {
						$this->rate_limiter->hit($rateKey, 15);
						$result = $this->user_model->getAdminByUsernameOrEmail($uname_or_email);
						if(!empty($result) && strtolower((string)$result['admin_status']) === 'active' && !empty($result['admin_email'])){
							$new_password = $this->randomPassword(12);
							$new_password_hash = $this->user_model->generatePasswordHash($new_password);
							$message = 'Your temporary SANJOG Admin password is: ' . $new_password . '<br/>Please log in and change your password immediately.';
							$subject = "SANJOG Admin Password Reset";
							$to = $result['admin_email'];
							if (send_email($subject, $message, $to)) {
								$this->user_model->updateAdmin($result['admin_id'], array('admin_password' => $new_password_hash, 'login_token' => null));
								$this->audit_model->log('PASSWORD_RESET', 'admin', $result['admin_username'] ?? $result['admin_id'], 'admin', $result['admin_id'], 'SUCCESS');
							} else {
								$this->audit_model->log('PASSWORD_RESET_MAIL_FAIL', 'admin', $result['admin_username'] ?? $result['admin_id'], 'admin', $result['admin_id'], 'FAILURE');
							}
						}
						// Uniform non-enumerating response
						$this->session->set_flashdata('success','If the account is active and email is configured, password reset instructions have been sent.');
						redirect(ADMIN_BASE_URL);
					}
				}				
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('agadmin/layout/login_header');
		$this->load->view('agadmin/pages/forgotpassword',$data);
		$this->load->view('agadmin/layout/login_footer');
	}
	function randomPassword($length = 12) {
		$alphabet = '#abcdefghijklmnopqrstuvwxyz!ABCDEFGHIJKLMNOPQRSTUVWXYZ@1234567890$';
		$pass = array();
		$alphaLength = strlen($alphabet) - 1;
		for ($i = 0; $i < $length; $i++) {
			$n = random_int(0, $alphaLength);
			$pass[] = $alphabet[$n];
		}
		return implode($pass);
	}
	private function _complete_admin_login($result, $username = '') {
		$this->session->sess_regenerate(TRUE);
		$this->audit_model->log('LOGIN_SUCCESS', 'admin', $username !== '' ? $username : ($result['admin_username'] ?? $result['admin_id']), 'admin', $result['admin_id'] ?? null, 'SUCCESS');
		$admin_data = array(
			'id'              => $result['admin_id'],
			'name'            => $result['admin_name'],
			'admin_type_id'   => $result['admin_type_id'],
			'admin_type_name' => $result['admin_type_name'],
		);
		$this->session->set_userdata('admin_details', $admin_data);
		$this->session->set_userdata('admin_type', $admin_data['admin_type_name']);
		$this->user_model->updateAdminLogin($result['admin_id']);
		if (session_status() === PHP_SESSION_NONE) {
			@session_start();
		}
		$_SESSION['admin_logged_in'] = true;
		$_SESSION['admin_details'] = $this->session->userdata('admin_details');
		$_SESSION['admin_type'] = $admin_data['admin_type_name'];
	}
	public function mfa_verify() {
		if ($this->session->userdata('admin_details')) {
			redirect(ADMIN_BASE_URL . 'dashboard');
		}
		$pending = $this->session->userdata('admin_mfa_pending');
		if (empty($pending) || empty($pending['id']) || (!empty($pending['expires_at']) && $pending['expires_at'] < time())) {
			$this->session->unset_userdata('admin_mfa_pending');
			$this->session->set_flashdata('error', 'MFA verification session expired. Please log in again.');
			redirect(ADMIN_BASE_URL);
			return;
		}
		$data['csrf'] = array(
			'name' => $this->security->get_csrf_token_name(),
			'hash' => $this->security->get_csrf_hash(),
		);
		$data['errors'] = '';
		$data['pending_name'] = (string)($pending['name'] ?? $pending['username'] ?? 'Administrator');
		if ($this->input->post()) {
			$code = trim((string)$this->input->post('mfa_code', TRUE));
			$rateKey = $this->rate_limiter->key('mfa_admin', (string)$pending['id']);
			if (!$this->rate_limiter->is_allowed($rateKey, 5)) {
				$lockoutSec = $this->rate_limiter->get_lockout_seconds($rateKey);
				$lockoutMin = max(1, ceil($lockoutSec / 60));
				$data['errors'] = '<p>Too many invalid 2FA attempts. Please wait ' . $lockoutMin . ' minute(s).</p>';
			} else {
				$admin = $this->user_model->getAdminById($pending['id']);
				$verified = false;
				if (!empty($admin['mfa_secret']) && class_exists('TotpMfaService')) {
					$verified = TotpMfaService::verifyCode((string)$admin['mfa_secret'], $code, 1);
				}
				if (!$verified && !empty($admin['mfa_backup_codes'])) {
					$hashes = json_decode((string)$admin['mfa_backup_codes'], true);
					if (is_array($hashes)) {
						$normalizedBackup = strtoupper(preg_replace('/\s+/', '', $code));
						foreach ($hashes as $idx => $hash) {
							if (is_string($hash) && password_verify($normalizedBackup, $hash)) {
								$verified = true;
								unset($hashes[$idx]);
								$this->user_model->updateAdmin($admin['admin_id'], array('mfa_backup_codes' => json_encode(array_values($hashes))));
								break;
							}
						}
					}
				}
				if ($verified && !empty($admin) && strtolower((string)$admin['admin_status']) === 'active') {
					$this->rate_limiter->reset($rateKey);
					$this->session->unset_userdata('admin_mfa_pending');
					$this->_complete_admin_login($admin, (string)($pending['username'] ?? $admin['admin_username']));
					$this->session->set_flashdata('success', 'Successfully logged in with 2FA verification.');
					redirect(ADMIN_BASE_URL . 'dashboard');
					return;
				}
				$this->rate_limiter->hit($rateKey, 15);
				$this->audit_model->log('LOGIN_MFA_FAILED', 'admin', (string)($pending['username'] ?? $pending['id']), 'admin', $pending['id'], 'FAILURE');
				$data['errors'] = '<p>Invalid authenticator or backup code. Please try again.</p>';
			}
		}
		$this->load->view('agadmin/layout/login_header');
		$this->load->view('agadmin/pages/mfa_verify', $data);
		$this->load->view('agadmin/layout/login_footer');
	}
	public function logout(){
		$adminDetails = $this->session->userdata('admin_details');
		$admin_id = $adminDetails['id'] ?? null;
		$admin_label = $adminDetails['name'] ?? ($admin_id ?? 'admin');
		$this->audit_model->log('LOGOUT', 'admin', $admin_label, 'admin', $admin_id, 'SUCCESS');
		if ($admin_id) {
			$this->user_model->clearLoginToken($admin_id);
		}
		$this->session->unset_userdata(array('admin_details', 'admin_type', 'admin_mfa_pending'));
		if (session_status() === PHP_SESSION_NONE) {
			@session_start();
		}
		unset($_SESSION['admin_logged_in'], $_SESSION['admin_details'], $_SESSION['admin_type']);
		$this->session->sess_destroy();
		redirect(ADMIN_BASE_URL);
	}
} // End of Class