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
								$this->session->sess_regenerate(TRUE);
								$this->audit_model->log('LOGIN_SUCCESS', 'admin', $username, 'admin', null, 'SUCCESS');
								// Store Admin user data
								$admin_data = array(
												'id'	=> $result['admin_id'],
												'name'	=> $result['admin_name'],
												'admin_type_id'		=> $result['admin_type_id'],
												'admin_type_name'	=> $result['admin_type_name'],
								);
								$this->session->set_userdata('admin_details',$admin_data);
								$this->session->set_userdata('admin_type',$admin_data['admin_type_name']);
								$this->user_model->updateAdminLogin($result['admin_id']);
								if (session_status() === PHP_SESSION_NONE) {
									@session_start();
								}
								$_SESSION['admin_logged_in'] = true;
								$_SESSION['admin_details'] = $this->session->userdata('admin_details');
								$_SESSION['admin_type'] = $admin_data['admin_type_name'];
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
	public function logout(){
		$adminDetails = $this->session->userdata('admin_details');
		$admin_id = $adminDetails['id'] ?? null;
		$admin_label = $adminDetails['name'] ?? ($admin_id ?? 'admin');
		$this->audit_model->log('LOGOUT', 'admin', $admin_label, 'admin', $admin_id, 'SUCCESS');
		if ($admin_id) {
			$this->user_model->clearLoginToken($admin_id);
		}
		$this->session->unset_userdata(array('admin_details', 'admin_type'));
		if (session_status() === PHP_SESSION_NONE) {
			@session_start();
		}
		unset($_SESSION['admin_logged_in'], $_SESSION['admin_details'], $_SESSION['admin_type']);
		$this->session->sess_destroy();
		redirect(ADMIN_BASE_URL);
	}
} // End of Class