<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 CLI Maintenance & Background Indexing Worker
 *
 * Invoke only via CLI / Cron / EventBridge:
 *   php index.php cli_maintenance run
 *   php index.php cli_maintenance index_docs
 */
class Cli_maintenance extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!is_cli()) {
            show_error('Forbidden: CLI execution only.', 403);
        }
        $this->load->database();
    }

    public function run() {
        $sessionsPruned = $this->pruneSessions();
        $ratesPruned = $this->pruneRateLimits();
        $docsIndexed = $this->indexDocs();

        echo json_encode([
            'status'          => 'completed',
            'sessions_pruned' => $sessionsPruned,
            'rate_limits_pruned' => $ratesPruned,
            'docs_indexed'    => $docsIndexed,
            'timestamp'       => gmdate('c'),
        ], JSON_PRETTY_PRINT) . PHP_EOL;
    }

    public function index_docs() {
        $count = $this->indexDocs();
        echo "Indexed {$count} circular/document record(s) into agb_notices_bulletins_faq." . PHP_EOL;
    }

    protected function pruneSessions(int $ttlSeconds = 86400): int {
        if (!$this->db->table_exists('sessions')) {
            return 0;
        }
        $cutoff = time() - $ttlSeconds;
        $this->db->where('timestamp <', $cutoff)->delete('sessions');
        return (int)$this->db->affected_rows();
    }

    protected function pruneRateLimits(): int {
        if (!$this->db->table_exists('system_logs')) {
            return 0;
        }
        $this->db->where('log_type', 'RATE_LIMIT')->where('reset_at <', time())->delete('system_logs');
        return (int)$this->db->affected_rows();
    }

    protected function indexDocs(): int {
        if (!class_exists('RagSearchService')) {
            require_once APPPATH . 'services/RagSearchService.php';
        }
        $rag = new RagSearchService($this);
        $counts = $rag->indexInstitutionalCorpus(500);
        return (int)array_sum($counts);
    }
}
