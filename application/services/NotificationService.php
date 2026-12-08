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
    public function getNotifications($userType = 'GUEST', $userId = null) {
        $notifications = [
            'unread_count' => 0,
            'items'        => []
        ];

        if ($userType === 'EMPLOYEE' && !empty($userId)) {
            // 1. Unread Messages from Authority/Peers
            if (isset($this->CI->db)) {
                $messages = $this->CI->db->select('*')
                    ->from('agb_employee_messages')
                    ->where('receiver_id', $userId)
                    ->where('read_unread', 'Unread')
                    ->order_by('msg_id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->result_array();

                foreach ($messages as $msg) {
                    $notifications['unread_count']++;
                    $notifications['items'][] = [
                        'id'        => 'msg_' . $msg['msg_id'],
                        'type'      => 'message',
                        'icon'      => 'fa-envelope',
                        'title'     => 'Message from ' . htmlspecialchars($msg['sent_by']),
                        'summary'   => htmlspecialchars(substr($msg['message'], 0, 75)) . (strlen($msg['message']) > 75 ? '...' : ''),
                        'link'      => base_url('emp/message_box'),
                        'time'      => !empty($msg['createdAt']) ? date('d M, H:i', strtotime($msg['createdAt'])) : 'Recent',
                        'is_unread' => true
                    ];
                }

                // 2. Latest Circulars & Orders
                $orders = $this->CI->db->select('*')
                    ->from('agb_circular_office_order')
                    ->order_by('cor_id', 'DESC')
                    ->limit(3)
                    ->get()
                    ->result_array();

                foreach ($orders as $ord) {
                    $notifications['items'][] = [
                        'id'        => 'ord_' . $ord['cor_id'],
                        'type'      => 'order',
                        'icon'      => 'fa-file-text-o',
                        'title'     => 'Circular #' . $ord['cor_id'] . (!empty($ord['sl_no']) ? ' (' . $ord['sl_no'] . ')' : ''),
                        'summary'   => htmlspecialchars(substr($ord['description'] ?? '', 0, 75)),
                        'link'      => base_url('emp/circular'),
                        'time'      => !empty($ord['date']) ? date('d M Y', strtotime($ord['date'])) : 'Latest',
                        'is_unread' => false
                    ];
                }
            }
        } elseif ($userType === 'ADMIN') {
            // Admin notifications: Latest public feedback / queries
            if (isset($this->CI->db)) {
                $feedbacks = $this->CI->db->select('*')
                    ->from('agb_feedback')
                    ->order_by('feed_id', 'DESC')
                    ->limit(5)
                    ->get()
                    ->result_array();

                foreach ($feedbacks as $fb) {
                    $notifications['unread_count']++;
                    $notifications['items'][] = [
                        'id'        => 'fb_' . $fb['feed_id'],
                        'type'      => 'feedback',
                        'icon'      => 'fa-commenting-o',
                        'title'     => 'Citizen Feedback: ' . htmlspecialchars($fb['name'] ?? 'Citizen'),
                        'summary'   => htmlspecialchars(substr($fb['details'] ?? '', 0, 75)),
                        'link'      => base_url('admin/feedback'),
                        'time'      => !empty($fb['feed_date']) ? date('d M Y', strtotime($fb['feed_date'])) : 'Recent',
                        'is_unread' => true
                    ];
                }
            }
        } else {
            // Guest public notifications: Latest portal notices
            if (isset($this->CI->db)) {
                $tenders = $this->CI->db->select('*')
                    ->from('agb_tender_notice')
                    ->order_by('tender_id', 'DESC')
                    ->limit(3)
                    ->get()
                    ->result_array();

                foreach ($tenders as $td) {
                    $notifications['items'][] = [
                        'id'        => 'td_' . $td['tender_id'],
                        'type'      => 'tender',
                        'icon'      => 'fa-bell-o',
                        'title'     => 'Tender Notice #' . $td['tender_id'] . (!empty($td['sl_no']) ? ' (' . $td['sl_no'] . ')' : ''),
                        'summary'   => htmlspecialchars(substr($td['description'] ?? '', 0, 75)),
                        'link'      => base_url('home'),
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
            return $this->CI->db->where('msg_id', (int)$msgId)
                ->where('receiver_id', $userId)
                ->update('agb_employee_messages', ['read_unread' => 'Read']);
        }
        return false;
    }
}
