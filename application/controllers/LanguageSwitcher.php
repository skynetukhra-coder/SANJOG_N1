<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LanguageSwitcher extends MY_Controller
{
    public function __construct() {
        parent::__construct();     
    }

    public function index(){
        redirect('home');
    }
 
    public function switchLang($language = "") {
        if (!$this->_require_post_method()) {
            return;
        }
        $postLang = $this->input->post('language', true);
        if ($postLang !== null && $postLang !== '') {
            $language = $postLang;
        }
        $language = ($language != "") ? strtolower(trim($language)) : "english";
        if (!in_array($language, ['english', 'hindi', 'bengali'])) {
            $language = 'english';
        }
        $this->session->set_userdata('site_lang', $language);
        $l_details = $this->db->get_where('cms_content_nav', array('item_kind' => 'LANGUAGE', 'language_code' => $language))->row_array();
        if (!empty($l_details)) {
            $this->session->set_userdata('language_id', $l_details['language_id']);
        } else {
            $lang_id = ($language === 'hindi') ? 2 : (($language === 'bengali') ? 3 : 1);
            $this->session->set_userdata('language_id', $lang_id);
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'status' => 'success',
                'site_lang' => $language,
                'language_id' => $this->session->userdata('language_id'),
                'csrf_name' => $this->security->get_csrf_token_name(),
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]));
    }
}
