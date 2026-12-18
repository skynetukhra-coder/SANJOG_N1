<?php

use Phinx\Migration\AbstractMigration;

/**
 * Phase 5: Enterprise Replication Safety, Primary Keys on *_tmp tables,
 * and Multilingual FULLTEXT Standardization (utf8mb4_unicode_ci)
 */
final class Phase5EnterpriseHardening extends AbstractMigration
{
    private function hasPrimaryKey(string $table): bool
    {
        $row = $this->fetchRow(
            "SELECT COUNT(*) AS cnt FROM information_schema.table_constraints "
            . "WHERE table_schema = DATABASE() AND table_name = '" . addslashes($table) . "' AND constraint_type = 'PRIMARY KEY'"
        );
        return !empty($row['cnt']) && (int)$row['cnt'] > 0;
    }

    public function up(): void
    {
        // 1. Add Primary Keys to temporary staging tables (required for MySQL 8 InnoDB Cluster / AWS RDS replication)
        $existingIdPks = [
            'agb_gpf_missing_credits_tmp' => 'gpf_missing_credits_id',
            'agb_gpf_summary_tmp'         => 'gpf_summary_id',
            'agb_gpf_transaction_tmp'     => 'gpf_transaction_id',
        ];
        foreach ($existingIdPks as $table => $col) {
            if ($this->hasTable($table) && !$this->hasPrimaryKey($table)) {
                $this->execute("ALTER TABLE `{$table}` MODIFY COLUMN `{$col}` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`{$col}`)");
            }
        }

        if ($this->hasTable('agb_gpf_tmp') && !$this->hasPrimaryKey('agb_gpf_tmp')) {
            $this->execute("ALTER TABLE `agb_gpf_tmp` ADD COLUMN `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`)");
        }
        if ($this->hasTable('agb_missingcr_tmp') && !$this->hasPrimaryKey('agb_missingcr_tmp')) {
            $this->execute("ALTER TABLE `agb_missingcr_tmp` ADD COLUMN `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`)");
        }
        if ($this->hasTable('agb_mjrhead_tmp') && !$this->hasPrimaryKey('agb_mjrhead_tmp')) {
            $this->execute("ALTER TABLE `agb_mjrhead_tmp` ADD COLUMN `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT FIRST, ADD PRIMARY KEY (`id`)");
        }

        // 2. Standardize core FAQ & What's New tables to utf8mb4_unicode_ci + multilingual FULLTEXT
        foreach (['agb_faq', 'agb_faq_details', 'agb_whats_new'] as $tbl) {
            if ($this->hasTable($tbl)) {
                $this->execute("ALTER TABLE `{$tbl}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }
        }
    }

    public function down(): void
    {
        // Reversible only on synthetic id columns; keep data intact on rollback
        foreach (['agb_gpf_tmp', 'agb_missingcr_tmp', 'agb_mjrhead_tmp'] as $tbl) {
            if ($this->hasTable($tbl) && $this->table($tbl)->hasColumn('id')) {
                $this->execute("ALTER TABLE `{$tbl}` DROP COLUMN `id`");
            }
        }
    }
}
