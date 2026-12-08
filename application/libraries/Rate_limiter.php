<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - High Performance Rate Limiter & Brute-Force Shield
 * Tracks authentication attempts and locks out brute-force attacks.
 * Conforms to CERT-In guideline for maximum 5 attempts within 15 minutes.
 */
class Rate_limiter {

    protected $CI;
    protected $table = 'rate_limits';
    protected $enabled;
    protected $defaultMaxAttempts;
    protected $defaultDecayMinutes;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->enabled = getenv('SECURITY_RATE_LIMIT_ENABLED') !== 'false';
        $this->defaultMaxAttempts = (int)(getenv('SECURITY_MAX_LOGIN_ATTEMPTS') ?: 5);
        $this->defaultDecayMinutes = (int)(getenv('SECURITY_LOCKOUT_MINUTES') ?: 15);
    }

    /**
     * Build standard rate limit identifier
     *
     * @param string $action  e.g. 'login_emp', 'login_subs', 'forgot_pass'
     * @param string|null $identifier e.g. IP or username
     * @return string
     */
    public function key($action, $identifier = null) {
        $ip = $this->CI->input->ip_address();
        if (empty($ip) || $ip === '::1') $ip = '127.0.0.1';
        $cleanAction = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$action);
        $cleanIp = preg_replace('/[^a-zA-Z0-9\.\:]/', '', (string)$ip);
        if ($identifier !== null && $identifier !== '') {
            $cleanIdent = preg_replace('/[^a-zA-Z0-9_\-\.@]/', '', (string)$identifier);
            return $cleanAction . ':' . $cleanIp . ':' . $cleanIdent;
        }
        return $cleanAction . ':' . $cleanIp;
    }

    /**
     * Check if the given key has exceeded its attempt limit
     *
     * @param string $key
     * @param int|null $maxAttempts
     * @return bool True if allowed, False if blocked
     */
    public function is_allowed($key, $maxAttempts = null) {
        if (!$this->enabled) return true;

        $max = $maxAttempts ?: $this->defaultMaxAttempts;
        $now = time();

        $row = $this->CI->db->where('rate_key', $key)->get($this->table)->row_array();
        if (!$row) {
            return true;
        }
        if ((int)$row['reset_at'] < $now) {
            $this->CI->db->where('rate_key', $key)->where('reset_at <', $now)->delete($this->table);
            return true;
        }

        return (int)$row['hits'] < $max;
    }

    /**
     * Record an attempt hit atomically
     *
     * @param string $key
     * @param int|null $decayMinutes
     * @return int Current hits
     */
    public function hit($key, $decayMinutes = null) {
        if (!$this->enabled) return 1;

        $decay = ($decayMinutes ?: $this->defaultDecayMinutes) * 60;
        $now = time();
        $resetAt = $now + $decay;

        $this->CI->db->trans_start();
        $row = $this->CI->db->where('rate_key', $key)->get($this->table)->row_array();
        if ($row) {
            if ((int)$row['reset_at'] <= $now) {
                $newHits = 1;
                $this->CI->db->where('rate_key', $key)->update($this->table, [
                    'hits' => 1,
                    'reset_at' => $resetAt
                ]);
            } else {
                $newHits = (int)$row['hits'] + 1;
                $this->CI->db->set('hits', 'hits + 1', FALSE)->where('rate_key', $key)->update($this->table);
            }
        } else {
            $newHits = 1;
            $this->CI->db->insert($this->table, [
                'rate_key' => $key,
                'hits' => 1,
                'reset_at' => $resetAt,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        $this->CI->db->trans_complete();
        return $newHits;
    }

    /**
     * Reset/clear attempts on successful authentication
     *
     * @param string $key
     * @return bool
     */
    public function reset($key) {
        if (!$this->enabled) return true;
        return $this->CI->db->where('rate_key', $key)->delete($this->table);
    }

    /**
     * Get remaining lockout duration in seconds
     *
     * @param string $key
     * @return int
     */
    public function get_lockout_seconds($key) {
        $now = time();
        $row = $this->CI->db->where('rate_key', $key)->get($this->table)->row_array();
        if ($row && $row['reset_at'] > $now) {
            return (int)($row['reset_at'] - $now);
        }
        return 0;
    }
}
