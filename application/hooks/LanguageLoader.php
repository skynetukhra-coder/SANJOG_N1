<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LanguageLoader
{
    public function initialize() {
        $ci =& get_instance();
        $ci->load->helper('language');
        
        $siteLang = 'english';
        if (isset($ci->session) && $ci->session->userdata('site_lang')) {
            $sess = strtolower(trim((string)$ci->session->userdata('site_lang')));
            if (in_array($sess, ['english', 'hindi', 'bengali'])) {
                $siteLang = $sess;
            }
        }
        
        $ci->lang->load('main', $siteLang);
        $ci->language_id = ($siteLang === 'hindi') ? 2 : (($siteLang === 'bengali') ? 3 : 1);
    }
}
