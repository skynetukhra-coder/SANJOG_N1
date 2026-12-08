<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('ehrms_portal_url')) {
    /**
     * Official Central Government e-HRMS 2.0 portal URL.
     */
    function ehrms_portal_url() {
        return 'https://e-hrms.gov.in';
    }
}

if (!function_exists('ehrms_archive_banner')) {
    /**
     * Render a clear read-only historical archive banner redirecting new HR entries to e-HRMS 2.0.
     *
     * @param string $moduleName
     * @param string $extraNote
     * @return string
     */
    function ehrms_archive_banner($moduleName = 'HR Records', $extraNote = '') {
        $safeModule = htmlspecialchars((string)$moduleName, ENT_QUOTES, 'UTF-8');
        $safeNote = $extraNote !== '' ? ' ' . htmlspecialchars((string)$extraNote, ENT_QUOTES, 'UTF-8') : '';
        $url = ehrms_portal_url();
        return '<div class="alert alert-info" role="region" aria-label="e-HRMS 2.0 Archive Notice" style="border-left:4px solid #1e40af; background:#eff6ff; color:#1e293b; border-radius:6px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">'
            . '<div style="flex:1; min-width:240px;">'
            . '<strong><i class="fa fa-archive" aria-hidden="true"></i> Read-Only Historical Archive (' . $safeModule . '):</strong> '
            . 'Old reports, files, and submitted forms on SANJOG remain preserved here for reference and download. '
            . 'New Central Government HR entries, applications, and approvals are now processed exclusively on <strong>e-HRMS 2.0</strong>.' . $safeNote
            . '</div>'
            . '<a href="' . $url . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="white-space:nowrap; font-weight:600;">'
            . '<i class="fa fa-external-link" aria-hidden="true"></i> Open e-HRMS 2.0 Portal'
            . '</a>'
            . '</div>';
    }
}

if (!function_exists('ehrms_block_new_submission')) {
    /**
     * Block new POST/write submissions on e-HRMS 2.0 archived workflows while leaving GET views read-only.
     *
     * @param object $ci
     * @param string $moduleName
     * @param string $redirectPath
     * @return void
     */
    function ehrms_block_new_submission($ci, $moduleName, $redirectPath = 'emp/dashboard') {
        $isPost = isset($ci->input) && strtolower((string)$ci->input->method()) === 'post';
        if ($isPost) {
            if (isset($ci->audit_model)) {
                $empData = $ci->session->userdata('emp_data');
                $actorId = is_array($empData) ? ($empData['empid'] ?? null) : null;
                $ci->audit_model->log(
                    'EHRMS_ARCHIVE_WRITE_BLOCKED',
                    'emp',
                    $actorId,
                    'employee',
                    $moduleName,
                    'BLOCKED',
                    array('module' => $moduleName, 'redirect' => ehrms_portal_url())
                );
            }
            $msg = htmlspecialchars((string)$moduleName, ENT_QUOTES, 'UTF-8')
                . ' is archived in read-only mode on SANJOG. Please submit new entries or approvals on e-HRMS 2.0 ('
                . '<a href="' . ehrms_portal_url() . '" target="_blank" rel="noopener noreferrer">' . ehrms_portal_url() . '</a>).';
            $ci->session->set_flashdata('error', $msg);
            redirect($redirectPath);
        }
    }
}
