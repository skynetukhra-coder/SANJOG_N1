<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends MY_Controller {
	function __construct(){
		parent::__construct();
	}
	public function change_theam($theam = ''){
		if (!$this->_require_post_method()) {
			return;
		}
		$val = $this->input->post('theam', true);
		if ($val !== null && $val !== '') {
			$theam = $val;
		}
		if ($theam == 'black') {
			$this->session->set_userdata('site_theme', 'black');
		} else {
			$this->session->set_userdata('site_theme', 'blue');
		}
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => true,
				'site_theme' => $this->session->userdata('site_theme'),
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash(),
			)));
	}
	private function _parse_font_step($raw) {
		if ($raw === 'increase' || $raw === 'increse') {
			return 1;
		}
		if ($raw === 'decrease' || $raw === 'decrese') {
			return -1;
		}
		if (is_numeric($raw)) {
			return max(-3, min(3, (int) $raw));
		}
		return 0;
	}
	public function increase_font(){
		if (!$this->_require_post_method()) {
			return;
		}
		$postedStep = $this->input->post('step', true);
		$current = $this->_parse_font_step($this->session->userdata('set_font'));
		$next = ($postedStep !== null && $postedStep !== '' && is_numeric($postedStep))
			? max(-3, min(3, (int) $postedStep))
			: min(3, $current + 1);
		if ($next === 0) {
			$this->session->unset_userdata('set_font');
		} else {
			$this->session->set_userdata('set_font', (string) $next);
		}
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => true,
				'font_step' => $next,
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash(),
			)));
	}
	public function decrese_font(){
		if (!$this->_require_post_method()) {
			return;
		}
		$postedStep = $this->input->post('step', true);
		$current = $this->_parse_font_step($this->session->userdata('set_font'));
		$next = ($postedStep !== null && $postedStep !== '' && is_numeric($postedStep))
			? max(-3, min(3, (int) $postedStep))
			: max(-3, $current - 1);
		if ($next === 0) {
			$this->session->unset_userdata('set_font');
		} else {
			$this->session->set_userdata('set_font', (string) $next);
		}
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => true,
				'font_step' => $next,
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash(),
			)));
	}
	public function default_font(){
		if (!$this->_require_post_method()) {
			return;
		}
		$this->session->unset_userdata('set_font');
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => true,
				'font_step' => 0,
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash(),
			)));
	}
	public function regenerate_captcha(){
		$this->output->set_content_type('application/json');
		$captcha = get_captcha();
		$res = array(
					'success'	=> true,
					'image'		=> 'captcha/'.$captcha['filename']
				);
		return $this->output->set_output(json_encode($res));
	}
	public function resend_otp(){
		$this->output->set_content_type('application/json');
		if ($this->input->method() !== 'post') {
			return $this->output->set_status_header(405)
				->set_output(json_encode(array('success' => false, 'msg' => 'Method not allowed')));
		}
		if (!$this->session->has_userdata('o_t_p_resnd')) {
			return $this->output->set_output(json_encode(array(
				'success' => false,
				'msg' => 'No active OTP session',
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash()
			)));
		}

		$rateKey = $this->rate_limiter->key('resend_otp');
		if (!$this->rate_limiter->is_allowed($rateKey, 3)) {
			return $this->output->set_status_header(429)->set_output(json_encode(array(
				'success' => false,
				'msg' => 'Too many OTP resend attempts. Please wait before trying again.',
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash()
			)));
		}

		$lastSent = (int)$this->session->userdata('count_time');
		if ($lastSent > 0 && (time() - $lastSent) < 60) {
			$wait = 60 - (time() - $lastSent);
			return $this->output->set_output(json_encode(array(
				'success' => false,
				'msg' => "Please wait {$wait} seconds before requesting a new OTP.",
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash()
			)));
		}

		$this->rate_limiter->hit($rateKey, 10);
		$o_t_p_resnd = $this->session->userdata('o_t_p_resnd');
		$mobile = $o_t_p_resnd['mobile'] ?? '';
		$email  = $o_t_p_resnd['email'] ?? '';
		send_OTP($email, $mobile);
		$arr = array(
			'success' => true,
			'msg' => 'OTP successfully sent',
			'mint' => 2,
			'sec' => 0,
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		);
		return $this->output->set_output(json_encode($arr));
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
		} elseif ($this->session->userdata('subscribers_data')) {
			$userType = 'SUBSCRIBER';
			$userId = $this->session->userdata('subscribers_data');
		} elseif ($this->session->userdata('subs_login')) {
			$userType = 'SUBSCRIBER';
			$userId = $this->session->userdata('subs_login');
		} elseif ($this->session->userdata('pension_otp_verified') === TRUE && $this->session->userdata('pension_auth')) {
			$userType = 'PENSIONER';
			$userId = $this->session->userdata('pension_auth');
		}

		$adminWing = '';
		if ($userType === 'ADMIN') {
			$adminData = $this->session->userdata('admin_details');
			$adminWing = isset($adminData['admin_type_name']) ? (string)$adminData['admin_type_name'] : '';
		}
		$dismissed = $this->session->userdata('dismissed_notifications');
		if (!is_array($dismissed)) {
			$dismissed = array();
		}

		$notificationService = new NotificationService();
		$data = $notificationService->getNotifications($userType, $userId, array(
			'admin_wing' => $adminWing,
			'dismissed'  => $dismissed,
		));
		echo json_encode([
			'success'   => true,
			'data'      => $data,
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}

	/**
	 * Mark a portal notification (employee message, admin feedback, subscriber, or pensioner) as read
	 */
	public function mark_notification_read() {
		$this->output->set_content_type('application/json');
		if (!$this->_require_post_method()) {
			return;
		}
		$msgId = (int)$this->input->post('msg_id');
		$notifId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$this->input->post('notification_id', true));

		if ($this->session->userdata('emp_data') && $msgId > 0) {
			$empData = $this->session->userdata('emp_data');
			$userId = isset($empData['empid']) ? $empData['empid'] : '';
			$notificationService = new NotificationService();
			$notificationService->markMessageAsRead($msgId, $userId);
			echo json_encode([
				'success' => true,
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash()
			]);
			return;
		}
		$isAuthed = $this->session->userdata('emp_data')
			|| $this->session->userdata('admin_logged_in')
			|| $this->session->userdata('subscribers_data')
			|| $this->session->userdata('subs_login')
			|| ($this->session->userdata('pension_otp_verified') === TRUE && $this->session->userdata('pension_auth'));

		if ($isAuthed && $notifId !== '') {
			$dismissed = $this->session->userdata('dismissed_notifications');
			if (!is_array($dismissed)) {
				$dismissed = array();
			}
			if (!in_array($notifId, $dismissed, true)) {
				$dismissed[] = $notifId;
				$dismissed = array_slice($dismissed, -100);
				$this->session->set_userdata('dismissed_notifications', $dismissed);
			}
			echo json_encode([
				'success'   => true,
				'csrf_name' => $this->security->get_csrf_token_name(),
				'csrf_hash' => $this->security->get_csrf_hash()
			]);
			return;
		}
		echo json_encode([
			'success'   => false,
			'message'   => 'Unauthorized or invalid notification ID',
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		]);
	}

	/**
	 * SANJOG 2.0 Automated Self-Service Query Assistant Endpoint
	 */
	public function query_assistant() {
		$this->output->set_content_type('application/json');
		$this->_require_post_method();
		$this->load->library('rate_limiter');
		$rateKey = $this->rate_limiter->key('query_assistant', session_id() ?: null);
		if (!$this->rate_limiter->is_allowed($rateKey, 30)) {
			$retrySec = max(60, $this->rate_limiter->get_lockout_seconds($rateKey));
			return $this->output->set_status_header(429)
				->set_output(json_encode([
					'success'   => false,
					'reply'     => 'Too many AI assistant requests in a short window. Please retry after ' . ceil($retrySec / 60) . ' minute(s).',
					'csrf_name' => $this->security->get_csrf_token_name(),
					'csrf_hash' => $this->security->get_csrf_hash(),
				], JSON_UNESCAPED_UNICODE));
		}
		$this->rate_limiter->hit($rateKey, 15);

		$rawQuery = (string)$this->input->post('query');
		$query = trim($rawQuery);
		if ($query === '') {
			$query = 'MAIN_MENU';
		}

		$history = [];
		$rawHistory = $this->input->post('history', FALSE);
		if (is_string($rawHistory) && $rawHistory !== '') {
			$decodedHistory = json_decode($rawHistory, true);
			if (is_array($decodedHistory)) {
				$history = $decodedHistory;
			}
		} elseif (is_array($rawHistory)) {
			$history = $rawHistory;
		}

		$userType = 'GUEST';
		if ($this->session->userdata('emp_data')) {
			$userType = 'EMPLOYEE';
		} elseif ($this->session->userdata('subscribers_data') || $this->session->userdata('subs_login')) {
			$userType = 'SUBSCRIBER';
		} elseif ($this->session->userdata('pension_auth')) {
			$userType = 'PENSIONER';
		}

		$assistantService = new QueryAssistantService();
		$response = $assistantService->processQuery($query, $userType, $history);

		// Record query interaction in immutable audit log
		$empData = $this->session->userdata('emp_data');
		$subsData = $this->session->userdata('subscribers_data');
		$userId = 'guest';
		if ($empData) {
			$userId = isset($empData['empid']) ? $empData['empid'] : 'employee';
		} elseif ($subsData) {
			$userId = trim((string)($subsData['series'] ?? '') . '/' . (string)($subsData['ac_code'] ?? ''), '/');
			if ($userId === '') {
				$userId = (string)($subsData['subs_id'] ?? 'subscriber');
			}
		} elseif ($this->session->userdata('subs_login')) {
			$userId = $this->session->userdata('subs_login');
		} elseif ($this->session->userdata('pension_auth')) {
			$userId = (string)$this->session->userdata('pension_auth');
		}

		if (!class_exists('PiiRedactor')) {
			require_once APPPATH . 'services/PiiRedactor.php';
		}
		$redactedQuery = PiiRedactor::redact($query);

		$auditService = new AuditLogService();
		$auditService->log(
			$userId,
			$userType,
			'QUERY_ASSISTANT',
			'AI_ASSISTANT',
			null,
			[
				'query' => substr($redactedQuery['text'], 0, 150),
				'redacted_count' => $redactedQuery['redacted_count'],
				'type' => isset($response['type']) ? $response['type'] : 'answer',
				'wing' => isset($response['wing']) ? $response['wing'] : 'general',
				'ai_mode' => isset($response['ai_mode']) ? $response['ai_mode'] : 'local-rules'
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
			'rag_sources' => isset($response['rag_sources']) ? $response['rag_sources'] : [],
			'ai_mode' => isset($response['ai_mode']) ? $response['ai_mode'] : 'local-rules',
			'source' => isset($response['source']) ? $response['source'] : 'SANJOG Portal',
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
	}

	/**
	 * SANJOG 2.0 Assistant User Feedback Endpoint (Helpful / Not Helpful)
	 */
	public function assistant_feedback() {
		$this->output->set_content_type('application/json');
		if ($this->input->method() !== 'post') {
			return $this->output->set_status_header(405)
				->set_output(json_encode(['success' => false, 'message' => 'Method not allowed']));
		}
		$query = trim((string)$this->input->post('query'));
		$helpful = (int)$this->input->post('helpful');
		$source = trim((string)$this->input->post('source'));

		$userId = 'guest';
		$userType = 'GUEST';
		if ($this->session->userdata('emp_data')) {
			$emp = $this->session->userdata('emp_data');
			$userId = isset($emp['empid']) ? $emp['empid'] : 'employee';
			$userType = 'EMPLOYEE';
		} elseif ($this->session->userdata('subscribers_data')) {
			$subsData = $this->session->userdata('subscribers_data');
			$userId = trim((string)($subsData['series'] ?? '') . '/' . (string)($subsData['ac_code'] ?? ''), '/');
			if ($userId === '') {
				$userId = (string)($subsData['subs_id'] ?? 'subscriber');
			}
			$userType = 'SUBSCRIBER';
		} elseif ($this->session->userdata('subs_login')) {
			$userId = $this->session->userdata('subs_login');
			$userType = 'SUBSCRIBER';
		} elseif ($this->session->userdata('pension_auth')) {
			$userId = $this->session->userdata('pension_auth');
			$userType = 'PENSIONER';
		}

		if (!class_exists('PiiRedactor')) {
			require_once APPPATH . 'services/PiiRedactor.php';
		}
		$redactedFeedbackQuery = PiiRedactor::redact($query);

		$auditService = new AuditLogService();
		$auditService->log(
			$userId,
			$userType,
			'ASSISTANT_FEEDBACK',
			'AI_ASSISTANT',
			null,
			[
				'helpful' => $helpful === 1 ? 'YES' : 'NO',
				'query' => substr($redactedFeedbackQuery['text'], 0, 150),
				'source' => substr($source, 0, 100),
				'ip' => $this->input->ip_address(),
				'timestamp' => date('Y-m-d H:i:s')
			]
		);

		echo json_encode([
			'success' => true,
			'message' => 'Thank you for your feedback! It helps us improve official assistance.',
			'csrf_name' => $this->security->get_csrf_token_name(),
			'csrf_hash' => $this->security->get_csrf_hash()
		], JSON_UNESCAPED_UNICODE);
	}
} // End of Class
