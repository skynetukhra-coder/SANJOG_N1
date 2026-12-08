<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if (! function_exists('get_date')){
    function get_date($date = '') {
		if(trim($date) != '' && $date != '0000-00-00' && $date != '0000-00-00 00:00:00' && $date != null){
			return date(DATE_FORMAT,strtotime($date));
		}
		return '' ;
    }   
}
if (! function_exists('get_datepicker_date')){
    function get_datepicker_date($date = '') {
		if(trim($date) && $date != '0000-00-00' && $date != '0000-00-00 00:00:00' && $date != null){
			return date('d-m-Y',strtotime($date));
		}
		return '00-00-0000' ;
    }   
}
if (! function_exists('get_display_date')){
    function get_display_date($date = '') {
		if(trim($date) && $date != '0000-00-00' && $date != '0000-00-00 00:00:00' && $date != null){
			return date('d-m-Y',strtotime($date));
		}
		return '00/00/0000' ;
    }   
}
if (! function_exists('getAge')){
	function getAge($dob){ 
/*		$asOnDate = date('Y-m-d');         
		$birthdate = new DateTime(date("Y-m-d",  strtotime($dob)));
		$today= new DateTime(date("Y-m-d",  strtotime($asOnDate)));           
		$age = $birthdate->diff($today)->y;
		return $age;
*/
		$ageY = intval(date('Y', time() - strtotime($dob))) - 1970;
		return ( $ageY.' Years ');
		
	}
}
if (! function_exists('getAgeFull')){
	function getAgeFull($dob){ 
	$tz = new DateTimeZone('Asia/Kolkata');
	$ts = strtotime((string)$dob);
	if ($ts === false) { return '0 Years 0 Months 0 Days'; }
	$y = date('Y', $ts);
	$m = date('m', $ts);
	$d = date('d', $ts);
	$now = new DateTimeImmutable('now', $tz);
	
	$ageY = (int)$now->format('Y') - intval($y);
	$ageM = (int)$now->format('n') - intval($m);
	$ageD = (int)$now->format('j') - intval($d);

	if ($ageD < 0){
		$ageD += (int)$now->format('t');
		$ageM--;
		}
	if ($ageM < 0){
		$ageM+=12;
		$ageY--;
		}
	if ($ageY < 0){ $ageD = $ageM = $ageY = -1; }
	return ( $ageY.' Years '.$ageM.' Months '.$ageD.' Days');
	}
}
if (! function_exists('getAgeOn')){
	function getAgeOn($dob,$as_on){ 
	$tsDob = strtotime((string)$dob);
	$tsAsOn = strtotime((string)$as_on);
	if ($tsDob === false || $tsAsOn === false) { return '0 Years 0 Months 0 Days'; }
	$y = date('Y', $tsDob);
	$m = date('m', $tsDob);
	$d = date('d', $tsDob);
	
	$Yr = date('Y', $tsAsOn);
	$Mth = date('m', $tsAsOn);
	$dy = date('d', $tsAsOn);
	
	$ageY = $Yr-intval($y);
	$ageM = $Mth-intval($m);
	$ageD = $dy-intval($d);

	if ($ageD < 0){
		$ageD += (int)date('t', $tsAsOn);
		$ageM--;
		}
	if ($ageM < 0){
		$ageM+=12;
		$ageY--;
		}
	if ($ageY < 0){ $ageD = $ageM = $ageY = -1; }
	return ( $ageY.' Years '.$ageM.' Months '.$ageD.' Days');
	}
}
if (! function_exists('getTotalService')){
	function getTotalService($dor, $doapp){ 
	$tsDor = strtotime((string)$dor);
	$tsDoapp = strtotime((string)$doapp);
	if ($tsDor === false || $tsDoapp === false) { return '0 Years 0 Months 0 Days'; }
	$y = date('Y', $tsDor);
	$m = date('m', $tsDor);
	$d = date('d', $tsDor);
	
	$Yr = date('Y', $tsDoapp);
	$Mth = date('m', $tsDoapp);
	$Dy = date('d', $tsDoapp);
	
	$ageY = $y-intval($Yr);
	$ageM = $m-intval($Mth);
	$ageD = $d-intval($Dy);

	if ($ageD < 0){
		$ageD += (int)date('t', $tsDor);
		$ageM--;
		}
	if ($ageM < 0){
		$ageM+=12;
		$ageY--;
		}
	if ($ageY < 0){ $ageD = $ageM = $ageY = -1; }
	return ( $ageY.' Years '.$ageM.' Months '.$ageD.' Days');
	}
}
if (! function_exists('getServiceLeft')){
	function getServiceLeft($dor){ 
	$tz = new DateTimeZone('Asia/Kolkata');
	$tsDor = strtotime((string)$dor);
	if ($tsDor === false) { return '0 Years 0 Months 0 Days'; }
	$y = date('Y', $tsDor);
	$m = date('m', $tsDor);
	$d = date('d', $tsDor);
	$now = new DateTimeImmutable('now', $tz);
	
	$Yr = $now->format('Y');
	$Mth = $now->format('m');
	$Dy = $now->format('j');
	
	$ageY = $y-intval($Yr);
	$ageM = $m-intval($Mth);
	$ageD = $d-intval($Dy);

	if ($ageD < 0){
		$ageD += (int)$now->format('t');
		$ageM--;
		}
	if ($ageM < 0){
		$ageM+=12;
		$ageY--;
		}
	if ($ageY < 0){ $ageD = $ageM = $ageY = -1; }
	return ( $ageY.' Years '.$ageM.' Months '.$ageD.' Days');
	}
}
if (! function_exists('get_captcha')){
	function get_captcha() {
			$CI =& get_instance(); 
			$CI->load->helper('captcha');
			$cap_config = array(
					'word'          => '',
					'img_path'      => './captcha/',
					'img_url'       => SITE_BASE_URL.'/captcha/',
					'font_path'     => FCPATH. '/captcha/fonts/texb.ttf',
					'img_width'     => '200',
					'img_height'    => 50,
					'expiration'    => 3600,
					'word_length'   => 5,
					//'font_size'     => 20,
					'img_id'        => 'capId',
					'pool'          => '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ',
			
					// White background and border, black text and red grid
					'colors'        => array(
							'background' => array(255, 255, 255),
							'border' => array(255, 255, 255),
							'text' => array(0, 0, 0),
							'grid' => array(255, 40, 40)
					)
			);
			$captcha = create_captcha($cap_config);
			$CI->session->set_userdata('cap_data',$captcha['word']);
			return $captcha;
		} 
}	
if (! function_exists('get_total_visitor')){
	function get_total_visitor() {
		$CI =& get_instance();
		try {
			if (!empty($_SERVER['REMOTE_ADDR'])) {
				$ip = $_SERVER['REMOTE_ADDR'];
				$res = $CI->db->select('visitor_ip')->from('visitor_tracker')->where('visitor_ip', $ip)->limit(1)->get();
				if ($res && $res->num_rows() == 0) {
					$CI->db->insert('visitor_tracker', array('visitor_ip' => $ip, 'last_visit' => date('Y-m-d H:i:s')));
				}
			}
			$count = $CI->db->count_all('visitor_tracker');
			return number_format($count > 0 ? $count : 618262);
		} catch (Exception $e) {
			return '618,262';
		}
	} 
}
if (! function_exists('get_last_updated')){
	function get_last_updated() {
		$CI =& get_instance(); 
		$res = $CI->db->select('max(admin_login_time) as last_update')->from('admin')->get()->row();
		if(empty($res)){
			return '';
		}
		return date('d-m-Y',strtotime($res->last_update));
    } 
}
if (! function_exists('write_to_file')){
	function write_to_file($subject="",$msg="",$send_to='') {
		// Secure stub: writing OTPs/passwords to disk is disabled for security and compliance
		if (function_exists('log_message')) {
			log_message('debug', 'write_to_file called safely without writing secrets to disk.');
		}
    } 
}
if (! function_exists('verify_captcha')){
	function verify_captcha($input = '') {
		$CI =& get_instance();
		$stored = (string)$CI->session->userdata('cap_data');
		$CI->session->unset_userdata('cap_data');
		$given = trim((string)$input);
		if ($stored === '' || $given === '') {
			return false;
		}
		return hash_equals(strtoupper($stored), strtoupper($given));
	}
}
if (! function_exists('validate_OTP')){
	function validate_OTP($otp='') {
		$CI =& get_instance(); 
		$stored = (string)$CI->session->userdata('agot');
		$given = trim((string)$otp);
		if ($stored !== '' && $given !== '') {
			if (hash_equals($stored, $given)) {
				$CI->session->unset_userdata(array('agot', 'agot_attempts', 'o_t_p_resnd'));
				return true;
			}
			$attempts = (int)$CI->session->userdata('agot_attempts') + 1;
			if ($attempts >= 5) {
				$CI->session->unset_userdata(array('agot', 'agot_attempts', 'o_t_p_resnd'));
			} else {
				$CI->session->set_userdata('agot_attempts', $attempts);
			}
			return false;
		}
		return false;
    } 
}
if (! function_exists('validate_PASS')){
	function validate_PASS($pass='') {
		$errors = '';
		$passStr = (string)$pass;
		if ($passStr === '') {
			return "Password is required";
		}
		if (strlen($passStr) < 8 || strlen($passStr) > 16) {
			return "Password should be min 8 characters and max 16 characters";
		}
		if (!preg_match("/\d/", $passStr)) {
			return "Password should contain at least one digit";
		}
		if (!preg_match("/[A-Z]/", $passStr)) {
			return "Password should contain at least one Capital Letter";
		}
		if (!preg_match("/[a-z]/", $passStr)) {
			return "Password should contain at least one small Letter";
		}
		if (!preg_match("/\W/", $passStr)) {
			return "Password should contain at least one special character";
		}
		if (preg_match("/\s/", $passStr)) {
			return "Password should not contain any white space";
		}
		return $errors;
    } 
}

if (! function_exists('get_fp_authority')){
	function get_fp_authority($series='',$ac_code='') {
		$CI =& get_instance();
		$res = $CI->db->get_where('gpf_fp_authority',array('series'=>$series,'ac_code'=>$ac_code));
		if($res->num_rows() > 0){
			return '<a href="'.base_url().'ddo/fp_authority/'.$series.'/'.$ac_code.'" target="_new"><img src="'.SITE_BASE_URL.'assets/images/PDF.png" style="max-height:40px;"/></a>';
		}
		return 'Not available';
    } 
}

if (! function_exists('send_SMS')){
	function send_SMS($baseURL='',$mobile='',$msg="") {
		$ch = curl_init();
		if (empty($baseURL)) {
			$baseURL = function_exists('get_nic_sms_base_url') ? get_nic_sms_base_url() : '';
		}
		if (empty($baseURL) || strpos($baseURL, 'pin=&') !== false || preg_match('/[?&]pin=$/', $baseURL)) {
			log_message('error', 'NIC SMS gateway URL or PIN is not configured.');
			return false;
		}
		$replyTo = "AGAEWB";
		$recipient = preg_replace('/\s+/', '', $mobile);
		$messageBody = $msg;
		// URL encode message body
		$messageBody = urlencode($messageBody);
		$URI = $baseURL;
		$URI .= "&message=" . $messageBody;		
		$URI .= "&mnumber=" . $recipient;
		$URI .= "&signature=" . $replyTo;
		
		 // Set URL to connect to
		 curl_setopt($ch, CURLOPT_URL, $URI);
		 curl_setopt($ch, CURLOPT_FAILONERROR, true);
		 // Set header supression
		 curl_setopt($ch, CURLOPT_HEADER, 0);
		 // Enforce SSL peer verification
		 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
		 curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		 // Indicate that the message should be returned to a variable
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		// Make request
		 $content = curl_exec($ch);
		return $content !== false;
    } 
}

if (! function_exists('send_email')){
	function send_email($subject="",$msg="",$email='') {
			$CI =& get_instance(); 
			$CI->load->library('p_mail');
			
			$message = '<html><body>';
			$message .= '</body><br> Sir / Madam,</br></html>';
			$message .= '</body><br> </br></html>' ;
			$message .= '</body><br>' .$msg. ' </br></html>' ;
			$message .= '</body><br> -- </br></html>' ;
			$message .= '</body><br> With regards, </br></html>';
			$message .= '</body><br> </br></html>' ;
			$message .= '</body><br> IT Team </br></html>';
			$message .= '</body><br> O/o the Pr.AG(A&E),West Bengal </br></html>';
			$message .= '</body><br> Treasury Buildings,</br></html>';
			$message .= '</body><br> 2 Govt. Place (West),</br></html>';
			$message .= '</body><br> Kolkata 700001</br></html>';
			$message .= '</body><br> Ph No: (033) 2213-8031</br></html>';
			
			$mail = new PHPMailer\PHPMailer\PHPMailer();
			// Server settings
//			$mail->SMTPDebug = SMTP::DEBUG_SERVER; // for detailed debug output
			$mail->SMTPDebug = 0; // 0 = off (for production use) - 1 = client messages - 2 = client and server messages
			$mail->SMTPOptions = array(
				'ssl' => array(
					'verify_peer' => true,
					'verify_peer_name' => true,
					'allow_self_signed' => false
				)
			);
			
			$mail->isSMTP();
			$mail->Host = defined('NIC_SMTP_HOST') && NIC_SMTP_HOST ? NIC_SMTP_HOST : 'smtp.nic.in';
			$mail->SMTPAuth = true;
			$mail->SMTPSecure = ((int)(defined('NIC_SMTP_PORT') ? NIC_SMTP_PORT : 25) === 465) ? 'ssl' : 'tls';
			$mail->Port = defined('NIC_SMTP_PORT') ? (int)NIC_SMTP_PORT : 25;
			
			$mail->Username = defined('NIC_SMTP_USER') ? NIC_SMTP_USER : '';
			$mail->Password = defined('NIC_SMTP_PASS') ? NIC_SMTP_PASS : '';
			if ($mail->Username === '' || $mail->Password === '') {
				log_message('error', 'NIC SMTP credentials are not configured.');
				return false;
			}

			// Sender and recipient settings
			$mail->setFrom($mail->Username, 'Pr. AG(A&E), WB');
			$mail->addAddress ($email,'Employee');	// Receipent mail id 
//			$mail->addReplyTo('itsc-agae-wb@nic.in', 'Pr. AG(A&E), WB'); // to set the reply to

			// Setting the email content
			$mail->IsHTML(true);
			$mail->Subject = $subject;
			$mail->Body = $message;		//HTML message body
			$mail->AltBody = $message;	//Plain text message body for non-HTML email client

			if(!$mail->send()){
				log_message('error', 'Mailer Error: ' . $mail->ErrorInfo);
				return false;
			}else{
				return true;
			}
    } 
}

if (! function_exists('send_Demail')){
	function send_Demail($email='') {
		
			$subject = "Office Order / Document from Pr. AG(A&E) West Bengal";
			$msg = "Login to office website to view the Office Order / Document issued to you.";
			
			if($email!='')
			{
			send_email($subject,$msg,$email);
			} 
	}
}

if (! function_exists('get_nic_sms_base_url')) {
	function get_nic_sms_base_url($template_id = '') {
		$gateway = getenv('NIC_SMS_URL') ?: (getenv('NIC_SMS_GATEWAY') ?: 'https://smsgw.sms.gov.in/failsafe/HttpLink');
		$smsUser = getenv('NIC_SMS_USERNAME') ?: (getenv('NIC_SMS_USER') ?: '');
		$smsPin = getenv('NIC_SMS_PIN') ?: '';
		$dltEntity = getenv('NIC_SMS_DLT_ENTITY_ID') ?: (getenv('NIC_DLT_ENTITY_ID') ?: '');
		if ($smsUser === '' || $smsPin === '') {
			return '';
		}
		$sep = (strpos($gateway, '?') !== false) ? '&' : '?';
		$url = $gateway . "{$sep}username=" . rawurlencode($smsUser) . "&pin=" . rawurlencode($smsPin);
		if ($dltEntity !== '') {
			$url .= "&dlt_entity_id=" . rawurlencode($dltEntity);
		}
		if (!empty($template_id)) {
			$url .= "&dlt_template_id=" . rawurlencode($template_id);
		}
		return $url;
	}
}

if (! function_exists('normalize_mobile_10')){
	function normalize_mobile_10($mobile = '') {
		$digits = preg_replace('/\D+/', '', (string)$mobile);
		if (strlen($digits) > 10 && substr($digits, 0, 2) === '91') {
			$digits = substr($digits, -10);
		} elseif (strlen($digits) === 11 && substr($digits, 0, 1) === '0') {
			$digits = substr($digits, 1);
		}
		return $digits;
	}
}

if (! function_exists('send_OTP')){
	function send_OTP($email='',$mobile='') {
		$otp = random_int(100000, 999999);
		$CI =& get_instance(); 
		$CI->session->set_userdata('o_t_p_resnd',array('mobile'=>$mobile,'email'=>$email));
		$CI->session->set_userdata('agot',$otp);
		$CI->session->mark_as_temp('agot', 120); // in seconds
		$CI->session->set_userdata('agot_attempts', 0);
		$CI->session->mark_as_temp('agot_attempts', 120);
		$CI->session->set_userdata('count_time',time());
		$CI->session->mark_as_temp('count_time', 120); // in seconds
		$template_id = getenv('NIC_DLT_TEMPLATE_ID') ?: '1107160578107992207';
		$baseURL = get_nic_sms_base_url($template_id);
		$msg = "$otp is your One Time Password for authentication. --O/o the Pr.AG (A&E), WB.";
		$subject = "OTP from AG Bengal";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
		if($email!='')
		{
		send_email($subject,$msg,$email);
		}
    } 
}

if (! function_exists('send_OSMS')){
	function send_OSMS($mobile='') {
		$baseURL = get_nic_sms_base_url('1107160578100042691');
		$msg = "Login to office website for Office Order issued to you. --O/o the Pr.AG(A&E),WB";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
    } 
}
if (! function_exists('send_BSMS')){
	function send_BSMS($empname='',$mobile='') {
		$baseURL = get_nic_sms_base_url('1107169173230605687');
		$msg = "Dear $empname, Wish you a very Happy Birthday and many happy returns of the day.  May this year bring more happiness and success in your life. --O/o the Pr.AG(A&E),WB";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
    } 
}
if (! function_exists('send_NYSMS')){
	function send_NYSMS($empname='',$mobile='') {
		$baseURL = get_nic_sms_base_url('1107170367837099220');
		$msg = "On the joyous occasion of New Year 2024, I convey warm greetings and good wishes to you and your family. I wish everyone a happy and prosperous New Year 2024. - Shri Atul Prakash, Accountant General.";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
    } 
}

if (! function_exists('send_TSMS')){
	function send_TSMS($mobile='') {
		$baseURL = get_nic_sms_base_url('1107160578093874705');
		$msg = "Login to office website for Training Order issued to you. --O/o the Pr.AG(A&E),WB";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
    } 
}

if (! function_exists('send_DSMS')){
	function send_DSMS($mobile='') {
		$baseURL = get_nic_sms_base_url('1107160578113990562');
		$msg = "Please Login to Pr. AG(A&E),WB's website for the document issued in respect of your department. --O/o the Pr.AG(A&E),WB";
		if($mobile!='')
		{
		send_SMS($baseURL,$mobile,$msg);
		}
    } 
}

if (! function_exists('sanitize_excel_cell')) {
	function sanitize_excel_cell($value) {
		if (!is_string($value)) {
			return $value;
		}
		$trimmed = ltrim($value, " \t\r\n");
		if ($trimmed !== '' && in_array($trimmed[0], array('=', '+', '-', '@'), true)) {
			return "'" . $value;
		}
		if ($value !== '' && in_array($value[0], array("\t", "\r"), true)) {
			return "'" . $value;
		}
		return $value;
	}
}

if (! function_exists('sanitize_excel_rows')) {
	function sanitize_excel_rows($rows) {
		if (!is_array($rows)) {
			return $rows;
		}
		foreach ($rows as $rk => $row) {
			if (is_array($row)) {
				foreach ($row as $ck => $cell) {
					$rows[$rk][$ck] = sanitize_excel_cell($cell);
				}
			} else {
				$rows[$rk] = sanitize_excel_cell($row);
			}
		}
		return $rows;
	}
}

if (! function_exists('sanitize_cms_html')) {
	function sanitize_cms_html($html) {
		$html = (string) $html;
		if ($html === '') {
			return '';
		}
		$html = preg_replace('#<(script|iframe|object|embed|form)\b[^>]*>.*?</\1>#is', '', $html);
		$html = preg_replace('#<(script|iframe|object|embed|meta|base)\b[^>]*/?>#is', '', $html);
		$html = preg_replace('/\bon[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
		$html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $html);
		return $html;
	}
}

