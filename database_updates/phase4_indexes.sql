-- =====================================================================
-- SANJOG 2.0: MySQL 8.0+ Compatible Index & Optimization Migration
-- Replaces MariaDB-only `ADD KEY IF NOT EXISTS` syntax with an
-- idempotent information_schema procedure safe for MySQL 8.0.
-- =====================================================================

DROP PROCEDURE IF EXISTS `agb_add_index_if_missing`;
DELIMITER $$
CREATE PROCEDURE `agb_add_index_if_missing`(
    IN p_table VARCHAR(64),
    IN p_index VARCHAR(64),
    IN p_cols VARCHAR(255),
    IN p_unique TINYINT
)
BEGIN
    DECLARE tbl_exists INT DEFAULT 0;
    DECLARE idx_exists INT DEFAULT 0;

    SELECT COUNT(*) INTO tbl_exists
    FROM information_schema.tables
    WHERE table_schema = DATABASE() AND table_name = p_table;

    IF tbl_exists > 0 THEN
        SELECT COUNT(*) INTO idx_exists
        FROM information_schema.statistics
        WHERE table_schema = DATABASE() AND table_name = p_table AND index_name = p_index;

        IF idx_exists = 0 THEN
            SET @sql = CONCAT(
                'ALTER TABLE `', p_table, '` ADD ',
                IF(p_index = 'PRIMARY', 'PRIMARY KEY ', IF(p_unique = 1, CONCAT('UNIQUE INDEX `', p_index, '` '), CONCAT('INDEX `', p_index, '` '))),
                '(', p_cols, ')'
            );
            PREPARE stmt FROM @sql;
            EXECUTE stmt;
            DEALLOCATE PREPARE stmt;
        END IF;
    END IF;
END$$
DELIMITER ;

CALL `agb_add_index_if_missing`('agb_sessions', 'PRIMARY', '`id`', 1);
CALL `agb_add_index_if_missing`('agb_sessions', 'agb_sessions_timestamp', '`timestamp`', 0);
CALL `agb_add_index_if_missing`('agb_pension', 'idx_pension_apa_appln_pk', '`apa_appln_pk`', 0);
CALL `agb_add_index_if_missing`('agb_pension_case', 'idx_pension_case_appln_pk', '`appln_pk`', 0);
CALL `agb_add_index_if_missing`('agb_pension_case', 'idx_pension_case_app_no', '`application_no`', 0);
CALL `agb_add_index_if_missing`('agb_pension_to_ppo', 'idx_pension_to_ppo_appln_pk', '`apa_appln_pk`', 0);
CALL `agb_add_index_if_missing`('agb_pension_to_ppo', 'idx_pension_to_ppo_ppo_no', '`ppo_no`', 0);
CALL `agb_add_index_if_missing`('agb_ddo_master', 'idx_ddo_cd', '`ddo_cd`', 1);
CALL `agb_add_index_if_missing`('agb_page', 'idx_page_url_office', '`page_url`, `page_office_code`', 0);
CALL `agb_add_index_if_missing`('agb_page_details', 'idx_page_lang', '`page_id`, `language_id`', 0);
CALL `agb_add_index_if_missing`('agb_page_common_cms', 'idx_page_url', '`page_url`', 0);
CALL `agb_add_index_if_missing`('agb_page_details_common_cms', 'idx_page_lang', '`page_id`, `language_id`', 0);
CALL `agb_add_index_if_missing`('agb_menu', 'idx_menu_office', '`office_code`, `status`', 0);
CALL `agb_add_index_if_missing`('agb_menu_details', 'idx_menu_lang', '`menu_id`, `language_id`', 0);
CALL `agb_add_index_if_missing`('agb_office_menu', 'idx_office_menu_lookup', '`office_code`, `status`, `sort`', 0);
CALL `agb_add_index_if_missing`('agb_office_menu_details', 'idx_office_menu_lang', '`office_menu_id`, `language_id`', 0);
CALL `agb_add_index_if_missing`('agb_subscriber_master', 'idx_subs_cur_ddo', '`cur_ddo`', 0);
CALL `agb_add_index_if_missing`('agb_comp_inout_records', 'idx_compt_no', '`compt_no`', 0);
CALL `agb_add_index_if_missing`('agb_gpf_transaction', 'idx_gpf_tx_acct_fy', '`series`, `ac_code`, `fyear`', 0);
CALL `agb_add_index_if_missing`('agb_missingcr', 'idx_missingcr_acct_flag', '`series`, `accno`, `crdr_flag`', 0);
CALL `agb_add_index_if_missing`('agb_feedback', 'idx_feedback_status_flag_dt', '`status`, `g_flag`, `feed_date`', 0);
CALL `agb_add_index_if_missing`('agb_feedback', 'idx_feedback_empid', '`empid`', 0);
CALL `agb_add_index_if_missing`('agb_rate_limits', 'idx_rate_key_reset', '`rate_key`, `reset_at`', 0);

DROP PROCEDURE IF EXISTS `agb_add_index_if_missing`;
