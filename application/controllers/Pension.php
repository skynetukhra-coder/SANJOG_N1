<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pension extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model('pension_model');
		if($this->session->userdata('language_id')){
			$this->language_id = $this->session->userdata('language_id');
		}else{
			$this->language_id = !empty($this->language_id) ? $this->language_id : 1;
		}
		$this->pensionService = new PensionCaseService();
	}
	public function auth(){
		$this->load->helper('security');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['row'] = array();
		$data['error'] = '';
		if($this->input->post('c_image')){
			$this->form_validation->set_rules('application_no', 'Application no', 'xss_clean');
			$this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean',array('required'=> 'Please write image code'));
			if ($this->form_validation->run() == FALSE){
               $data['error'] = validation_errors();
            }else{
				if(!verify_captcha($this->input->post('c_image', true))){
					$data['error'] = $this->lang->line('image_code_not_matched');
				}else{
					$reg_status = $this->pension_model->pensioner_auth();
					if($reg_status['success'] === false){
						$data['error'] = $reg_status['msg'];
					}else{
						$pension_details = $reg_status['details'];
						$mobile = trim((string)($pension_details['mobile_no'] ?? ($pension_details['mobile_num'] ?? '')));
						$email  = trim((string)($pension_details['email_id'] ?? ($pension_details['email'] ?? '')));
						if ($mobile === '' && $email === '') {
							$data['error'] = 'Registered mobile number or email is not available for this application.';
						} else {
							send_OTP($email, $mobile); // from helper
							$this->session->set_flashdata('success',$this->lang->line('OTP_sent_to_mobile_email'));
							$this->session->unset_userdata(array('pension_auth', 'pension_otp_verified'));
							$this->session->set_userdata('pension_pending_auth', $pension_details['application_no']);
							redirect('pension/otp');
						}
					}
				}
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('layout/header');
		$this->load->view('pages/pension/auth',$data);
		$this->load->view('layout/footer');
	}
	public function otp(){
		$pending_app = $this->session->userdata('pension_pending_auth');
		if(!$pending_app || !$this->session->has_userdata('agot')){
			redirect('pension/auth');
		}
		$this->load->helper('security');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['error'] = '';
		if($this->input->post()){
			$this->form_validation->set_rules('otp', 'OTP', 'required|xss_clean');
			if ($this->form_validation->run() == FALSE){
               $data['error'] = validation_errors();
            }else{
					$otp = $this->input->post('otp',true);
					$is_validate = validate_OTP($otp); // from helper
					if($is_validate){
						$this->session->sess_regenerate(TRUE);
						$this->session->unset_userdata(array('pension_pending_auth', 'agot', 'o_t_p_resnd'));
						$this->session->set_userdata('pension_auth', $pending_app);
						$this->session->set_userdata('pension_otp_verified', TRUE);
						$this->session->set_flashdata('success','Successfully Authenticated.');
						redirect('pension/dashboard');
					}else{
						$data['error'] = 'OTP not matched.';
						$this->session->set_flashdata('error','OTP not matched.');
						$_POST = array();
					}
			}
		}
		$data['cap'] = get_captcha();
		$this->load->view('layout/header');
		$this->load->view('pages/pension/otp',$data);
		$this->load->view('layout/footer');
	}
	private function _require_verified_pensioner(){
		if (!$this->session->has_userdata('pension_auth') || $this->session->userdata('pension_otp_verified') !== TRUE) {
			redirect('pension/auth');
		}
		return $this->session->userdata('pension_auth');
	}
	public function dashboard(){
		$application_no = $this->_require_verified_pensioner();
		$data['application_no'] = $application_no;
		$data['case'] = $this->pension_model->get_pension_case_details($application_no);
		$data['returns'] = $this->pension_model->get_pension_return_details($application_no);
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($application_no);
		$data['pension'] = $this->pension_model->get_pension_details($application_no);
		$this->load->view('layout/header');
		$this->load->view('pages/pension/dashboard', $data);
		$this->load->view('layout/footer');
	}
	public function logout(){
		$this->session->unset_userdata(array('pension_auth', 'pension_otp_verified', 'pension_pending_auth'));
		$this->session->set_flashdata('success', 'You have safely logged out of Pensioner Self-Service.');
		redirect('pension/auth');
	}
	public function pensioners_copy_download(){
		$application_no = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['application_no'] = $this->session->userdata('pension_auth');
		$data['case'] = $this->pension_model->get_pension_case_details($data['application_no']); // T1
		$data['returns'] = $this->pension_model->get_pension_return_details($data['application_no']); // T2
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($data['application_no']); // T3
		$data['pension'] = $this->pension_model->get_pension_details($data['application_no']); // T4
		$case_details = $this->pension_model->get_pension_case_details($data['application_no']); // T1
		$data['error'] = '';
		if(empty($data['dispatched'])){
			$data['error'] = 'Dispatched data not found!';
		}else if(isset($data['dispatched']) && ( !isset($data['dispatched'][0]) || !isset($data['dispatched'][1]) ) ){
			$data['error'] = 'Dispatched data not found!';
		}
		if(empty($data['pension'])){
			$data['error'] = 'Data not found!';
		}else if(isset($data['pension']) && !isset($data['pension'][0])){
			$data['error'] = 'Data not found!';
		}
		$case = !empty($case_details[0]) ? $case_details[0] : array();
		$data['is_ppo'] = false;
		$data['is_fppo'] = false;
		// check PPO
		if(!empty($case)){
			$ppo_class = false;
			$ppo_case_type = false;
			if(isset($case['pension_class']) && trim(strtolower($case['pension_class'])) == 'superannuation pension'){
				$ppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'regular case (service pension)'){
				$ppo_case_type = true;
			}
			if($ppo_class && $ppo_case_type){
				$data['is_ppo'] = true;
			}
		}
		if(!empty($case)){
			$fppo_class = false;
			$fppo_case_type = false;
			if(isset($case['pension_class']) && (trim(strtolower($case['pension_class'])) == 'family pension' || trim(strtolower($case['pension_class'])) == 'cp case' || trim(strtolower($case['pension_class'])) == 'ad-hoc family pension')){
				$fppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'family pension case'){
				$fppo_case_type = true;
			}
			if($fppo_class && $fppo_case_type){
				$data['is_fppo'] = true;
			}
		}

		$this->load->view('layout/header');
		$this->load->view('pages/pension/pensioners_copy',$data);
		$this->load->view('layout/footer');
	}
	public function ppo_pdf(){
		$application_no = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$this->load->library('m_pdf');
		$application_no = $this->session->userdata('pension_auth');		
		$data['case'] = $this->pension_model->get_pension_case_details($application_no); // T1
		$data['returns'] = $this->pension_model->get_pension_return_details($application_no); // T2
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($application_no); // T3
		$data['pension'] = $this->pension_model->get_pension_details($application_no); // T4
		$case = !empty($data['case'][0]) ? $data['case'][0] : array();
		$data['is_ppo'] = false;
		
		// check PPO
		$data['error'] = '';
		if(empty($data['dispatched'])){
			$data['error'] = 'Dispatched data not found!';
		}else if(isset($data['dispatched']) && ( !isset($data['dispatched'][0]) || !isset($data['dispatched'][1]) ) ){
			$data['error'] = 'Dispatched data not found!';
		}
		if(empty($data['pension'])){
			$data['error'] = 'Data not found!';
		}else if(isset($data['pension']) && !isset($data['pension'][0])){
			$data['error'] = 'Data not found!';
		}
		if(!empty($case)){
			$ppo_class = false;
			$ppo_case_type = false;

			if(isset($case['pension_class']) && trim(strtolower($case['pension_class'])) == 'superannuation pension'){
				$ppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'regular case (service pension)'){
				$ppo_case_type = true;
			}
			if($ppo_class && $ppo_case_type){
				$data['is_ppo'] = true;
			}
		}
		if(empty($data['is_ppo'])){
			show_404();
		}else{
		$html = $this->load->view('pages/pension/ppo_pdf',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
			$pdfFilePath ='ppo_'.$application_no.".pdf";
			$pdf = $this->m_pdf->generate();
			$pdf->SetWatermarkText('THIS IS FOR INFORMATION ONLY');
			$pdf->watermark_font = 'DejaVuSansCondensed';
			$pdf->showWatermarkText = true;
			$pdf->WriteHTML($html,0);
//			$pdf->Output($pdfFilePath, "D");
			$pdf->Output();
		}
	}
	
	public function fppo_pdf(){
		$application_no = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$this->load->library('m_pdf');
		$application_no = $this->session->userdata('pension_auth');
		$data['case'] = $this->pension_model->get_pension_case_details($application_no); // T1
		$data['returns'] = $this->pension_model->get_pension_return_details($application_no); // T2
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($application_no); // T3
		$data['pension'] = $this->pension_model->get_pension_details($application_no); // T4
		$data['spouce'] = $this->pension_model->get_spouce_details($application_no); // T5
		$case = !empty($data['case'][0]) ? $data['case'][0] : array();
		$data['is_fppo'] = false;
		
		// check FPPO
		$data['error'] = '';
		if(empty($data['dispatched'])){
			$data['error'] = 'Dispatched data not found!';
		}else if(isset($data['dispatched']) && ( !isset($data['dispatched'][0]) || !isset($data['dispatched'][1]) ) ){
			$data['error'] = 'Dispatched data not found!';
		}
		if(empty($data['pension'])){
			$data['error'] = 'Data not found!';
		}else if(isset($data['pension']) && !isset($data['pension'][0])){
			$data['error'] = 'Data not found!';
		}
		if(!empty($case)){
			$fppo_class = false;
			$fppo_case_type = false;
			if(isset($case['pension_class']) && (trim(strtolower($case['pension_class'])) == 'family pension' || trim(strtolower($case['pension_class'])) == 'cp case' || trim(strtolower($case['pension_class'])) == 'ad-hoc family pension')){
				$fppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'family pension case'){
				$fppo_case_type = true;
			}
			if($fppo_class && $fppo_case_type){
				$data['is_fppo'] = true;
			}
		}
		if(empty($data['is_fppo'])){
			show_404();
		}else{
			$html = $this->load->view('pages/pension/fppo',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
			$pdfFilePath ='fppo_'.$application_no.".pdf";
			$pdf = $this->m_pdf->generate();
			$pdf->SetWatermarkText('THIS IS FOR INFORMATION ONLY');
			$pdf->watermark_font = 'DejaVuSansCondensed';
			$pdf->showWatermarkText = true;
			$pdf->WriteHTML($html,0);
//			$pdf->Output($pdfFilePath, "D");
			$pdf->Output();
		}
	}

	public function ppo_download(){
		$application_no = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$this->load->library('m_pdf');
		$application_no = $this->session->userdata('pension_auth');
		$data['case'] = $this->pension_model->get_pension_case_details($application_no); // T1
		$data['returns'] = $this->pension_model->get_pension_return_details($application_no); // T2
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($application_no); // T3
		$data['pension'] = $this->pension_model->get_pension_details($application_no); // T4
		$case = !empty($data['case'][0]) ? $data['case'][0] : array();
		$data['is_ppo'] = false;
		// check PPO
		$data['error'] = '';
		if(empty($data['dispatched'])){
			$data['error'] = 'Dispatched data not found!';
		}else if(isset($data['dispatched']) && ( !isset($data['dispatched'][0]) || !isset($data['dispatched'][1]) ) ){
			$data['error'] = 'Dispatched data not found!';
		}
		if(empty($data['pension'])){
			$data['error'] = 'Data not found!';
		}else if(isset($data['pension']) && !isset($data['pension'][0])){
			$data['error'] = 'Data not found!';
		}
		if(!empty($case)){
			$ppo_class = false;
			$ppo_case_type = false;
			if(isset($case['pension_class']) && trim(strtolower($case['pension_class'])) == 'superannuation pension'){
				$ppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'regular case (service pension)'){
				$ppo_case_type = true;
			}
			if($ppo_class && $ppo_case_type){
				$data['is_ppo'] = true;
			}
		}
		if(empty($data['is_ppo'])){
			show_404();
		}else{
			$html = $this->load->view('pages/pension/ppo',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
			$pdfFilePath ='ppo_'.$application_no.".pdf";
			$pdf = $this->m_pdf->generate();
			$pdf->SetWatermarkText('THIS IS FOR INFORMATION ONLY');
			$pdf->watermark_font = 'DejaVuSansCondensed';
			$pdf->showWatermarkText = true;
			$pdf->WriteHTML($html,0);
//			$pdf->Output($pdfFilePath, "D");
			$pdf->Output();
			//$this->load->view('pages/pensioners_copy_download/ppo',$data); 
		}
	}
	public function fppo_download(){
		$application_no = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$this->load->library('m_pdf');
		$application_no = $this->session->userdata('pension_auth');
		$data['case'] = $this->pension_model->get_pension_case_details($application_no); // T1
		$data['returns'] = $this->pension_model->get_pension_return_details($application_no); // T2
		$data['dispatched'] = $this->pension_model->get_pension_dispatched_details($application_no); // T3
		$data['pension'] = $this->pension_model->get_pension_details($application_no); // T4
		$data['spouce'] = $this->pension_model->get_spouce_details($application_no); // T5
		$case = !empty($data['case'][0]) ? $data['case'][0] : array();
		$data['is_fppo'] = false;
		// check FPPO
		$data['error'] = '';
		if(empty($data['dispatched'])){
			$data['error'] = 'Dispatched data not found!';
		}else if(isset($data['dispatched']) && ( !isset($data['dispatched'][0]) || !isset($data['dispatched'][1]) ) ){
			$data['error'] = 'Dispatched data not found!';
		}
		if(empty($data['pension'])){
			$data['error'] = 'Data not found!';
		}else if(isset($data['pension']) && !isset($data['pension'][0])){
			$data['error'] = 'Data not found!';
		}
		if(!empty($case)){
			$fppo_class = false;
			$fppo_case_type = false;
			if(isset($case['pension_class']) && (trim(strtolower($case['pension_class'])) == 'family pension' || trim(strtolower($case['pension_class'])) == 'cp case' || trim(strtolower($case['pension_class'])) == 'ad-hoc family pension')){
				$fppo_class = true;
			}
			if(isset($case['case_type']) && trim(strtolower($case['case_type'])) == 'family pension case'){
				$fppo_case_type = true;
			}
			if($fppo_class && $fppo_case_type){
				$data['is_fppo'] = true;
			}
		}
		if($data['is_fppo'] == false){
			show_404();
		}else{
			$html = $this->load->view('pages/pension/fppo',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
			$pdfFilePath ='fppo_'.$application_no.".pdf";
			$pdf = $this->m_pdf->generate();
			$pdf->SetWatermarkText('THIS IS FOR INFORMATION ONLY');
			$pdf->watermark_font = 'DejaVuSansCondensed';
			$pdf->showWatermarkText = true;
			$pdf->WriteHTML($html,0);
//			$pdf->Output($pdfFilePath, "D");
			$pdf->Output();
			//$this->load->view('pages/pensioners_copy_download/fppo',$data); 
		}
	}

	public function final_payment_cases(){
		$this->load->helper('security');
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['row'] = array();
		$data['error'] = '';
		$application_no = '';
		$mobile = '';
		$fname = '';
		
		if($this->input->post('c_image')){
			$this->form_validation->set_rules('application_no', 'Application no', 'xss_clean');
			$this->form_validation->set_rules('mobile', 'Pensioner mobile number', 'xss_clean');
			$this->form_validation->set_rules('fname', 'First Name', 'xss_clean');
			$this->form_validation->set_rules('doa', 'Date of Appointment', 'regex_match[/^[0-9]{2}[\/\-][0-9]{2}[\/\-][0-9]{4}$/]|xss_clean');
			$this->form_validation->set_rules('dob', 'Date of Birth', 'regex_match[/^[0-9]{2}[\/\-][0-9]{2}[\/\-][0-9]{4}$/]|xss_clean');
			$this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean',array('required'=> 'Please write image code'));
			$appli_no = strip_tags((string)$this->input->post('application_no'));
			$mobile_no = strip_tags((string)$this->input->post('mobile'));
			$f_name = strip_tags((string)$this->input->post('fname'));
	
			$application_no = preg_replace("/[^0-9]+/", "",  $appli_no);		
			$mobile = preg_replace("/[^0-9]+/", "",  $mobile_no);	
			$fname = preg_replace("/[^a-zA-Z ]+/", "", $f_name);
	
			if(!empty($application_no) || !empty($mobile) || !empty($fname)){	
				if ($this->form_validation->run() == FALSE){
				   $data['error'] = validation_errors();
				}else{
					if(!verify_captcha($this->input->post('c_image',true))){
						$data['error'] = $this->lang->line('image_code_not_matched');
					}else{
						$data['results'] = $this->pension_model->get_pension_case_status($application_no,$mobile,$fname);
						foreach($data['results'] as $key => $row){
							if(!empty($row)){
								$case_id = $row['appln_pk'];
								$data['results'][$key]['return'] = $this->pension_model->get_pension_case_return($case_id);
								$data['results'][$key]['dispatched'] = $this->pension_model->get_pension_case_dispatched($case_id);
							}
						}
					}
				}	
			}else{
				$data['error'] = 'Please enter Application Number, Mobile Number, or First Name with DOA/DOB.';
			}
		}
		$data['cap'] = get_captcha();
		
		$this->load->view('layout/header');
		$this->load->view('pages/pension/final_payment_cases',$data);
		$this->load->view('layout/footer');
	}
	public function pension_appl(){
		$this->load->helper('security');	
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$data['error'] = '';
		$data['results'] =[];
		if($this->input->post()){
			$error = '';
			if(!verify_captcha($this->input->post('c_image',true))){
				$data['error'] = $this->lang->line('image_code_not_matched');
			}else{
					$update = array(
								'full_name'	=> $this->input->post('full_name',true),
								'ppo_no'	=> $this->input->post('ppo_no',true),
								'mobile'	=> $this->input->post('mobile'),
								'email_id'	=> $this->input->post('email_id'),
								'pen_year'	=> $this->input->post('pen_year'),
								'pen_month'	=> $this->input->post('pen_month'),
								'appl_dt'		=> date('Y-m-d'),
								'upload_dt'		=> date('Y-m-d H:i:s'),
							);
					if(isset($_FILES['attachment']) && $_FILES['attachment']['size'] > 0){
						//upload file
						$upload_details = $this->common_model->upload_pen_payment_doc('attachment');
						if(!$upload_details['is_success']){
							$this->session->set_flashdata('error',$upload_details['message']);
							$error = $upload_details['message'];
						}else{
							$update['doc_name'] = $upload_details['filename'];
						}
					}
					if($error == ''){
						$id = $this->pension_model->pension_appli_add($update);
						$this->session->set_flashdata('success','Application submitted successfully .');
						redirect('pension/pension_appl');
					}
				}
		}
		
		$data['cap'] = get_captcha();
		$this->load->view('layout/header');
		$this->load->view('pages/pension/pension_appl',$data);
		$this->load->view('layout/footer');
	}
	
	public function ppogpocpo_view(){	
		$data['user'] = $this->_require_verified_pensioner();
		$data['csrf'] = array(
				'name' => $this->security->get_csrf_token_name(),
				'hash' => $this->security->get_csrf_hash()
		);
		$this->load->view('layout/header');
		$this->load->view('pages/pension/ppogpocpo_view',$data);
		$this->load->view('layout/footer');
	}

	/**
	 * Authenticated order PDF streamer (replaces direct /pension/ppo/ webroot access).
	 */
	public function serve_order($type = ''){
		$application_no = (string)$this->_require_verified_pensioner();
		$type = strtoupper(trim((string)$type));
		if (!in_array($type, array('PPO', 'GPO', 'CPO'), true)) {
			show_404();
		}
		$safeApp = preg_replace('/[^A-Za-z0-9_\-]/', '', $application_no);
		$baseDir = realpath(FCPATH . 'pension/ppo');
		$target = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $type . '_' . $safeApp . '.pdf') : false;
		if (!$baseDir || !$target || strpos($target, $baseDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($target)) {
			show_404();
		}
		header('Content-Type: application/pdf');
		header('X-Content-Type-Options: nosniff');
		header('Content-Disposition: inline; filename="' . basename($target) . '"');
		header('Content-Length: ' . filesize($target));
		readfile($target);
		exit;
	}
	
	
	
	
}// End of Class
