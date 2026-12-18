<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - NIC Government SMS Gateway Service Adapter
 * DLT Compliant message dispatch engine with automated fallback & audit logging
 */
class Nic_sms_service {

    protected $CI;
    protected $enabled;
    protected $url;
    protected $username;
    protected $pin;
    protected $senderId;
    protected $dltEntityId;
    protected $templates;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->config('sms', true);
        $cfg = $this->CI->config->item('sms');

        $this->enabled     = $cfg['sms_enabled'] ?? false;
        $this->url         = $cfg['sms_url'] ?? 'https://smsgw.sms.gov.in/failsafe/HttpLink';
        $this->username    = $cfg['sms_username'] ?? '';
        $this->pin         = $cfg['sms_pin'] ?? '';
        $this->senderId    = $cfg['sms_sender_id'] ?? 'AGWBNG';
        $this->dltEntityId = $cfg['sms_dlt_entity_id'] ?? '';
        $this->templates   = $cfg['sms_templates'] ?? [];
    }

    /**
     * Check if production NIC credentials are ready
     *
     * @return bool
     */
    public function is_ready() {
        return $this->enabled && !empty($this->username) && !empty($this->pin);
    }

    /**
     * Send an official SMS using a registered DLT template
     *
     * @param string $mobile 10-digit mobile number
     * @param string $templateKey E.g. 'otp', 'ppo_dispatch', 'gpf_missing_credit', 'leave_sanction'
     * @param array $variables Ordered array of replacement values for {#var#}
     * @return array ['success' => bool, 'msg' => string, 'dlt_id' => string, 'mock' => bool]
     */
    public function send($mobile, $templateKey, $variables = []) {
        $cleanMobile = preg_replace('/[^0-9]/', '', $mobile);
        if (strlen($cleanMobile) === 12 && substr($cleanMobile, 0, 2) === '91') {
            $cleanMobile = substr($cleanMobile, 2);
        }

        if (!preg_match('/^[6-9]\d{9}$/', $cleanMobile)) {
            $this->log_dispatch($mobile, $templateKey, 'FAILED', 'Invalid Indian mobile number');
            return ['success' => false, 'msg' => 'Invalid mobile number format.'];
        }

        $tmpl = $this->templates[$templateKey] ?? null;
        if (!$tmpl) {
            $this->log_dispatch($cleanMobile, $templateKey, 'FAILED', 'Template key not registered');
            return ['success' => false, 'msg' => 'Unrecognized SMS template key.'];
        }

        $message = $tmpl['text'];
        foreach ($variables as $val) {
            $pos = strpos($message, '{#var#}');
            if ($pos !== false) {
                $message = substr_replace($message, $val, $pos, 7);
            }
        }

        $dltTemplateId = $tmpl['dlt_id'] ?? '';

        // If credentials not yet provided, operate in Staged / Mock Mode
        if (!$this->is_ready()) {
            $this->log_dispatch($cleanMobile, $templateKey, 'MOCKED', 'Staging mode: credentials pending', $dltTemplateId, $message);
            return [
                'success' => true,
                'msg'     => 'SMS queued in staging mode (NIC credentials pending).',
                'dlt_id'  => $dltTemplateId,
                'mock'    => true
            ];
        }

        // Live NIC SMS Gateway HTTP Request
        $params = [
            'username'     => $this->username,
            'pin'          => $this->pin,
            'message'      => $message,
            'mnumber'      => '91' . $cleanMobile,
            'signature'    => $this->senderId,
            'dlt_entity_id'=> $this->dltEntityId,
            'dlt_template_id' => $dltTemplateId
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        if (PHP_VERSION_ID < 80000) {
            @curl_close($ch);
        }
        unset($ch);

        $respStr = is_string($response) ? $response : '';
        $isSuccess = ($httpCode === 200 && (stripos($respStr, 'Message Accepted') !== false || stripos($respStr, 'success') !== false));
        $status = $isSuccess ? 'SENT' : 'FAILED';
        $logResponse = $isSuccess ? $respStr : ($error ?: 'HTTP ' . $httpCode . ' ' . $respStr);

        $this->log_dispatch($cleanMobile, $templateKey, $status, $logResponse, $dltTemplateId, $message);

        return [
            'success'  => $isSuccess,
            'msg'      => $isSuccess ? 'SMS dispatched successfully.' : 'NIC gateway returned an error.',
            'dlt_id'   => $dltTemplateId,
            'mock'     => false,
            'response' => $logResponse
        ];
    }

    /**
     * Record SMS dispatch in audit log
     */
    protected function log_dispatch($mobile, $templateKey, $status, $response, $dltId = null, $snippet = '') {
        try {
            $this->CI->load->database();
            $ip = $this->CI->input->ip_address();
            if (empty($ip) || $ip === '::1') $ip = '127.0.0.1';

            $this->CI->db->insert('system_logs', [
                'log_type'         => 'SMS',
                'mobile'           => $mobile,
                'template_key'     => $templateKey,
                'message_snippet'  => substr($snippet, 0, 255),
                'dlt_template_id'  => $dltId,
                'status'           => $status,
                'gateway_response' => substr($response, 0, 500),
                'ip_address'       => $ip,
                'created_at'       => date('Y-m-d H:i:s')
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Nic_sms_service log_dispatch error: ' . $e->getMessage());
        }
    }
}
