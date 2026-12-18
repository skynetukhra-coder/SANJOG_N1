<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Audit Log Service
 * Provides comprehensive, immutable audit trail logging across all institutional portals.
 */
class AuditLogService {

    protected $CI;

    const ACTION_LOGIN             = 'LOGIN';
    const ACTION_LOGOUT            = 'LOGOUT';
    const ACTION_VIEW_DOCUMENT     = 'VIEW_DOCUMENT';
    const ACTION_DOWNLOAD_DOCUMENT = 'DOWNLOAD_DOCUMENT';
    const ACTION_LEAVE_APPLY       = 'LEAVE_APPLY';
    const ACTION_LEAVE_RECOMMEND   = 'LEAVE_RECOMMEND';
    const ACTION_LEAVE_SANCTION    = 'LEAVE_SANCTION';
    const ACTION_PASSWORD_CHANGE   = 'PASSWORD_CHANGE';
    const ACTION_ROLE_CHANGE       = 'ROLE_CHANGE';
    const ACTION_APAR_SUBMIT       = 'APAR_SUBMIT';
    const ACTION_ADMIN_CONFIG      = 'ADMIN_CONFIG';

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI = get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
            }
        }
    }

    /**
     * Alias for logAction for backward compatibility
     */
    public function log($userId, $userType, $action, $module, $recordId = null, $details = null) {
        return $this->logAction($userId, $userType, $action, $module, $recordId, $details);
    }

    /**
     * Record an immutable audit log entry.
     *
     * @param string $userId Employee ID / Admin Username / Pensioner PPO / DDO Code
     * @param string $userType 'EMPLOYEE', 'ADMIN', 'PENSIONER', 'SUBSCRIBER', 'DDO', 'SYSTEM'
     * @param string $action Action performed (e.g. LOGIN, DOWNLOAD_DOCUMENT)
     * @param string $module Affected module (e.g. Form-16, Leave, APAR, Auth)
     * @param string|null $recordId Specific record identifier
     * @param array|string|null $details Additional context or payload
     * @return bool
     */
    public function logAction($userId, $userType, $action, $module, $recordId = null, $details = null) {
        if (empty($userId)) {
            $userId = 'ANONYMOUS';
        }

        $ip = $this->getClientIp();
        $userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : 'Unknown';

        if (is_array($details)) {
            $details = json_encode($details, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $data = [
            'user_id'    => substr((string)$userId, 0, 100),
            'user_role'  => substr((string)$userType, 0, 50),
            'portal'     => substr((string)$module, 0, 50),
            'action'     => substr((string)$action, 0, 100),
            'target_id'  => $recordId !== null ? substr((string)$recordId, 0, 100) : null,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'status'     => 'SUCCESS',
            'details'    => $details,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (isset($this->CI->db)) {
            try {
                $data['log_type'] = 'SECURITY_AUDIT';
                return $this->CI->db->insert('system_logs', $data);
            } catch (\Throwable $e) {
                log_message('error', 'AuditLogService::logAction failure: ' . $e->getMessage());
                return false;
            }
        } else {
            // Direct MySQLi fallback for CLI or isolated contexts
            require_once APPPATH . 'config/env_loader.php';
            $mysqli = @new mysqli(
                getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? ($_ENV['DB_HOSTNAME'] ?? 'localhost')),
                getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? ($_ENV['DB_USERNAME'] ?? '')),
                getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($_ENV['DB_PASS'] ?? ($_ENV['DB_PASSWORD'] ?? '')),
                getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? ($_ENV['DB_DATABASE'] ?? 'agwb_v2'))
            );
            if ($mysqli->connect_errno) {
                return false;
            }
            $stmt = $mysqli->prepare("INSERT INTO agb_system_logs (log_type, user_id, user_role, portal, action, target_id, ip_address, user_agent, status, details, created_at) VALUES ('SECURITY_AUDIT', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                $mysqli->close();
                return false;
            }
            $stmt->bind_param("ssssssssss",
                $data['user_id'], $data['user_role'], $data['portal'], $data['action'],
                $data['target_id'], $data['ip_address'], $data['user_agent'], $data['status'], $data['details'], $data['created_at']
            );
            $res = $stmt->execute();
            $stmt->close();
            $mysqli->close();
            return $res;
        }
    }

    /**
     * Retrieve recent audit logs.
     *
     * @param int $limit
     * @param string|null $module
     * @return array
     */
    public function getRecentLogs($limit = 50, $module = null) {
        $limit = max(1, min((int)$limit, 500));
        if (isset($this->CI->db)) {
            $this->CI->db->select('*')->from('system_logs')->where('log_type', 'SECURITY_AUDIT');
            if (!empty($module)) {
                $this->CI->db->where('portal', $module);
            }
            return $this->CI->db->order_by('id', 'DESC')->limit($limit)->get()->result_array();
        }
        return [];
    }

    /**
     * Retrieve logs for a specific user ID.
     *
     * @param string $userId
     * @param int $limit
     * @return array
     */
    public function getUserLogs($userId, $limit = 50) {
        $limit = max(1, min((int)$limit, 500));
        if (isset($this->CI->db)) {
            return $this->CI->db->select('*')
                ->from('system_logs')
                ->where('log_type', 'SECURITY_AUDIT')
                ->where('user_id', $userId)
                ->order_by('id', 'DESC')
                ->limit($limit)
                ->get()
                ->result_array();
        }
        return [];
    }

    /**
     * Resolve client IP via CodeIgniter trusted-proxy configuration (never trust raw spoofable headers).
     *
     * @return string
     */
    protected function getClientIp() {
        $ip = '';
        if (isset($this->CI->input)) {
            $ip = (string)$this->CI->input->ip_address();
        }
        if (($ip === '' || $ip === '0.0.0.0') && !empty($_SERVER['REMOTE_ADDR'])) {
            $ip = (string)$_SERVER['REMOTE_ADDR'];
        }
        if ($ip === '' || $ip === '::1') {
            $ip = '127.0.0.1';
        }
        return substr($ip, 0, 45);
    }
}
