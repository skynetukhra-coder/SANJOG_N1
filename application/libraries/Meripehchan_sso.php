<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - MeriPehchan / e-Pramaan National SSO Service Adapter
 * Handles OIDC handshake, authorization redirects, token exchange,
 * and user claim mapping for AG West Bengal portals.
 */
class Meripehchan_sso {

    protected $CI;
    protected $enabled;
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $authUrl;
    protected $tokenUrl;
    protected $userinfoUrl;
    protected $scopes;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->config('meripehchan', true);
        $cfg = $this->CI->config->item('meripehchan');

        $this->enabled      = $cfg['meripehchan_enabled'] ?? false;
        $this->clientId     = $cfg['meripehchan_client_id'] ?? '';
        $this->clientSecret = $cfg['meripehchan_client_secret'] ?? '';
        $this->redirectUri  = $cfg['meripehchan_redirect_uri'] ?? base_url('auth/meripehchan_callback');
        $this->authUrl      = $cfg['meripehchan_auth_url'] ?? '';
        $this->tokenUrl     = $cfg['meripehchan_token_url'] ?? '';
        $this->userinfoUrl  = $cfg['meripehchan_userinfo_url'] ?? '';
        $this->scopes       = $cfg['meripehchan_scopes'] ?? 'openid profile email';
    }

    /**
     * Check if production credentials have been configured
     *
     * @return bool
     */
    public function is_ready() {
        return $this->enabled && !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Generate the MeriPehchan login redirect URL
     *
     * @param string $portal 'emp', 'subs', 'ddo'
     * @return string
     */
    public function get_login_url($portal = 'emp') {
        if (!$this->is_ready()) {
            return base_url('auth/meripehchan_mock_notice?portal=' . urlencode($portal));
        }

        $state = bin2hex(random_bytes(16)) . ':' . $portal;
        $nonce = bin2hex(random_bytes(16));
        $this->CI->session->set_userdata('meripehchan_oauth_state', $state);
        $this->CI->session->set_userdata('meripehchan_oauth_nonce', $nonce);

        $params = [
            'response_type' => 'code',
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'scope'         => $this->scopes,
            'state'         => $state,
            'nonce'         => $nonce
        ];

        return $this->authUrl . '?' . http_build_query($params);
    }

    /**
     * Validate and consume single-use OAuth state on callback
     *
     * @param string $state
     * @return string|false Portal target on success, false on CSRF mismatch
     */
    public function validate_state($state) {
        $saved = (string)$this->CI->session->userdata('meripehchan_oauth_state');
        $this->CI->session->unset_userdata('meripehchan_oauth_state');
        if ($saved === '' || !hash_equals($saved, (string)$state)) {
            return false;
        }
        $parts = explode(':', (string)$state);
        $portal = $parts[1] ?? 'emp';
        return in_array($portal, ['emp', 'subs', 'ddo'], true) ? $portal : 'emp';
    }

    /**
     * Validate and consume OIDC id_token nonce claim when id_token is issued
     *
     * @param array $tokenData
     * @return bool
     */
    public function validate_id_token_nonce($tokenData) {
        $savedNonce = (string)$this->CI->session->userdata('meripehchan_oauth_nonce');
        $this->CI->session->unset_userdata('meripehchan_oauth_nonce');
        if (empty($tokenData['id_token']) || !is_string($tokenData['id_token'])) {
            return true;
        }
        $parts = explode('.', $tokenData['id_token']);
        if (count($parts) !== 3) {
            return false;
        }
        $payloadJson = base64_decode(strtr($parts[1], '-_', '+/'), true);
        if ($payloadJson === false) {
            return false;
        }
        $claims = json_decode($payloadJson, true);
        if (!is_array($claims) || $savedNonce === '' || empty($claims['nonce'])) {
            return false;
        }
        return hash_equals($savedNonce, (string)$claims['nonce']);
    }

    /**
     * Exchange authorization code for tokens
     *
     * @param string $code
     * @return array|false
     */
    public function exchange_code($code) {
        if (!$this->is_ready()) {
            return false;
        }

        $postData = [
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => $this->redirectUri,
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret
        ];

        $ch = curl_init($this->tokenUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($httpCode === 200 && !empty($response)) {
            return json_decode($response, true) ?: false;
        }

        log_message('error', 'Meripehchan_sso token exchange failed: HTTP ' . $httpCode);
        return false;
    }

    /**
     * Fetch user claims using Access Token
     *
     * @param string $accessToken
     * @return array|false
     */
    public function get_userinfo($accessToken) {
        $ch = curl_init($this->userinfoUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($httpCode === 200 && !empty($response)) {
            return json_decode($response, true) ?: false;
        }

        return false;
    }

    /**
     * Map MeriPehchan federated identity to internal personnel records
     *
     * @param array $claims
     * @param string $portal
     * @return array|false
     */
    public function map_user($claims, $portal = 'emp') {
        $subId = trim((string)($claims['sub'] ?? ''));
        $email = (!empty($claims['email_verified']) && !empty($claims['email'])) ? trim((string)$claims['email']) : '';
        $mobileRaw = (!empty($claims['phone_number_verified']) && !empty($claims['phone_number']))
            ? (string)$claims['phone_number']
            : ((!empty($claims['mobile_verified']) && !empty($claims['mobile'])) ? (string)$claims['mobile'] : '');
        $mobile = preg_replace('/\D+/', '', $mobileRaw);
        if (strlen($mobile) > 10) {
            $mobile = substr($mobile, -10);
        }

        if ($subId === '') return false;

        $this->CI->load->database();

        if ($portal === 'emp') {
            $emp = $this->CI->db->where('meripehchan_sub_id', $subId)->where('status', 'Active')->get('employee_profiles')->row_array();
            if ($emp) return $emp;

            if ($email !== '' || $mobile !== '') {
                $this->CI->db->where('status', 'Active')->group_start();
                $first = true;
                if ($email !== '') {
                    $this->CI->db->where('email', $email)->or_where('nicmail', $email);
                    $first = false;
                }
                if ($mobile !== '') {
                    if ($first) {
                        $this->CI->db->where('mbno', $mobile);
                    } else {
                        $this->CI->db->or_where('mbno', $mobile);
                    }
                }
                $this->CI->db->group_end();
                $emp = $this->CI->db->get('employee_profiles')->row_array();
                if ($emp) {
                    $this->CI->db->where('empid', $emp['empid'])->update('employee_profiles', ['meripehchan_sub_id' => $subId]);
                    return $emp;
                }
            }
        } elseif ($portal === 'subs') {
            $sub = $this->CI->db->where('meripehchan_sub_id', $subId)->get('gpf_subscribers')->row_array();
            if ($sub) return $sub;

            if ($mobile !== '') {
                $sub = $this->CI->db->where('mobile_no', $mobile)->get('gpf_subscribers')->row_array();
                if ($sub) {
                    $this->CI->db->where('subs_id', $sub['subs_id'])->update('gpf_subscribers', ['meripehchan_sub_id' => $subId]);
                    return $sub;
                }
            }
        } elseif ($portal === 'ddo') {
            $ddo = $this->CI->db->where('entity_type', 'DDO')->where('meripehchan_sub_id', $subId)->get('stakeholder_masters')->row_array();
            if ($ddo) return $ddo;

            if ($email !== '' || $mobile !== '') {
                $this->CI->db->where('entity_type', 'DDO')->group_start();
                $first = true;
                if ($email !== '') {
                    $this->CI->db->where('emailid', $email);
                    $first = false;
                }
                if ($mobile !== '') {
                    if ($first) {
                        $this->CI->db->where('mb_no', $mobile);
                    } else {
                        $this->CI->db->or_where('mb_no', $mobile);
                    }
                }
                $this->CI->db->group_end();
                $ddo = $this->CI->db->get('stakeholder_masters')->row_array();
                if ($ddo) {
                    $this->CI->db->where('entity_type', 'DDO')->where('ddo_cd', $ddo['ddo_cd'])->update('stakeholder_masters', ['meripehchan_sub_id' => $subId]);
                    return $ddo;
                }
            }
        }

        return false;
    }
}
