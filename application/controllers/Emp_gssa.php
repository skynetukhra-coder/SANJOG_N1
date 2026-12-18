<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 G&SSA Employee Portal Controller
 * Inherits common auth, profile, archive-only service book, and logout from MY_Emp_Controller.
 */
class Emp_gssa extends MY_Emp_Controller {

    protected $wingPrefix        = 'emp_gssa';
    protected $wingSessionKey    = 'emp_gssa_data';
    protected $wingRegKey        = 'emp_gssa_reg';
    protected $wingResetToken    = 'emp_gssa_re_pass';
    protected $wingOfficeCode    = 'AGGSSA';
    protected $wingRateKeyPrefix = 'login_emp_gssa';
    protected $wingLoginMethod   = 'employee_gssa_login';

    public function documents() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $response = $this->emp_model->get_employee_office_orders(0, $empData['empid']);
        $data['office_orders'] = isset($response['results']) ? $response['results'] : array();
        $this->_render_wing_view('documents', $data);
    }

    public function application() {
        $empData = $this->_require_wing_session();
        $data['csrf'] = $this->_csrf_token_data();
        $data['error'] = '';
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['profile'] = $this->emp_model->employee_details($empData['empid']);
        $data['application'] = $this->emp_model->get_employee_application($empData['empid']);
        if ($this->input->post()) {
            $this->form_validation->set_rules('c_image', 'Image Code', 'required|xss_clean', array('required' => 'Please write image code'));
            $this->form_validation->set_rules('agree', '', 'required|xss_clean', array('required' => 'You have to agree the acceptance of the application'));
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } elseif (!verify_captcha($this->input->post('c_image', true))) {
                $data['error'] = $this->lang->line('image_code_not_matched');
            } else {
                $this->emp_model->add_employee_application($empData['empid']);
                $this->session->set_flashdata('success', 'Your application successfully sent.');
                redirect('emp_gssa/application');
            }
        }
        $data['cap'] = get_captcha();
        $this->_render_wing_view('application', $data);
    }

    public function training() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $this->_render_wing_view('training', $data);
    }

    public function salary() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $this->_render_wing_view('salary', $data);
    }

    public function leave() {
        $empData = $this->_require_wing_session();
        ehrms_block_new_submission($this, 'Leave Management', 'emp_gssa/leave');
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['ehrms_archive_notice'] = ehrms_archive_banner('Leave Management');
        $this->_render_wing_view('leave', $data);
    }

    public function tour() {
        $empData = $this->_require_wing_session();
        ehrms_block_new_submission($this, 'Tour & Travel Claims', 'emp_gssa/tour');
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['ehrms_archive_notice'] = ehrms_archive_banner('Tour & Travel Claims');
        $this->_render_wing_view('tour', $data);
    }

    public function loan() {
        $empData = $this->_require_wing_session();
        ehrms_block_new_submission($this, 'Loans & Advances', 'emp_gssa/loan');
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $data['ehrms_archive_notice'] = ehrms_archive_banner('Loans & Advances');
        $this->_render_wing_view('loan', $data);
    }

    public function gpf() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $this->_render_wing_view('gpf', $data);
    }

    public function request() {
        $empData = $this->_require_wing_session();
        $data['emp_data'] = $empData;
        $data['header']['name'] = $empData['empname'];
        $this->_render_wing_view('request', $data);
    }
}
