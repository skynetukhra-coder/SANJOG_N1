<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - Federated National Authentication Controller
 * Handles MeriPehchan / e-Pramaan Single Sign-On workflows
 */
class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['meripehchan_sso', 'session']);
        $this->load->model('audit_model');
    }

    /**
     * Redirect to MeriPehchan National SSO
     */
    public function meripehchan($portal = 'emp') {
        $allowedPortals = ['emp', 'subs', 'ddo'];
        if (!in_array($portal, $allowedPortals)) {
            $portal = 'emp';
        }

        $this->audit_model->log('SSO_INITIATED', $portal, null, null, null, 'SUCCESS', ['provider' => 'meripehchan']);
        $url = $this->meripehchan_sso->get_login_url($portal);
        redirect($url);
    }

    /**
     * Staging / Placeholder Notice when credentials are not yet entered
     */
    public function meripehchan_mock_notice() {
        $portal = $this->input->get('portal') ?: 'emp';
        $data['portal'] = htmlspecialchars($portal);
        $this->load->view('layout/header', ['page_title' => 'MeriPehchan National SSO']);
        $this->load->view('pages/auth/meripehchan_notice', $data);
        $this->load->view('layout/footer');
    }

    /**
     * OAuth2 Callback handler for MeriPehchan
     */
    public function meripehchan_callback() {
        $code  = $this->input->get('code');
        $state = $this->input->get('state');

        if (empty($code) || empty($state)) {
            $this->audit_model->log('SSO_FAILED', 'auth', null, null, null, 'FAILURE', ['error' => 'Missing code or state']);
            $this->session->set_flashdata('error_msg', 'Authentication cancelled or invalid response.');
            redirect('emp/login_page');
            return;
        }

        $portal = $this->meripehchan_sso->validate_state($state);
        if (!$portal) {
            $this->audit_model->log('SSO_FAILED', 'auth', null, null, null, 'BLOCKED', ['error' => 'CSRF state mismatch']);
            $this->session->set_flashdata('error_msg', 'Security validation failed (State mismatch).');
            redirect('emp/login_page');
            return;
        }

        $tokenData = $this->meripehchan_sso->exchange_code($code);
        if (!$tokenData || empty($tokenData['access_token'])) {
            $this->audit_model->log('SSO_FAILED', $portal, null, null, null, 'FAILURE', ['error' => 'Token exchange failed']);
            $this->session->set_flashdata('error_msg', 'Failed to retrieve access token from MeriPehchan.');
            redirect('emp/login_page');
            return;
        }

        $profile = $this->meripehchan_sso->get_userinfo($tokenData['access_token']);
        if (!$profile) {
            $this->audit_model->log('SSO_FAILED', $portal, null, null, null, 'FAILURE', ['error' => 'Userinfo retrieval failed']);
            $this->session->set_flashdata('error_msg', 'Failed to retrieve user profile from MeriPehchan.');
            redirect('emp/login_page');
            return;
        }

        $user = $this->meripehchan_sso->map_user($profile, $portal);
        if (!$user) {
            $this->audit_model->log('SSO_UNMAPPED', $portal, $profile['sub'] ?? 'unknown', null, null, 'WARNING', $profile);
            $this->session->set_flashdata('error_msg', 'Your MeriPehchan account is verified, but not yet linked to an AG West Bengal personnel record.');
            redirect('emp/login_page');
            return;
        }

        // Establish session based on portal
        if ($portal === 'emp') {
            $this->session->set_userdata('emp_id', $user['empid']);
            $this->session->set_userdata('emp_name', $user['empname']);
            $this->session->set_userdata('office_id', $user['office_id'] ?? 'AGAE');
            $this->audit_model->log('LOGIN_SUCCESS', 'emp', $user['empid'], 'employee', null, 'SUCCESS', ['via' => 'meripehchan']);
            redirect('emp/dashboard');
        } elseif ($portal === 'subs') {
            $this->session->set_userdata('subscriber_id', $user['id']);
            $this->session->set_userdata('gpf_ac_no', $user['gpf_ac_no'] ?? '');
            $this->audit_model->log('LOGIN_SUCCESS', 'subs', $user['id'], 'subscriber', null, 'SUCCESS', ['via' => 'meripehchan']);
            redirect('subs/dashboard');
        } else {
            redirect('home');
        }
    }
}
