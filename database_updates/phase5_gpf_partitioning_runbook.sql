-- ============================================================================
-- SANJOG 2.0 AWS / Production Maintenance-Window SQL Runbook
-- Target: Multi-Million-Row GPF & Missing Credit Tables (~15.5 GB total)
-- IMPORTANT: Run during a scheduled maintenance window (or via pt-online-schema-change)
--            with at least 20 GB free temporary disk space on RDS/Aurora.
-- ============================================================================

-- 1. Convert large GPF ledger tables uniformly to utf8mb4_unicode_ci
ALTER TABLE `agb_gpf_transaction` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `agb_missingcr` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `agb_gpf` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE `agb_gpf_summary` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Partition `agb_gpf_transaction` (66M+ rows) by Financial Year (`YEAR(fyear)`)
-- Note: MySQL requires the partition expression column (`fyear`) to be part of every UNIQUE/PRIMARY key.
-- Verify existing PK columns before executing on production replica:
-- ALTER TABLE `agb_gpf_transaction` DROP PRIMARY KEY, ADD PRIMARY KEY (`gpf_transaction_id`, `fyear`);
-- ALTER TABLE `agb_gpf_transaction` PARTITION BY RANGE (YEAR(fyear)) (
--     PARTITION p_hist  VALUES LESS THAN (2018),
--     PARTITION p_2018  VALUES LESS THAN (2019),
--     PARTITION p_2019  VALUES LESS THAN (2020),
--     PARTITION p_2020  VALUES LESS THAN (2021),
--     PARTITION p_2021  VALUES LESS THAN (2022),
--     PARTITION p_2022  VALUES LESS THAN (2023),
--     PARTITION p_2023  VALUES LESS THAN (2024),
--     PARTITION p_2024  VALUES LESS THAN (2025),
--     PARTITION p_2025  VALUES LESS THAN (2026),
--     PARTITION p_future VALUES LESS THAN MAXVALUE
-- );
