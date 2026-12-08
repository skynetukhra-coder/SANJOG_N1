<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	public function change_theam($theam){
		if($theam == 'black'){
			$this->session->set_userdata('site_theme','black');
		}else{
			$this->session->set_userdata('site_theme','blue');
		}
	}
	public function increase_font(){
		$this->session->set_userdata('set_font','increase');
	}
	public function decrese_font(){
		$this->session->set_userdata('set_font','decrese');
	}
	public function default_font(){
		$this->session->unset_userdata('set_font');
	}
	public function regenerate_captcha(){
		$captcha = get_captcha();
		$res = array(
					'success'	=> true,
					'image'		=> 'captcha/'.$captcha['filename']
				);
		echo json_encode($res);
	}
	public function resend_otp(){
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		if($this->session->has_userdata('o_t_p_resnd')){
			$o_t_p_resnd = $this->session->userdata('o_t_p_resnd');
			$mobile = $o_t_p_resnd['mobile'];
			$email  = $o_t_p_resnd['email'];
			send_OTP($email,$mobile);
			$otp_time =  $this->session->userdata('count_time');
			$now = time();
			$seconds = $now - $otp_time;
			$min = intval($seconds / 60);
			$sec = ($seconds - (($min) * 60));
			$remaining_min = (2 - $min) >= 0 ? (2 - $min): 0;
			$remaining_sec = (60 - $sec) >= 0 ? (60 - $sec): 0;
			
			$arr = array('success'=>true,'msg'=>'OTP successfully send','mint'=>$remaining_min,'sec'=>$remaining_sec);
			echo json_encode($arr);
			exit;
		}	
		$arr = array('success'=>false,'msg'=>'OTP not send');
		echo json_encode($arr);	
	}

	/**
	 * SANJOG 2.0 In-App Notification Aggregator Endpoint
	 */
	public function get_notifications() {
		$this->output->set_content_type('application/json');
		$userType = 'GUEST';
		$userId = null;

		if ($this->session->userdata('emp_data')) {
			$userType = 'EMPLOYEE';
			$empData = $this->session->userdata('emp_data');
			$userId = isset($empData['empid']) ? $empData['empid'] : null;
		} elseif ($this->session->userdata('admin_logged_in')) {
			$userType = 'ADMIN';
			$adminData = $this->session->userdata('admin_details');
			$userId = isset($adminData['id']) ? $adminData['id'] : 'admin';
		} elseif ($this->session->userdata('subs_login')) {
			$userType = 'SUBSCRIBER';
			$userId = $this->session->userdata('subs_login');
		}

		$notificationService = new NotificationService();
		$data = $notificationService->getNotifications($userType, $userId);
		echo json_encode(['success' => true, 'data' => $data]);
	}

	/**
	 * Mark an employee message notification as read
	 */
	public function mark_notification_read() {
		$this->output->set_content_type('application/json');
		$msgId = (int)($this->input->post('msg_id') ?: $this->input->get('msg_id'));

		if ($this->session->userdata('emp_data') && $msgId > 0) {
			$empData = $this->session->userdata('emp_data');
			$userId = isset($empData['empid']) ? $empData['empid'] : '';
			$notificationService = new NotificationService();
			$notificationService->markMessageAsRead($msgId, $userId);
			echo json_encode(['success' => true]);
			return;
		}
		echo json_encode(['success' => false, 'message' => 'Unauthorized or invalid message ID']);
	}

	/**
	 * SANJOG 2.0 Automated Self-Service Query Assistant Endpoint
	 */
	public function query_assistant() {
		$this->output->set_content_type('application/json');
		$rawQuery = (string)($this->input->post('query') !== null ? $this->input->post('query') : $this->input->get('query'));
		$query = trim($rawQuery);
		if ($query === '') {
			$query = 'MAIN_MENU';
		}

		$userType = 'GUEST';
		if ($this->session->userdata('emp_data')) {
			$userType = 'EMPLOYEE';
		} elseif ($this->session->userdata('subs_login')) {
			$userType = 'SUBSCRIBER';
		} elseif ($this->session->userdata('pension_auth')) {
			$userType = 'PENSIONER';
		}

		$assistantService = new QueryAssistantService();
		$response = $assistantService->processQuery($query, $userType);

		// Record query interaction in immutable audit log
		$empData = $this->session->userdata('emp_data');
		$userId = 'guest';
		if ($empData) {
			$userId = isset($empData['empid']) ? $empData['empid'] : 'employee';
		} elseif ($this->session->userdata('subs_login')) {
			$userId = $this->session->userdata('subs_login');
		}

		$auditService = new AuditLogService();
		$auditService->log(
			$userId,
			$userType,
			'QUERY_ASSISTANT',
			'AI_ASSISTANT',
			null,
			[
				'query' => substr($query, 0, 150),
				'type' => isset($response['type']) ? $response['type'] : 'answer',
				'wing' => isset($response['wing']) ? $response['wing'] : 'general'
			]
		);

		echo json_encode([
			'success' => true,
			'reply' => $response['reply'],
			'type' => isset($response['type']) ? $response['type'] : 'answer',
			'wing' => isset($response['wing']) ? $response['wing'] : null,
			'menu_title' => isset($response['menu_title']) ? $response['menu_title'] : null,
			'menu_items' => isset($response['menu_items']) ? $response['menu_items'] : [],
			'action_links' => isset($response['action_links']) ? $response['action_links'] : [],
			'suggestions' => isset($response['suggestions']) ? $response['suggestions'] : [],
			'source' => isset($response['source']) ? $response['source'] : 'SANJOG Portal'
		], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
	}

	/**
	 * SANJOG 2.0 Assistant User Feedback Endpoint (Helpful / Not Helpful)
	 */
	public function assistant_feedback() {
		$this->output->set_content_type('application/json');
		$query = trim((string)$this->input->post('query'));
		$helpful = (int)$this->input->post('helpful');
		$source = trim((string)$this->input->post('source'));

		$userId = 'guest';
		$userType = 'GUEST';
		if ($this->session->userdata('emp_data')) {
			$emp = $this->session->userdata('emp_data');
			$userId = isset($emp['empid']) ? $emp['empid'] : 'employee';
			$userType = 'EMPLOYEE';
		} elseif ($this->session->userdata('subs_login')) {
			$userId = $this->session->userdata('subs_login');
			$userType = 'SUBSCRIBER';
		} elseif ($this->session->userdata('pension_auth')) {
			$userId = $this->session->userdata('pension_auth');
			$userType = 'PENSIONER';
		}

		$auditService = new AuditLogService();
		$auditService->log(
			$userId,
			$userType,
			'ASSISTANT_FEEDBACK',
			'AI_ASSISTANT',
			null,
			[
				'helpful' => $helpful === 1 ? 'YES' : 'NO',
				'query' => substr($query, 0, 150),
				'source' => substr($source, 0, 100),
				'ip' => $this->input->ip_address(),
				'timestamp' => date('Y-m-d H:i:s')
			]
		);

		echo json_encode([
			'success' => true,
			'message' => 'Thank you for your feedback! It helps us improve official assistance.'
		], JSON_UNESCAPED_UNICODE);
	}
} // End of Class
