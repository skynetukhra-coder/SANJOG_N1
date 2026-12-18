<?php
class Menu_model extends CI_Model {

function __construct(){
    parent::__construct();
	if($this->session->userdata('language_id')){
		$this->language_id = $this->session->userdata('language_id');
	}else{
		$this->language_id = 1;
	}
}
private function _menuDisplayCol(string $alias = 'm'): string {
	$l = (int)$this->language_id;
	return $l === 2 ? "COALESCE(NULLIF({$alias}.title_hi, ''), {$alias}.title_en)" : ($l === 3 ? "COALESCE(NULLIF({$alias}.title_bn, ''), {$alias}.title_en)" : "{$alias}.title_en");
}
public function getMenu($office_code=''){
    $res = $this->db->select('m.*,p.page_url,p.page_office_code,p.page_name,p.type,p.filename')
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','MENU')
					->where('m.office_code',$office_code)
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getContactUsMenu(){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','MENU')
					->where('m.office_code','contact_us')
					->where('m.status','Active')
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getContactUsMenu_admin(){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','MENU')
					->where('m.office_code','contact_us')
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getTenderNoticeMenu(){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','MENU')
					->where('m.office_code','tender_notice')
					->where('m.status','Active')
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getTenderNoticeMenu_admin(){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','MENU')
					->where('m.office_code','tender_notice')
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getMenuById($office_code = '', $menu_id = 0){
    $res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','MENU')
					->where('office_code',$office_code)
					->where('menu_id',$menu_id)
					->get()
					->row_array();
	return $res;
}
public function getMenuDetailsById($office_code = '', $menu_id = 0){
    $row = $this->db->select('menu_id, title_en, title_hi, title_bn')
					->from('cms_content_nav')
					->where('item_kind','MENU')
					->where('office_code',$office_code)
					->where('menu_id',$menu_id)
					->get()
					->row_array();
	if (empty($row)) return [];
	return [
		['menu_id' => $row['menu_id'], 'language_id' => 1, 'display_name' => $row['title_en']],
		['menu_id' => $row['menu_id'], 'language_id' => 2, 'display_name' => $row['title_hi']],
		['menu_id' => $row['menu_id'], 'language_id' => 3, 'display_name' => $row['title_bn']],
	];
}
public function deleteMenuById($office_code = '', $menu_id = 0){
    $this->db->where('item_kind','MENU')
			 ->where('office_code',$office_code)
			 ->where('menu_id',$menu_id)
			 ->delete('cms_content_nav');
	return;
}
public function addMenu($update_data = array()){
	$update_data['item_kind'] = 'MENU';
    $res = $this->db->insert('cms_content_nav',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('cms_content_nav', ['legacy_id' => $id, 'menu_id' => $id]);
	}
	return $id;
}
public function addMenuDetails($update_data = array()){
	$menuId = (int)($update_data['menu_id'] ?? 0);
	$langId = (int)($update_data['language_id'] ?? 1);
	$col = $langId === 2 ? 'title_hi' : ($langId === 3 ? 'title_bn' : 'title_en');
	if ($menuId > 0 && isset($update_data['display_name'])) {
		$this->db->where('item_kind','MENU')->where('menu_id',$menuId)->update('cms_content_nav', [$col => $update_data['display_name']]);
	}
	return $menuId;
}
public function updateMenu($id='', $update_data = array()){
    $res = $this->db->where('item_kind','MENU')->where('menu_id',$id)->update('cms_content_nav',$update_data);
	return $id;
}
public function updateMenuDetails($id='', $language_id = '', $update_data = array()){
	$langId = (int)$language_id;
	$col = $langId === 2 ? 'title_hi' : ($langId === 3 ? 'title_bn' : 'title_en');
	if (isset($update_data['display_name'])) {
		$this->db->where('item_kind','MENU')->where('menu_id',$id)->update('cms_content_nav', [$col => $update_data['display_name']]);
	}
	return ;
}
public function getOfficeMenu($office_code='AGAE',$wing=''){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','OFFICE_MENU')
					->where('m.status','Active');
	if($wing != ''){
		$res = $this->db->group_start()
						->where('m.wing', $wing)
						->or_where('m.wing', 'all wing')
						->group_end();
	}
	$res = $this->db->where('m.office_code',$office_code)
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}
public function getOfficeMenu_admin($office_code='AGAE',$wing=''){
    $dCol = $this->_menuDisplayCol('m');
    $res = $this->db->select("m.*,{$dCol} AS display_name,p.page_url,p.page_office_code,p.page_name,p.type,p.filename", false)
					->from('cms_content_nav m')
					->join('cms_content_nav p',"p.item_kind = 'PAGE' AND m.page_id = p.page_id",'left')
					->where('m.item_kind','OFFICE_MENU');
	if($wing != ''){
		$res = $this->db->group_start()
						->where('m.wing', $wing)
						->or_where('m.wing', 'all wing')
						->group_end();
	}
	$res = $this->db->where('m.office_code',$office_code)
					->order_by('m.sort')
					->get()
					->result_array();
	return $res;
}

public function getOfficeMenuById($office_code = 'AGAE', $menu_id = 0){
    $res = $this->db->select('*')
					->from('cms_content_nav')
					->where('item_kind','OFFICE_MENU')
					->where('office_menu_id',$menu_id)
					->get()
					->row_array();
	return $res;
}
public function getOfficeMenuDetailsById($office_code = 'AGAE', $menu_id = 0){
    $row = $this->db->select('office_menu_id, title_en, title_hi, title_bn')
					->from('cms_content_nav')
					->where('item_kind','OFFICE_MENU')
					->where('office_menu_id',$menu_id)
					->get()
					->row_array();
	if (empty($row)) return [];
	return [
		['office_menu_id' => $row['office_menu_id'], 'language_id' => 1, 'display_name' => $row['title_en']],
		['office_menu_id' => $row['office_menu_id'], 'language_id' => 2, 'display_name' => $row['title_hi']],
		['office_menu_id' => $row['office_menu_id'], 'language_id' => 3, 'display_name' => $row['title_bn']],
	];
}
public function deleteOfficeMenuById($office_code = 'AGAE', $menu_id = 0){
	$res = $this->db->where('item_kind','OFFICE_MENU')
					->where('office_menu_id',$menu_id)
					->delete('cms_content_nav');
	return;
}
public function addOfficeMenu($update_data = array()){
	$update_data['item_kind'] = 'OFFICE_MENU';
    $res = $this->db->insert('cms_content_nav',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('cms_content_nav', ['legacy_id' => $id, 'office_menu_id' => $id]);
	}
	return $id;
}
public function addOfficeMenuDetails($update_data = array()){
	$menuId = (int)($update_data['office_menu_id'] ?? 0);
	$langId = (int)($update_data['language_id'] ?? 1);
	$col = $langId === 2 ? 'title_hi' : ($langId === 3 ? 'title_bn' : 'title_en');
	if ($menuId > 0 && isset($update_data['display_name'])) {
		$this->db->where('item_kind','OFFICE_MENU')->where('office_menu_id',$menuId)->update('cms_content_nav', [$col => $update_data['display_name']]);
	}
	return $menuId;
}
public function updateOfficeMenu($id='', $update_data = array()){
    $res = $this->db->where('item_kind','OFFICE_MENU')->where('office_menu_id',$id)->update('cms_content_nav',$update_data);
	return $id;
}
public function updateOfficeMenuDetails($id='', $language_id = '', $update_data = array()){
	$langId = (int)$language_id;
	$col = $langId === 2 ? 'title_hi' : ($langId === 3 ? 'title_bn' : 'title_en');
	if (isset($update_data['display_name'])) {
		$this->db->where('item_kind','OFFICE_MENU')->where('office_menu_id',$id)->update('cms_content_nav', [$col => $update_data['display_name']]);
	}
	return ;
}

}// End of class