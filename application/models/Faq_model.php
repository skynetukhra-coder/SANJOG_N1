<?php
class Faq_model extends CI_Model {

function __construct(){
    parent::__construct();
	if($this->session->userdata('language_id')){
		$this->language_id = $this->session->userdata('language_id');
	}else{
		$this->language_id = 1;
	}
}
public function get_admin_faq($limit_to=0,$wing = ''){
	$get = $this->input->get(array('wing','search'), TRUE);
   	$this->db->select('*, COALESCE(legacy_id, id) AS faq_id, faq_category_en AS category, title AS question, faq_answer_en AS answer, create_dt AS create_date, update_dt AS update_date', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','FAQ')
				 ->order_by('id','desc');
	if($get['search'] != ''){
		$this->db->group_start();
			$this->db->like('faq_category_en',$get['search']);
			$this->db->or_like('title',$get['search']);
			$this->db->or_like('faq_answer_en',$get['search']);
		$this->db->group_end();
	}
	if($wing != ''){
		$this->db->where('wing',$wing);
	}else{
		$this->db->where('wing !=','E&RSA');
		$this->db->where('wing !=','G&SSA');
		$wing = $this->session->userdata('admin_details')['admin_type_name'];
		if($wing != 'superadmin'){
			$this->db->group_start();
				$this->db->where('wing',$wing);
				$this->db->or_where('wing','all');
			$this->db->group_end();
		}else{
			if($get['wing'] != '' && $get['wing'] != 'all'){
					$this->db->like('wing',$get['wing']);
			}
		}
	}
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
private function _syncFaqRag(int $id, bool $delete = false): void {
	if ($id <= 0) return;
	try {
		require_once APPPATH . 'services/RagSearchService.php';
		$rag = new RagSearchService($this);
		if ($delete) {
			$rag->deleteDocumentIndex('faq', $id);
		} else {
			$rag->syncFaqById($id);
		}
	} catch (\Throwable $e) {
		log_message('error', 'Auto-RAG FAQ sync error: ' . $e->getMessage());
	}
}
public function addFAQ($update_data = array()){
	$row = ['item_type' => 'FAQ'];
	foreach (['wing','status'] as $k) {
		if (isset($update_data[$k])) $row[$k] = $update_data[$k];
	}
	$row['create_dt'] = $update_data['create_date'] ?? ($update_data['create_dt'] ?? date('Y-m-d H:i:s'));
	$row['update_dt'] = $update_data['update_date'] ?? ($update_data['update_dt'] ?? $row['create_dt']);
	$this->db->insert('notices_bulletins_faq', $row);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('notices_bulletins_faq', ['legacy_id' => $id]);
	}
	$this->_syncFaqRag($id);
	return $id;
}
public function updateFAQ($id='', $update_data = array()){
	$row = [];
	foreach (['wing','status'] as $k) {
		if (isset($update_data[$k])) $row[$k] = $update_data[$k];
	}
	if (isset($update_data['update_date'])) $row['update_dt'] = $update_data['update_date'];
	if (isset($update_data['update_dt'])) $row['update_dt'] = $update_data['update_dt'];
	if (!empty($row)) {
		$this->db->where('item_type','FAQ')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq', $row);
	}
	$this->_syncFaqRag((int)$id);
	return $id;
}
public function deleteFAQById($id=''){
    $this->db->where('item_type','FAQ')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
	$this->_syncFaqRag((int)$id, true);
	return $id;
}
private function _mapFaqLangCols(int $language_id, array $update_data): array {
	$suffix = $language_id === 2 ? 'hi' : ($language_id === 3 ? 'bn' : 'en');
	$qCol = $language_id === 2 ? 'title_hindi' : ($language_id === 3 ? 'title_bengali' : 'title');
	$mapped = [];
	if (array_key_exists('category', $update_data)) $mapped["faq_category_{$suffix}"] = $update_data['category'];
	if (array_key_exists('question', $update_data)) $mapped[$qCol] = $update_data['question'];
	if (array_key_exists('answer', $update_data)) $mapped["faq_answer_{$suffix}"] = $update_data['answer'];
	return $mapped;
}
public function updateFAQDetails($id='', $language_id = '', $update_data = array()){
	$mapped = $this->_mapFaqLangCols((int)$language_id, $update_data);
	if (!empty($mapped)) {
		$this->db->where('item_type','FAQ')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq', $mapped);
	}
	$this->_syncFaqRag((int)$id);
	return ;
}

public function addFAQDetails($update_data = array()){
	$faqId = (int)($update_data['faq_id'] ?? 0);
	$langId = (int)($update_data['language_id'] ?? 1);
	$mapped = $this->_mapFaqLangCols($langId, $update_data);
	if ($faqId > 0 && !empty($mapped)) {
		$this->db->where('item_type','FAQ')->where('COALESCE(legacy_id, id) =', $faqId, false)->update('notices_bulletins_faq', $mapped);
		$this->_syncFaqRag($faqId);
	}
	return $faqId;
}
public function getAdminFAQById($id = '',$wing=''){
    $this->db->select('*, COALESCE(legacy_id, id) AS faq_id, create_dt AS create_date, update_dt AS update_date', false)
					->from('notices_bulletins_faq')
					->where('item_type','FAQ')
					->where('COALESCE(legacy_id, id) =', (int)$id, false);
	if($wing != ''){
			$this->db->where('wing',$wing);
	}
	$res = $this->db->get()
					->row_array();
	return $res;
}

public function getAdminFAQDetailsById($id = ''){
    $row = $this->db->select('COALESCE(legacy_id, id) AS faq_id, title, title_hindi, title_bengali, faq_category_en, faq_category_hi, faq_category_bn, faq_answer_en, faq_answer_hi, faq_answer_bn', false)
					->from('notices_bulletins_faq')
					->where('item_type','FAQ')
					->where('COALESCE(legacy_id, id) =', (int)$id, false)
					->get()
					->row_array();
	if (empty($row)) return [];
	return [
		['faq_id' => $row['faq_id'], 'language_id' => 1, 'category' => $row['faq_category_en'], 'question' => $row['title'], 'answer' => $row['faq_answer_en']],
		['faq_id' => $row['faq_id'], 'language_id' => 2, 'category' => $row['faq_category_hi'], 'question' => $row['title_hindi'], 'answer' => $row['faq_answer_hi']],
		['faq_id' => $row['faq_id'], 'language_id' => 3, 'category' => $row['faq_category_bn'], 'question' => $row['title_bengali'], 'answer' => $row['faq_answer_bn']],
	];
}
private function _faqLangColumns(): array {
	$l = (int)$this->language_id;
	if ($l === 2) return ['faq_category_hi', 'title_hindi', 'faq_answer_hi'];
	if ($l === 3) return ['faq_category_bn', 'title_bengali', 'faq_answer_bn'];
	return ['faq_category_en', 'title', 'faq_answer_en'];
}
private function _get_faqs_by_wing($wing = null, $limit_to = 0, $orderByFaqId = false){
	[$cCol, $qCol, $aCol] = $this->_faqLangColumns();
	$this->db->select("MIN(COALESCE(legacy_id, id)) AS faq_id, {$cCol} AS category", false)
			 ->from('notices_bulletins_faq')
			 ->where('item_type', 'FAQ')
			 ->where("{$cCol} IS NOT NULL", null, false);
	if ($wing !== null && $wing !== '') {
		$this->db->where('wing', $wing);
	}
	$this->db->group_by($cCol);
	if ($orderByFaqId) {
		$this->db->order_by('faq_id', 'ASC');
	}
	$results = $this->db->order_by($cCol, 'ASC')
						->limit(PAGINATION_DATA_PER_PAGE, max(0, (int)$limit_to))
						->get()
						->result_array();
	foreach($results as $key=>$row){
		$cat = $row['category'];
		$q = $this->db->select("*, COALESCE(legacy_id, id) AS faq_id, {$this->language_id} AS language_id, {$cCol} AS category, {$qCol} AS question, {$aCol} AS answer", false)
					  ->from('notices_bulletins_faq')
					  ->where('item_type', 'FAQ')
					  ->where($cCol, $cat);
		if ($wing !== null && $wing !== '') {
			$q->where('wing', $wing);
		}
		$results[$key]['faqs'] = $q->order_by('faq_id', 'ASC')->get()->result_array();
	}
	return $results;
}
private function _count_faqs_by_wing($wing = null){
	[$cCol] = $this->_faqLangColumns();
	$this->db->select("{$cCol} AS category", false)
			 ->from('notices_bulletins_faq')
			 ->where('item_type', 'FAQ')
			 ->where("{$cCol} IS NOT NULL", null, false);
	if ($wing !== null && $wing !== '') {
		$this->db->where('wing', $wing);
	}
	$query = $this->db->group_by($cCol)->get();
	return $query ? $query->num_rows() : 0;
}
public function get_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing(null, $limit_to, false);
}
public function get_TotalFAQs(){
	return $this->_count_faqs_by_wing(null);
}

public function get_Fund_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('fund', $limit_to, false);
}
public function get_Fund_TotalFAQs(){
	return $this->_count_faqs_by_wing('fund');
}

public function get_Pensoins_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('pension', $limit_to, true);
}
public function get_Pensoins_TotalFAQs(){
	return $this->_count_faqs_by_wing('pension');
}

public function get_Dacadre_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('da_cadre', $limit_to, false);
}
public function get_Dacadre_TotalFAQs(){
	return $this->_count_faqs_by_wing('da_cadre');
}

public function get_Accounts_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('accounts', $limit_to, true);
}
public function get_Accounts_TotalFAQs(){
	return $this->_count_faqs_by_wing('accounts');
}

public function get_Administrator_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('administration', $limit_to, true);
}
public function get_Administrator_TotalFAQs(){
	return $this->_count_faqs_by_wing('administration');
}
public function get_gssa_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('G&SSA', $limit_to, false);
}
public function get_gssa_TotalFAQs(){
	return $this->_count_faqs_by_wing('G&SSA');
}
public function get_ersa_FAQs($limit_to = 0){
	return $this->_get_faqs_by_wing('E&RSA', $limit_to, false);
}
public function get_ersa_TotalFAQs(){
	return $this->_count_faqs_by_wing('E&RSA');
}
	
}// End of class