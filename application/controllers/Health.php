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
        if (!class_exists('CacheService')) {
            require_once APPPATH . 'services/CacheService.php';
        }
        $llm = new LlmGatewayService();
        $cache = new CacheService();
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
                'cache_driver'   => $cache->getDriverName(),
                'logs_writable'  => $logsWritable,
                'cache_writable' => $cacheWritable,
                'ai_mode'        => $aiMode,
            ],
        ], JSON_UNESCAPED_SLASHES);
    }

    /**
     * Operational metrics summary (localhost/CLI only).
     */
    public function metrics() {
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
        if (!is_cli() && !in_array($ip, ['127.0.0.1', '::1'], true)) {
            show_error('Forbidden', 403);
            return;
        }
        $this->output->set_content_type('application/json');
        $this->load->database();
        $corpus = 0;
        if ($this->db->table_exists('notices_bulletins_faq')) {
            $row = $this->db->query("SELECT COUNT(*) AS cnt FROM `{$this->db->dbprefix('notices_bulletins_faq')}` WHERE item_type = 'RAG_INDEX'")->row_array();
            $corpus = (int)($row['cnt'] ?? 0);
        }
        if (!class_exists('TelemetryService')) {
            require_once APPPATH . 'services/TelemetryService.php';
        }
        TelemetryService::recordEvent('HEALTH_METRICS_POLL', ['corpus_docs' => $corpus]);
        echo json_encode([
            'status'       => 'ok',
            'php_version'  => PHP_VERSION,
            'rag_docs'     => $corpus,
            'memory_mb'    => round(memory_get_peak_usage(true) / 1048576, 2),
        ], JSON_UNESCAPED_SLASHES);
    }

    /**
     * CLI-only RAG corpus indexer for local cron & AWS ECS/EC2 scheduled tasks.
     * Usage: php index.php health index_corpus
     */
    public function index_corpus($limit = 500) {
        if (!is_cli()) {
            show_error('Forbidden: CLI execution only.', 403);
            return;
        }
        $this->load->database();
        if (!class_exists('RagSearchService')) {
            require_once APPPATH . 'services/RagSearchService.php';
        }
        $rag = new RagSearchService($this);
        $counts = $rag->indexInstitutionalCorpus(max(10, (int)$limit));
        echo json_encode(['status' => 'ok', 'indexed' => $counts], JSON_UNESCAPED_SLASHES) . PHP_EOL;
    }
}
