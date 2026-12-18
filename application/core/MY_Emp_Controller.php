<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Shared Base Controller for Employee Wing Portals
 * (Emp_ersa, Emp_gssa, Emp_dacadre, and shared helpers for Emp).
 * Eliminates cross-controller copy-paste across wing portals while preserving exact routes.
 */
#[\AllowDynamicProperties]
class MY_Emp_Controller extends MY_Controller {

    /** @var string */
    protected $wingPrefix = 'emp_ersa';

    /** @var string */
    protected $wingSessionKey = 'emp_ersa_data';

    /** @var string */
    protected $wingRegKey = 'emp_ersa_reg';

    /** @var string */
    protected $wingResetToken = 'emp_ersa_re_pass';

    /** @var string */
    protected $wingOfficeCode = 'AGERSA';

    /** @var string */
    protected $wingRateKeyPrefix = 'login_emp_ersa';

    /** @var string */
    protected $wingLoginMethod = 'employee_ersa_login';

    public function __construct() {
        parent::__construct();
        $this->load->model('emp_model');
        if ($this->session->userdata('language_id')) {
            $this->language_id = $this->session->userdata('language_id');
        } else {
            $this->language_id = 1;
        }
    }

    protected function _csrf_token_data() {
        $this->load->helper('security');
        return array(
            'name' => $this->security->get_csrf_token_name(),
            'hash' => $this->security->get_csrf_hash(),
        );
    }

    protected function _require_wing_session() {
        if (!$this->session->userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/login');
        }
        return $this->session->userdata($this->wingSessionKey);
    }

    protected function _render_wing_view($viewName, $data = array()) {
        $this->load->view('layout/header');
        $this->load->view('pages/' . $this->wingPrefix . '/' . $viewName, $data);
        $this->load->view('layout/footer');
    }

    public function index() {
        redirect($this->wingPrefix . '/login');
    }

    public function login() {
        if ($this->session->has_userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/dashboard');
        }
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        if ($this->input->post()) {
            $this->form_validation->set_rules('emp_id', 'Employee Id', 'required|xss_clean');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean', array('required' => 'Please write image code'));
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (!verify_captcha($this->input->post('c_image', true))) {
                $data['error'] = $this->lang->line('image_code_not_matched');
            } else {
                $emp_id = $this->input->post('emp_id', true);
                $pass = (string)$this->input->post('password', FALSE);
                $rateKey = $this->rate_limiter->key($this->wingRateKeyPrefix, $emp_id);
                if (!$this->rate_limiter->is_allowed($rateKey)) {
                    $lockoutSec = $this->rate_limiter->get_lockout_seconds($rateKey);
                    $lockoutMin = max(1, ceil($lockoutSec / 60));
                    $this->audit_model->log('LOGIN_BLOCKED', $this->wingPrefix, $emp_id, 'employee', null, 'BLOCKED', array('reason' => 'Rate limit exceeded', 'lockout_seconds' => $lockoutSec));
                    $data['error'] = "Too many failed login attempts. Please wait {$lockoutMin} minute(s) before trying again.";
                } else {
                    $loginMethod = $this->wingLoginMethod;
                    $login_details = $this->emp_model->$loginMethod($emp_id, $pass);
                    if (empty($login_details)) {
                        $this->rate_limiter->hit($rateKey);
                        $this->audit_model->log('LOGIN_FAILED', $this->wingPrefix, $emp_id, 'employee', null, 'FAILURE', array('reason' => 'Wrong credentials'));
                        $data['error'] = $this->lang->line('wrong_credentials');
                    } else {
                        $this->rate_limiter->reset($rateKey);
                        $this->session->sess_regenerate(TRUE);
                        $this->audit_model->log('LOGIN_SUCCESS', $this->wingPrefix, $emp_id, 'employee', null, 'SUCCESS');
                        $this->session->set_userdata($this->wingSessionKey, $login_details);
                        $this->emp_model->update_employee_last_login($emp_id);
                        $this->session->set_flashdata('success', $this->lang->line('successfully_logged_in'));
                        redirect($this->wingPrefix . '/dashboard');
                    }
                }
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('login', $data);
    }

    public function registration() {
        if ($this->session->has_userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/dashboard');
        }
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        if ($this->input->post()) {
            $this->form_validation->set_rules('emp_id', 'Employee Id', 'required|xss_clean');
            $this->form_validation->set_rules('dob', 'Date of Birth', 'required|xss_clean');
            $this->form_validation->set_rules('mobile', 'Mobile', 'required|xss_clean');
            $this->form_validation->set_rules('email', 'Email', 'xss_clean');
            $this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean', array('required' => 'Please write image code'));
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (!verify_captcha($this->input->post('c_image', true))) {
                $data['error'] = $this->lang->line('image_code_not_matched');
            } else {
                $reg_status = $this->emp_model->employee_registration($this->wingOfficeCode);
                if ($reg_status['success'] === false) {
                    $data['error'] = $reg_status['msg'];
                } else {
                    $emp_details = $reg_status['details'];
                    $this->session->set_userdata($this->wingRegKey, $emp_details['empid']);
                    $email = !empty($emp_details['nicmail']) ? $emp_details['nicmail'] : ($emp_details['email'] ?? '');
                    $mobile = $emp_details['mbno'] ?? '';
                    send_OTP($email, $mobile);
                    $this->session->set_flashdata('success', $this->lang->line('OTP_sent_to_mobile_email'));
                    redirect($this->wingPrefix . '/otp');
                }
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('registration', $data);
    }

    public function forgot_password() {
        if ($this->session->has_userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/dashboard');
        }
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        if ($this->input->post()) {
            $this->form_validation->set_rules('emp_id', 'Employee Id', 'required|xss_clean');
            $this->form_validation->set_rules('dob', 'Date of Birth', 'required|xss_clean');
            $this->form_validation->set_rules('mobile', 'Mobile', 'required|xss_clean');
            $this->form_validation->set_rules('email', 'Email', 'xss_clean');
            $this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean', array('required' => 'Please write image code'));
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (!verify_captcha($this->input->post('c_image', true))) {
                $data['error'] = $this->lang->line('image_code_not_matched');
            } else {
                $reg_status = $this->emp_model->employee_forgot_password($this->wingOfficeCode);
                if ($reg_status['success'] === false) {
                    $data['error'] = $reg_status['msg'];
                } else {
                    $emp_details = $reg_status['details'];
                    $this->session->set_userdata($this->wingRegKey, $emp_details['empid']);
                    $email = !empty($emp_details['nicmail']) ? $emp_details['nicmail'] : ($emp_details['email'] ?? '');
                    $mobile = $emp_details['mbno'] ?? '';
                    send_OTP($email, $mobile);
                    $this->session->set_flashdata('success', $this->lang->line('OTP_sent_to_mobile_email'));
                    redirect($this->wingPrefix . '/otp');
                }
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('forgot_password', $data);
    }

    public function otp() {
        if ($this->session->has_userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/dashboard');
        }
        if (!$this->session->userdata($this->wingRegKey) || !$this->session->has_userdata('agot')) {
            show_404();
        }
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        if ($this->input->post()) {
            $this->form_validation->set_rules('otp', 'OTP', 'required|xss_clean');
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (validate_OTP($this->input->post('otp', true))) {
                $this->session->set_userdata('nxt_pg', $this->wingResetToken);
                $this->session->set_flashdata('success', $this->lang->line('OTP_matched_reset_pass'));
                redirect($this->wingPrefix . '/reset_password');
            } else {
                $data['error'] = 'Invalid or expired OTP.';
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('otp', $data);
    }

    public function reset_password() {
        if ($this->session->has_userdata($this->wingSessionKey)) {
            redirect($this->wingPrefix . '/dashboard');
        }
        if (!$this->session->userdata($this->wingRegKey) || $this->session->userdata('nxt_pg') !== $this->wingResetToken) {
            show_404();
        }
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        if ($this->input->post()) {
            $this->form_validation->set_rules('pass', 'Password', 'required');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[pass]');
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } else {
                $emp_id = $this->session->userdata($this->wingRegKey);
                $pass = (string)$this->input->post('pass', FALSE);
                $passErr = validate_PASS($pass);
                if ($passErr !== '') {
                    $data['error'] = $passErr;
                } else {
                    $this->emp_model->reset_password($emp_id, $pass, $this->wingOfficeCode);
                    $this->session->unset_userdata(array('nxt_pg', $this->wingRegKey, 'agot', 'o_t_p_resnd'));
                    $this->session->set_flashdata('success', $this->lang->line('password_updated_login_now'));
                    redirect($this->wingPrefix . '/login');
                }
            }
        }
        $this->_render_wing_view('reset_password', $data);
    }

    public function dashboard() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header'] = array(
            'name'    => $empData['empname'] ?? '',
            'empid'   => $empData['empid'] ?? '',
            'desig'   => $empData['desig'] ?? '',
            'section' => $empData['section'] ?? '',
        );
        $data['ehrms_archive_notice'] = ehrms_archive_banner('Leave, Service Book, APAR, Tour & Loans');
        $this->_render_wing_view('dashboard', $data);
    }

    public function information() {
        $empData = $this->_require_wing_session();
        $this->load->helper('security');
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['profile'] = $this->emp_model->employee_details($empData['empid'], $this->wingOfficeCode);
        $this->_render_wing_view('information', $data);
    }

    public function profile() {
        $empData = $this->_require_wing_session();
        $data['csrf'] = $this->_csrf_token_data();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['profile'] = $this->emp_model->employee_details($empData['empid'], $this->wingOfficeCode);
        if ($this->input->post()) {
            $this->form_validation->set_rules('phone', 'Phone', 'required|xss_clean');
            if ($this->input->post('password') != '' || $this->input->post('confirm_password') != '') {
                $this->form_validation->set_rules('password', 'Password', 'required');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
            }
            $this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean', array('required' => 'Please write image code'));
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (!verify_captcha($this->input->post('c_image', true))) {
                $data['error'] = $this->lang->line('image_code_not_matched');
            } else {
                $passErr = '';
                if ((string)$this->input->post('password', FALSE) !== '') {
                    $passErr = validate_PASS((string)$this->input->post('password', FALSE));
                }
                if ($passErr !== '') {
                    $data['error'] = $passErr;
                } else {
                    if ($this->emp_model->update_employee($empData['empid'], $this->wingOfficeCode)) {
                        $this->session->set_flashdata('success', $this->lang->line('successfully_updated'));
                        redirect($this->wingPrefix . '/information');
                    }
                }
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('profile', $data);
    }

    public function service_book() {
        $empData = $this->_require_wing_session();
        ehrms_block_new_submission($this, 'Service Book', $this->wingPrefix . '/service_book');
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['ehrms_archive_notice'] = ehrms_archive_banner('Service Book');
        $data['office_orders'] = $this->emp_model->get_employee_service_book($empData['empid']);
        $this->_render_wing_view('service_book', $data);
    }

    public function logout() {
        $empData = $this->session->userdata($this->wingSessionKey) ?: array();
        $arr_feed = array(
            'id'     => $empData['empid'] ?? '',
            'name'   => $empData['empname'] ?? '',
            'mobile' => $empData['mbno'] ?? '',
            'email'  => trim((string)($empData['nicmail'] ?? '')) === '' ? ($empData['email'] ?? '') : $empData['nicmail'],
        );
        $this->audit_model->log('LOGOUT', $this->wingPrefix, $arr_feed['id'] ?: null, 'employee', null, 'SUCCESS');
        $this->session->set_userdata('user_details_for_feedback', $arr_feed);
        $this->session->unset_userdata($this->wingSessionKey);
        $this->session->set_flashdata('success', $this->lang->line('give_your_feedback'));
        redirect('feedback');
    }
}
