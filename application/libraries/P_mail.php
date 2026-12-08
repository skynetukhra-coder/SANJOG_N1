<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * SANJOG 2.0 PHPMailer Library Wrapper
 * Backed by Composer phpmailer/phpmailer v6.9+
 */
#[\AllowDynamicProperties]
class p_mail {
    public function __construct() {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer', false) && file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }
    }
}