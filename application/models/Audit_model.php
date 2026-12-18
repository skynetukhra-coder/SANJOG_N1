<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - Security & Regulatory Audit Logging Engine
 * Complies with CERT-In & GIGW 3.0 non-repudiation mandates.
 * Provides immutable audit logs for all security and entitlement events.
 */
class Audit_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Record an audit event into agb_security_audit_log
     *
     * @param string $action      E.g. LOGIN_SUCCESS, LOGIN_FAILED, GPF_STATEMENT_VIEW, PPO_DISPATCH
     * @param string $portal      E.g. emp, subs, pension, ddo, treasury, admin, auth
     * @param string|null $user_id
     * @param string|null $user_role
     * @param string|null $target_id
     * @param string $status      SUCCESS, FAILURE, BLOCKED, WARNING
     * @param mixed $details      Array, string, or null
     * @return bool
     */
    public function log($action, $portal = 'system', $user_id = null, $user_role = null, $target_id = null, $status = 'SUCCESS', $details = null) {
        try {
            // Auto-detect actor from active session if not explicitly provided
            if (empty($user_id)) {
                if ($this->session->userdata('emp_id')) {
                    $user_id = $this->session->userdata('emp_id');
                    $user_role = $user_role ?: 'employee';
                } elseif ($this->session->userdata('subscriber_id') || $this->session->userdata('gpf_ac_no')) {
                    $user_id = $this->session->userdata('subscriber_id') ?: $this->session->userdata('gpf_ac_no');
                    $user_role = $user_role ?: 'subscriber';
                } elseif ($this->session->userdata('admin_details')) {
                    $admin = $this->session->userdata('admin_details');
                    $user_id = is_array($admin) ? ($admin['username'] ?? ($admin['id'] ?? 'admin')) : 'admin';
                    $user_role = $user_role ?: 'admin';
                } elseif ($this->session->userdata('ddo_user_id')) {
                    $user_id = $this->session->userdata('ddo_user_id');
                    $user_role = $user_role ?: 'ddo';
                } else {
                    $user_id = 'anonymous';
                    $user_role = $user_role ?: 'public';
                }
            }

            $ip = $this->input->ip_address();
            if (empty($ip) || $ip === '::1') {
                $ip = '127.0.0.1';
            }

            $userAgent = substr($this->input->user_agent() ?: 'unknown', 0, 255);

            $payload = null;
            if (!empty($details)) {
                $payload = is_string($details) ? $details : json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            $data = [
                'log_type'   => 'SECURITY_AUDIT',
                'user_id'    => substr((string)$user_id, 0, 100),
                'user_role'  => substr((string)$user_role, 0, 50),
                'portal'     => substr((string)$portal, 0, 50),
                'action'     => substr((string)$action, 0, 100),
                'target_id'  => $target_id ? substr((string)$target_id, 0, 100) : null,
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'status'     => in_array($status, ['SUCCESS', 'FAILURE', 'BLOCKED', 'WARNING']) ? $status : 'SUCCESS',
                'details'    => $payload,
                'created_at' => date('Y-m-d H:i:s')
            ];

            return $this->db->insert('system_logs', $data);
        } catch (\Throwable $e) {
            // Fail silent in production so audit logging never breaks application flow
            log_message('error', 'Audit_model::log failure: ' . $e->getMessage());
            return false;
        }
    }
}
