<?php

use Phinx\Migration\AbstractMigration;

/**
 * MySQL 8.0-compatible index creation replacing MariaDB `ADD KEY IF NOT EXISTS`.
 */
final class Phase2Mysql8Indexes extends AbstractMigration
{
    private function addIndexIfMissing(string $table, string $indexName, array $columns, bool $unique = false): void
    {
        if (!$this->hasTable($table)) {
            return;
        }
        $row = $this->fetchRow(
            "SELECT COUNT(*) AS cnt FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = '" . addslashes($table) . "' AND index_name = '" . addslashes($indexName) . "'"
        );
        if (!empty($row['cnt']) && (int)$row['cnt'] > 0) {
            return;
        }
        $colsSql = implode('`, `', $columns);
        $kind = $unique ? 'UNIQUE INDEX' : 'INDEX';
        $this->execute("ALTER TABLE `{$table}` ADD {$kind} `{$indexName}` (`{$colsSql}`)");
    }

    public function up(): void
    {
        // Ensure agb_sessions has primary key and timestamp index
        if ($this->hasTable('agb_sessions')) {
            $pk = $this->fetchRow("SELECT COUNT(*) AS cnt FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'agb_sessions' AND index_name = 'PRIMARY'");
            if (empty($pk['cnt'])) {
                $this->execute("ALTER TABLE `agb_sessions` ADD PRIMARY KEY (`id`)");
            }
            $this->addIndexIfMissing('agb_sessions', 'agb_sessions_timestamp', ['timestamp']);
        }

        // Core CMS, menu, DDO, pension & entitlement indexes (MySQL 8.0 compatible)
        $this->addIndexIfMissing('agb_pension', 'idx_pension_apa_appln_pk', ['apa_appln_pk']);
        $this->addIndexIfMissing('agb_pension_case', 'idx_pension_case_appln_pk', ['appln_pk']);
        $this->addIndexIfMissing('agb_pension_case', 'idx_pension_case_app_no', ['application_no']);
        $this->addIndexIfMissing('agb_pension_to_ppo', 'idx_pension_to_ppo_appln_pk', ['apa_appln_pk']);
        $this->addIndexIfMissing('agb_pension_to_ppo', 'idx_pension_to_ppo_ppo_no', ['ppo_no']);
        $this->addIndexIfMissing('agb_ddo_master', 'idx_ddo_cd', ['ddo_cd'], true);
        $this->addIndexIfMissing('agb_page', 'idx_page_url_office', ['page_url', 'page_office_code']);
        $this->addIndexIfMissing('agb_page_details', 'idx_page_lang', ['page_id', 'language_id']);
        $this->addIndexIfMissing('agb_page_common_cms', 'idx_page_url', ['page_url']);
        $this->addIndexIfMissing('agb_page_details_common_cms', 'idx_page_lang', ['page_id', 'language_id']);
        $this->addIndexIfMissing('agb_menu', 'idx_menu_office', ['office_code', 'status']);
        $this->addIndexIfMissing('agb_menu_details', 'idx_menu_lang', ['menu_id', 'language_id']);
        $this->addIndexIfMissing('agb_office_menu', 'idx_office_menu_lookup', ['office_code', 'status', 'sort']);
        $this->addIndexIfMissing('agb_office_menu_details', 'idx_office_menu_lang', ['office_menu_id', 'language_id']);
        $this->addIndexIfMissing('agb_subscriber_master', 'idx_subs_cur_ddo', ['cur_ddo']);
        $this->addIndexIfMissing('agb_comp_inout_records', 'idx_compt_no', ['compt_no']);

        // Additional Phase 2 composite indexes
        $this->addIndexIfMissing('agb_gpf_transaction', 'idx_gpf_tx_acct_fy', ['series', 'ac_code', 'fyear']);
        $this->addIndexIfMissing('agb_missingcr', 'idx_missingcr_acct_flag', ['series', 'accno', 'crdr_flag']);
        $this->addIndexIfMissing('agb_feedback', 'idx_feedback_status_flag_dt', ['status', 'g_flag', 'feed_date']);
        $this->addIndexIfMissing('agb_feedback', 'idx_feedback_empid', ['empid']);
        $this->addIndexIfMissing('agb_rate_limits', 'idx_rate_key_reset', ['rate_key', 'reset_at']);
    }
}
