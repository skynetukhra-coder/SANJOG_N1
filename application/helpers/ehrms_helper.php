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
        return '<div class="alert alert-info ehrms-archive-banner" role="region" aria-label="e-HRMS 2.0 Archive Notice" style="border-left:4px solid #1e40af; background:#eff6ff; color:#1e293b; border-radius:6px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">'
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

if (!function_exists('ehrms_redirect_card')) {
    /**
     * Render a full e-HRMS 2.0 action card replacing retired new-entry submission forms while linking to read-only history.
     *
     * @param string $moduleName
     * @param string $archiveLabel
     * @param string $archiveUrl
     * @param string $description
     * @return string
     */
    function ehrms_redirect_card($moduleName, $archiveLabel = '', $archiveUrl = '', $description = '') {
        $safeModule = htmlspecialchars((string)$moduleName, ENT_QUOTES, 'UTF-8');
        $safeDesc = $description !== ''
            ? htmlspecialchars((string)$description, ENT_QUOTES, 'UTF-8')
            : 'All historical applications, sanctions, orders, and reports remain preserved read-only on SANJOG. New Central Government HR requests and approvals are submitted exclusively through e-HRMS 2.0.';
        $portalUrl = ehrms_portal_url();
        $archiveBtn = '';
        if ($archiveLabel !== '' && $archiveUrl !== '') {
            $archiveBtn = '<a href="' . htmlspecialchars((string)$archiveUrl, ENT_QUOTES, 'UTF-8') . '" class="btn btn-default" style="font-weight:600;">'
                . '<i class="fa fa-history" aria-hidden="true"></i> ' . htmlspecialchars((string)$archiveLabel, ENT_QUOTES, 'UTF-8')
                . '</a>';
        }
        return '<div class="panel panel-default ehrms-redirect-card" role="region" aria-label="e-HRMS 2.0 Portal Gateway" style="border:1px solid #cbd5e1; border-left:5px solid #1e40af; border-radius:10px; box-shadow:0 4px 14px rgba(15,23,42,0.06); margin:12px 0 22px 0;">'
            . '<div class="panel-body" style="padding:22px;">'
            . '<h3 style="margin:0 0 8px 0; font-size:17px; font-weight:700; color:#0f172a;"><i class="fa fa-external-link-square text-primary" aria-hidden="true"></i> ' . $safeModule . ' &mdash; Proceed via e-HRMS 2.0</h3>'
            . '<p style="margin:0 0 16px 0; color:#475569; line-height:1.6;">' . $safeDesc . '</p>'
            . '<div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">'
            . '<a href="' . $portalUrl . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="font-weight:700;">'
            . '<i class="fa fa-external-link" aria-hidden="true"></i> Submit New Entry on e-HRMS 2.0'
            . '</a>'
            . $archiveBtn
            . '</div>'
            . '</div>'
            . '</div>';
    }
}
