<?php
defined('BASEPATH') OR exit('No direct script access allowed');

spl_autoload_register(function ($class) {
    $safe = str_replace('\\', DIRECTORY_SEPARATOR, ltrim($class, '\\'));
    $base = basename($safe) . '.php';
    foreach (['services', 'core'] as $dir) {
        $candidate = APPPATH . $dir . DIRECTORY_SEPARATOR . $base;
        if (is_file($candidate)) {
            require_once $candidate;
            return;
        }
    }
});

/**
 * SANJOG 2.0 Base Controller
 * Provides PHP 8.2 - 8.5 dynamic properties compatibility,
 * token validation against session hijacking, and institutional security headers.
 */
#[\AllowDynamicProperties]
class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // 1. Unified Multi-Lingual Architecture (English, Hindi, Bengali)
        $site_lang = 'english';
        if (isset($this->session) && $this->session->userdata('site_lang')) {
            $sess_lang = strtolower(trim((string)$this->session->userdata('site_lang')));
            if (in_array($sess_lang, ['english', 'hindi', 'bengali'])) {
                $site_lang = $sess_lang;
            }
        }
        $this->lang->load('main', $site_lang);
        $this->language_id = ($site_lang === 'hindi') ? 2 : (($site_lang === 'bengali') ? 3 : 1);

        // Enforce global security headers
        if (!is_cli() && isset($this->output)) {
            $this->output->set_header('X-Frame-Options: SAMEORIGIN');
            $this->output->set_header('X-Content-Type-Options: nosniff');
            $this->output->set_header('X-XSS-Protection: 1; mode=block');
            $this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
            $this->output->set_header("Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'");
            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                $this->output->set_header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
            }
            if (isset($this->security)) {
                $csrfHash = (string) $this->security->get_csrf_hash();
                if ($csrfHash !== '') {
                    $this->output->set_header('X-CSRF-Hash: ' . $csrfHash);
                    if (!headers_sent()) {
                        header('X-CSRF-Hash: ' . $csrfHash);
                    }
                }
            }
        }

        // Validate active admin token to mitigate concurrent session hijacking
        if (isset($this->session) && $this->session->userdata('admin_details')) {
            $admin = $this->session->userdata('admin_details');
            if (!empty($admin['id']) && !empty($admin['login_token'])) {
                if (!isset($this->user_model)) {
                    $this->load->model('user_model');
                }
                if (isset($this->user_model) && method_exists($this->user_model, 'getLoginToken')) {
                    $stored_token = $this->user_model->getLoginToken($admin['id']);
                    if ($stored_token && !hash_equals((string)$stored_token, (string)$admin['login_token'])) {
                        if (session_status() === PHP_SESSION_ACTIVE) {
                            unset($_SESSION['admin_logged_in'], $_SESSION['admin_details'], $_SESSION['admin_type']);
                        }
                        $this->session->sess_destroy();
                        redirect(ADMIN_BASE_URL);
                    }
                }
            }
        }
    }

    /**
     * Enforces HTTP POST for state-changing actions so GET links cannot trigger CSRF/navigation mutations.
     */
    protected function _require_post_method() {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST') {
            show_error('Method Not Allowed.', 405);
            return false;
        }
        return true;
    }
}