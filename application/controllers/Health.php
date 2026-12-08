<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Operational Readiness & Health Check Endpoint (/healthz)
 *
 * Used by AWS ALB / Nginx health probes and uptime monitors.
 * Never outputs sensitive secrets, credentials, or stack traces.
 */
class Health extends CI_Controller {

    public function index() {
        $this->output->set_content_type('application/json');

        $dbOk = false;
        try {
            $this->load->database();
            if (isset($this->db) && $this->db->simple_query('SELECT 1')) {
                $dbOk = true;
            }
        } catch (\Throwable $e) {
            $dbOk = false;
        }

        $logsWritable = is_dir(APPPATH . 'logs') && is_writable(APPPATH . 'logs');
        $cacheWritable = is_dir(APPPATH . 'cache') && is_writable(APPPATH . 'cache');

        $redisEnabled = (getenv('REDIS_ENABLED') === 'true');
        $redisOk = !$redisEnabled;
        if ($redisEnabled && class_exists('Redis')) {
            try {
                $redis = new \Redis();
                $host = getenv('REDIS_HOST') ?: '127.0.0.1';
                $port = (int)(getenv('REDIS_PORT') ?: 6379);
                $redisOk = @$redis->connect($host, $port, 1.5);
                $pwd = getenv('REDIS_PASSWORD');
                if ($redisOk && $pwd) {
                    $redisOk = @$redis->auth($pwd);
                }
            } catch (\Throwable $e) {
                $redisOk = false;
            }
        }

        if (!class_exists('LlmGatewayService')) {
            require_once APPPATH . 'services/LlmGatewayService.php';
        }
        $llm = new LlmGatewayService();
        $aiMode = $llm->isRemoteConfigured() ? $llm->getProviderMode() . '-rag' : 'local-rag';

        $healthy = $dbOk && $redisOk && $logsWritable && $cacheWritable;
        $statusCode = $healthy ? 200 : 503;

        $this->output->set_status_header($statusCode);
        echo json_encode([
            'status'      => $healthy ? 'ok' : 'degraded',
            'timestamp'   => gmdate('c'),
            'environment' => defined('ENVIRONMENT') ? ENVIRONMENT : 'production',
            'checks'      => [
                'database'       => $dbOk ? 'ok' : 'error',
                'redis'          => $redisEnabled ? ($redisOk ? 'ok' : 'error') : 'disabled',
                'logs_writable'  => $logsWritable,
                'cache_writable' => $cacheWritable,
                'ai_mode'        => $aiMode,
            ],
        ], JSON_UNESCAPED_SLASHES);
    }
}
