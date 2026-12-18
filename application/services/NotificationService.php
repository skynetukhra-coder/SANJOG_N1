<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Real-Time Notification Service
 * Aggregates messages, office orders, leave workflow alerts, and circulars.
 */
class NotificationService {

    protected $CI;

    public function __construct() {
        if (function_exists('get_instance')) {
            $this->CI =& get_instance();
            if (isset($this->CI->load)) {
                $this->CI->load->database();
                if (!isset($this->CI->emp_model)) {
                    $this->CI->load->model('emp_model');
                }
            }
        }
    }

    /**
     * Retrieve notifications for the current authenticated user context.
     *
     * @param string $userType 'EMPLOYEE', 'ADMIN', 'GUEST'
     * @param string|null $userId
     * @return array ['unread_count' => int, 'items' => array]
     */
    public function getNotifications($userType = 'GUEST', $userId = null, array $options = array()) {
        $notifications = [
            'unread_count' => 0,
            'items'        => [],
            'role'         => $userType
        ];
        $dismissed = isset($options['dismissed']) && is_array($options['dismissed']) ? $options['dismissed'] : array();
        $adminWing = strtolower(trim((string)($options['admin_wing'] ?? '')));

        if ($userType === 'EMPLOYEE' && !empty($userId)) {
            // 1. Unread Messages from Authority/Peers
            if (isset($this->CI->db)) {
                $messages = $this->CI->db->select('*, COALESCE(legacy_id, id) AS msg_id', false)
                    ->from('notices_bulletins_faq')
                    ->where('item_type', 'EMP_MESSAGE')
                    ->where('receiver_id', $userId)
                    ->where('read_unread', 'Unread')
                    ->order_by('id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->result_array();

                foreach ($messages as $msg) {
                    $notifications['unread_count']++;
                    $body = (string)($msg['message'] ?? '');
                    $notifications['items'][] = [
                        'id'        => 'msg_' . $msg['msg_id'],
                        'type'      => 'message',
                        'icon'      => 'fa-envelope',
                        'title'     => 'Message from ' . htmlspecialchars((string)($msg['sent_by'] ?? 'Office')),
                        'summary'   => htmlspecialchars(mb_substr($body, 0, 75)) . (mb_strlen($body) > 75 ? '...' : ''),
                        'link'      => base_url('emp/message_box'),
                        'time'      => !empty($msg['createdAt']) ? date('d M, H:i', strtotime($msg['createdAt'])) : 'Recent',
                        'is_unread' => true
                    ];
                }

                // 2. Latest Circulars & Orders
                $orders = $this->CI->db->select('*, COALESCE(legacy_id, id) AS cor_id', false)
                    ->from('notices_bulletins_faq')
                    ->where('item_type', 'CIRCULAR')
                    ->order_by('id', 'DESC')
                    ->limit(3)
                    ->get()
                    ->result_array();

                foreach ($orders as $ord) {
                    $notifications['items'][] = [
                        'id'        => 'ord_' . $ord['cor_id'],
                        'type'      => 'order',
                        'icon'      => 'fa-file-text-o',
                        'title'     => 'Circular #' . $ord['cor_id'] . (!empty($ord['sl_no']) ? ' (' . htmlspecialchars((string)$ord['sl_no']) . ')' : ''),
                        'summary'   => htmlspecialchars(mb_substr((string)($ord['description'] ?? ''), 0, 75)),
                        'link'      => base_url('emp/circular'),
                        'time'      => !empty($ord['date']) ? date('d M Y', strtotime($ord['date'])) : 'Latest',
                        'is_unread' => false
                    ];
                }
            }
        } elseif ($userType === 'ADMIN') {
            // Admin notifications: Latest public feedback / queries filtered by wing
            $adminBase = defined('ADMIN_BASE') ? ADMIN_BASE : 'admin';
            if (isset($this->CI->db)) {
                $wingMap = [
                    'fund'           => ['visit_for' => 'Provident Fund', 'route' => '/gpf/feedback'],
                    'gpf'            => ['visit_for' => 'Provident Fund', 'route' => '/gpf/feedback'],
                    'pension'        => ['visit_for' => 'Pension',        'route' => '/pension/feedback'],
                    'accounts'       => ['visit_for' => 'Accounts',       'route' => '/accounts/feedback'],
                    'administration' => ['visit_for' => 'Administrative', 'route' => '/administration/feedback'],
                    'admin_ii'       => ['visit_for' => 'Administrative', 'route' => '/administration/feedback'],
                    'admin_iii'      => ['visit_for' => 'Administrative', 'route' => '/administration/feedback'],
                ];
                $this->CI->db->select('*')
                    ->from('feedback')
                    ->where('status !=', 'Close');
                $fbRoute = '/feedback';
                if (isset($wingMap[$adminWing])) {
                    $this->CI->db->where('visit_for', $wingMap[$adminWing]['visit_for']);
                    $fbRoute = $wingMap[$adminWing]['route'];
                }
                $feedbacks = $this->CI->db->order_by('feed_id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->result_array();

                foreach ($feedbacks as $fb) {
                    $itemId = 'fb_' . $fb['feed_id'];
                    $isUnread = !in_array($itemId, $dismissed, true);
                    if ($isUnread) {
                        $notifications['unread_count']++;
                    }
                    $notifications['items'][] = [
                        'id'        => $itemId,
                        'type'      => 'feedback',
                        'icon'      => 'fa-commenting-o',
                        'title'     => 'Citizen Feedback: ' . htmlspecialchars((string)($fb['name'] ?? 'Citizen')),
                        'summary'   => htmlspecialchars(mb_substr((string)($fb['details'] ?? ''), 0, 75)),
                        'link'      => base_url($adminBase . $fbRoute),
                        'time'      => !empty($fb['feed_date']) ? date('d M Y', strtotime($fb['feed_date'])) : 'Recent',
                        'is_unread' => $isUnread
                    ];
                }
            }
        } elseif ($userType === 'SUBSCRIBER' && !empty($userId)) {
            if (isset($this->CI->db)) {
                $series = '';
                $accno = '';
                if (is_array($userId)) {
                    $series = (string)($userId['series'] ?? '');
                    $accno = (string)($userId['ac_code'] ?? '');
                } else {
                    $subRow = $this->CI->db->select('series, ac_code')
                        ->from('gpf_subscribers')
                        ->where('subs_id', (int)$userId)
                        ->limit(1)
                        ->get()
                        ->row_array();
                    if ($subRow) {
                        $series = (string)($subRow['series'] ?? '');
                        $accno = (string)($subRow['ac_code'] ?? '');
                    }
                }
                if ($series !== '' && $accno !== '') {
                    $missingRows = $this->CI->db->select('*, COALESCE(legacy_id, id) AS id', false)
                        ->from('gpf_missing_credits_all')
                        ->where('record_kind', 'ENTRY')
                        ->where('series', $series)
                        ->where('accno', $accno)
                        ->order_by('id', 'DESC')
                        ->limit(5)
                        ->get()
                        ->result_array();
                    foreach ($missingRows as $mr) {
                        $itemId = 'mcr_' . $mr['id'];
                        $isPending = strtoupper((string)($mr['crdr_flag'] ?? '')) !== 'A' && !in_array($itemId, $dismissed, true);
                        if ($isPending) {
                            $notifications['unread_count']++;
                        }
                        $notifications['items'][] = [
                            'id'        => $itemId,
                            'type'      => 'gpf_missing_credit',
                            'icon'      => 'fa-calculator',
                            'title'     => 'Missing Credit Entry #' . $mr['id'],
                            'summary'   => htmlspecialchars(mb_substr((string)($mr['remarks'] ?? 'Month: ' . ($mr['misscdmnth'] ?? 'N/A')), 0, 75)),
                            'link'      => base_url('subs/missing_debit_credit'),
                            'time'      => !empty($mr['datetime']) ? date('d M Y', strtotime($mr['datetime'])) : 'Recorded',
                            'is_unread' => $isPending
                        ];
                    }
                }
                $notifications['items'][] = [
                    'id'        => 'gpf_stmt',
                    'type'      => 'gpf_statement',
                    'icon'      => 'fa-file-pdf-o',
                    'title'     => 'GPF Annual Account Statement',
                    'summary'   => 'View & download your certified GPF account statement.',
                    'link'      => base_url('subs/account_statement'),
                    'time'      => 'Portal',
                    'is_unread' => false
                ];
            }
        } elseif ($userType === 'PENSIONER' && !empty($userId)) {
            if (isset($this->CI->db)) {
                $ident = trim((string)$userId);
                $case = $this->CI->db->select('p_c_id, application_no, ppo_no, status_des, update_date')
                    ->from('pension_master')
                    ->group_start()
                        ->where('appln_pk', $ident)
                        ->or_where('application_no', $ident)
                        ->or_where('ppo_no', $ident)
                    ->group_end()
                    ->limit(1)
                    ->get()
                    ->row_array();
                if ($case) {
                    $itemId = 'pns_' . $case['p_c_id'];
                    $isUnread = !in_array($itemId, $dismissed, true);
                    if ($isUnread) {
                        $notifications['unread_count']++;
                    }
                    $notifications['items'][] = [
                        'id'        => $itemId,
                        'type'      => 'pension_status',
                        'icon'      => 'fa-university',
                        'title'     => 'Pension Case ' . htmlspecialchars((string)($case['application_no'] ?: $ident)),
                        'summary'   => 'Status: ' . htmlspecialchars((string)($case['status_des'] ?? 'In Process')),
                        'link'      => base_url('pension/pensioners_copy_download'),
                        'time'      => !empty($case['update_date']) ? date('d M Y', strtotime($case['update_date'])) : 'Updated',
                        'is_unread' => $isUnread
                    ];
                }
            }
        } else {
            // Guest public notifications: Latest portal notices
            if (isset($this->CI->db)) {
                $tenders = $this->CI->db->select('*, COALESCE(legacy_id, id) AS tender_id', false)
                    ->from('notices_bulletins_faq')
                    ->where('item_type', 'TENDER')
                    ->order_by('id', 'DESC')
                    ->limit(3)
                    ->get()
                    ->result_array();

                foreach ($tenders as $td) {
                    $notifications['items'][] = [
                        'id'        => 'td_' . $td['tender_id'],
                        'type'      => 'tender',
                        'icon'      => 'fa-bell-o',
                        'title'     => 'Tender Notice #' . $td['tender_id'] . (!empty($td['sl_no']) ? ' (' . htmlspecialchars((string)$td['sl_no']) . ')' : ''),
                        'summary'   => htmlspecialchars(mb_substr((string)($td['description'] ?? ''), 0, 75)),
                        'link'      => base_url('agae/tender_notice'),
                        'time'      => !empty($td['date']) ? date('d M Y', strtotime($td['date'])) : 'Latest',
                        'is_unread' => false
                    ];
                }
            }
        }

        return $notifications;
    }

    /**
     * Mark a message notification as read.
     *
     * @param int $msgId
     * @param string $userId
     * @return bool
     */
    public function markMessageAsRead($msgId, $userId) {
        if (isset($this->CI->db)) {
            return $this->CI->db->where('item_type', 'EMP_MESSAGE')
                ->where('COALESCE(legacy_id, id) =', (int)$msgId, false)
                ->where('receiver_id', $userId)
                ->update('notices_bulletins_faq', ['read_unread' => 'Read']);
        }
        return false;
    }
}
