<?php
class Wing_model extends CI_Model {

	function __construct(){
		parent::__construct();
	}

	private function _syncRag(string $method, int $id): void {
		if ($id <= 0) return;
		try {
			require_once APPPATH . 'services/RagSearchService.php';
			$rag = new RagSearchService($this);
			$rag->{$method}($id);
		} catch (\Throwable $e) {
			log_message('error', 'Auto-RAG sync error (' . $method . '): ' . $e->getMessage());
		}
	}

	private function _deleteRag(string $sourceType, int $id): void {
		if ($id <= 0) return;
		try {
			require_once APPPATH . 'services/RagSearchService.php';
			$rag = new RagSearchService($this);
			$rag->deleteDocumentIndex($sourceType, $id);
		} catch (\Throwable $e) {
			log_message('error', 'Auto-RAG delete error (' . $sourceType . '): ' . $e->getMessage());
		}
	}

	public function getTenderNoticeByID($id = 0,$office='AGAE'){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS tender_id', false)->from('notices_bulletins_faq')->where('item_type','TENDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->get()->row_array();
		return $res;
	}
	public function addTenderNotice($update_array=array()){
		if(empty($update_array)){return 0;} 
		$update_array['item_type'] = 'TENDER';
		$this->db->insert('notices_bulletins_faq',$update_array);
		$id = (int)$this->db->insert_id();
		$this->_syncRag('syncTenderById', $id);
		return $id;
	}
	public function updateTenderNotice($id = 0, $update_array=array()){
		if(empty($update_array)){return $id;} 
		$this->db->where('item_type','TENDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq',$update_array);
		$this->_syncRag('syncTenderById', (int)$id);
		return $id;
	}
	public function deleteTenderNoticeByID($id = 0){
		$this->db->where('item_type','TENDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
		$this->_deleteRag('tender', (int)$id);
	}
	public function getCircularOfficeOrderByID($id = 0,$office='AGAE'){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)->from('notices_bulletins_faq')->where('item_type','CIRCULAR')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->get()->row_array();
		return $res;
	}
	public function addCircularOfficeOrder($update_array=array()){
		if(empty($update_array)){return 0;} 
		$update_array['item_type'] = 'CIRCULAR';
		$this->db->insert('notices_bulletins_faq',$update_array);
		$id = (int)$this->db->insert_id();
		$this->_syncRag('syncCircularById', $id);
		return $id;
	}
	public function updateCircularOfficeOrder($id = 0, $update_array=array(),$office='AGAE'){
		if(empty($update_array)){return $id;} 
		$this->db->where('item_type','CIRCULAR')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->update('notices_bulletins_faq',$update_array);
		$this->_syncRag('syncCircularById', (int)$id);
		return $id;
	}
	public function deleteCircularOfficeOrderByID($id = 0){
		$this->db->where('item_type','CIRCULAR')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
		$this->_deleteRag('circular', (int)$id);
	}
	
	public function get_admin_circular_office_order($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
//ADD
         if($get['wing'] != ''&& strtolower($get['wing']) != 'all'){
			$this->db->where('wing',$get['wing']);
		}
		if($get['search'] != ''){
			$this->db->like('wing',$get['search']);
		}

//END
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}

	public function getApplicationExamByID($id = 0 ){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS appl_id', false)->from('employee_exams')->where('exam_kind','DEPT_EXAM')->where('COALESCE(legacy_id, id) =', (int)$id, false)->get()->row_array();
		return $res;
	}
	public function deleteApplicationExamByID($id = 0){
		$this->db->where('exam_kind','DEPT_EXAM')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('employee_exams');
	}
	
	public function get_pension_circular_office_order($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office)
				 ->where('wing','pension')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_gpf_circular_office_order($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office)
				 ->where('wing','fund')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_accounts_circular_office_order($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office)
				 ->where('wing','accounts')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_dacadre_circular_office_order($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office)
				 ->where('wing','da_cadre')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}


	
	public function get_admin_tender_notice($limit_to=0,$office = 'AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS tender_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','TENDER')
				 ->where('office',$office)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['wing'] != ''&& strtolower($get['wing']) != 'all'){
			$this->db->where('wing',$get['wing']);
		}
		if($get['search'] != ''){
			$this->db->like('description',$get['search']);
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function department_details($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
						 ->from('stakeholder_masters')
						 ->where('entity_type','DEPARTMENT')
						 ->where('users',$id)
						 ->get()
						 ->row_array();
	}
	public function update_department($id=0){
		$post = $this->input->post(array('users','grnt_cd','grnt_d','user_name','user_desig','emailid','mb_no','password'), TRUE);
		$update = array();
		$update['users'] = $post['users'];
		$update['grnt_cd'] = $post['grnt_cd'];
		$update['grnt_d'] = $post['grnt_d'];
		$update['user_name'] = $post['user_name'];
		$update['user_desig'] = $post['user_desig'];
		$update['emailid'] = $post['emailid'];
		$update['mb_no'] = $post['mb_no'];
		if($post['password'] != ''){$update['password'] = password_hash($post['password'], PASSWORD_DEFAULT);}
		if(!empty($update) && $id != ''){
			$this->db->where('entity_type','DEPARTMENT')->where('users',$id)->update('stakeholder_masters',$update);
		}
	}
	public function get_admin_treasury($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
				 ->from('stakeholder_masters')
				 ->where('entity_type','TREASURY')
				 ->order_by('users','desc');
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('users',$get['search']);
				$this->db->or_like('tr_cd',$get['search']);
				$this->db->or_like('tr_nm',$get['search']);
				$this->db->or_like('emailid',$get['search']);
				$this->db->or_like('mb_no',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function treasury_details($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS t_id', false)
						 ->from('stakeholder_masters')
						 ->where('entity_type','TREASURY')
						 ->where('users',$id)
						 ->get()
						 ->row_array();
	}
	public function update_treasury_files($id=0,$update=array()){
		if(empty($update)){return;}
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS tr_file_id', false)->from('accounts_reports_files')->where('doc_kind','TRY_ANNUAL_FILE')->where('tr_cd',$id)->get();
		if($res->num_rows() > 0){
			$this->db->where('doc_kind','TRY_ANNUAL_FILE')->where('tr_cd',$id)->update('accounts_reports_files',$update);
		}else{
			$update['doc_kind'] = 'TRY_ANNUAL_FILE';
			$this->db->insert('accounts_reports_files',$update);
		}
	}
	
	public function update_treasury($id=0){
		$post = $this->input->post(array('users','user_name','user_desig','tr_nm','emailid','mb_no','password'), TRUE);
		$update = array();
		$update['users'] = $post['users'];
		$update['user_name'] = $post['user_name'];
		$update['user_desig'] = $post['user_desig'];
		$update['tr_nm'] = $post['tr_nm'];
		$update['emailid'] = $post['emailid'];
		$update['mb_no'] = $post['mb_no'];
		if($post['password'] != ''){$update['password'] = password_hash($post['password'], PASSWORD_DEFAULT);}
		if(!empty($update) && $id != ''){
			$this->db->where('entity_type','TREASURY')->where('users',$id)->update('stakeholder_masters',$update);
		}
	}
	public function get_admin_department($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS dept_id', false)
				 ->from('stakeholder_masters')
				 ->where('entity_type','DEPARTMENT')
				 ->order_by('grnt_cd','asc');
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('users',$get['search']);
				$this->db->or_like('grnt_cd',$get['search']);
				$this->db->or_like('grnt_d',$get['search']);
				$this->db->or_like('emailid',$get['search']);
				$this->db->or_like('mb_no',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_admin_da_cadre($limit_to=0){
		return array('total'=>0,'results'=>array());
	}
	
	public function get_admin_monthly_file($limit_to=0){
		$this->db->select('*, COALESCE(legacy_id, id) AS acm_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','ACCOUNTS_MONTHLY')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_admin_quarterly_file($limit_to=0){
		$this->db->select('*, COALESCE(legacy_id, id) AS acq_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','ACCOUNTS_QUARTERLY')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_admin_yearly_file($limit_to=0){
		$this->db->select('*, COALESCE(legacy_id, id) AS acy_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','ACCOUNTS_YEARLY')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_all_office_order($limit_to=0,$office = 'AGAE'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('wing',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function all_office_order_flag_update($id){
		$update['i_flag'] = 'Y';
		$this->db->where('item_type','OFFICE_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq',$update);
	}
	public function all_office_order_flag_off($id){
		$update['i_flag'] = '';
		$this->db->where('item_type','OFFICE_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq',$update);
	}
	public function get_admin_all_circular($limit_to=0,$office = 'AGAE',$wing = 'administration',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_office_order($limit_to=0,$office = 'AGAE',$wing = 'administration'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title !=','Form-16')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);

		if($get['search'] != ''){	
//				$this->db->where('order_id',$get['search']);
				$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
				if (ctype_digit((string)$get['search'])) {
					$this->db->or_where('COALESCE(legacy_id, id) =', (int)$get['search'], false);
				}
			$this->db->group_end();
		}

	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_office_order_byId($limit_to=0,$id = '' ){
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office','AGAE')
				 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_adminiii_all_circular($limit_to=0,$office = 'AGAE',$wing = 'administration',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_adminiii_office_order($limit_to=0,$office = 'AGAE',$wing = 'administration'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title !=','Form-16')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_accounts_all_circular($limit_to=0,$office = 'AGAE',$wing = 'accounts',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_accounts_office_order($limit_to=0,$office = 'AGAE',$wing = 'accounts'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_fund_all_circular($limit_to=0,$office = 'AGAE',$wing = 'fund',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_fund_office_order($limit_to=0,$office = 'AGAE',$wing = 'fund'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_pension_all_circular($limit_to=0,$office = 'AGAE',$wing = 'pension',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_pension_office_order($limit_to=0,$office = 'AGAE',$wing = 'pension'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_record_all_circular($limit_to=0,$office = 'AGAE',$wing = 'record',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_record_office_order($limit_to=0,$office = 'AGAE',$wing = 'record'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_wm_all_circular($limit_to=0,$office = 'AGAE',$wing = 'da_cadre',$title='All Circular'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->where('title',$title)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_wm_office_order($limit_to=0,$office = 'AGAE',$wing = 'da_cadre'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('wing',$wing)
				 ->where('status','Active')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_pao_office_order($limit_to=0,$office = 'AGAE'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('title','GPF Statement')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('ord_empid',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
				$this->db->or_like('attachment',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_doc_office_order($limit_to=0,$office = 'AGAE'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
				 ->where('title','Service Book')
//				 ->where('ord_empid','-')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('ord_empid',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
				$this->db->or_like('attachment',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_apar_office_order($limit_to=0,$office = 'AGAE'){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','OFFICE_ORDER')
				 ->where('office',$office)
//				 ->where('ord_empid','-')
				 ->where('title','APAR Booklet')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('ord_empid',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
				$this->db->or_like('attachment',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function getOfficeOrderByID($id,$office='AGAE'){
		return $this->db->select('*, COALESCE(legacy_id, id) AS order_id', false)->from('notices_bulletins_faq')->where('item_type','OFFICE_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->get()->row_array();
	}
	public function getOfficeOrderToEmployees($id){
		$res =  $this->db->select('group_concat(empid) as emp_ids')
		     ->from('notices_bulletins_faq')
			 ->where('item_type','ORDER_EMP_LINK')
			 ->where('emp_order_id',$id)
			 ->get()->row_array();
		return !empty($res) ? explode(',',$res['emp_ids']) : array();
	}
	public function addOfficeOrder($update){
		$update['item_type'] = 'OFFICE_ORDER';
		$this->db->insert('notices_bulletins_faq',$update);
		return $this->db->insert_id();
	}
	public function deleteOfficeOrderByID($id){
		$this->db->where('item_type','OFFICE_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
		$this->db->where('item_type','ORDER_EMP_LINK')->where('emp_order_id',$id)->delete('notices_bulletins_faq');
	}
	
	public function add_office_order_to_employee($id,$emp_concerned){
		if(is_array($emp_concerned)){
			foreach($emp_concerned as $empid=>$mobile){
				send_OSMS($mobile); // from helper
				$this->db->insert('notices_bulletins_faq',array('item_type'=>'ORDER_EMP_LINK','emp_order_id'=>$id,'empid'=>$empid));
			}
		}
	}
	public function updateOfficeOrder($id,$update,$office='AGAE'){
		$this->db->where('item_type','OFFICE_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->update('notices_bulletins_faq',$update);
		return $this->db->insert_id();
	}
	
	public function update_office_order_to_employee($id,$emp_concerned){
		if(is_array($emp_concerned)){
			$this->db->where('item_type','ORDER_EMP_LINK')->where('emp_order_id',$id)->delete('notices_bulletins_faq');
			foreach($emp_concerned as $empid=>$mobile){
				send_OSMS($mobile); // from helper
				$this->db->insert('notices_bulletins_faq',array('item_type'=>'ORDER_EMP_LINK','emp_order_id'=>$id,'empid'=>$empid));
			}
		}
	}
	public function getEmployeeOfficeOrderByID($id = 0){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS eord_id', false)->from('notices_bulletins_faq')->where('item_type','ORDER_EMP_LINK')->where('COALESCE(legacy_id, id) =', (int)$id, false)->get()->row_array();
		return $res;
	}
	
	public function delete_employee_office_OrderByID($id = 0){
		$this->db->where('item_type','ORDER_EMP_LINK')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
	}
	
	
	public function get_circular_office_order($limit_to = 0,$office='AGAE'){
		$get = $this->input->get(array('date_from', 'date_to', 'wing', 'title'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','CIRCULAR')
				 ->where('office',$office);
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(date) <= ',$t_date);
		}
		if($get['wing'] != ''){
			$this->db->where('wing',$get['wing']);
		}
		if($get['title'] != ''){
			$this->db->like('description',$get['title']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	
	
	public function get_tender_notice($limit_to = 0,$office = 'AGAE'){
		$get = $this->input->get(array('date_from', 'date_to', 'wing', 'title'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS tender_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','TENDER')
				 ->where('office',$office);
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(date) <= ',$t_date);
		}
		if($get['wing'] != ''){
			$this->db->where('wing',$get['wing']);
		}
		if($get['title'] != ''){
			$this->db->like('description',$get['title']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_files($id=0){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS tr_file_id', false)->from('accounts_reports_files')->where('doc_kind','TRY_ANNUAL_FILE')->where('tr_cd',$id)->get()->row_array();
		return $res;
	}
	
	
	public function get_all_deprtment_users_list($users = 0){
		$results =  $this->db->select('d.*, COALESCE(d.legacy_id, d.id) AS dept_id', false)
							 ->from('stakeholder_masters d')
							 ->where('d.entity_type','DEPARTMENT')
							 ->order_by('d.grnt_d')
							 ->get()
							 ->result_array();
		return $results;
	}

public function get_treasury_obsuspense($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS ob_recd_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','OB_SUSPENSE')
				 ->order_by('COALESCE(legacy_id, id)', 'desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('treasury_code',$get['search']);
				$this->db->or_like('fin_year',$get['search']);
				$this->db->or_like('major_head',$get['search']);
				$this->db->or_like('voucher_challan',$get['search']);
				$this->db->or_like('gross',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_misclassification($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS mc_rec_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','MISCLASSIFICATION')
				 ->order_by('COALESCE(legacy_id, id)', 'desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('tr_cd',$get['search']);
				$this->db->or_like('yr_ta',$get['search']);
				$this->db->or_like('mjh_cd',$get['search']);
				$this->db->or_like('tv_tc_no',$get['search']);
				$this->db->or_like('amt_paid',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_treasury_correction_slips($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS cs_record_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','CORRECTION_SLIP')
				 ->order_by('COALESCE(legacy_id, id)', 'desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('tr_cd',$get['search']);
				$this->db->or_like('yr_ta',$get['search']);
				$this->db->or_like('tv_tc_no',$get['search']);
				$this->db->or_like('amt_paid',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
//-------For adding files to department
	
	public function get_department_files($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','DEPT_FILE')
				 ->order_by('COALESCE(legacy_id, id)', 'desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('dept_cd',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function add_Department_Files($update){
		$update['doc_kind'] = 'DEPT_FILE';
		$this->db->insert('accounts_reports_files',$update);
		return $this->db->insert_id();
	}
	
	public function update_Department_Files($id,$update){
		$this->db->where('doc_kind','DEPT_FILE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('accounts_reports_files',$update);
		return $this->db->insert_id();
	}
	
	
	public function add_DepartmentFilesToDept($id,$dusers_concerned){
		if(is_array($dusers_concerned)){
			foreach($dusers_concerned as $dusers=>$val){
				$this->db->insert('accounts_reports_files',array('doc_kind'=>'DEPT_FILE_LINK','dfiles_id'=>$id,'dusers'=>$dusers));
			}
		}
	}
	
	public function update_DepartmentFilesToDept($id,$dusers_concerned){
		if(is_array($dusers_concerned)){
			$this->db->where('doc_kind','DEPT_FILE_LINK')->where('dfiles_id',$id)->delete('accounts_reports_files');
			foreach($dusers_concerned as $dusers=>$val){
				$this->db->insert('accounts_reports_files',array('doc_kind'=>'DEPT_FILE_LINK','dfiles_id'=>$id,'dusers'=>$dusers));
			}
		}
	}
	
	public function delete_DepartmentFilesToDept($id){
		$this->db->where('doc_kind','DEPT_FILE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('accounts_reports_files');
		$this->db->where('doc_kind','DEPT_FILE_LINK')->where('dfiles_id',$id)->delete('accounts_reports_files');
	}

	
	public function getDepartmentFilesByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','DEPT_FILE')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}
	public function getDepartmentInvstByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
						->from('department_registers')
						->where('reg_type','INVESTMENT')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}
	public function getDepartmentGiaByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
						->from('department_registers')
						->where('reg_type','GIA')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}
	public function getDepartmentAcdcByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
						->from('department_registers')
						->where('reg_type','ACDC')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}

	public function get_DepartmentFilesToDept($id){
		$res =  $this->db->select('group_concat(dusers) as dusers')
						 ->from('accounts_reports_files')
						 ->where('doc_kind','DEPT_FILE_LINK')
						 ->where('dfiles_id',$id)
						 ->get()
						 ->row_array();
		return !empty($res) ? explode(',',$res['dusers']) : array();
	}
	
	public function deleteDepartmentFilesByID($id){
		$this->db->where('doc_kind','DEPT_FILE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('accounts_reports_files');
		$this->db->where('doc_kind','DEPT_FILE_LINK')->where('dfiles_id',$id)->delete('accounts_reports_files');
	}
	public function get_department_investment($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','INVESTMENT')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('yr_ta',$get['search']);
				$this->db->or_like('tr_mn',$get['search']);
				$this->db->or_like('tr_cd',$get['search']);
				$this->db->or_like('ddo',$get['search']);
				$this->db->or_like('tv_tc_no',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function deleteDepartmentInvestmentByID($id){
		$this->db->where('reg_type','INVESTMENT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('department_registers');
	}
		public function department_investment_record($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
						 ->from('department_registers')
						 ->where('reg_type','INVESTMENT')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	
	public function update_department_investment($id=0){
		$post = $this->input->post(array('invst_category'), TRUE);
		$update = array();
		$update['invst_category'] = '';
		
		if(!empty($update) && $id != ''){
			$this->db->where('reg_type','INVESTMENT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('department_registers',$update);
		}
	}
	
	
	public function get_department_gia($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','GIA')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('grnt_cd',$get['search']);
				$this->db->or_like('tr_cd',$get['search']);
				$this->db->or_like('ddo',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function deleteDepartmentGiaByID($id){
		$this->db->where('reg_type','GIA')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('department_registers');
	}
	
	public function get_department_acdc($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','ACDC')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('fin_yr',$get['search']);
				$this->db->or_like('tr_mn',$get['search']);
				$this->db->or_like('tr_cd',$get['search']);
				$this->db->or_like('ddo',$get['search']);
				$this->db->or_like('tv_tc_no',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function deleteDepartmentAcDcByID($id){
		$this->db->where('reg_type','ACDC')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('department_registers');
	}
	
	public function get_department_loan_advance($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS la_recd_id', false)
				 ->from('department_registers')
				 ->where('reg_type','LOAN_ADVANCE')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('yr_ta',$get['search']);
				$this->db->or_like('tr_mn',$get['search']);
				$this->db->or_like('tr_cd',$get['search']);
				$this->db->or_like('ddo',$get['search']);
				$this->db->or_like('tv_tc_no',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function getDepartmentLoanAdvByID($id){
		return $this->department_loan_advance_record($id);
	}
	public function deleteDepartmentLoanAdvByID($id){
		if(!empty($id)){
			$this->db->where('reg_type','LOAN_ADVANCE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('department_registers');
		}
	}
	public function department_loan_advance_record($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS la_recd_id', false)
						 ->from('department_registers')
						 ->where('reg_type','LOAN_ADVANCE')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	
	public function update_department_loan_advance($id=0){
		$post = $this->input->post(array('dept_old_remark','dept_remark'), TRUE);
		$update = array();
		$update['dept_old_remark'] = $post['dept_old_remark'];
		$update['dept_remark'] = $post['dept_remark'];
		
		if(!empty($update) && $id != ''){
			$this->db->where('reg_type','LOAN_ADVANCE')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('department_registers',$update);
		}
	}
	
//-------For adding files to treasury

public function get_all_treasury_users_list($users = 0){
		$results =  $this->db->select('t.*, COALESCE(t.legacy_id, t.id) AS t_id', false)
							 ->from('stakeholder_masters t')
							 ->where('t.entity_type','TREASURY')
							 ->order_by('t.tr_nm','asc')
							 ->get()
							 ->result_array();
		return $results;
	}
	public function get_treasury_reports($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS report_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','TRY_REPORT')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('tr_cd',$get['search']);
				$this->db->or_like('tr_nm',$get['search']);
				$this->db->or_like('report_type',$get['search']);
				$this->db->or_like('report_desc',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_outstanding_paras($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS para_id', false)
				 ->from('treasury_adjustments_ir')
				 ->where('adj_type','IR_PARA')
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('tr_cd',$get['search']);
				$this->db->or_like('para_year',$get['search']);
				$this->db->or_like('para_month',$get['search']);
				$this->db->or_like('para_desc',$get['search']);
				$this->db->or_like('para_status',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_corrction_memo_id($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS cs_record_id', false)
						 ->from('treasury_adjustments_ir')
						 ->where('adj_type','CORRECTION_SLIP')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	public function get_treasury_outstanding_paras_id($id=0){
		return  $this->db->select('*, COALESCE(legacy_id, id) AS para_id', false)
						 ->from('treasury_adjustments_ir')
						 ->where('adj_type','IR_PARA')
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	}
	
	public function update_treasury_correction_momo($id=0){
		$post = $this->input->post(array('incorp_month','incorp_year','action_status','update_dt'), TRUE);
		$update = array();
		$update['incorp_month'] = $post['incorp_month'];
		$update['incorp_year'] = $post['incorp_year'];
		$update['action_status'] = $post['action_status'];
		$update['update_dt'] = date('Y-m-d H:i:s');
		
		if(!empty($update) && $id != ''){
			$this->db->where('adj_type','CORRECTION_SLIP')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('treasury_adjustments_ir',$update);
		}
	}
	
	public function update_treasury_outstanding_para($id=0){
		$post = $this->input->post(array('try_ref_no','try_ref_date','try_ir_remark','para_status','update_dt'), TRUE);
		$update = array();
		$update['try_ref_no'] = $post['try_ref_no'];
		$update['try_ref_date'] = !empty($post['try_ref_date']) ? date('Y-m-d',strtotime($post['try_ref_date'])) : '';
		$update['try_ir_remark'] = $post['try_ir_remark'];
		$update['para_status'] = $post['para_status'];
		$update['update_dt'] = date('Y-m-d H:i:s');
		
		if(!empty($update) && $id != ''){
			$this->db->where('adj_type','IR_PARA')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('treasury_adjustments_ir',$update);
		}
	}
		
	public function get_treasury_reports_download(){
		$post = $this->input->post(array('date_from','date_to','report_type','tr_nm'), TRUE);
		$res = $this->db->select('tr.*, COALESCE(tr.legacy_id, tr.id) AS report_id', false)
						->from('accounts_reports_files tr')
						->where('tr.doc_kind','TRY_REPORT');
						
		if($post['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($post['date_from']));
			$this->db->where('date(tr.upload_dt) >= ',$f_date);
		}
		if($post['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($post['date_to']));
			$this->db->where('date(tr.upload_dt) <= ',$t_date);
		}
		if($post['report_type'] != ''){
			$this->db->where('tr.report_type',$post['report_type']);
		}	
		if($post['tr_nm'] != ''){
			$this->db->where('tr.tr_nm',$post['tr_nm']);
		}
		$res = $this->db->order_by('tr.upload_dt','desc')
						->get()
						->result_array();
		return $res;
	}
	public function get_treasury_misclassification_download(){
		$post = $this->input->post(array('tr_cd','yr_ta','tr_mn'), TRUE);
		$res = $this->db->select('tm.*, COALESCE(tm.legacy_id, tm.id) AS mc_rec_id', false)
						->from('treasury_adjustments_ir tm')
						->where('tm.adj_type','MISCLASSIFICATION');
						
		if($post['tr_cd'] != ''){
			$this->db->where('tm.tr_cd',$post['tr_cd']);
		}
		if($post['yr_ta'] != ''){
			$this->db->where('tm.yr_ta',$post['yr_ta']);
		}
		if($post['tr_mn'] != ''){
			$this->db->where('tm.tr_mn',$post['tr_mn']);
		}						
		$res = $this->db->order_by('tm.upload_dt','desc')
						->get()
						->result_array();
		return $res;
	}
	public function get_treasury_correctionslip_download(){
		$post = $this->input->post(array('tr_cd','yr_ta','tr_mn'), TRUE);
		$res = $this->db->select('tcs.*, COALESCE(tcs.legacy_id, tcs.id) AS cs_record_id', false)
						->from('treasury_adjustments_ir tcs')
						->where('tcs.adj_type','CORRECTION_SLIP');
						
		if($post['tr_cd'] != ''){
			$this->db->where('tcs.tr_cd',$post['tr_cd']);
		} 
		if($post['yr_ta'] != ''){
			$this->db->where('tcs.yr_ta',$post['yr_ta']);
		}
		if($post['tr_mn'] != ''){
			$this->db->where('tcs.tr_mn',$post['tr_mn']);
		}	
		
		$res = $this->db->order_by('tcs.upload_dt','desc')
						->get()
						->result_array();
		return $res;
	}
	public function get_treasury_outstanding_paras_download(){
		$post = $this->input->post(array('tr_cd','para_year','para_month'), TRUE);
		$res = $this->db->select('tp.*, COALESCE(tp.legacy_id, tp.id) AS para_id', false)
						->from('treasury_adjustments_ir tp')
						->where('tp.adj_type','IR_PARA');
						
		if($post['tr_cd'] != ''){
			$this->db->where('tp.tr_cd',$post['tr_cd']);
		}
		if($post['para_year'] != ''){
			$this->db->where('tp.para_year',$post['para_year']);
		}
		if($post['para_month'] != ''){
			$this->db->where('tp.para_month',$post['para_month']);
		}	
		
		$res = $this->db->order_by('tp.upload_dt','desc')
						->get()
						->result_array();
		return $res;
	}
	
		public function get_all_treasury_orders($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','TRY_ORDER')
				 ->group_start()
				 ->where('order_type','All Circular')
				 ->or_where('order_type','Treasury Review Report')
				 ->group_end()
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('order_type',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	public function get_treasury_concerned_orders($limit_to=0){
		$get = $this->input->get(array('search'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
				 ->from('accounts_reports_files')
				 ->where('doc_kind','TRY_ORDER')
				 ->group_start()
				 ->where('order_type','Document')
				 ->or_where('order_type','Inspection Report')
				 ->group_end()
				 ->order_by('COALESCE(legacy_id, id)','desc', false);
		if($get['search'] != ''){
			$this->db->group_start();
				$this->db->like('treasury_code',$get['search']);
				$this->db->or_like('order_type',$get['search']);
				$this->db->or_like('title',$get['search']);
				$this->db->or_like('details',$get['search']);
			$this->db->group_end();
		}
	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function add_treasury_orders($update){
		$update['doc_kind'] = 'TRY_ORDER';
		$this->db->insert('accounts_reports_files',$update);
		return $this->db->insert_id();
	}
	
	public function update_treasury_orders($id,$update){
		return $this->db->where('doc_kind','TRY_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('accounts_reports_files',$update);
	}
	
	public function add_treasury_report($update){
		$update['doc_kind'] = 'TRY_REPORT';
		$this->db->insert('accounts_reports_files',$update);
		return $this->db->insert_id();
	}
	
	public function update_treasury_report($id,$update){
		return $this->db->where('doc_kind','TRY_REPORT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('accounts_reports_files',$update);
	}
	
	
	
	
	public function add_TreasuryOrddrsToTry($id,$tusers_concerned){
		if(is_array($tusers_concerned)){
			foreach($tusers_concerned as $tusers=>$val){
				$this->db->insert('accounts_reports_files',array('doc_kind'=>'TRY_ORDER_LINK','tfiles_id'=>$id,'tusers'=>$tusers));
			}
		}
	}
	
	public function update_TreasuryOrddrsToTry($id,$tusers_concerned){
		if(is_array($tusers_concerned)){
			$this->db->where('doc_kind','TRY_ORDER_LINK')->where('tfiles_id',$id)->delete('accounts_reports_files');
			foreach($tusers_concerned as $tusers=>$val){
				$this->db->insert('accounts_reports_files',array('doc_kind'=>'TRY_ORDER_LINK','tfiles_id'=>$id,'tusers'=>$tusers));
			}
		}
	}
	public function delete_TreasuryOrddrsToTry($id){
		$this->db->where('doc_kind','TRY_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('accounts_reports_files');
		$this->db->where('doc_kind','TRY_ORDER_LINK')->where('tfiles_id',$id)->delete('accounts_reports_files');
	}

	
	public function getTreasuryOrdersByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS file_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','TRY_ORDER')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}
	
	public function getTreasuryReportByID($id){
		return $this->db->select('*, COALESCE(legacy_id, id) AS report_id', false)
						->from('accounts_reports_files')
						->where('doc_kind','TRY_REPORT')
						->where('COALESCE(legacy_id, id) =', (int)$id, false)
						->get()
						->row_array();
	}
	
	public function get_TreasuryOrddrsToTry($id){
		$res =  $this->db->select('tfiles_id')
						 ->from('accounts_reports_files')
						 ->where('doc_kind','TRY_ORDER_LINK')
						 ->where('tfiles_id',$id)
						 ->get()
						 ->row_array();
		return !empty($res) ? explode(',',$res['tfiles_id']) : array();
	}
	
	public function deleteTreasuryOrddrsByID($id){
		$this->db->where('doc_kind','TRY_ORDER')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('accounts_reports_files');
		$this->db->where('doc_kind','TRY_ORDER_LINK')->where('tfiles_id',$id)->delete('accounts_reports_files');
	}
	
//---exam_results 

public function getExamResultsByID($id = 0,$office='AGAE'){
		$res = $this->db->select('*, COALESCE(legacy_id, id) AS ror_id', false)->from('notices_bulletins_faq')->where('item_type','EXAM_RESULT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->get()->row_array();
		return $res;
	}
	public function addExamResults($update_array=array()){
		if(empty($update_array)){return 0;} 
		$update_array['item_type'] = 'EXAM_RESULT';
		$this->db->insert('notices_bulletins_faq',$update_array);
		return $this->db->insert_id();
	}
	public function updateExamResults($id = 0, $update_array=array(),$office='AGAE'){
		if(empty($update_array)){return $id;} 
		$this->db->where('item_type','EXAM_RESULT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->where('office',$office)->update('notices_bulletins_faq',$update_array);
		return $id;
	}
	public function deleteExamResultsByID($id = 0){
		$this->db->where('item_type','EXAM_RESULT')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
	}
	
	public function get_exam_result($limit_to = 0,$office='AGAE'){
		$get = $this->input->get(array('date_from', 'date_to', 'wing', 'title'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS ror_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','EXAM_RESULT')
				 ->where('office',$office);
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(date) <= ',$t_date);
		}
		if($get['wing'] != ''){
			$this->db->where('wing',$get['wing']);
		}
		if($get['title'] != ''){
			$this->db->like('description',$get['title']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	public function get_dacadare_exam_result($limit_to = 0,$office='AGAE', $wing = 'da_cadre'){
		$get = $this->input->get(array('date_from', 'date_to', 'wing', 'title'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS ror_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','EXAM_RESULT')
				 ->where('office',$office)
				 ->where('wing',$wing);
		if($get['date_from'] != ''){
			$f_date = date('Y-m-d',strtotime($get['date_from']));
			$this->db->where('date(date) >= ',$f_date);
		}
		if($get['date_to'] != ''){
			$t_date = date('Y-m-d',strtotime($get['date_to']));
			$this->db->where('date(date) <= ',$t_date);
		}
		if($get['wing'] != ''){
			$this->db->where('wing',$get['wing']);
		}
		if($get['title'] != ''){
			$this->db->like('description',$get['title']);
		}
		$this->db->order_by('COALESCE(legacy_id, id)','desc', false);
	   	$total_records = $this->db->count_all_results('', FALSE);
		
		$results = $this->db->limit(PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}

	public function get_accounts_exam_result($limit_to=0,$office='AGAE'){
		$get = $this->input->get(array('search', 'wing'), TRUE);
		$this->db->select('*, COALESCE(legacy_id, id) AS ror_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','EXAM_RESULT')
				 ->where('office',$office)
				 ->order_by('COALESCE(legacy_id, id)','desc', false);

         if($get['wing'] != ''&& strtolower($get['wing']) != 'all'){
			$this->db->where('wing',$get['wing']);
		}
		if($get['search'] != ''){
			$this->db->like('wing',$get['search']);
		}

	   	$total_records = $this->db->count_all_results('', FALSE);
		$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
							->get()
							->result_array();
		return array('total'=>$total_records,'results'=>$results);
	}
	
	
	
}// End of class