<?php
class Accounts_model extends CI_Model {

	function __construct(){
		parent::__construct();
		if($this->session->userdata('language_id')){
			$this->language_id = $this->session->userdata('language_id');
		}else{
			$this->language_id = 1;
		}
	}
	public function department_login($code = '',$pass = ''){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->where('users',$code)
						->get()
						->row_array();
		if (!empty($res) && !empty($res['password'])) {
			if (password_verify($pass, $res['password'])) {
				return $res;
			}
			if ($res['password'] === md5($pass) || hash_equals($res['password'], md5($pass))) {
				$new_hash = password_hash($pass, PASSWORD_DEFAULT);
				$this->db->where('entity_type','DEPARTMENT')->where('users',$code)->update('stakeholder_masters', array('password' => $new_hash));
				$res['password'] = $new_hash;
				return $res;
			}
		}
		return array();
	}
	public function update_department_last_login($code = ''){
		$post = $this->input->post(array('last_login'), TRUE);
		$update = array();
		$update['last_login'] = date('Y-m-d H:i:s');	
		if(!empty($update)){
			$this->db->where('entity_type','DEPARTMENT')->where('users',$code)->update('stakeholder_masters',$update);
			return true;
		}
		return false;
	}
	public function get_department_profile($code = ''){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->where('grnt_cd',$code)
						->get()
						->row_array();
		return $res;
	}
	public function get_department_recon_file($code = ''){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->where('users',$code)
						->get()
						->row_array();
		return $res;
	}
	public function update_department_profile($code = ''){
		$post = $this->input->post(array('user_name','user_desig','email', 'phone', 'password'), TRUE);
		$update = array();
		if($post['user_name'] != ''){
			$update['user_name'] = $post['user_name'];
		}
		if($post['user_desig'] != ''){
			$update['user_desig'] = $post['user_desig'];
		}
		if($post['email'] != ''){
			$update['emailid'] = $post['email'];
		}
		if($post['phone'] != ''){
			$update['mb_no'] = $post['phone'];
		}
		if($post['password'] != ''){
			$update['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
		}
		if(!empty($update) && $code != ''){
			$this->db->where('entity_type','DEPARTMENT')->where('grnt_cd',$code)->update('stakeholder_masters',$update);
			return true;
		}
		return false;
	}
	public function treasury_login($code = '',$pass = ''){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->where('users',$code)
						->get()
						->row_array();
		if (!empty($res) && !empty($res['password'])) {
			if (password_verify($pass, $res['password'])) {
				return $res;
			}
			if ($res['password'] === md5($pass) || hash_equals($res['password'], md5($pass))) {
				$new_hash = password_hash($pass, PASSWORD_DEFAULT);
				$this->db->where('entity_type','TREASURY')->where('users',$code)->update('stakeholder_masters', array('password' => $new_hash));
				$res['password'] = $new_hash;
				return $res;
			}
		}
		return array();
	}
	public function update_treasury_last_login($code = ''){
		$post = $this->input->post(array('last_login'), TRUE);
		$update = array();
		$update['last_login'] = date('Y-m-d H:i:s');	
		if(!empty($update)){
			$this->db->where('entity_type','TREASURY')->where('users',$code)->update('stakeholder_masters',$update);
			return true;
		}
		return false;
	}
	public function get_treasury_profile($code = ''){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->where('users',$code)
						->get()
						->row_array();
		return $res;
	}
	public function update_treasury_profile($code = ''){
		$post = $this->input->post(array('user_name','user_desig','email', 'phone', 'password'), TRUE);
		$update = array();
		if($post['user_name'] != ''){
			$update['user_name'] = $post['user_name'];
		}
		if($post['user_desig'] != ''){
			$update['user_desig'] = $post['user_desig'];
		}
		if($post['email'] != ''){
			$update['emailid'] = $post['email'];
		}
		if($post['phone'] != ''){
			$update['mb_no'] = $post['phone'];
		}
		if($post['password'] != ''){
			$update['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
		}
		if(!empty($update) && $code != ''){
			$this->db->where('entity_type','TREASURY')->where('users',$code)->update('stakeholder_masters',$update);
			return true;
		}
		return false;
	}
	public function department_registration(){
		$post =  $this->input->post(array('users','mobile'), TRUE);
		$users = trim((string)$post['users']);
		$mobile = normalize_mobile_10((string)$post['mobile']);
		if ($users === '' || $mobile === '') {
			return array('success'=>false,'msg'=>'Wrong Credentials!');
		}
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->where('users',$users)
						->get()
						->row_array();
		if(empty($res)){
			return array('success'=>false,'msg'=>'Wrong Credentials!');
		}
		if(!empty($res['password'])){
			$msg = "You have already registered.";
			return array('success'=>false,'msg'=>$msg);
		}
		$storedMobile = normalize_mobile_10((string)($res['mb_no'] ?? ''));
		if($storedMobile === ''){
			$msg = "You have not submitted your mobile number. Please submit your mobile number to edpacc-agae-wb@nic.in.";
			return array('success'=>false,'msg'=>$msg);
		}
		if(!hash_equals($storedMobile, $mobile)){
			return array('success'=>false,'msg'=>'Mobile number does not match our records.');
		}
		return array('success'=>true,'msg'=>"Reset your password",'details'=>$res);
	}
	public function department_forgot_password(){
		$post =  $this->input->post(array('users','mobile'), TRUE);
		$users = trim((string)$post['users']);
		$mobile = normalize_mobile_10((string)$post['mobile']);
		if ($users === '' || $mobile === '') {
			return array('success'=>false,'msg'=>'Sorry! No records found.');
		}
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->where('users',$users)
						->get()
						->row_array();
		if(empty($res)){
			return array('success'=>false,'msg'=>'Sorry! No records found.');
		}
		if(empty($res['password'])){
			$msg = "Your account is not registered.";
			return array('success'=>false,'msg'=>$msg);
		}
		$storedMobile = normalize_mobile_10((string)($res['mb_no'] ?? ''));
		if($storedMobile === ''){
			$msg = "You have not submitted your mobile number. Please submit your mobile number to edpacc-agae-wb@nic.in.";
			return array('success'=>false,'msg'=>$msg);
		}
		if(!hash_equals($storedMobile, $mobile)){
			return array('success'=>false,'msg'=>'Mobile number does not match our records.');
		}
		return array('success'=>true,'msg'=>"Reset your password",'details'=>$res);
	}
	public function department_reset_password($users='',$pass=''){
		$this->db->where('entity_type','DEPARTMENT')->where('users',$users)->update('stakeholder_masters',array('password'=>password_hash($pass, PASSWORD_DEFAULT)));
	}
	public function treasury_registration(){
		$post =  $this->input->post(array('users','mobile'), TRUE);
		$users = trim((string)$post['users']);
		$mobile = normalize_mobile_10((string)$post['mobile']);
		if ($users === '' || $mobile === '') {
			return array('success'=>false,'msg'=>'Wrong Credentials!');
		}
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->where('users',$users)
						->get()
						->row_array();
		if(empty($res)){
			return array('success'=>false,'msg'=>'Wrong Credentials!');
		}
		if(!empty($res['password'])){
			$msg = "You have already registered.";
			return array('success'=>false,'msg'=>$msg);
		}
		$storedMobile = normalize_mobile_10((string)($res['mb_no'] ?? ''));
		if($storedMobile === ''){
			$msg = "You have not submitted your mobile number. Please submit your mobile number to edpacc-agae-wb@nic.in.";
			return array('success'=>false,'msg'=>$msg);
		}
		if(!hash_equals($storedMobile, $mobile)){
			return array('success'=>false,'msg'=>'Mobile number does not match our records.');
		}
		return array('success'=>true,'msg'=>"Reset your password",'details'=>$res);
	}
	public function treasury_forgot_password(){
		$post =  $this->input->post(array('users','mobile'), TRUE);
		$users = trim((string)$post['users']);
		$mobile = normalize_mobile_10((string)$post['mobile']);
		if ($users === '' || $mobile === '') {
			return array('success'=>false,'msg'=>'Sorry! No records found.');
		}
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->where('users',$users)
						->get()
						->row_array();
		if(empty($res)){
			return array('success'=>false,'msg'=>'Sorry! No records found.');
		}
		if(empty($res['password'])){
			$msg = "Your account is not registered.";
			return array('success'=>false,'msg'=>$msg);
		}
		$storedMobile = normalize_mobile_10((string)($res['mb_no'] ?? ''));
		if($storedMobile === ''){
			$msg = "You have not submitted your mobile number. Please submit your mobile number to edpacc-agae-wb@nic.in.";
			return array('success'=>false,'msg'=>$msg);
		}
		if(!hash_equals($storedMobile, $mobile)){
			return array('success'=>false,'msg'=>'Mobile number does not match our records.');
		}
		return array('success'=>true,'msg'=>"Reset your password",'details'=>$res);
	}
	public function treasury_reset_password($treasury_code='',$pass=''){
		$this->db->where('entity_type','TREASURY')->where('users',$treasury_code)->update('stakeholder_masters',array('password'=>password_hash($pass, PASSWORD_DEFAULT)));
	}
	
// department******************	
	public function get_department_civil_accounts($limit_to = 0 ){
		$get = $this->input->get(array('dmonth', 'dyear', 'details'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','DEPT_FILE')
				 ->where('order_type','Civil Accounts');
		if($get['dmonth'] != ''){
			$this->db->where('dmonth',$get['dmonth']);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		$this->db->order_by('order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	public function get_department_expenditure_report($limit_to = 0 ){
		$get = $this->input->get(array('dmonth', 'dyear', 'details'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','DEPT_FILE')
				 ->where('order_type','Expenditure');
		if($get['dmonth'] != ''){
			$this->db->where('dmonth',$get['dmonth']);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		$this->db->order_by('order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	public function get_department_appreciation_note($limit_to = 0 ){
		$get = $this->input->get(array('dmonth', 'dyear', 'details'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','DEPT_FILE')
				 ->where('order_type','Appreciation Note');
		if($get['dmonth'] != ''){
			$this->db->where('dmonth',$get['dmonth']);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		$this->db->order_by('order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	
	public function get_department_office_orders($limit_to = 0 ){
		$get = $this->input->get(array('date_from', 'date_to', 'dyear', 'details'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','DEPT_FILE')
				 ->where('order_type','Order');
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		$this->db->order_by('order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	
	public function get_department_office_documents($limit_to = 0 ,$dusers = ''){
		$get = $this->input->get(array('date_from', 'date_to', 'dyear', 'details'), TRUE);
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS file_id', false)
				 ->from('accounts_reports_files df')
				 ->join('accounts_reports_files u',"u.doc_kind = 'DEPT_FILE_LINK' AND u.dfiles_id = COALESCE(df.legacy_id, df.id)")
				 ->where('df.doc_kind','DEPT_FILE')
				 ->where('u.dusers',$dusers)
				 ->where('df.order_type','Document');
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(df.order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(df.order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('df.dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('df.details',$get['details']);
		}
		$this->db->order_by('df.order_date','desc');
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	
	public function get_department_reconciliaion_documents($limit_to = 0 ,$dusers = ''){
		$get = $this->input->get(array('date_from', 'date_to', 'dyear', 'details'), TRUE);
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS file_id', false)
				 ->from('accounts_reports_files df')
				 ->join('accounts_reports_files u',"u.doc_kind = 'DEPT_FILE_LINK' AND u.dfiles_id = COALESCE(df.legacy_id, df.id)")
				 ->where('df.doc_kind','DEPT_FILE')
				 ->where('u.dusers',$dusers)
				 ->where('df.order_type','Reconciliation');
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(df.order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(df.order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('df.dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('df.details',$get['details']);
		}
		$this->db->order_by('df.order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	public function fetch_dept_records_by_id($id = '', $dusers = ''){
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS file_id', false)->from('accounts_reports_files df')->where('df.doc_kind','DEPT_FILE');
		if ($dusers !== '') {
			$this->db->join('accounts_reports_files u', "u.doc_kind = 'DEPT_FILE_LINK' AND u.dfiles_id = COALESCE(df.legacy_id, df.id)")
					 ->where('u.dusers', $dusers);
		}
		return $this->db->where('COALESCE(df.legacy_id, df.id) =', (int)$id, false)->get()->row_array();
	}
	public function fetch_dept_investment_by_id($id = '', $grnt_cd = ''){
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS recd_id', false)->from('department_registers df')->where('df.reg_type','INVESTMENT')->where('COALESCE(df.legacy_id, df.id) =', (int)$id, false);
		if ($grnt_cd !== '') {
			$this->db->where('df.grnt_cd', $grnt_cd);
		}
		return $this->db->get()->row_array();
	}
	public function fetch_dept_gia_by_id($id = '', $grnt_cd = ''){
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS recd_id', false)->from('department_registers df')->where('df.reg_type','GIA')->where('COALESCE(df.legacy_id, df.id) =', (int)$id, false);
		if ($grnt_cd !== '') {
			$this->db->where('df.grnt_cd', $grnt_cd);
		}
		return $this->db->get()->row_array();
	}
	public function fetch_dept_loan_advance_by_id($id = '', $grnt_cd = ''){
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS la_recd_id', false)->from('department_registers df')->where('df.reg_type','LOAN_ADVANCE')->where('COALESCE(df.legacy_id, df.id) =', (int)$id, false);
		if ($grnt_cd !== '') {
			$this->db->where('df.grnt_cd', $grnt_cd);
		}
		return $this->db->get()->row_array();
	}
	
	public function fetch_try_obsuspense_records_by_id($id = '', $tr_cd = ''){
		$this->db->select('obs.*, COALESCE(obs.legacy_id, obs.id) AS ob_recd_id', false)->from('treasury_adjustments_ir obs')->where('obs.adj_type','OB_SUSPENSE')->where('COALESCE(obs.legacy_id, obs.id) =', (int)$id, false);
		if ($tr_cd !== '') {
			$this->db->where('obs.treasury_code', $tr_cd);
		}
		return $this->db->get()->row_array();
	}
		
	public function fetch_try_correction_slip_records_by_id($id = '', $tr_cd = ''){
		$this->db->select('tcs.*, COALESCE(tcs.legacy_id, tcs.id) AS cs_record_id', false)->from('treasury_adjustments_ir tcs')->where('tcs.adj_type','CORRECTION_SLIP')->where('COALESCE(tcs.legacy_id, tcs.id) =', (int)$id, false);
		if ($tr_cd !== '') {
			$this->db->where('tcs.tr_cd', $tr_cd);
		}
		return $this->db->get()->row_array();
	}
	public function fetch_try_misclassification_records_by_id($id = '', $tr_cd = ''){
		$this->db->select('tm.*, COALESCE(tm.legacy_id, tm.id) AS mc_rec_id', false)->from('treasury_adjustments_ir tm')->where('tm.adj_type','MISCLASSIFICATION')->where('COALESCE(tm.legacy_id, tm.id) =', (int)$id, false);
		if ($tr_cd !== '') {
			$this->db->where('tm.tr_cd', $tr_cd);
		}
		return $this->db->get()->row_array();
	}
	
	public function update_dept_reconciliation_records($id = 0, $users = '', $grnt_cd = ''){
		if ($users !== '' && empty($this->fetch_dept_records_by_id($id, $users))) {
			return false;
		}
		$post = $this->input->post(array('dept_remark','dept_attachment','action_status','dept_user','dept_code','dept_official_name','dept_official_desig','dept_official_contact','dept_date'), TRUE);
		$update = array();
/*		
		if($post['dept_attachment'] != null){
			$update['dept_attachment'] = $post['dept_attachment'];
		}

		if($post['dept_remark'] != ''){
			$update['dept_remark'] = $post['dept_remark'];
		}else{
			$update['dept_remark'] = 'Agreed';	
		}
*/		
		if($post['dept_attachment'] !== ''){
			$update['dept_attachment'] = $post['dept_attachment'];
		}
		
		$update['action_status'] = $post['action_status'];
		$update['dept_remark'] = $post['dept_remark'];
		$update['dept_user'] = $users;
		$update['dept_code'] = $grnt_cd;
		$update['dept_official_name'] = $post['dept_official_name'];
		$update['dept_official_desig'] = $post['dept_official_desig'];
		$update['dept_official_contact'] = $post['dept_official_contact'];
		$update['dept_date'] = (!empty($post['dept_date']) && strtotime($post['dept_date'])) ? date('Y-m-d',strtotime($post['dept_date'])) : null;
		
		if(!empty($update) && $id != ''){
			$this->db->where('doc_kind','DEPT_FILE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('accounts_reports_files',$update);	
		}
		
		return 0;
	}
	public function get_department_warnings_documents($limit_to = 0 ,$dusers = ''){
		$get = $this->input->get(array('date_from', 'date_to', 'dyear', 'details'), TRUE);
		$this->db->select('df.*, COALESCE(df.legacy_id, df.id) AS file_id', false)
				 ->from('accounts_reports_files df')
				 ->join('accounts_reports_files u',"u.doc_kind = 'DEPT_FILE_LINK' AND u.dfiles_id = COALESCE(df.legacy_id, df.id)")
				 ->where('df.doc_kind','DEPT_FILE')
				 ->where('u.dusers',$dusers)
				 ->where('df.order_type','Warning Slip');
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(df.order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(df.order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('df.dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('df.details',$get['details']);
		}
		$this->db->order_by('df.order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
	/*	FOR PDF UPLOAD OPTION

	public function get_department_acdc_bills_documents($limit_to = 0 ,$dusers = ''){
		$get = $this->input->get(array('dmonth', 'dyear', 'details'), TRUE);
		$this->db->select('*')
				 ->from('department_files df')
				 ->join('department_files_to_dept u','u.dfiles_id = df.file_id')
				 ->where('u.dusers',$dusers)
				 ->where('order_type','AC DC Bills');
		if($get['dmonth'] != ''){
			$this->db->where('dmonth',$get['dmonth']);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		$this->db->order_by('order_date','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}	
*/
	public function get_department_acdc_bills_documents($limit_to = 0, $grnt_cd = '' ){
		$get = $this->input->get(array('fin_yr', 'tr_mn','tv_tc_no','ddo',), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','ACDC')
				 ->where('grnt_cd',$grnt_cd);
//				 ->or_where('grnt_cd','00');
		if($get['fin_yr'] != ''){
			$this->db->where('fin_yr',$get['fin_yr']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		if($get['tv_tc_no'] != ''){
			$this->db->where('tv_tc_no',$get['tv_tc_no']);
		}
		if($get['ddo'] != ''){
			$this->db->like('ddo',$get['ddo']);
		}
		$this->db->order_by('grnt_cd','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_department_investment($limit_to = 0, $grnt_cd = '' ){
		$get = $this->input->get(array('yr_ta', 'tr_mn','tv_tc_no','ddo',), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','INVESTMENT')
				 ->where('grnt_cd',$grnt_cd);
		if($get['yr_ta'] != ''){
			$this->db->where('yr_ta',$get['yr_ta']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		if($get['tv_tc_no'] != ''){
			$this->db->where('tv_tc_no',$get['tv_tc_no']);
		}
		if($get['ddo'] != ''){
			$this->db->like('ddo',$get['ddo']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function update_dept_investment_records($id = 0, $users = '', $grnt_cd = ''){
		$post = $this->input->post(array('invst_category','share_no','share_face_val','govt_percentagee','dividend_recpt','interest_recpt','dept_remark','dept_user','dept_official_name','dept_official_desig','dept_official_contact','dept_date'), TRUE);
		$update = array();
		$update['invst_category'] = $post['invst_category'];
		$update['share_no'] = $post['share_no'];
		$update['share_face_val'] = $post['share_face_val'];
		$update['govt_percentagee'] = $post['govt_percentagee'];
		$update['dividend_recpt'] = $post['dividend_recpt'];
		$update['interest_recpt'] = $post['interest_recpt'];
		$update['dept_remark'] = $post['dept_remark'];
		$update['dept_user'] = $users;
		$update['dept_official_name'] = $post['dept_official_name'];
		$update['dept_official_desig'] = $post['dept_official_desig'];
		$update['dept_official_contact'] = $post['dept_official_contact'];
		$update['dept_date'] = (!empty($post['dept_date']) && strtotime($post['dept_date'])) ? date('Y-m-d',strtotime($post['dept_date'])) : null;
		$update['update_dt'] = date('Y-m-d H:i:s');
		if(!empty($update) && $id != ''){
			$this->db->where('reg_type','INVESTMENT')->where('COALESCE(legacy_id, id) =', (int)$id, false);
			if ($grnt_cd !== '') {
				$this->db->where('grnt_cd', $grnt_cd);
			}
			$this->db->update('department_registers',$update);	
		}
		
		return 0;
	}
	
	public function get_department_gia_uc($limit_to = 0, $grnt_cd = '' ){
		$get = $this->input->get(array('fin_yr', 'tr_mn','tv_tc_no','ddo',), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','GIA')
				 ->where('grnt_cd',$grnt_cd);
		if($get['fin_yr'] != ''){
			$this->db->where('fin_yr',$get['fin_yr']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		if($get['tv_tc_no'] != ''){
			$this->db->where('tv_tc_no',$get['tv_tc_no']);
		}
		if($get['ddo'] != ''){
			$this->db->like('ddo',$get['ddo']);
		}
		$this->db->order_by('fin_yr','desc');
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function update_dept_gia_records($id = 0, $users = '', $grnt_cd = ''){
		$post = $this->input->post(array('credit_to_bank','uc_ref_no','uc_ref_date','utilised_amt','dept_remark','dept_user','dept_official_name','dept_official_desig','dept_official_contact','dept_date'), TRUE);
		$update = array();
		$update['credit_to_bank'] = !empty($post['credit_to_bank']) ? $post['credit_to_bank']: '';
		$update['uc_ref_no'] = !empty($post['uc_ref_no']) ? $post['uc_ref_no']: '';
		$update['uc_ref_date'] = !empty($post['uc_ref_date']) ? date('Y-m-d',strtotime($post['uc_ref_date'])) : '';
		$update['utilised_amt'] = !empty($post['utilised_amt']) ? $post['utilised_amt']: '';
		$update['dept_remark'] = !empty($post['dept_remark']) ? $post['dept_remark']: '';
		$update['dept_user'] = $users;
		$update['dept_official_name'] = $post['dept_official_name'];
		$update['dept_official_desig'] = $post['dept_official_desig'];
		$update['dept_official_contact'] = $post['dept_official_contact'];
		$update['dept_date'] = (!empty($post['dept_date']) && strtotime($post['dept_date'])) ? date('Y-m-d',strtotime($post['dept_date'])) : null;
		
		if(!empty($update) && $id != ''){
			$this->db->where('reg_type','GIA')->where('COALESCE(legacy_id, id) =', (int)$id, false);
			if ($grnt_cd !== '') {
				$this->db->where('grnt_cd', $grnt_cd);
			}
			$this->db->update('department_registers',$update);	
		}
		
		return 0;
	}
	
	
	public function get_department_loan_advance($limit_to = 0, $grnt_cd = '' ){
		$get = $this->input->get(array('fin_yr', 'tr_mn','tv_tc_no','ddo',), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS la_recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','LOAN_ADVANCE')
				 ->where('grnt_cd',$grnt_cd);
		if($get['fin_yr'] != ''){
			$this->db->where('fin_yr',$get['fin_yr']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		if($get['tv_tc_no'] != ''){
			$this->db->where('tv_tc_no',$get['tv_tc_no']);
		}
		if($get['ddo'] != ''){
			$this->db->like('ddo',$get['ddo']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function update_dept_loan_adv_records($id = 0, $users = '', $grnt_cd = ''){
		$records = $this->input->post(array('dept_remark','dept_attachment','dept_user','dept_official_name','dept_official_desig','dept_official_contact','dept_date'), TRUE);
		
		$update = array();
		if($records['dept_remark'] != ''){$update['dept_remark'] = $records['dept_remark'];}
		if($records['dept_attachment'] != ''){$update['dept_attachment'] = $records['dept_attachment'];}
		$update['dept_user'] = $users;
		$update['dept_official_name'] = $records['dept_official_name'];
		$update['dept_official_desig'] = $records['dept_official_desig'];
		$update['dept_official_contact'] = $records['dept_official_contact'];
		$update['dept_date'] = !empty($records['dept_date']) ? date('Y-m-d',strtotime($records['dept_date'])) : '';		
		$update['update_dt'] = date('Y-m-d H:i:s');
		
		if(!empty($update) && $id != ''){
			$this->db->where('reg_type','LOAN_ADVANCE')->where('COALESCE(legacy_id, id) =', (int)$id, false);
			if ($grnt_cd !== '') {
				$this->db->where('grnt_cd', $grnt_cd);
			}
			$this->db->update('department_registers',$update);	
		}
		
		return 0;
	}
	public function get_all_demand_no_list(){
		$res = $this->db->select ('grnt_cd')
						->from('stakeholder_masters')
						->where('entity_type','DEPARTMENT')
						->order_by('grnt_cd','asc')
						->group_by('grnt_cd')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_invst_fin_yr_list(){
		$res = $this->db->select ('yr_ta')
						->from('department_registers')
						->where('reg_type','INVESTMENT')
						->order_by('yr_ta','asc')
						->group_by('yr_ta')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_acdc_fin_yr_list(){
		$res = $this->db->select ('fin_yr')
						->from('department_registers')
						->where('reg_type','ACDC')
						->order_by('fin_yr','asc')
						->group_by('fin_yr')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_gia_fin_yr_list(){
		$res = $this->db->select ('fin_yr')
						->from('department_registers')
						->where('reg_type','GIA')
						->order_by('fin_yr','asc')
						->group_by('fin_yr')
						->get()
						->result_array();
		return $res;
	}
	
	public function get_all_obsuspense_fin_yr_list(){
		$res = $this->db->select ('fin_year')
						->from('treasury_adjustments_ir')
						->where('adj_type','OB_SUSPENSE')
						->order_by('fin_year','asc')
						->group_by('fin_year')
						->get()
						->result_array();
		return $res;
	}
	
	public function get_all_misclassification_fin_yr_list(){
		$res = $this->db->select ('yr_ta')
						->from('treasury_adjustments_ir')
						->where('adj_type','MISCLASSIFICATION')
						->order_by('yr_ta','asc')
						->group_by('yr_ta')
						->get()
						->result_array();
		return $res;
	}
	public function get_treasury_name($users=''){
		$res = $this->db->select ('tr_nm')
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->where('tr_cd',$users)
						->order_by('tr_nm','asc')
						->group_by('tr_nm')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_district_list(){
		$res = $this->db->select ('dist_name')
						->from('stakeholder_masters')
						->where('entity_type','DISTRICT')
						->order_by('dist_name','asc')
						->group_by('dist_name')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_treasury_list(){
		$res = $this->db->select ('tr_nm')
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->order_by('tr_nm','asc')
						->group_by('tr_nm')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_treasury_code_list(){
		$res = $this->db->select ('tr_cd')
						->from('stakeholder_masters')
						->where('entity_type','TREASURY')
						->order_by('tr_cd','asc')
						->group_by('tr_cd')
						->get()
						->result_array();
		return $res;
	}
	public function get_all_treasury_report_list(){
		$res = $this->db->select ('report_type')
						->from('accounts_reports_files')
						->where('doc_kind','TRY_REPORT')
						->order_by('report_type','asc')
						->group_by('report_type')
						->get()
						->result_array();
		return $res;
	}
	public function get_investment_download($office_code = 'AGAE',$status='Active'){
		$post = $this->input->post(array('grnt_cd','fin_yr','tr_mn'), TRUE);
		
		$res = $this->db->select('em.*, COALESCE(em.legacy_id, em.id) AS recd_id', false)
						->from('department_registers em')
						->where('em.reg_type','INVESTMENT');
//						->where('em.status',$status);
		if($post['grnt_cd'] != ''){
			$this->db->where('em.grnt_cd',$post['grnt_cd']);
		}
		if($post['fin_yr'] != ''){
			$this->db->where('em.fin_yr',$post['fin_yr']);
		}
		if($post['tr_mn'] != ''){
			$this->db->where('em.tr_mn',$post['tr_mn']);
		}
		
		$res = $this->db->order_by('em.grnt_cd','asc')
						->get()
						->result_array();
		return $res;
	}		
	public function get_gia_download($office_code = 'AGAE',$status='Active'){
		$post = $this->input->post(array('grnt_cd','fin_yr','tr_mn'), TRUE);
		
		$res = $this->db->select('em.*, COALESCE(em.legacy_id, em.id) AS recd_id', false)
						->from('department_registers em')
						->where('em.reg_type','GIA');
//						->where('em.status',$status);
		if($post['grnt_cd'] != ''){
			$this->db->where('em.grnt_cd',$post['grnt_cd']);
		}
		if($post['fin_yr'] != ''){
			$this->db->where('em.fin_yr',$post['fin_yr']);
		}
		if($post['tr_mn'] != ''){
			$this->db->where('em.tr_mn',$post['tr_mn']);
		}
		
		$res = $this->db->order_by('em.grnt_cd','asc')
						->get()
						->result_array();
		return $res;
	}	
	public function get_treasury_review_report($limit_to = 0 ){
		$post = $this->input->post(array('dyear'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','TRY_ORDER')
						->where('order_type','Treasury Review Report');
		
		if($post['dyear'] != ''){
			$this->db->where('dyear',$post['dyear']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}

	public function get_treasury_office_orders($limit_to = 0 ){
		$get = $this->input->get(array('date_from','date_to','dyear','details'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','TRY_ORDER')
						->where('order_type','All Circular');
		
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('details',$get['details']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_treasury_office_documents($limit_to = 0, $tusers = '' ){
		$get = $this->input->get(array('date_from','date_to','dyear','details'), TRUE);
		$this->db->select('ot.*, COALESCE(ot.legacy_id, ot.id) AS file_id', false)
						->from('accounts_reports_files ot')
						->join('accounts_reports_files e',"e.doc_kind = 'TRY_ORDER_LINK' AND e.tfiles_id = COALESCE(ot.legacy_id, ot.id)")
						->where('ot.doc_kind','TRY_ORDER')
						->where('e.tusers',$tusers)
						->where('ot.order_type','Document');
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(ot.order_date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(ot.order_date) <= ',$t_date);
		}
		if($get['dyear'] != ''){
			$this->db->where('ot.dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('ot.details',$get['details']);
		}
		
		$this->db->order_by('COALESCE(ot.legacy_id, ot.id)','desc', false)
				 ->group_by('ot.id');
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_office_matrix($limit_to = 0, $tusers = '' ){
		$get = $this->input->get(array('dmonth','dyear','details'), TRUE);
		$this->db->select('ot.*, COALESCE(ot.legacy_id, ot.id) AS file_id', false)
						->from('accounts_reports_files ot')
						->join('accounts_reports_files e',"e.doc_kind = 'TRY_ORDER_LINK' AND e.tfiles_id = COALESCE(ot.legacy_id, ot.id)")
						->where('ot.doc_kind','TRY_ORDER')
						->where('e.tusers',$tusers)
						->where('ot.order_type','Document');

		if($get['dmonth'] != ''){
			$this->db->where('ot.dmonth',$get['dmonth']);
		}
		if($get['dyear'] != ''){
			$this->db->where('ot.dyear',$get['dyear']);
		}
		if($get['details'] != ''){
			$this->db->like('ot.details',$get['details']);
		}
		
		$this->db->order_by('COALESCE(ot.legacy_id, ot.id)','desc', false)
				 ->group_by('ot.id');
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_office_inspection_report($limit_to = 0, $tusers = '' ){
		$get = $this->input->get(array('dmonth','dyear'), TRUE);
		$this->db->select('ot.*, COALESCE(ot.legacy_id, ot.id) AS file_id', false)
						->from('accounts_reports_files ot')
						->join('accounts_reports_files e',"e.doc_kind = 'TRY_ORDER_LINK' AND e.tfiles_id = COALESCE(ot.legacy_id, ot.id)")
						->where('ot.doc_kind','TRY_ORDER')
						->where('e.tusers',$tusers)
						->where('ot.order_type','Inspection Report');
		if(($get['dmonth'] ?? '') != ''){
			$this->db->where('ot.dmonth',$get['dmonth']);
		}
		if(($get['dyear'] ?? '') != ''){
			$this->db->where('ot.dyear',$get['dyear']);
		}
		$this->db->order_by('COALESCE(ot.legacy_id, ot.id)','desc', false)
				 ->group_by('ot.id');
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_reports_all($limit_to = 0, $users = '' ){
		$get = $this->input->get(array('report_year', 'report_month'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS report_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','TRY_REPORT')
						->where('tr_cd',$users);
						
		if($get['report_year'] != ''){
			$this->db->where('report_year',$get['report_year']);
		}
		if($get['report_month'] != ''){
			$this->db->where('report_month',$get['report_month']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
		
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_tresury_obsuspense_records($limit_to = 0, $treasury_code = '' ){
		$get = $this->input->get(array('fin_year', 'month_tr'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS ob_recd_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','OB_SUSPENSE')
				 ->where('treasury_code',$treasury_code);
//				 ->or_where('ob_recd_id','00');
				 
		if($get['fin_year'] != ''){
			$this->db->where('fin_year',$get['fin_year']);
		}
		if($get['month_tr'] != ''){
			$this->db->where('month_tr',$get['month_tr']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function update_try_obsuspense_records($id = 0, $users = ''){
		$post = $this->input->post(array('try_remark','try_attachment','try_official_name','try_official_desig','try_official_contact','try_date','action_status','update_dt'), TRUE);
		$update = array();

		if($post['try_attachment'] !== ''){
			$update['try_attachment'] = $post['try_attachment'];
		}
		$update['try_user'] = $users;
		$update['try_remark'] = $post['try_remark'];
		$update['try_official_name'] = $post['try_official_name'];
		$update['try_official_desig'] = $post['try_official_desig'];
		$update['try_official_contact'] = $post['try_official_contact'];
		$update['try_date'] = (!empty($post['try_date']) && strtotime($post['try_date'])) ? date('Y-m-d',strtotime($post['try_date'])) : null;
		$update['action_status'] = 'Uploaded';
		$update['update_dt'] = date('Y-m-d H:i:s');
		
		if(!empty($update) && $id != ''){
			$this->db->where('adj_type','OB_SUSPENSE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('treasury_code',$users)->update('treasury_adjustments_ir',$update);	
		}
		
		return 0;
	}
	public function update_try_misclassification_records($id = 0, $users = ''){
		$post = $this->input->post(array('try_remark','try_official_name','try_official_desig','try_official_contact','try_date','action_status','update_dt'), TRUE);
		$update = array();

		$update['try_remark'] = $post['try_remark'];
		$update['try_official_name'] = $post['try_official_name'];
		$update['try_official_desig'] = $post['try_official_desig'];
		$update['try_official_contact'] = $post['try_official_contact'];
		$update['try_date'] = (!empty($post['try_date']) && strtotime($post['try_date'])) ? date('Y-m-d',strtotime($post['try_date'])) : null;
		$update['action_status'] = 'Updated';
		$update['update_dt'] = date('Y-m-d H:i:s');
		
		if(!empty($update) && $id != ''){
			$this->db->where('adj_type','MISCLASSIFICATION')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('tr_cd',$users)->update('treasury_adjustments_ir',$update);	
		}
		
		return 0;
	}
	public function get_tresury_outsttanding_paras($limit_to = 0, $tr_cd = '' ){
		$get = $this->input->get(array('para_year', 'para_month','para_status'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS para_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','IR_PARA')
				 ->where('tr_cd',$tr_cd);
//				 ->where('para_status','Pending')
//				 ->or_where('record_id','00');
				 
		if($get['para_year'] != ''){
			$this->db->where('para_year',$get['para_year']);
		}
		if($get['para_month'] != ''){
			$this->db->where('para_month',$get['para_month']);
		}
		if($get['para_status'] != ''){
			$this->db->where('para_status',$get['para_status']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','asc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_tresury_misclassification_records($limit_to = 0, $tr_cd = '' ){
		$get = $this->input->get(array('yr_ta', 'tr_mn'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS mc_rec_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','MISCLASSIFICATION')
				 ->where('tr_cd',$tr_cd);
//				 ->or_where('mc_rec_id','00');
				 
		if($get['yr_ta'] != ''){
			$this->db->where('yr_ta',$get['yr_ta']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_tresury_all_correctionslip_records($limit_to = 0, $tr_cd = '' ){
		$get = $this->input->get(array('yr_ta', 'tr_mn'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cs_record_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','CORRECTION_SLIP')
				 ->where('tr_cd',$tr_cd);
//				 ->or_where('cs_record_id','00');
				 
		if($get['yr_ta'] != ''){
			$this->db->where('yr_ta',$get['yr_ta']);
		}
		if($get['tr_mn'] != ''){
			$this->db->where('tr_mn',$get['tr_mn']);
		}
		
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function add_try_correction_slip($users = ''){
		$post =  $this->input->post(array('tr_cd','tr_name','yr_ta','tr_mn','lop_cac','mjh_cd','smjh_cd','mih_cd','sbh_cd','dtlh_cd','sdtlh_cd','tv_tc_no','cv_cd','amt_ded_add','lop_cac_amt','actual_amt','reasons','upload_dt','try_lop_cac','mjh_cd_new','smjh_cd_new','mih_cd_new','sbh_cd_new','dtlh_cd_new','sdtlh_cd_new','try_tv_tc_no','cv_cd_new','try_amt_ded_add','try_lop_cac_amt','try_actual_amt','try_remark','try_attachment','try_official_name','try_official_desig','try_official_contact','try_date','action_status','update_dt'), TRUE);
		$post['adj_type'] = 'CORRECTION_SLIP';
		$post['tr_cd'] = $users;
		$post['upload_dt'] = date('Y-m-d H:i:s');
		$post['try_date'] = (!empty($post['try_date']) && strtotime($post['try_date'])) ? date('Y-m-d',strtotime($post['try_date'])) : null;
		$post['update_dt'] =  date('Y-m-d H:i:s');
		$post['action_status'] = 'Submitted';

		$this->db->insert('treasury_adjustments_ir',$post);
		return true;
	}
	
	public function get_treasury_status_dashboard(){
		return $this->get_all_treasury_status_dashboard();
	}

	public function get_treasury_status_try_list(){
		$results =  $this->db->select('m.tr_cd,tr_nm')
							 ->from('stakeholder_masters m')
							 ->where('m.entity_type', 'TREASURY')
							 ->get()
							 ->result_array();
		return $results;
	}


	public function get_treasury_status_misclass(){
		$results =  $this->db->select('tr_cd,count(*) misc')
							 ->from('treasury_adjustments_ir')
							 ->where('adj_type', 'MISCLASSIFICATION')
							 ->where('action_status', 'Pending')
							 ->group_by('tr_cd')
							 ->order_by('tr_cd')
							 ->get()
							 ->result_array();
		return $results;
	}
	
	public function get_treasury_status_obsuspense(){
		$results =  $this->db->select('treasury_code AS tr_cd,count(*) obsc')
							 ->from('treasury_adjustments_ir')
							 ->where('adj_type', 'OB_SUSPENSE')
							 ->where('action_status', 'Pending')
							 ->group_by('treasury_code')
							 ->order_by('treasury_code')
							 ->get()
							 ->result_array();
		return $results;
	}
	
	public function get_treasury_status_paras(){
		$results =  $this->db->select('tr_cd,count(*) parac')
							 ->from('treasury_adjustments_ir')
							 ->where('adj_type', 'IR_PARA')
							 ->where('para_status', 'Pending')
							 ->group_by('tr_cd')
							 ->order_by('tr_cd')
							 ->get()
							 ->result_array();
		return $results;
	}
	
	public function get_treasury_status_cmomos(){
		$results =  $this->db->select('tr_cd,count(*) memos')
							 ->from('treasury_adjustments_ir')
							 ->where('adj_type', 'CORRECTION_SLIP')
							 ->group_by('tr_cd')
							 ->order_by('tr_cd')
							 ->get()
							 ->result_array();
		return $results;
	}
	
	public function get_all_treasury_status_dashboard(){
		$results =  $this->db->select("m.tr_cd,m.tr_nm,COUNT(DISTINCT CASE WHEN tm.action_status = 'Pending' THEN tm.id END) AS misc,COUNT(DISTINCT CASE WHEN ob.action_status = 'Pending' THEN ob.id END) AS obc,COUNT(DISTINCT cs.id) AS csc,COUNT(DISTINCT CASE WHEN ip.para_status = 'Pending' THEN ip.id END) AS ipc", false)
							 ->from('stakeholder_masters m')
							 ->join('treasury_adjustments_ir tm',"tm.adj_type = 'MISCLASSIFICATION' AND tm.tr_cd = m.tr_cd",'left')
							 ->join('treasury_adjustments_ir ob',"ob.adj_type = 'OB_SUSPENSE' AND ob.treasury_code = m.tr_cd",'left')
						     ->join('treasury_adjustments_ir cs',"cs.adj_type = 'CORRECTION_SLIP' AND cs.tr_cd = m.tr_cd",'left')
						     ->join('treasury_adjustments_ir ip',"ip.adj_type = 'IR_PARA' AND ip.tr_cd = m.tr_cd",'left')
							 ->where('m.entity_type', 'TREASURY')
							 ->group_by(array('m.tr_cd', 'm.tr_nm'))
							 ->order_by('m.tr_nm')
							 ->get()
							 ->result_array();
		return $results;
	}
	
	public function add_Try_list_ToTreasuryStatus($try_list){
		return 0;
	}
	public function update_misclass_ToTreasuryStatus($misclass){
		return 0;
	}
	public function update_obsuspens_ToTreasuryStatus($obsuspens){
		return 0;
	}
	public function update_irparas_ToTreasuryStatus($irparas){
		return 0;
	}
	public function update_cmemos_ToTreasuryStatus($cmemos){
		return 0;
	}
	
	public function get_all_treasury_insp_records($limit_to=0,$office = 'AGAE',$wing = 'administration'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS tinsp_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','INSPECTION_MASTER')
//				 ->where('office',$office)
//				 ->where('wing',$wing)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('fin_year',$get['search']);
				$this->db->or_like('tr_nm',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_employee_inspection_records($limit_to = 0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS insp_rec_id', false)
				 ->from('employee_bills_property')
				 ->where('claim_kind','TRY_INSP_DUTY')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('try_insp_prg_id',$get['search']);
				$this->db->or_like('empid',$get['search']);
				$this->db->or_like('name',$get['search']);
				$this->db->or_like('try_insp_year',$get['search']);
				$this->db->or_like('try_insp_month',$get['search']);
				$this->db->or_like('insp_party_nos',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_all_inspection_ids(){
		$res = $this->db->select ('try_insp_id')
						->from('treasury_adjustments_ir')
						->where('adj_type','INSPECTION_MASTER')
						->order_by('try_insp_id','desc')
						->group_by('try_insp_id')
						->get()
						->result_array();
		return $res;
	}
	
	public function get_all_treasuries_inspected(){
		$res = $this->db->select ('treasury_nm')
						->from('employee_bills_property')
						->where('claim_kind','TRY_INSP_DUTY')
						->order_by('treasury_nm','desc')
						->group_by('treasury_nm')
						->get()
						->result_array();
		return $res;
	}
	public function get_last_inspection_id(){
		$res = $this->db->select ('upload_dt,COALESCE(legacy_id, id) AS max_id', false)
						->from('treasury_adjustments_ir')
						->where('adj_type','INSPECTION_MASTER')
						->order_by('COALESCE(legacy_id, id)','desc', false)
						->limit(1)
						->get()
						->row_array();
		return $res;
	}
	
	public function get_all_employees_try_inspection($office = 'AGAE'){
		$post = $this->input->post(array('try_insp_year','try_insp_month', 'treasury_nm'), TRUE);
		$res = $this->db->select('et.*, COALESCE(et.legacy_id, et.id) AS insp_rec_id', false)
						->from('employee_bills_property et')
						->where('et.claim_kind','TRY_INSP_DUTY');
		if($post['try_insp_year'] != ''){
			$this->db->where('et.try_insp_year',$post['try_insp_year']);
		}	
		if($post['try_insp_month'] != ''){
			$this->db->where('et.try_insp_month',$post['try_insp_month']);
		}	
		if($post['treasury_nm'] != ''){
			$this->db->where('et.treasury_nm',$post['treasury_nm']);
		}							
		$res = $this->db->order_by('COALESCE(et.legacy_id, et.id)','asc', false)
						->get()
						->result_array();
		return $res;
	}
	
	public function get_inspection_order_print($id = 0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS tinsp_id', false)
						 ->from('treasury_adjustments_ir')
						 ->where('adj_type','INSPECTION_MASTER')
						 ->where('try_insp_id',$id)
						 ->get()
						 ->row_array();
	}
	
	public function get_emp_inspectors_list($id = 0){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS insp_rec_id', false)
				->from('employee_bills_property')
				->where('claim_kind','TRY_INSP_DUTY')
				->where('try_insp_prg_id',$id)
				->order_by('name','desc')
				->get()
				->result_array();
		return $res;
	}
	public function get_try_inspection_master_details($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS tinsp_id', false)
						 ->from('treasury_adjustments_ir')
						 ->where('adj_type','INSPECTION_MASTER')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	public function get_try_inspection_record_details($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS insp_rec_id', false)
						 ->from('employee_bills_property')
						 ->where('claim_kind','TRY_INSP_DUTY')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	
	public function update_inspection_master_record($id=0){
		$post = $this->input->post(array('insp_year','insp_month','tr_nm','dist_nm','period_under_insp','insp_party_no','insp_from','insp_to','insp_days','distance_hq','report_hq','insp_order','order_date','try_ir_no','try_ir_date','nos_ir_paras','ir_file_link'), TRUE);
		$update = array();
		$update['insp_year'] = $post['insp_year'];
		$update['insp_month'] = $post['insp_month'];
		$update['tr_nm'] = $post['tr_nm'];
		$update['dist_nm'] = $post['dist_nm'];
		$update['period_under_insp'] = $post['period_under_insp'];
		$update['insp_party_no'] = $post['insp_party_no'];
		$update['insp_from'] = !empty($post['insp_from']) ? date('Y-m-d',strtotime($post['insp_from'])) : '';
		$update['insp_to'] = !empty($post['insp_to']) ? date('Y-m-d',strtotime($post['insp_to'])) : '';
		$update['insp_days'] = $post['insp_days'];
		$update['distance_hq'] = $post['distance_hq'];
		$update['report_hq'] = !empty($post['report_hq']) ? date('Y-m-d',strtotime($post['report_hq'])) : '';
		$update['insp_order'] = $post['insp_order'];
		$update['order_date'] = !empty($post['order_date']) ? date('Y-m-d',strtotime($post['order_date'])) : '';
		$update['try_ir_no'] = $post['try_ir_no'];
		$update['try_ir_date'] = !empty($post['try_ir_date']) ? date('Y-m-d',strtotime($post['try_ir_date'])) : '';
		$update['nos_ir_paras'] = $post['nos_ir_paras'];
		$update['ir_file_link'] = $post['ir_file_link'];
		
		if(!empty($update) && $id != ''){
			$this->db->where('adj_type','INSPECTION_MASTER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('treasury_adjustments_ir',$update);
		}
	}
	
	public function update_treasury_inspector_record($id=0){
		$post = $this->input->post(array('advance_bill_no','adv_bill_date','adv_bill_amt','bill_no','bill_date','bill_amt','insp_status'), TRUE);
		$update = array();
		$update['advance_bill_no'] = $post['advance_bill_no'];
		$update['adv_bill_date'] = !empty($post['adv_bill_date']) ? date('Y-m-d',strtotime($post['adv_bill_date'])) : '';
		$update['adv_bill_amt'] = $post['adv_bill_amt'];
		$update['bill_no'] = $post['bill_no'];
		$update['bill_date'] = !empty($post['bill_date']) ? date('Y-m-d',strtotime($post['bill_date'])) : '';
		$update['bill_amt'] = $post['bill_amt'];
		$update['insp_status'] = $post['insp_status'];
		
		if(!empty($update) && $id != ''){
			$this->db->where('claim_kind','TRY_INSP_DUTY')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('employee_bills_property',$update);
		}
	}
	
	public function getInspectionPrgByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS tinsp_id', false)
				->from('treasury_adjustments_ir')
				->where('adj_type','INSPECTION_MASTER')
				->where('try_insp_id',$id)
//				->where('office',$office)
				->get()
				->row_array();
	}
	
	public function getInspectionPrgToEmployees($id){
		$res =  $this->db->select('group_concat(empid) as emp_ids')
		     ->from('treasury_adjustments_ir')
			 ->where('adj_type','INSPECTION_EMP')
			 ->where('inspection_id',$id)
			 ->get()->row_array();
		return !empty($res) ? explode(',',$res['emp_ids']) : array();
	}
	
	public function add_inspection_to_employee($id,$emp_concerned){
		if(is_array($emp_concerned)){
			$email = '';
			foreach($emp_concerned as $empid=>$mobile){
				send_OSMS($mobile); // from helper
				$this->db->insert('treasury_adjustments_ir',array('adj_type'=>'INSPECTION_EMP','inspection_id'=>$id,'empid'=>$empid));
			}
		}
	}
	public function update_inspection_to_employee($id,$emp_concerned){
		if(is_array($emp_concerned)){
			foreach($emp_concerned as $empid=>$mobile){
				$this->db->where('adj_type','INSPECTION_EMP')->where('inspection_id',$id)->where('empid',$empid)->delete('treasury_adjustments_ir');
				send_OSMS($mobile); // from helper
				$this->db->insert('treasury_adjustments_ir',array('adj_type'=>'INSPECTION_EMP','inspection_id'=>$id,'empid'=>$empid));
			}
		}
	}
	
	public function emp_inspection_details_record( $try_insp_prg_id = '', $emp_concerned = ''){
		// sql 1	
		$res2 = $this->db->select('*, COALESCE(legacy_id, id) AS tinsp_id', false)
						 ->from('treasury_adjustments_ir')
						 ->where('adj_type','INSPECTION_MASTER')
						 ->where('try_insp_id',$try_insp_prg_id)
						 ->get()
						 ->row_array();
		if(empty($res2)){
			return array($res2);
		}
		// sql 2
	if(is_array($emp_concerned)){
		foreach($emp_concerned as $empid=>$mobile){
		$res1 = $this->db->select('*, legacy_e_id AS e_id', false)
						 ->from('employee_profiles')->where('empid',$empid)
						 ->get()
						 ->row_array();
		if(empty($res1)){
			return array($res1);
		}
// sql 3	
		$res3 = $this->db->select('*, COALESCE(legacy_id, id) AS sign_id', false)
						 ->from('admin_users')
						 ->where('record_type','SIGN_AUTHORITY')
						 ->where('desig_code','dagadmn')
						 ->get()->row_array();
		if(empty($res2)){
			return array($res2);
		}

//merge sql 1, sql 2 and sql 3			
		$res = array_merge($res1,$res2,$res3);
//insert into table
		$res4 = $this->db->select('*, COALESCE(legacy_id, id) AS insp_rec_id', false)
						 ->from('employee_bills_property')
						 ->where('claim_kind','TRY_INSP_DUTY')
						 ->where('empid',$empid)
						 ->where('try_insp_prg_id',$try_insp_prg_id)
						 ->get()
						 ->row_array();
		if(empty($res4)){
				$this->db->insert('employee_bills_property',array('claim_kind'=>'TRY_INSP_DUTY','try_insp_prg_id'=>$try_insp_prg_id,'try_insp_year'=>$res['insp_year'],'try_insp_month'=>$res['insp_month'],'try_insp_order'=>$res['insp_order'],'insp_order_date'=>$res['order_date'],
				'insp_party_nos'=>$res['insp_party_no'],'treasury_nm'=>$res['tr_nm'],'dist_nam'=>$res['dist_nm'],'period_under_inspct'=>$res['period_under_insp'],'description'=>$res['description'],'try_insp_from'=>$res['insp_from'],'try_insp_to'=>$res['insp_to'],
				'insp_days'=>$res['insp_days'],'insp_assign_dt'=>$res['inps_assign_dt'],
				'empid'=>$empid,'name'=>$res['empname'],'desig'=>$res['desig'],'group_nm'=>$res['group_name'],'emp_section'=>$res['section'],'office_nm'=>$res['office'],
				'officer_name'=>$res['officer_name'],'officer_desig'=>$res['officer_desig'],'sign_tag'=>$res['sign_tag']));
		}
		}
	}	
	return true;

	}
	
	public function employee_trainings($limit_to = 0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*')
				 ->from('employee_training_records')
				 ->where('trg_role','PARTICIPANT')
				 ->order_by('training_from','desc');
		
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('training_id',$get['search']);
				$this->db->or_like('empid',$get['search']);
				$this->db->or_like('name',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_transfer_master($limit_to=0,$office = 'AGAE',$wing = 'administration'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS transf_id', false)
				 ->from('sections_and_transfers')
				 ->where('sec_kind','TRANSFER_MASTER')
				 ->where('transf_group','ACCOUNTS')
//				 ->where('wing',$wing)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('transf_order_no',$get['search']);
				$this->db->or_like('transf_year',$get['search']);
				$this->db->or_like('description',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_employee_transfer_records($limit_to = 0, $t_id = ''){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS sec_tnsf_id', false)
				 ->from('sections_and_transfers')
				 ->where('sec_kind','TRANSFER_DETAIL')
				 ->where('order_group','ACCOUNTS')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('trans_ord_id',$get['search']);
				$this->db->or_like('emp_id',$get['search']);
				$this->db->or_like('emp_name',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
		public function get_admin_section_allotted($limit_to = 0, $office = 'AGAE', $id = ''){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('e.*,a.*, COALESCE(a.legacy_id, a.id) AS sallot_id', false)
				 ->from('sections_and_transfers e')
				 ->join('sections_and_transfers a',"a.sec_kind = 'ALLOTMENT_EMP' AND a.empid_inch_bo = e.empid",'right')
				 ->where('e.sec_kind','ALLOTMENT_DETAIL')
				 ->where('e.present_group','ACCOUNTS')
				 ->where('e.status','Active')
				 ->order_by('COALESCE(a.legacy_id, a.id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('e.empid',$get['search']);
				$this->db->or_like('e.emp_name',$get['search']);
			$this->db->group_end();
		}
		$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
}// End of class