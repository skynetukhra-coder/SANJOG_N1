<?php
class Page_model extends CI_Model {

function __construct(){
    parent::__construct();
	if($this->session->userdata('language_id')){
		$this->language_id = $this->session->userdata('language_id');
	}else{
		$this->language_id = 1;
	}
}
public function getAdminAllContactAllOffice(){
    $results  = $this->db->select('*')
						 ->from('cms_content_nav')
						 ->where('item_kind','PAGE')
						 ->order_by('page_id','desc')
						 ->get()
						 ->result_array();
	return $results;
}
public function getAdminAllPageList($wing = '',$page_office_code = 'AGAE'){
   	$this->db->select('*')
				 ->from('cms_content_nav')
				 ->where('item_kind','PAGE')
				 ->order_by('page_id','desc');
	if($wing != ''){
		$this->db->where('wing',$wing);
	}
	$this->db->where('page_office_code',$page_office_code);
	$this->db->order_by('page_id','desc');
	$results = $this->db->get()
						->result_array();
	return $results;
}
public function getAdminAllPages($limit_to=0){
	$get = $this->input->get(array('search', 'wing'), TRUE);
   	$this->db->select('*')
				 ->from('cms_content_nav')
				 ->where('item_kind','PAGE')
				 ->order_by('updated_on','desc');
	if($get['wing'] != ''&& strtolower($get['wing']) != 'all'){
		$this->db->where('wing',$get['wing']);
	}
	$this->db->where('page_office_code','AGAE');
	if($get['search'] != ''){
		$this->db->group_start();
			$this->db->like('page_name',$get['search']);
			$this->db->or_like('page_url',$get['search']);
		$this->db->group_end();
	}
	$this->db->order_by('page_id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
public function getFooterPages($limit_to=0){
	$get = $this->input->get(array('search'), TRUE);
   	$this->db->select('*')
				 ->from('cms_content_nav')
				 ->where('item_kind','COMMON_CMS_PAGE')
				 ->order_by('sort');
	if($get['search'] != ''){
		$this->db->group_start();
			$this->db->like('page_name',$get['search']);
			$this->db->or_like('page_url',$get['search']);
		$this->db->group_end();
	}
	$this->db->order_by('page_id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
public function getAdminOfficePages($office='',$limit_to=0){
	$get = $this->input->get(array('search'), TRUE);
   	$this->db->select('*')
				 ->from('cms_content_nav')
				 ->where('item_kind','PAGE')
				 ->order_by('updated_on','desc');
	$this->db->where('page_office_code',$office);
	if($get['search'] != ''){
		$this->db->group_start();
			$this->db->like('page_name',$get['search']);
			$this->db->or_like('page_url',$get['search']);
		$this->db->group_end();
	}
	$this->db->order_by('page_id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
public function getAdminWingAllPages($limit_to=0,$admin_wing = ''){
	$get = $this->input->get(array('search'), TRUE);
   	$this->db->select('*')
				 ->from('cms_content_nav')
				 ->where('item_kind','PAGE')
				 ->order_by('page_id','desc');
	if($admin_wing != ''){
		$this->db->group_start();
			$this->db->where('wing',$admin_wing);
			$this->db->or_where('wing','all');
		$this->db->group_end();
	}
	if($get['search'] != ''){
		$this->db->group_start();
			$this->db->like('page_name',$get['search']);
			$this->db->or_like('page_url',$get['search']);
		$this->db->group_end();
	}
	$this->db->where('page_office_code','AGAE');
	$this->db->order_by('page_id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}

public function getAllPagesByWing($wing=''){
    $res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','PAGE');
	if(strtolower($wing) == 'accounts'){
		$res = $this->db->where('wing','accounts');
	}else if(strtolower($wing) == 'fund'){
		$res = $this->db->where('wing','fund');
	}
	else if(strtolower($wing) == 'pension'){
		$res = $this->db->where('wing','pension');
	}else{
		//$wing = admin
	}
	$res = $this->db->order_by('page_id','desc')
					->get()					
					->result_array();
	return $res;
}

public function getPageById($id = ''){
    $res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','PAGE')
					->where('page_id',$id)
					->get()
					->row_array();
	return $res;
}
public function getFooterPageById($id = ''){
    $res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','COMMON_CMS_PAGE')
					->where('page_id',$id)
					->get()
					->row_array();
	return $res;
}

public function getPageDetailsById($id = ''){
    $row = $this->db->select('page_id, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn')
					->from('cms_content_nav')
					->where('item_kind','PAGE')
					->where('page_id',$id)
					->get()
					->row_array();
	if (empty($row)) return [];
	return [
		['page_id' => $row['page_id'], 'language_id' => 1, 'page_title' => $row['title_en'], 'page_desc' => $row['desc_en']],
		['page_id' => $row['page_id'], 'language_id' => 2, 'page_title' => $row['title_hi'], 'page_desc' => $row['desc_hi']],
		['page_id' => $row['page_id'], 'language_id' => 3, 'page_title' => $row['title_bn'], 'page_desc' => $row['desc_bn']],
	];
}
public function getFooterPageDetailsById($id = ''){
    $row = $this->db->select('page_id, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn')
					->from('cms_content_nav')
					->where('item_kind','COMMON_CMS_PAGE')
					->where('page_id',$id)
					->get()
					->row_array();
	if (empty($row)) return [];
	return [
		['page_id' => $row['page_id'], 'language_id' => 1, 'page_title' => $row['title_en'], 'page_desc' => $row['desc_en']],
		['page_id' => $row['page_id'], 'language_id' => 2, 'page_title' => $row['title_hi'], 'page_desc' => $row['desc_hi']],
		['page_id' => $row['page_id'], 'language_id' => 3, 'page_title' => $row['title_bn'], 'page_desc' => $row['desc_bn']],
	];
}

private function _syncPageRag($id = 0, $delete = false){
	$pid = (int)$id;
	if($pid <= 0){ return; }
	try {
		require_once APPPATH . 'services/RagSearchService.php';
		$rag = new RagSearchService($this);
		if($delete){
			$rag->deleteDocumentIndex('cms_page', $pid);
		} else {
			$rag->syncPageById($pid);
		}
	} catch (\Throwable $e) {
		log_message('error', 'Auto-RAG page sync error: ' . $e->getMessage());
	}
}
public function addPage($update_data = array()){
	$update_data['item_kind'] = 'PAGE';
    $res = $this->db->insert('cms_content_nav',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('cms_content_nav', ['legacy_id' => $id, 'page_id' => $id]);
	}
	$this->_syncPageRag($id);
	return $id;
}
public function addFooterPage($update_data = array()){
	$update_data['item_kind'] = 'COMMON_CMS_PAGE';
    $res = $this->db->insert('cms_content_nav',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('cms_content_nav', ['legacy_id' => $id, 'page_id' => $id]);
	}
	return $id;
}

private function _mapPageLangCols(int $language_id, array $update_data): array {
	$suffix = $language_id === 2 ? 'hi' : ($language_id === 3 ? 'bn' : 'en');
	$mapped = [];
	if (array_key_exists('page_title', $update_data)) $mapped["title_{$suffix}"] = $update_data['page_title'];
	if (array_key_exists('page_desc', $update_data)) $mapped["desc_{$suffix}"] = $update_data['page_desc'];
	return $mapped;
}
public function addPageDetails($update_data = array()){
	$pageId = (int)($update_data['page_id'] ?? 0);
	$langId = (int)($update_data['language_id'] ?? 1);
	$mapped = $this->_mapPageLangCols($langId, $update_data);
	if($pageId > 0 && !empty($mapped)){
		$this->db->where('item_kind','PAGE')->where('page_id',$pageId)->update('cms_content_nav',$mapped);
		$this->_syncPageRag($pageId);
	}
	return $pageId;
}
public function addFooterPageDetails($update_data = array()){
	$pageId = (int)($update_data['page_id'] ?? 0);
	$langId = (int)($update_data['language_id'] ?? 1);
	$mapped = $this->_mapPageLangCols($langId, $update_data);
	if($pageId > 0 && !empty($mapped)){
		$this->db->where('item_kind','COMMON_CMS_PAGE')->where('page_id',$pageId)->update('cms_content_nav',$mapped);
	}
	return $pageId;
}

public function updatePage($id='', $update_data = array()){
    $res = $this->db->where('item_kind','PAGE')->where('page_id',$id)->update('cms_content_nav',$update_data);
	$this->_syncPageRag($id);
	return $id;
}
public function updateFooterPage($id='', $update_data = array()){
    $res = $this->db->where('item_kind','COMMON_CMS_PAGE')->where('page_id',$id)->update('cms_content_nav',$update_data);
	return $id;
}

public function updatePageDetails($id='', $language_id = '', $update_data = array()){
	$mapped = $this->_mapPageLangCols((int)$language_id, $update_data);
	if (!empty($mapped)) {
		$this->db->where('item_kind','PAGE')->where('page_id',$id)->update('cms_content_nav',$mapped);
	}
	$this->_syncPageRag($id);
	return ;
}
public function updateFooterPageDetails($id='', $language_id = '', $update_data = array()){
	$mapped = $this->_mapPageLangCols((int)$language_id, $update_data);
	if (!empty($mapped)) {
		$this->db->where('item_kind','COMMON_CMS_PAGE')->where('page_id',$id)->update('cms_content_nav',$mapped);
	}
	return ;
}

public function deletePage($page_id = ''){
	$this->db->where('item_kind','PAGE')->where('page_id',$page_id)->delete('cms_content_nav');
	$this->_syncPageRag($page_id, true);
}
public function deleteFooterPage($page_id = ''){
	$this->db->where('item_kind','COMMON_CMS_PAGE')->where('page_id',$page_id)->delete('cms_content_nav');
}

private function _resolveLocalizedPageRow(?array $res, int $language_id): ?array {
	if (empty($res)) return $res;
	$suffix = $language_id === 2 ? 'hi' : ($language_id === 3 ? 'bn' : 'en');
	$title = !empty($res["title_{$suffix}"]) ? $res["title_{$suffix}"] : ($res['title_en'] ?? '');
	$descRaw = (string)($res["desc_{$suffix}"] ?? '');
	$desc = ($language_id !== 1 && trim(strip_tags($descRaw)) === '') ? (string)($res['desc_en'] ?? '') : $descRaw;
	$res['page_title'] = $title;
	$res['page_desc'] = $desc;
	$res['language_id'] = $language_id;
	return $res;
}
public function getPageByURL($language_id = 1,$page_url = '',$office='AGAE'){
	static $page_cache = [];
	$cache_key = "{$language_id}_{$page_url}_{$office}";
	if (isset($page_cache[$cache_key])) {
		return $page_cache[$cache_key];
	}
	$res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','PAGE')
					->where('page_url',$page_url)
					->where('page_office_code',$office)
					->get()
					->row_array();
	$res = $this->_resolveLocalizedPageRow($res, (int)$language_id);
	$page_cache[$cache_key] = $res;
	return $res;
}
public function getPageByURLAnyOffice($language_id = 1,$page_url = ''){
	static $any_cache = [];
	$cache_key = "{$language_id}_{$page_url}";
	if (isset($any_cache[$cache_key])) {
		return $any_cache[$cache_key];
	}
	$res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','PAGE')
					->where('page_url',$page_url)
					->order_by("FIELD(page_office_code, 'AGAE', 'AGGSSA', 'AGERSA')", '', FALSE)
					->limit(1)
					->get()
					->row_array();
	$res = $this->_resolveLocalizedPageRow($res, (int)$language_id);
	$any_cache[$cache_key] = $res;
	return $res;
}
public function getFooterPageByURL($language_id = 1,$page_url = ''){
	static $footer_cache = [];
	$cache_key = "{$language_id}_{$page_url}";
	if (isset($footer_cache[$cache_key])) {
		return $footer_cache[$cache_key];
	}
	$res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','COMMON_CMS_PAGE')
					->where('page_url',$page_url)
					->get()
					->row_array();
	$res = $this->_resolveLocalizedPageRow($res, (int)$language_id);
	$footer_cache[$cache_key] = $res;
	return $res;
}
public function getAllBlocks($language_id = 1){
	static $blocks_cache = [];
	if (isset($blocks_cache[$language_id])) {
		return $blocks_cache[$language_id];
	}
	$suffix = ((int)$language_id === 2) ? 'hi' : (((int)$language_id === 3) ? 'bn' : 'en');
	$res = $this->db->select("*, COALESCE(NULLIF(title_{$suffix}, ''), title_en) AS page_title, COALESCE(NULLIF(desc_{$suffix}, ''), desc_en) AS page_desc, {$language_id} AS language_id", false)
					->from('cms_content_nav')
					->where('item_kind','PAGE')
					->where('type','BLOCK')
					->get()
					->result_array();
	$blocks_cache[$language_id] = $res;
	return $res;
}
}// End of class