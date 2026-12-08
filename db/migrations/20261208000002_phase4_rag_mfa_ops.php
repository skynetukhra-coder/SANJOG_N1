<?php

use Phinx\Migration\AbstractMigration;

/**
 * Phase 4: Enterprise AI RAG FULLTEXT Indexes, Document Index Table & Admin MFA Columns
 */
final class Phase4RagMfaOps extends AbstractMigration
{
    private function addFulltextIfMissing(string $table, string $indexName, array $columns): void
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
        $this->execute("ALTER TABLE `{$table}` ADD FULLTEXT INDEX `{$indexName}` (`{$colsSql}`)");
    }

    public function up(): void
    {
        // 1. Document Extraction & RAG Chunk Index Table
        if (!$this->hasTable('agb_document_index')) {
            $this->execute("
                CREATE TABLE `agb_document_index` (
                    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `source_type` VARCHAR(40) NOT NULL,
                    `source_id` BIGINT UNSIGNED NOT NULL,
                    `office_code` VARCHAR(20) DEFAULT 'AGAE',
                    `language_id` TINYINT UNSIGNED NOT NULL DEFAULT 1,
                    `title` VARCHAR(500) NOT NULL,
                    `url` VARCHAR(500) DEFAULT '',
                    `extracted_text` LONGTEXT,
                    `content_hash` CHAR(64) DEFAULT NULL,
                    `indexed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_doc_source` (`source_type`, `source_id`, `language_id`),
                    KEY `idx_doc_office` (`office_code`),
                    FULLTEXT KEY `ft_doc_index` (`title`, `extracted_text`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }

        // 2. FULLTEXT Search Indexes across core SANJOG CMS & Notice Tables
        $this->addFulltextIfMissing('agb_faq_details', 'ft_faq_details', ['question', 'answer']);
        $this->addFulltextIfMissing('agb_page_details', 'ft_page_details', ['page_title', 'page_desc']);
        $this->addFulltextIfMissing('agb_circular_office_order', 'ft_circulars', ['description', 'description_hindi', 'description_bengali']);
        $this->addFulltextIfMissing('agb_tender_notice', 'ft_tenders', ['description', 'description_hindi', 'description_bengali']);
        $this->addFulltextIfMissing('agb_whats_new', 'ft_whats_new', ['title']);

        // 3. Optional TOTP MFA readiness columns on agb_admin (non-breaking default 0)
        if ($this->hasTable('agb_admin')) {
            $table = $this->table('agb_admin');
            if (!$table->hasColumn('mfa_enabled')) {
                $table->addColumn('mfa_enabled', 'boolean', ['default' => false, 'null' => false])->update();
            }
            if (!$table->hasColumn('mfa_secret')) {
                $table->addColumn('mfa_secret', 'string', ['limit' => 128, 'null' => true])->update();
            }
            if (!$table->hasColumn('mfa_backup_codes')) {
                $table->addColumn('mfa_backup_codes', 'text', ['null' => true])->update();
            }
        }
    }

    public function down(): void
    {
        if ($this->hasTable('agb_admin')) {
            $table = $this->table('agb_admin');
            foreach (['mfa_backup_codes', 'mfa_secret', 'mfa_enabled'] as $col) {
                if ($table->hasColumn($col)) {
                    $table->removeColumn($col);
                }
            }
            $table->update();
        }
        if ($this->hasTable('agb_document_index')) {
            $this->table('agb_document_index')->drop()->save();
        }
    }
}
