<?php
class Video_model extends CI_Model {

function __construct(){
    parent::__construct();
	if($this->session->userdata('language_id')){
		$this->language_id = $this->session->userdata('language_id');
	}else{
		$this->language_id = 1;
	}
}
public function get_admin_office_video($limit_to=0,$office = 'AGAE'){
   	$this->db->select('*, COALESCE(legacy_id, id) AS video_id', false)
				 ->from('notices_bulletins_faq')
				 ->where('item_type','VIDEO')
				 ->where('office',$office)
				 ->order_by('id','desc');
	$total_records = $this->db->count_all_results('', FALSE);
	$results = $this->db->limit(ADMIN_PAGINATION_DATA_PER_PAGE,$limit_to) // fron config/constants.php
						->get()
						->result_array();
	return array('total'=>$total_records,'results'=>$results);
}
public function get_office_video_by_id($id=0,$office = 'AGAE'){
   	$result   = $this->db->select('*, COALESCE(legacy_id, id) AS video_id', false)
						 ->from('notices_bulletins_faq')
						 ->where('item_type','VIDEO')
						 ->where('office',$office)
						 ->where('COALESCE(legacy_id, id) =', (int)$id, false)
						 ->get()
						 ->row_array();
	return $result;
}
public function add_video($update_data = array()){
	$update_data['item_type'] = 'VIDEO';
	$res = $this->db->insert('notices_bulletins_faq',$update_data);
	$id = (int)$this->db->insert_id();
	if ($id > 0) {
		$this->db->where('id', $id)->update('notices_bulletins_faq', ['legacy_id' => $id]);
	}
	return $id;
}
public function update_video($id='', $update_data = array()){
    $res = $this->db->where('item_type','VIDEO')->where('COALESCE(legacy_id, id) =', (int)$id, false)->update('notices_bulletins_faq',$update_data);
	return $id;
}
public function delete_video($id=''){
    $res = $this->db->where('item_type','VIDEO')->where('COALESCE(legacy_id, id) =', (int)$id, false)->delete('notices_bulletins_faq');
	return $id;
}
public function get_office_video($office = 'AGAE'){
   	$results =  $this->db->select('file_name')
						 ->from('notices_bulletins_faq')
						 ->where('item_type','VIDEO')
						 ->where('office',$office)
						 ->order_by('id','desc')
						 ->get()
						 ->result_array();
	return $results;
}
}// End of class