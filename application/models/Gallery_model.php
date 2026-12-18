<?php
class Gallery_model extends CI_Model {

function __construct(){
    parent::__construct();
	if($this->session->userdata('language_id')){
		$this->language_id = $this->session->userdata('language_id');
	}else{
		$this->language_id = 1;
	}
}
public function get_admin_office_gallery($limit_to=0,$office = 'AGAE'){
   	$this->db->select('*, COALESCE(legacy_id, id) AS gallery_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','GALLERY')
				 ->where('office',$office)
				 ->order_by('id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
public function get_office_gallery_by_id($id=0,$office = 'AGAE'){
   	$result   = $this->db->select('*, COALESCE(legacy_id, id) AS gallery_id', false)
						 ->from('notices_bulletins_faq')
						 ->where('item_type','GALLERY')
						 ->where('office',$office)
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	return $result;
}
public function add_gallery($update_data = array()){
	$update_data['item_type'] = 'GALLERY';
	$res = $this->db->insert('notices_bulletins_faq',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('notices_bulletins_faq', ['legacy_id' => $id]);
	}
	return $id;
}
public function update_gallery($id='', $update_data = array()){
    $res = $this->db->where('item_type','GALLERY')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq',$update_data);
	return $id;
}
public function delete_gallery($id=''){
    $res = $this->db->where('item_type','GALLERY')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
	return $id;
}
public function get_office_gallery($office = 'AGAE'){
	if($this->language_id == 1){
		$select = 'title,image';
	}
	else if($this->language_id == 2){
		$select = 'title_hindi as title,image';
	}
	else{
		$select = 'title_bengali as title,image';
	}
   	$results =  $this->db->select($select)
						 ->from('notices_bulletins_faq')
						 ->where('item_type','GALLERY')
						 ->where('office',$office)
						 ->order_by('id','desc')
						 ->get()
						 ->result_array();
	return $results;
}
}// End of class