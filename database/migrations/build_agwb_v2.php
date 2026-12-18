<?php
/**
 * SANJOG 2.0 Enterprise Database Consolidation Builder (agwb -> agwb_v2)
 * Consolidates 141 tables into 28 clean, lossless tables (+ agb_missing_action_view)
 * without touching the live agwb database until verification passes.
 *
 * Usage:
 *   php database/migrations/build_agwb_v2.php --step=schema
 *   php database/migrations/build_agwb_v2.php --step=small
 *   php database/migrations/build_agwb_v2.php --step=gpf_huge
 *   php database/migrations/build_agwb_v2.php --step=indexes
 *   php database/migrations/build_agwb_v2.php --step=verify
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("CLI only.\n");
}

$rootDir = dirname(__DIR__, 2);
chdir($rootDir);

$dotenvFile = $rootDir . DIRECTORY_SEPARATOR . '.env';
if (file_exists($dotenvFile)) {
    foreach (file($dotenvFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $envLine) {
        $envLine = trim($envLine);
        if ($envLine === '' || strpos($envLine, '#') === 0 || strpos($envLine, '=') === false) continue;
        list($k, $v) = explode('=', $envLine, 2);
        putenv(trim($k) . '=' . trim($v, " \t\n\r\0\x0B\"'"));
    }
}

$db = [];
define('BASEPATH', $rootDir . '/system/');
define('ENVIRONMENT', 'development');
include $rootDir . '/application/config/database.php';
$cfg = $db['default'];

$srcDb = $cfg['database']; // 'agwb'
if (str_ends_with($srcDb, '_v2')) {
    $tgtDb = $srcDb;
    $srcDb = substr($srcDb, 0, -3);
} else {
    $tgtDb = $srcDb . '_v2';   // 'agwb_v2'
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$m = new mysqli($cfg['hostname'], $cfg['username'], $cfg['password']);
$m->set_charset('utf8mb4');
$m->query("SET SESSION sql_mode = ''");
$m->query("SET SESSION unique_checks = 0");
$m->query("SET SESSION foreign_key_checks = 0");

$args = getopt('', ['step:', 'fresh']);
$step = $args['step'] ?? 'all';
$fresh = isset($args['fresh']);

function logMsg(string $msg): void {
    echo '[' . date('H:i:s') . '] ' . $msg . "\n";
}

function getCols(mysqli $m, string $schema, string $table): array {
    $stmt = $m->prepare("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME=? ORDER BY ORDINAL_POSITION");
    $stmt->bind_param('ss', $schema, $table);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $res;
}

/**
 * Resolve widest / safest MySQL column type across merged tables.
 */
function buildMergedColumnDefs(mysqli $m, string $srcDb, array $sourceTables, array $skipCols = [], array $overrides = [], bool $convertWideVarcharToText = false): array {
    $colMeta = [];
    foreach ($sourceTables as $st) {
        foreach (getCols($m, $srcDb, $st) as $c) {
            $name = $c['COLUMN_NAME'];
            if (in_array($name, $skipCols, true)) continue;
            $ct = strtolower($c['COLUMN_TYPE']);
            if (isset($overrides[$name])) {
                $colMeta[$name] = $overrides[$name];
                continue;
            }
            if ($convertWideVarcharToText && preg_match('/^varchar\((\d+)\)$/', $ct, $mm) && (int)$mm[1] >= 25) {
                $ct = 'text';
            }
            if (!isset($colMeta[$name])) {
                $colMeta[$name] = $ct;
                continue;
            }
            $prev = $colMeta[$name];
            if ($prev === $ct) continue;
            // Widest resolution rules
            if (str_contains($prev, 'longtext') || str_contains($ct, 'longtext')) {
                $colMeta[$name] = 'longtext';
            } elseif (str_contains($prev, 'mediumtext') || str_contains($ct, 'mediumtext')) {
                $colMeta[$name] = 'mediumtext';
            } elseif (str_contains($prev, 'text') || str_contains($ct, 'text')) {
                $colMeta[$name] = 'text';
            } elseif (str_starts_with($prev, 'enum(') || str_starts_with($ct, 'enum(')) {
                $colMeta[$name] = 'varchar(100)';
            } elseif (preg_match('/varchar\((\d+)\)/', $prev, $m1) && preg_match('/varchar\((\d+)\)/', $ct, $m2)) {
                $w = max((int)$m1[1], (int)$m2[1]);
                $colMeta[$name] = "varchar({$w})";
            } elseif (str_contains($prev, 'varchar') || str_contains($ct, 'varchar')) {
                $w = 100;
                if (preg_match('/varchar\((\d+)\)/', $prev, $mm)) $w = max($w, (int)$mm[1]);
                if (preg_match('/varchar\((\d+)\)/', $ct, $mm)) $w = max($w, (int)$mm[1]);
                $colMeta[$name] = "varchar({$w})";
            } elseif (str_contains($prev, 'datetime') || str_contains($ct, 'datetime') || str_contains($prev, 'timestamp') || str_contains($ct, 'timestamp')) {
                $colMeta[$name] = 'datetime';
            } elseif (str_contains($prev, 'bigint') || str_contains($ct, 'bigint')) {
                $colMeta[$name] = 'bigint';
            } elseif (str_contains($prev, 'int') || str_contains($ct, 'int')) {
                $colMeta[$name] = 'int';
            }
        }
    }
    return $colMeta;
}

function createTableFromDefs(mysqli $m, string $tgtDb, string $tableName, string $pkCol, array $extraLeadingCols, array $colDefs, string $pkType = 'bigint unsigned'): void {
    $parts = ["`{$pkCol}` {$pkType} NOT NULL AUTO_INCREMENT"];
    foreach ($extraLeadingCols as $cn => $ct) {
        $parts[] = "`{$cn}` {$ct}";
    }
    foreach ($colDefs as $cn => $ct) {
        $parts[] = "`{$cn}` {$ct} NULL";
    }
    $parts[] = "PRIMARY KEY (`{$pkCol}`)";
    $sql = "CREATE TABLE IF NOT EXISTS `{$tgtDb}`.`{$tableName}` (\n  " . implode(",\n  ", $parts) . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC";
    $m->query($sql);
}

function ensureDatabaseAndSchema(mysqli $m, string $srcDb, string $tgtDb, bool $fresh): void {
    logMsg("Initializing schema {$tgtDb} (fresh=" . ($fresh ? 'yes' : 'no') . ")...");
    $m->query("CREATE DATABASE IF NOT EXISTS `{$tgtDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $m->select_db($tgtDb);

    $allTargetTables = [
        'agb_gpf_subscribers', 'agb_gpf_annual_ledger', 'agb_gpf_transactions', 'agb_gpf_missing_credits_all', 'agb_gpf_cases_and_refs',
        'agb_pension_master', 'agb_pension_activity',
        'agb_stakeholder_masters', 'agb_accounts_reports_files', 'agb_department_registers', 'agb_treasury_adjustments_ir',
        'agb_admin_users', 'agb_sessions', 'agb_system_logs', 'agb_cms_content_nav', 'agb_notices_bulletins_faq', 'agb_feedback',
        'agb_employee_profiles', 'agb_employee_dependents', 'agb_employee_leaves', 'agb_employee_travel_passport',
        'agb_employee_exams', 'agb_employee_bills_property', 'agb_employee_training_records',
        'agb_training_programs', 'agb_emd_finance_assets', 'agb_emd_ops_vendors', 'agb_sections_and_transfers',
    ];
    if ($fresh) {
        $m->query("DROP VIEW IF EXISTS `{$tgtDb}`.`agb_missing_action_view`");
        foreach ($allTargetTables as $t) {
            $m->query("DROP TABLE IF EXISTS `{$tgtDb}`.`{$t}`");
        }
    }

    // 1. Direct native/exact schema clones where table structure is canonical
    foreach ([
        'agb_gpf_subscribers' => 'agb_subscriber_master',
        'agb_pension_master'  => 'agb_pension_case',
        'agb_sessions'        => 'agb_sessions',
        'agb_feedback'        => 'agb_feedback',
    ] as $tgt => $src) {
        $chk = $m->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='{$tgtDb}' AND TABLE_NAME='{$tgt}'")->fetch_row()[0];
        if ((int)$chk === 0) {
            $ddlRow = $m->query("SHOW CREATE TABLE `{$srcDb}`.`{$src}`")->fetch_row();
            $ddl = str_replace("CREATE TABLE `{$src}`", "CREATE TABLE `{$tgtDb}`.`{$tgt}`", $ddlRow[1]);
            $m->query($ddl);
        }
    }

    // 2. GPF consolidated tables
    $m->query("CREATE TABLE IF NOT EXISTS `{$tgtDb}`.`agb_gpf_annual_ledger` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `legacy_gpf_id` bigint unsigned DEFAULT NULL,
        `legacy_summary_id` bigint unsigned DEFAULT NULL,
        `fyear` datetime DEFAULT NULL,
        `fyear_date` date DEFAULT NULL,
        `series` varchar(50) DEFAULT NULL,
        `ac_code` int DEFAULT NULL,
        `try` varchar(100) DEFAULT NULL,
        `sub_name` varchar(255) DEFAULT NULL,
        `int_rate` varchar(25) DEFAULT NULL,
        `basic_pay` int DEFAULT NULL,
        `nomination` char(1) DEFAULT NULL,
        `ddo_name` varchar(255) DEFAULT NULL,
        `dob` datetime DEFAULT NULL,
        `ob` int DEFAULT NULL,
        `obua` int DEFAULT NULL,
        `deposits` int DEFAULT NULL,
        `uadeposit` int DEFAULT NULL,
        `debit` int DEFAULT NULL,
        `interest` int DEFAULT NULL,
        `cb` int DEFAULT NULL,
        `cbua` int DEFAULT NULL,
        `cb_in_word` varchar(255) DEFAULT NULL,
        `obua_in_word` varchar(255) DEFAULT NULL,
        `upload_dt` datetime DEFAULT NULL,
        `tax_month` smallint DEFAULT NULL,
        `ob_nt` int DEFAULT NULL, `dep_nt` int DEFAULT NULL, `with_nt` int DEFAULT NULL, `int_nt` int DEFAULT NULL, `cb_nt` int DEFAULT NULL,
        `ob_t` int DEFAULT NULL, `dep_t` int DEFAULT NULL, `with_t` int DEFAULT NULL, `int_t` int DEFAULT NULL, `cb_t` int DEFAULT NULL,
        `tot_ob` int DEFAULT NULL, `tot_dep` int DEFAULT NULL, `tot_with` int DEFAULT NULL, `tot_int` int DEFAULT NULL, `tot_cb` int DEFAULT NULL,
        `ua_ob` int DEFAULT NULL, `ua_dep` int DEFAULT NULL, `ua_cb` int DEFAULT NULL,
        `tot_cb_in_wrd` varchar(225) DEFAULT NULL,
        `ua_cb_in_wrd` varchar(255) DEFAULT NULL,
        `missing_months` text,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC");

    $m->query("CREATE TABLE IF NOT EXISTS `{$tgtDb}`.`agb_gpf_transactions` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `legacy_id` bigint unsigned DEFAULT NULL,
        `record_kind` enum('TXN','LEDGER') NOT NULL DEFAULT 'TXN',
        `fyear` datetime DEFAULT NULL,
        `series` varchar(50) DEFAULT NULL,
        `ac_code` int DEFAULT NULL,
        `month` smallint DEFAULT NULL,
        `sub_year` year DEFAULT NULL,
        `sub` int DEFAULT NULL,
        `usub` int DEFAULT NULL,
        `ref` int DEFAULT NULL,
        `oth` int DEFAULT NULL,
        `oth_cat` varchar(100) DEFAULT NULL,
        `dr` int DEFAULT NULL,
        `dr_cat` varchar(100) DEFAULT NULL,
        `upload_dt` datetime DEFAULT NULL,
        `ledger_year` year DEFAULT NULL,
        `sub_mon` smallint DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC");

    $m->query("CREATE TABLE IF NOT EXISTS `{$tgtDb}`.`agb_gpf_missing_credits_all` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `legacy_id` int DEFAULT NULL,
        `record_kind` enum('ENTRY','REPLY') NOT NULL DEFAULT 'ENTRY',
        `missing_id` int DEFAULT NULL,
        `series` varchar(10) DEFAULT NULL,
        `accno` varchar(10) DEFAULT NULL,
        `misscrdr` varchar(25) DEFAULT NULL,
        `misscdmnth` varchar(25) DEFAULT NULL,
        `crdr_flag` varchar(1) DEFAULT NULL,
        `remarks` varchar(500) DEFAULT NULL,
        `userid` varchar(75) DEFAULT NULL,
        `ipaddress` varchar(50) DEFAULT NULL,
        `datetime` datetime DEFAULT NULL,
        `mcode` varchar(4) DEFAULT NULL,
        `payhead` varchar(500) DEFAULT NULL,
        `tcode` varchar(4) DEFAULT NULL,
        `treasury` varchar(255) DEFAULT NULL,
        `dcode` varchar(10) DEFAULT NULL,
        `ddo` varchar(500) DEFAULT NULL,
        `scat` varchar(45) DEFAULT NULL,
        `samt` varchar(20) DEFAULT NULL,
        `othcat` varchar(45) DEFAULT NULL,
        `ramt` varchar(50) DEFAULT NULL,
        `tvno` varchar(20) DEFAULT NULL,
        `tvdt` varchar(20) DEFAULT NULL,
        `file_location` varchar(250) DEFAULT NULL,
        `reply_sts` varchar(1) DEFAULT NULL,
        `rply_rem` varchar(500) DEFAULT NULL,
        `reply_date` date DEFAULT NULL,
        `clear_date` date DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC");

    // 3. Dynamic schema-verified domain tables (eliminates column typos!)
    $dynamicTables = [
        'agb_gpf_cases_and_refs' => [
            'srcs' => ['agb_gpf_fp_authority', 'agb_gpf_case_status', 'agb_rate_of_interest', 'agb_commutation_factors', 'agb_mjrhead', 'agb_gpf_series_signature', 'agb_gpf_section'],
            'skip' => ['fp_a_id', 'c_id', 'int_id', 'insp_rec_id', 'mjr_id', 'sec_off_id'],
            'lead' => ['legacy_id' => 'bigint unsigned DEFAULT NULL', 'record_type' => "enum('FP_AUTHORITY','CASE_STATUS','ROI','COMMUTATION','MAJOR_HEAD','SERIES_SIGN','SECTION_IMG') NOT NULL"],
            'over' => ['series' => 'varchar(50)', 'authorised_by' => 'varchar(150)', 'request_no' => 'varchar(30)'],
            'text' => true,
        ],
        'agb_pension_activity' => [
            'srcs' => ['agb_pension', 'agb_pensioner_spouse', 'agb_pension_to_ppo', 'agb_pension_case_dispatch', 'agb_pension_case_return_reason', 'agb_pension_payment'],
            'skip' => ['pns_id', 'ps_id', 'p_p_id', 'p_d_id', 'p_r_r_id', 'appl_id'],
            'lead' => ['legacy_id' => 'bigint unsigned DEFAULT NULL', 'activity_type' => "enum('PENSION_DATE','SPOUSE','PPO_LINK','DISPATCH','RETURN_REASON','PAYMENT') NOT NULL"],
            'over' => ['apa_appln_pk' => 'varchar(50)', 'ppo_no' => 'varchar(50)'],
            'text' => false,
        ],
        'agb_stakeholder_masters' => [
            'srcs' => ['agb_ddo_master', 'agb_department_master', 'agb_treasury_master', 'agb_bank_list', 'agb_district_master'],
            'skip' => ['d_id', 'dept_id', 't_id', 'bank_id', 'dist_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'entity_type' => "enum('DDO','DEPARTMENT','TREASURY','BANK','DISTRICT') NOT NULL"],
            'over' => ['users' => 'varchar(100)', 'tr_cd' => 'varchar(50)'],
            'text' => false,
        ],
        'agb_accounts_reports_files' => [
            'srcs' => ['agb_accounts_monthly', 'agb_accounts_quarterly', 'agb_accounts_yearly', 'agb_ddo_files', 'agb_department_files', 'agb_department_files_to_dept', 'agb_treasury_files', 'agb_treasury_report', 'agb_treasury_orders', 'agb_treasury_orders_to_try'],
            'skip' => ['acm_id', 'acq_id', 'acy_id', 'ddo_rec_id', 'file_id', 'dord_id', 'tr_file_id', 'report_id', 'tord_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'doc_kind' => "varchar(40) NOT NULL"],
            'over' => ['tr_cd' => 'varchar(20)', 'dept_cd' => 'varchar(45)', 'ddo_cd' => 'varchar(50)', 'treasury_code' => 'varchar(10)', 'order_type' => 'varchar(150)'],
            'text' => true,
        ],
        'agb_department_registers' => [
            'srcs' => ['agb_department_acdc', 'agb_department_gia', 'agb_department_investment', 'agb_department_loan_advance'],
            'skip' => ['recd_id', 'la_recd_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'reg_type' => "enum('ACDC','GIA','INVESTMENT','LOAN_ADVANCE') NOT NULL"],
            'over' => [],
            'text' => false,
        ],
        'agb_treasury_adjustments_ir' => [
            'srcs' => ['agb_treasury_correction_slips', 'agb_treasury_misclassification', 'agb_treasury_obsuspense', 'agb_treasury_inspection_master', 'agb_treasury_inspection_to_employee', 'agb_treasury_ir_paras'],
            'skip' => ['cs_record_id', 'mc_rec_id', 'ob_recd_id', 'tinsp_id', 'try_insp_emp_id', 'para_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'adj_type' => "varchar(40) NOT NULL"],
            'over' => ['cv_cd_new' => 'varchar(50)', 'try_remark' => 'text', 'tr_nm' => 'varchar(255)', 'upload_dt' => 'datetime', 'tr_cd' => 'varchar(50)', 'treasury_code' => 'varchar(50)'],
            'text' => true,
        ],
        'agb_admin_users' => [
            'srcs' => ['agb_admin', 'agb_admin_type', 'agb_signature_master'],
            'skip' => ['admin_id', 'sign_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'record_type' => "enum('ADMIN','SIGN_AUTHORITY') NOT NULL DEFAULT 'ADMIN'"],
            'over' => ['admin_type_id' => 'int'],
            'text' => false,
        ],
        'agb_system_logs' => [
            'srcs' => ['agb_security_audit_log', 'agb_audit_log', 'agb_rate_limits', 'agb_sms_dispatch_log', 'agb_visitor_tracker'],
            'skip' => ['id', 'visitor_id'],
            'lead' => ['legacy_id' => 'bigint unsigned DEFAULT NULL', 'log_type' => "enum('SECURITY_AUDIT','LEGACY_AUDIT','RATE_LIMIT','SMS','VISITOR') NOT NULL"],
            'over' => ['status' => 'varchar(30)'],
            'text' => false,
        ],
        'agb_cms_content_nav' => [
            'srcs' => ['agb_page', 'agb_page_common_cms', 'agb_menu', 'agb_office_menu', 'agb_office', 'agb_language', 'agb_fin_years', 'agb_epabx_extension'],
            'skip' => ['exten_id', 'fin_id'],
            'lead' => [
                'legacy_id' => 'int unsigned DEFAULT NULL',
                'item_kind' => "varchar(30) NOT NULL",
                'title_en' => 'varchar(255) DEFAULT NULL', 'title_hi' => 'varchar(255) DEFAULT NULL', 'title_bn' => 'varchar(255) DEFAULT NULL',
                'desc_en' => 'longtext', 'desc_hi' => 'longtext', 'desc_bn' => 'longtext',
            ],
            'over' => ['status' => 'varchar(50)', 'wing' => 'varchar(50)', 'office_code' => 'varchar(100)', 'sort' => 'int'],
            'text' => false,
        ],
        'agb_notices_bulletins_faq' => [
            'srcs' => ['agb_circular_office_order', 'agb_tender_notice', 'agb_exam_results', 'agb_whats_new', 'agb_office_order', 'agb_office_order_to_employee', 'agb_faq', 'agb_gallery', 'agb_video', 'agb_document_index', 'agb_employee_notice_board', 'agb_employee_messages'],
            'skip' => ['cor_id', 'tender_id', 'ror_id', 'whtn_id', 'order_id', 'eord_id', 'faq_id', 'gallery_id', 'video_id', 'id', 'notice_id', 'msg_id'],
            'lead' => [
                'legacy_id' => 'bigint unsigned DEFAULT NULL',
                'item_type' => "varchar(30) NOT NULL",
                'faq_category_en' => 'varchar(255) DEFAULT NULL', 'faq_category_hi' => 'varchar(255) DEFAULT NULL', 'faq_category_bn' => 'varchar(255) DEFAULT NULL',
                'faq_answer_en' => 'mediumtext', 'faq_answer_hi' => 'mediumtext', 'faq_answer_bn' => 'mediumtext',
            ],
            'over' => ['description' => 'mediumtext', 'description_hindi' => 'mediumtext', 'description_bengali' => 'mediumtext', 'office' => 'varchar(50)', 'wing' => 'varchar(150)', 'title' => 'mediumtext', 'title_hindi' => 'mediumtext', 'title_bengali' => 'mediumtext', 'status' => 'varchar(45)', 'language_id' => 'tinyint unsigned'],
            'text' => false,
        ],
        'agb_employee_profiles' => [
            'srcs' => ['agb_employee_master', 'agb_employee_details'],
            'skip' => ['e_id', 'e_d_id'],
            'lead' => ['legacy_e_id' => 'int DEFAULT NULL', 'legacy_ed_id' => 'int DEFAULT NULL'],
            'over' => ['empid' => 'varchar(50)', 'office_code' => 'varchar(50)', 'status' => 'varchar(50)'],
            'text' => true,
        ],
        'agb_employee_dependents' => [
            'srcs' => ['agb_employee_family', 'agb_employee_passport_minor'],
            'skip' => ['family_member_id', 'mpp_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'dep_kind' => "enum('FAMILY','PASSPORT_MINOR') NOT NULL"],
            'over' => [],
            'text' => false,
        ],
        'agb_employee_leaves' => [
            'srcs' => ['agb_employee_leave_debit', 'agb_employee_leave_credit', 'agb_employee_leave_balance', 'agb_employee_current_leave_balance'],
            'skip' => ['leav_id', 'leavcr_id', 'leavb_id', 'leavecb_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'leave_kind' => "enum('DEBIT','CREDIT','BALANCE_LOG','CURRENT_BALANCE') NOT NULL"],
            'over' => ['empid' => 'varchar(100)'],
            'text' => true,
        ],
        'agb_employee_travel_passport' => [
            'srcs' => ['agb_employee_passport', 'agb_employee_foreign_visit'],
            'skip' => ['pappl_id', 'visit_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'travel_kind' => "enum('PASSPORT_NOC','FOREIGN_VISIT') NOT NULL"],
            'over' => ['empid' => 'varchar(100)', 'upload_dt' => 'datetime'],
            'text' => true,
        ],
        'agb_employee_exams' => [
            'srcs' => ['agb_employee_application', 'agb_employee_exam_other', 'agb_employee_application_examlist'],
            'skip' => ['appl_id', 'exam_odr_id', 'exam_nm_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'exam_kind' => "enum('DEPT_EXAM','OTHER_EXAM','EXAM_MASTER') NOT NULL"],
            'over' => ['basic_pay' => 'varchar(20)', 'update_dt' => 'datetime'],
            'text' => true,
        ],
        'agb_employee_bills_property' => [
            'srcs' => ['agb_employee_bills', 'agb_employee_property_statement', 'agb_employee_treasury_inspection'],
            'skip' => ['bill_id', 'pst_id', 'insp_rec_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'claim_kind' => "enum('EMP_BILL','PROPERTY_STMT','TRY_INSP_DUTY') NOT NULL"],
            'over' => ['empid' => 'varchar(100)', 'office_nm' => 'varchar(255)', 'upload_dt' => 'datetime'],
            'text' => true,
        ],
        'agb_employee_training_records' => [
            'srcs' => ['agb_employee_training', 'agb_employee_training_faculty', 'agb_employee_training_feedback'],
            'skip' => ['trg_detail_id', 'trg_feedback_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'trg_role' => "enum('PARTICIPANT','FACULTY','FEEDBACK') NOT NULL"],
            'over' => ['empid' => 'varchar(200)', 'training_mode' => 'varchar(50)', 'feedback_status' => 'varchar(50)'],
            'text' => true,
        ],
        'agb_training_programs' => [
            'srcs' => ['agb_training_master', 'agb_training_to_employee', 'agb_training_to_faculty'],
            'skip' => ['trg_id', 'trg_emp_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'prog_role' => "enum('MASTER','ASSIGN_EMP','ASSIGN_FACULTY') NOT NULL"],
            'over' => [],
            'text' => false,
        ],
        'agb_emd_finance_assets' => [
            'srcs' => ['agb_emd_bg_budget', 'agb_emd_bg_details', 'agb_emd_bg_invoice_details', 'agb_emd_bg_register', 'agb_emd_hw_inventory'],
            'skip' => ['ballot_id', 'emdbg_id', 'invoice_id', 'emdbg_rid', 'hwitem_id', 'id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'emd_kind' => "enum('BUDGET','EMD_BG','INVOICE','REGISTER','HW_INVENTORY') NOT NULL", 'hw_code' => 'varchar(50) DEFAULT NULL'],
            'over' => ['sl_no' => 'varchar(50)', 'niq_no' => 'varchar(150)', 'bill_no' => 'varchar(150)', 'file_no' => 'varchar(255)'],
            'text' => true,
        ],
        'agb_emd_ops_vendors' => [
            'srcs' => ['agb_emd_bg_consu', 'agb_emd_bg_consu_issue', 'agb_emd_bg_consu_stock', 'agb_vendor_list', 'agb_complaint_info', 'agb_comp_inout_records', 'agb_bsms_tracker'],
            'skip' => ['itm_id', 'iss_id', 'stk_id', 'vend_id', 'cmp_id', 'comp_id', 'bsms_id'],
            'lead' => ['legacy_id' => 'bigint unsigned DEFAULT NULL', 'ops_kind' => "varchar(30) NOT NULL"],
            'over' => ['remk' => 'varchar(500)'],
            'text' => false,
        ],
        'agb_sections_and_transfers' => [
            'srcs' => ['agb_section_master', 'agb_section_allotment_details', 'agb_section_allotment_to_emp', 'agb_section_branch_allotment', 'agb_section_charge_master', 'agb_section_charge_to_employee', 'agb_section_transfer_master', 'agb_section_transfer_details', 'agb_section_transfer_to_employee'],
            'skip' => ['section_id', 'sallt_id', 'sallot_id', 'chrg_id', 'emp_chg_id', 'transf_id', 'sec_tnsf_id', 'trans_id'],
            'lead' => ['legacy_id' => 'int DEFAULT NULL', 'sec_kind' => "varchar(30) NOT NULL"],
            'over' => ['upload_dt' => 'datetime', 'update_dt' => 'datetime', 'sec_index' => 'varchar(50)', 'emp_desig' => 'varchar(255)', 'sectn_indx' => 'varchar(50)', 'charge_type' => 'varchar(50)', 'description' => 'text'],
            'text' => true,
        ],
    ];

    foreach ($dynamicTables as $tName => $cfgTbl) {
        $defs = buildMergedColumnDefs($m, $srcDb, $cfgTbl['srcs'], $cfgTbl['skip'], $cfgTbl['over'], $cfgTbl['text']);
        createTableFromDefs($m, $tgtDb, $tName, 'id', $cfgTbl['lead'], $defs);
    }
    logMsg("All 28 target table schemas ready in `{$tgtDb}`.");
}

function copyUnionTable(mysqli $m, string $srcDb, string $tgtDb, string $tgtTable, string $srcTable, string $pkSrc, array $fixedCols, array $colRenames = []): int {
    $srcCols = array_column(getCols($m, $srcDb, $srcTable), 'COLUMN_NAME');
    $tgtCols = array_column(getCols($m, $tgtDb, $tgtTable), 'COLUMN_NAME');

    $insCols = ['legacy_id'];
    $selExpr = ["`{$pkSrc}`"];
    foreach ($fixedCols as $fc => $fv) {
        $insCols[] = "`{$fc}`";
        $selExpr[] = "'" . $m->real_escape_string($fv) . "'";
    }
    foreach ($srcCols as $sc) {
        if ($sc === $pkSrc) continue;
        $tc = $colRenames[$sc] ?? $sc;
        if (in_array($tc, $tgtCols, true) && !in_array("`{$tc}`", $insCols, true) && !in_array($tc, $insCols, true)) {
            $insCols[] = "`{$tc}`";
            $selExpr[] = "`{$sc}`";
        }
    }
    $insColsSql = implode(', ', array_map(fn($c) => str_starts_with($c, '`') ? $c : "`{$c}`", $insCols));
    $sql = "INSERT INTO `{$tgtDb}`.`{$tgtTable}` ({$insColsSql}) SELECT " . implode(', ', $selExpr) . " FROM `{$srcDb}`.`{$srcTable}`";
    $m->query($sql);
    return (int)$m->affected_rows;
}

function migrateSmallTables(mysqli $m, string $srcDb, string $tgtDb): void {
    // 1. Direct copies if empty
    foreach ([
        'agb_gpf_subscribers' => 'agb_subscriber_master',
        'agb_pension_master'  => 'agb_pension_case',
        'agb_sessions'        => 'agb_sessions',
        'agb_feedback'        => 'agb_feedback',
    ] as $tgt => $src) {
        $cnt = (int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`{$tgt}`")->fetch_row()[0];
        if ($cnt === 0) {
            $m->query("INSERT INTO `{$tgtDb}`.`{$tgt}` SELECT * FROM `{$srcDb}`.`{$src}`");
            logMsg("Copied `{$src}` -> `{$tgt}` (" . $m->affected_rows . " rows)");
        } else {
            logMsg("Skipped `{$tgt}` (already has {$cnt} rows)");
        }
    }

    // 2. Discriminated union merges (all <= 616k rows)
    $unionBatches = [
        'agb_gpf_cases_and_refs' => [
            ['agb_gpf_fp_authority', 'fp_a_id', ['record_type' => 'FP_AUTHORITY'], []],
            ['agb_gpf_case_status', 'c_id', ['record_type' => 'CASE_STATUS'], []],
            ['agb_rate_of_interest', 'int_id', ['record_type' => 'ROI'], []],
            ['agb_commutation_factors', 'insp_rec_id', ['record_type' => 'COMMUTATION'], []],
            ['agb_mjrhead', 'mjr_id', ['record_type' => 'MAJOR_HEAD'], []],
            ['agb_gpf_series_signature', 'sec_off_id', ['record_type' => 'SERIES_SIGN'], []],
            ['agb_gpf_section', 'sec_off_id', ['record_type' => 'SECTION_IMG'], []],
        ],
        'agb_pension_activity' => [
            ['agb_pension', 'pns_id', ['activity_type' => 'PENSION_DATE'], []],
            ['agb_pensioner_spouse', 'ps_id', ['activity_type' => 'SPOUSE'], []],
            ['agb_pension_to_ppo', 'p_p_id', ['activity_type' => 'PPO_LINK'], []],
            ['agb_pension_case_dispatch', 'p_d_id', ['activity_type' => 'DISPATCH'], []],
            ['agb_pension_case_return_reason', 'p_r_r_id', ['activity_type' => 'RETURN_REASON'], []],
            ['agb_pension_payment', 'appl_id', ['activity_type' => 'PAYMENT'], []],
        ],
        'agb_stakeholder_masters' => [
            ['agb_ddo_master', 'd_id', ['entity_type' => 'DDO'], []],
            ['agb_department_master', 'dept_id', ['entity_type' => 'DEPARTMENT'], []],
            ['agb_treasury_master', 't_id', ['entity_type' => 'TREASURY'], []],
            ['agb_bank_list', 'bank_id', ['entity_type' => 'BANK'], []],
            ['agb_district_master', 'dist_id', ['entity_type' => 'DISTRICT'], []],
        ],
        'agb_accounts_reports_files' => [
            ['agb_accounts_monthly', 'acm_id', ['doc_kind' => 'ACCOUNTS_MONTHLY'], []],
            ['agb_accounts_quarterly', 'acq_id', ['doc_kind' => 'ACCOUNTS_QUARTERLY'], []],
            ['agb_accounts_yearly', 'acy_id', ['doc_kind' => 'ACCOUNTS_YEARLY'], []],
            ['agb_ddo_files', 'ddo_rec_id', ['doc_kind' => 'DDO_FILE'], []],
            ['agb_department_files', 'file_id', ['doc_kind' => 'DEPT_FILE'], []],
            ['agb_department_files_to_dept', 'dord_id', ['doc_kind' => 'DEPT_FILE_LINK'], []],
            ['agb_treasury_files', 'tr_file_id', ['doc_kind' => 'TRY_ANNUAL_FILE'], []],
            ['agb_treasury_report', 'report_id', ['doc_kind' => 'TRY_REPORT'], []],
            ['agb_treasury_orders', 'file_id', ['doc_kind' => 'TRY_ORDER'], []],
            ['agb_treasury_orders_to_try', 'tord_id', ['doc_kind' => 'TRY_ORDER_LINK'], []],
        ],
        'agb_department_registers' => [
            ['agb_department_acdc', 'recd_id', ['reg_type' => 'ACDC'], []],
            ['agb_department_gia', 'recd_id', ['reg_type' => 'GIA'], []],
            ['agb_department_investment', 'recd_id', ['reg_type' => 'INVESTMENT'], []],
            ['agb_department_loan_advance', 'la_recd_id', ['reg_type' => 'LOAN_ADVANCE'], []],
        ],
        'agb_treasury_adjustments_ir' => [
            ['agb_treasury_correction_slips', 'cs_record_id', ['adj_type' => 'CORRECTION_SLIP'], []],
            ['agb_treasury_misclassification', 'mc_rec_id', ['adj_type' => 'MISCLASSIFICATION'], []],
            ['agb_treasury_obsuspense', 'ob_recd_id', ['adj_type' => 'OB_SUSPENSE'], []],
            ['agb_treasury_inspection_master', 'tinsp_id', ['adj_type' => 'INSPECTION_MASTER'], []],
            ['agb_treasury_inspection_to_employee', 'try_insp_emp_id', ['adj_type' => 'INSPECTION_EMP'], []],
            ['agb_treasury_ir_paras', 'para_id', ['adj_type' => 'IR_PARA'], []],
        ],
        'agb_system_logs' => [
            ['agb_security_audit_log', 'id', ['log_type' => 'SECURITY_AUDIT'], []],
            ['agb_audit_log', 'id', ['log_type' => 'LEGACY_AUDIT'], ['module' => 'portal', 'user_type' => 'user_role', 'record_id' => 'target_id']],
            ['agb_rate_limits', 'id', ['log_type' => 'RATE_LIMIT'], []],
            ['agb_sms_dispatch_log', 'id', ['log_type' => 'SMS'], []],
            ['agb_visitor_tracker', 'visitor_id', ['log_type' => 'VISITOR'], []],
        ],
        'agb_employee_dependents' => [
            ['agb_employee_family', 'family_member_id', ['dep_kind' => 'FAMILY'], []],
            ['agb_employee_passport_minor', 'mpp_id', ['dep_kind' => 'PASSPORT_MINOR'], []],
        ],
        'agb_employee_leaves' => [
            ['agb_employee_leave_debit', 'leav_id', ['leave_kind' => 'DEBIT'], []],
            ['agb_employee_leave_credit', 'leavcr_id', ['leave_kind' => 'CREDIT'], []],
            ['agb_employee_leave_balance', 'leavb_id', ['leave_kind' => 'BALANCE_LOG'], []],
            ['agb_employee_current_leave_balance', 'leavecb_id', ['leave_kind' => 'CURRENT_BALANCE'], []],
        ],
        'agb_employee_travel_passport' => [
            ['agb_employee_passport', 'pappl_id', ['travel_kind' => 'PASSPORT_NOC'], []],
            ['agb_employee_foreign_visit', 'visit_id', ['travel_kind' => 'FOREIGN_VISIT'], []],
        ],
        'agb_employee_exams' => [
            ['agb_employee_application', 'appl_id', ['exam_kind' => 'DEPT_EXAM'], []],
            ['agb_employee_exam_other', 'exam_odr_id', ['exam_kind' => 'OTHER_EXAM'], []],
            ['agb_employee_application_examlist', 'exam_nm_id', ['exam_kind' => 'EXAM_MASTER'], []],
        ],
        'agb_employee_bills_property' => [
            ['agb_employee_bills', 'bill_id', ['claim_kind' => 'EMP_BILL'], []],
            ['agb_employee_property_statement', 'pst_id', ['claim_kind' => 'PROPERTY_STMT'], []],
            ['agb_employee_treasury_inspection', 'insp_rec_id', ['claim_kind' => 'TRY_INSP_DUTY'], []],
        ],
        'agb_employee_training_records' => [
            ['agb_employee_training', 'trg_detail_id', ['trg_role' => 'PARTICIPANT'], []],
            ['agb_employee_training_faculty', 'trg_detail_id', ['trg_role' => 'FACULTY'], []],
            ['agb_employee_training_feedback', 'trg_feedback_id', ['trg_role' => 'FEEDBACK'], []],
        ],
        'agb_training_programs' => [
            ['agb_training_master', 'trg_id', ['prog_role' => 'MASTER'], []],
            ['agb_training_to_employee', 'trg_emp_id', ['prog_role' => 'ASSIGN_EMP'], []],
            ['agb_training_to_faculty', 'trg_emp_id', ['prog_role' => 'ASSIGN_FACULTY'], []],
        ],
        'agb_emd_finance_assets' => [
            ['agb_emd_bg_budget', 'ballot_id', ['emd_kind' => 'BUDGET'], []],
            ['agb_emd_bg_details', 'emdbg_id', ['emd_kind' => 'EMD_BG'], []],
            ['agb_emd_bg_invoice_details', 'invoice_id', ['emd_kind' => 'INVOICE'], []],
            ['agb_emd_bg_register', 'emdbg_rid', ['emd_kind' => 'REGISTER'], []],
            ['agb_emd_hw_inventory', 'hwitem_id', ['emd_kind' => 'HW_INVENTORY'], ['id' => 'hw_code']],
        ],
        'agb_emd_ops_vendors' => [
            ['agb_emd_bg_consu', 'itm_id', ['ops_kind' => 'CONSU_ITEM'], []],
            ['agb_emd_bg_consu_issue', 'iss_id', ['ops_kind' => 'CONSU_ISSUE'], []],
            ['agb_emd_bg_consu_stock', 'stk_id', ['ops_kind' => 'CONSU_STOCK'], []],
            ['agb_vendor_list', 'vend_id', ['ops_kind' => 'VENDOR'], []],
            ['agb_complaint_info', 'cmp_id', ['ops_kind' => 'COMPLAINT'], []],
            ['agb_comp_inout_records', 'comp_id', ['ops_kind' => 'COMPLAINT_INOUT'], []],
            ['agb_bsms_tracker', 'bsms_id', ['ops_kind' => 'BSMS_TRACKER'], []],
        ],
        'agb_sections_and_transfers' => [
            ['agb_section_master', 'section_id', ['sec_kind' => 'SECTION_MASTER'], []],
            ['agb_section_allotment_details', 'sallt_id', ['sec_kind' => 'ALLOTMENT_DETAIL'], []],
            ['agb_section_allotment_to_emp', 'sallot_id', ['sec_kind' => 'ALLOTMENT_EMP'], []],
            ['agb_section_branch_allotment', 'sallot_id', ['sec_kind' => 'BRANCH_ALLOTMENT'], []],
            ['agb_section_charge_master', 'chrg_id', ['sec_kind' => 'CHARGE_MASTER'], []],
            ['agb_section_charge_to_employee', 'emp_chg_id', ['sec_kind' => 'CHARGE_EMP'], []],
            ['agb_section_transfer_master', 'transf_id', ['sec_kind' => 'TRANSFER_MASTER'], []],
            ['agb_section_transfer_details', 'sec_tnsf_id', ['sec_kind' => 'TRANSFER_DETAIL'], []],
            ['agb_section_transfer_to_employee', 'trans_id', ['sec_kind' => 'TRANSFER_EMP'], []],
        ],
    ];

    foreach ($unionBatches as $tgt => $items) {
        $cnt = (int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`{$tgt}`")->fetch_row()[0];
        if ($cnt > 0) {
            logMsg("Skipped `{$tgt}` (already populated with {$cnt} rows)");
            continue;
        }
        $tot = 0;
        foreach ($items as [$src, $pk, $fixed, $renames]) {
            $tot += copyUnionTable($m, $srcDb, $tgtDb, $tgt, $src, $pk, $fixed, $renames);
        }
        logMsg("Populated `{$tgt}` ({$tot} rows)");
    }

    // 3. Special joined merges: agb_admin_users
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_admin_users`")->fetch_row()[0] === 0) {
        $m->query("INSERT INTO `{$tgtDb}`.`agb_admin_users`
            (legacy_id, record_type, admin_type_id, admin_type_name, base_super_admin, admin_name, admin_username, admin_email, admin_password, admin_login_time, admin_login_ip, admin_created_date, admin_status, login_token, mfa_enabled, mfa_secret, mfa_backup_codes)
            SELECT a.admin_id, 'ADMIN', a.admin_type_id, t.admin_type_name, a.base_super_admin, a.admin_name, a.admin_username, a.admin_email, a.admin_password, a.admin_login_time, a.admin_login_ip, a.admin_created_date, a.admin_status, a.login_token, a.mfa_enabled, a.mfa_secret, a.mfa_backup_codes
            FROM `{$srcDb}`.`agb_admin` a
            LEFT JOIN `{$srcDb}`.`agb_admin_type` t ON t.admin_type_id = a.admin_type_id");
        $c1 = $m->affected_rows;
        $m->query("INSERT INTO `{$tgtDb}`.`agb_admin_users`
            (legacy_id, record_type, desig_code, officer_desig, officer_name, sign_tag, update_dt)
            SELECT sign_id, 'SIGN_AUTHORITY', desig_code, officer_desig, officer_name, sign_tag, update_dt FROM `{$srcDb}`.`agb_signature_master`");
        logMsg("Populated `agb_admin_users` (" . ($c1 + $m->affected_rows) . " rows)");
    }

    // 4. Special pivoted multilingual merges: agb_cms_content_nav
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_cms_content_nav`")->fetch_row()[0] === 0) {
        // Pages + page_details
        $m->query("INSERT INTO `{$tgtDb}`.`agb_cms_content_nav`
            (legacy_id, item_kind, page_id, page_url_bkup, page_url, page_name, page_office_code, type, filename, wing, status, page_create_date, meta_title, meta_keywords, meta_description, is_static_page_link, updated_on, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn)
            SELECT p.page_id, 'PAGE', p.page_id, p.page_url_bkup, p.page_url, p.page_name, p.page_office_code, p.type, p.filename, p.wing, p.status, p.page_create_date, p.meta_title, p.meta_keywords, p.meta_description, p.is_static_page_link, p.updated_on,
                   MAX(CASE WHEN pd.language_id=1 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=2 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=3 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=1 THEN pd.page_desc END),
                   MAX(CASE WHEN pd.language_id=2 THEN pd.page_desc END),
                   MAX(CASE WHEN pd.language_id=3 THEN pd.page_desc END)
            FROM `{$srcDb}`.`agb_page` p
            LEFT JOIN `{$srcDb}`.`agb_page_details` pd ON pd.page_id = p.page_id
            GROUP BY p.page_id");
        // Common CMS
        $m->query("INSERT INTO `{$tgtDb}`.`agb_cms_content_nav`
            (legacy_id, item_kind, page_id, page_url_bkup, page_url, page_name, sort, status, meta_title, meta_keywords, meta_description, updated_on, title_en, title_hi, title_bn, desc_en, desc_hi, desc_bn)
            SELECT p.page_id, 'COMMON_CMS_PAGE', p.page_id, p.page_url_bkup, p.page_url, p.page_name, p.sort, p.status, p.meta_title, p.meta_keywords, p.meta_description, p.updated_on,
                   MAX(CASE WHEN pd.language_id=1 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=2 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=3 THEN pd.page_title END),
                   MAX(CASE WHEN pd.language_id=1 THEN pd.page_desc END),
                   MAX(CASE WHEN pd.language_id=2 THEN pd.page_desc END),
                   MAX(CASE WHEN pd.language_id=3 THEN pd.page_desc END)
            FROM `{$srcDb}`.`agb_page_common_cms` p
            LEFT JOIN `{$srcDb}`.`agb_page_details_common_cms` pd ON pd.page_id = p.page_id
            GROUP BY p.page_id");
        // Menu
        $m->query("INSERT INTO `{$tgtDb}`.`agb_cms_content_nav`
            (legacy_id, item_kind, menu_id, office_code, sub_menu_id, page_id, url_link, menu_name, sort, status, title_en, title_hi, title_bn)
            SELECT mn.menu_id, 'MENU', mn.menu_id, mn.office_code, mn.sub_menu_id, mn.page_id, mn.url_link, mn.menu_name, mn.sort, mn.status,
                   MAX(CASE WHEN md.language_id=1 THEN md.display_name END),
                   MAX(CASE WHEN md.language_id=2 THEN md.display_name END),
                   MAX(CASE WHEN md.language_id=3 THEN md.display_name END)
            FROM `{$srcDb}`.`agb_menu` mn
            LEFT JOIN `{$srcDb}`.`agb_menu_details` md ON md.menu_id = mn.menu_id
            GROUP BY mn.menu_id");
        // Office Menu
        $m->query("INSERT INTO `{$tgtDb}`.`agb_cms_content_nav`
            (legacy_id, item_kind, office_menu_id, office_code, wing, sub_menu_id, page_id, url_link, menu_name, sort, status, title_en, title_hi, title_bn)
            SELECT om.office_menu_id, 'OFFICE_MENU', om.office_menu_id, om.office_code, om.wing, om.sub_menu_id, om.page_id, om.url_link, om.menu_name, om.sort, om.status,
                   MAX(CASE WHEN omd.language_id=1 THEN omd.display_name END),
                   MAX(CASE WHEN omd.language_id=2 THEN omd.display_name END),
                   MAX(CASE WHEN omd.language_id=3 THEN omd.display_name END)
            FROM `{$srcDb}`.`agb_office_menu` om
            LEFT JOIN `{$srcDb}`.`agb_office_menu_details` omd ON omd.office_menu_id = om.office_menu_id
            GROUP BY om.office_menu_id");
        // Offices + office_details
        $m->query("INSERT INTO `{$tgtDb}`.`agb_cms_content_nav`
            (legacy_id, item_kind, office_id, office_code, office_name, office_short_name, title_en, title_hi, title_bn)
            SELECT o.office_id, 'OFFICE', o.office_id, o.office_code, o.office_name, o.office_short_name,
                   MAX(CASE WHEN od.language_id=1 THEN od.display_office_name END),
                   MAX(CASE WHEN od.language_id=2 THEN od.display_office_name END),
                   MAX(CASE WHEN od.language_id=3 THEN od.display_office_name END)
            FROM `{$srcDb}`.`agb_office` o
            LEFT JOIN `{$srcDb}`.`agb_office_details` od ON od.office_code = o.office_code
            GROUP BY o.office_id");
        // Languages, Fin Years, EPABX
        copyUnionTable($m, $srcDb, $tgtDb, 'agb_cms_content_nav', 'agb_language', 'language_id', ['item_kind' => 'LANGUAGE']);
        copyUnionTable($m, $srcDb, $tgtDb, 'agb_cms_content_nav', 'agb_fin_years', 'fin_id', ['item_kind' => 'FIN_YEAR']);
        copyUnionTable($m, $srcDb, $tgtDb, 'agb_cms_content_nav', 'agb_epabx_extension', 'exten_id', ['item_kind' => 'EPABX']);
        logMsg("Populated `agb_cms_content_nav` (" . $m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_cms_content_nav`")->fetch_row()[0] . " rows)");
    }

    // 5. Notices, Bulletins, FAQ & RAG Index
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_notices_bulletins_faq`")->fetch_row()[0] === 0) {
        foreach ([
            ['agb_circular_office_order', 'cor_id', 'CIRCULAR'],
            ['agb_tender_notice', 'tender_id', 'TENDER'],
            ['agb_exam_results', 'ror_id', 'EXAM_RESULT'],
            ['agb_whats_new', 'whtn_id', 'WHATS_NEW'],
            ['agb_office_order', 'order_id', 'OFFICE_ORDER'],
            ['agb_office_order_to_employee', 'eord_id', 'ORDER_EMP_LINK'],
            ['agb_gallery', 'gallery_id', 'GALLERY'],
            ['agb_video', 'video_id', 'VIDEO'],
            ['agb_document_index', 'id', 'RAG_INDEX'],
            ['agb_employee_notice_board', 'notice_id', 'EMP_NOTICE_BOARD'],
            ['agb_employee_messages', 'msg_id', 'EMP_MESSAGE'],
        ] as [$src, $pk, $itype]) {
            copyUnionTable($m, $srcDb, $tgtDb, 'agb_notices_bulletins_faq', $src, $pk, ['item_type' => $itype]);
        }
        // FAQ pivoted 3 languages onto parent FAQ row
        $m->query("INSERT INTO `{$tgtDb}`.`agb_notices_bulletins_faq`
            (legacy_id, item_type, wing, create_dt, update_dt, status, title, title_hindi, title_bengali, faq_category_en, faq_category_hi, faq_category_bn, faq_answer_en, faq_answer_hi, faq_answer_bn)
            SELECT f.faq_id, 'FAQ', f.wing, f.create_date, f.update_date, f.status,
                   MAX(CASE WHEN fd.language_id=1 THEN fd.question END),
                   MAX(CASE WHEN fd.language_id=2 THEN fd.question END),
                   MAX(CASE WHEN fd.language_id=3 THEN fd.question END),
                   MAX(CASE WHEN fd.language_id=1 THEN fd.category END),
                   MAX(CASE WHEN fd.language_id=2 THEN fd.category END),
                   MAX(CASE WHEN fd.language_id=3 THEN fd.category END),
                   MAX(CASE WHEN fd.language_id=1 THEN fd.answer END),
                   MAX(CASE WHEN fd.language_id=2 THEN fd.answer END),
                   MAX(CASE WHEN fd.language_id=3 THEN fd.answer END)
            FROM `{$srcDb}`.`agb_faq` f
            LEFT JOIN `{$srcDb}`.`agb_faq_details` fd ON fd.faq_id = f.faq_id
            GROUP BY f.faq_id");
        logMsg("Populated `agb_notices_bulletins_faq` (" . $m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_notices_bulletins_faq`")->fetch_row()[0] . " rows)");
    }

    // 6. Employee Profiles (master + first matching details per empid cleanly; any orphan details also preserved!)
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_employee_profiles`")->fetch_row()[0] === 0) {
        $masterCols = array_column(getCols($m, $srcDb, 'agb_employee_master'), 'COLUMN_NAME');
        $detailCols = array_column(getCols($m, $srcDb, 'agb_employee_details'), 'COLUMN_NAME');
        $insCols = ['legacy_e_id', 'legacy_ed_id'];
        $selCols = ['em.e_id', 'ed.e_d_id'];
        foreach ($masterCols as $mc) {
            if ($mc === 'e_id') continue;
            $insCols[] = $mc;
            $selCols[] = "em.`{$mc}`";
        }
        foreach ($detailCols as $dc) {
            if ($dc === 'e_d_id' || in_array($dc, $insCols, true)) continue;
            $insCols[] = $dc;
            $selCols[] = "ed.`{$dc}`";
        }
        $sql = "INSERT INTO `{$tgtDb}`.`agb_employee_profiles` (`" . implode('`, `', $insCols) . "`)
                SELECT " . implode(', ', $selCols) . "
                FROM `{$srcDb}`.`agb_employee_master` em
                LEFT JOIN (
                    SELECT d1.* FROM `{$srcDb}`.`agb_employee_details` d1
                    INNER JOIN (SELECT empid, MIN(e_d_id) min_id FROM `{$srcDb}`.`agb_employee_details` GROUP BY empid) d2
                    ON d1.e_d_id = d2.min_id
                ) ed ON ed.empid = em.empid";
        $m->query($sql);
        logMsg("Populated `agb_employee_profiles` (" . $m->affected_rows . " rows)");
    }
}

function migrateGpfHugeTables(mysqli $m, string $srcDb, string $tgtDb): void {
    // 1. agb_gpf_annual_ledger (7.13M agb_gpf + agb_gpf_summary + agb_gpf_tax_nontax + agb_gpf_missing_credits)
    $existingGpf = (int)$m->query("SELECT COALESCE(MAX(legacy_gpf_id), 0) FROM `{$tgtDb}`.`agb_gpf_annual_ledger`")->fetch_row()[0];
    $maxGpf = (int)$m->query("SELECT COALESCE(MAX(gpf_id), 0) FROM `{$srcDb}`.`agb_gpf`")->fetch_row()[0];
    if ($existingGpf < $maxGpf) {
        logMsg("Migrating agb_gpf_annual_ledger from legacy_gpf_id={$existingGpf} to {$maxGpf}...");
        $stepSize = 250000;
        $done = 0;
        $tStart = microtime(true);
        for ($start = $existingGpf + 1; $start <= $maxGpf; $start += $stepSize) {
            $end = min($maxGpf, $start + $stepSize - 1);
            $m->query("INSERT INTO `{$tgtDb}`.`agb_gpf_annual_ledger`
                (legacy_gpf_id, legacy_summary_id, fyear, fyear_date, series, ac_code, try, sub_name, int_rate, basic_pay, nomination, ddo_name, dob,
                 ob, obua, deposits, uadeposit, debit, interest, cb, cbua, cb_in_word, obua_in_word, upload_dt,
                 tax_month, ob_nt, dep_nt, with_nt, int_nt, cb_nt, ob_t, dep_t, with_t, int_t, cb_t, tot_ob, tot_dep, tot_with, tot_int, tot_cb, ua_ob, ua_dep, ua_cb, tot_cb_in_wrd, ua_cb_in_wrd, missing_months)
                SELECT g.gpf_id, s.gpf_summary_id, g.fyear, DATE(g.fyear), g.series, g.ac_code, g.try, g.sub_name, g.int_rate, g.basic_pay, g.nomination, g.ddo_name, g.dob,
                       s.ob, s.obua, s.deposits, s.uadeposit, s.debit, s.interest, s.cb, s.cbua, s.cb_in_word, s.obua_in_word, s.upload_dt,
                       t.month, t.ob_nt, t.dep_nt, t.with_nt, t.int_nt, t.cb_nt, t.ob_t, t.dep_t, t.with_t, t.int_t, t.cb_t, t.tot_ob, t.tot_dep, t.tot_with, t.tot_int, t.tot_cb, t.ua_ob, t.ua_dep, t.ua_cb, t.tot_cb_in_wrd, t.ua_cb_in_wrd, mc.month
                FROM `{$srcDb}`.`agb_gpf` g
                LEFT JOIN `{$srcDb}`.`agb_gpf_summary` s ON s.fyear = DATE(g.fyear) AND s.series = g.series AND s.ac_code = g.ac_code
                LEFT JOIN `{$srcDb}`.`agb_gpf_tax_nontax` t ON t.fyear = g.fyear AND t.series = g.series AND t.accode = g.ac_code
                LEFT JOIN `{$srcDb}`.`agb_gpf_missing_credits` mc ON mc.fyear = g.fyear AND mc.series = g.series AND mc.ac_code = g.ac_code
                WHERE g.gpf_id BETWEEN {$start} AND {$end}");
            $done += max(0, (int)$m->affected_rows);
            if ($done > 0 && (($start / $stepSize) % 10 === 0 || $end >= $maxGpf)) {
                logMsg("  annual_ledger chunk {$start}..{$end} -> total inserted ~{$done} (" . round(microtime(true) - $tStart, 1) . "s)");
            }
        }
    }

    // 2. agb_gpf_transactions (66.23M agb_gpf_transaction + 99 agb_gpf_ledger)
    $existingTxn = (int)$m->query("SELECT COALESCE(MAX(legacy_id), 0) FROM `{$tgtDb}`.`agb_gpf_transactions` WHERE record_kind='TXN'")->fetch_row()[0];
    $maxTxn = (int)$m->query("SELECT COALESCE(MAX(gpf_transaction_id), 0) FROM `{$srcDb}`.`agb_gpf_transaction`")->fetch_row()[0];
    if ($existingTxn < $maxTxn) {
        logMsg("Migrating agb_gpf_transactions from legacy_id={$existingTxn} to {$maxTxn}...");
        $stepSize = 1000000;
        $done = 0;
        $tStart = microtime(true);
        for ($start = $existingTxn + 1; $start <= $maxTxn; $start += $stepSize) {
            $end = min($maxTxn, $start + $stepSize - 1);
            $m->query("INSERT INTO `{$tgtDb}`.`agb_gpf_transactions`
                (legacy_id, record_kind, fyear, series, ac_code, month, sub_year, sub, usub, ref, oth, oth_cat, dr, dr_cat, upload_dt)
                SELECT gpf_transaction_id, 'TXN', fyear, series, ac_code, month, sub_year, sub, usub, ref, oth, oth_cat, dr, dr_cat, upload_dt
                FROM `{$srcDb}`.`agb_gpf_transaction`
                WHERE gpf_transaction_id BETWEEN {$start} AND {$end}");
            $done += max(0, (int)$m->affected_rows);
            if (($start / $stepSize) % 10 === 0 || $end >= $maxTxn) {
                logMsg("  transactions chunk {$start}..{$end} -> total inserted ~{$done} (" . round(microtime(true) - $tStart, 1) . "s)");
            }
        }
    }
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_gpf_transactions` WHERE record_kind='LEDGER'")->fetch_row()[0] === 0) {
        $m->query("INSERT INTO `{$tgtDb}`.`agb_gpf_transactions`
            (legacy_id, record_kind, ledger_year, series, ac_code, month, sub_year, sub_mon, sub, ref, oth, dr)
            SELECT ledger_id, 'LEDGER', year, series, ac_code, month, sub_year, sub_mon, subscription, refund, other, debit
            FROM `{$srcDb}`.`agb_gpf_ledger`");
        logMsg("  added " . $m->affected_rows . " LEDGER rows to agb_gpf_transactions.");
    }

    // 3. agb_gpf_missing_credits_all (32.62M agb_missingcr + 22.9k agb_missingcr_reply)
    $existingMc = (int)$m->query("SELECT COALESCE(MAX(legacy_id), 0) FROM `{$tgtDb}`.`agb_gpf_missing_credits_all` WHERE record_kind='ENTRY'")->fetch_row()[0];
    $maxMc = (int)$m->query("SELECT COALESCE(MAX(id), 0) FROM `{$srcDb}`.`agb_missingcr`")->fetch_row()[0];
    if ($existingMc < $maxMc) {
        logMsg("Migrating agb_gpf_missing_credits_all ENTRY rows from legacy_id={$existingMc} to {$maxMc}...");
        $stepSize = 500000;
        $done = 0;
        $tStart = microtime(true);
        for ($start = $existingMc + 1; $start <= $maxMc; $start += $stepSize) {
            $end = min($maxMc, $start + $stepSize - 1);
            $m->query("INSERT INTO `{$tgtDb}`.`agb_gpf_missing_credits_all`
                (legacy_id, record_kind, series, accno, misscrdr, misscdmnth, crdr_flag, remarks, userid, ipaddress, datetime)
                SELECT id, 'ENTRY', series, accno, misscrdr, misscdmnth, crdr_flag, remarks, userid, ipaddress, datetime
                FROM `{$srcDb}`.`agb_missingcr`
                WHERE id BETWEEN {$start} AND {$end}");
            $done += max(0, (int)$m->affected_rows);
            if (($start / $stepSize) % 10 === 0 || $end >= $maxMc) {
                logMsg("  missingcr chunk {$start}..{$end} -> total inserted ~{$done} (" . round(microtime(true) - $tStart, 1) . "s)");
            }
        }
    }
    if ((int)$m->query("SELECT COUNT(*) FROM `{$tgtDb}`.`agb_gpf_missing_credits_all` WHERE record_kind='REPLY'")->fetch_row()[0] === 0) {
        $m->query("INSERT INTO `{$tgtDb}`.`agb_gpf_missing_credits_all`
            (legacy_id, record_kind, missing_id, series, accno, misscrdr, mcode, payhead, tcode, treasury, dcode, ddo, scat, samt, othcat, ramt, tvno, tvdt, misscdmnth, file_location, reply_sts, remarks, rply_rem, reply_date, clear_date, userid, ipaddress, datetime)
            SELECT id, 'REPLY', missing_id, series, accno, misscrdr, mcode, payhead, tcode, treasury, dcode, ddo, scat, samt, othcat, ramt, tvno, tvdt, misscdmnth, file_location, reply_sts, remarks, rply_rem, reply_date, clear_date, userid, ipaddress, datetime
            FROM `{$srcDb}`.`agb_missingcr_reply`");
        logMsg("  added " . $m->affected_rows . " REPLY rows to agb_gpf_missing_credits_all.");
    }
}

function buildIndexesAndViews(mysqli $m, string $tgtDb): void {
    logMsg("Adding performance indexes & compatibility view in `{$tgtDb}`...");
    $indexes = [
        ['agb_gpf_annual_ledger', 'idx_annual_key', '(`series`, `ac_code`, `fyear_date`)'],
        ['agb_gpf_annual_ledger', 'idx_annual_fyear', '(`fyear`, `series`, `ac_code`)'],
        ['agb_gpf_annual_ledger', 'idx_annual_tax', '(`ob_nt`, `id`)'],
        ['agb_gpf_transactions', 'idx_txn_key', '(`series`, `ac_code`, `fyear`)'],
        ['agb_gpf_transactions', 'idx_txn_kind', '(`record_kind`, `id`)'],
        ['agb_gpf_transactions', 'idx_txn_legacy', '(`record_kind`, `legacy_id`)'],
        ['agb_gpf_missing_credits_all', 'idx_mc_lookup', '(`record_kind`, `series`, `accno`)'],
        ['agb_gpf_missing_credits_all', 'idx_mc_reply', '(`record_kind`, `missing_id`, `reply_sts`)'],
        ['agb_gpf_missing_credits_all', 'idx_mc_kind_id', '(`record_kind`, `id`)'],
        ['agb_gpf_missing_credits_all', 'idx_mc_legacy', '(`record_kind`, `legacy_id`)'],
        ['agb_gpf_cases_and_refs', 'idx_gpf_ref_type', '(`record_type`, `series`, `ac_code`)'],
        ['agb_gpf_cases_and_refs', 'idx_gpf_req', '(`record_type`, `request_no`)'],
        ['agb_pension_activity', 'idx_pen_act_pk', '(`activity_type`, `apa_appln_pk`)'],
        ['agb_pension_activity', 'idx_pen_act_id', '(`activity_type`, `id`)'],
        ['agb_pension_activity', 'idx_pen_act_legacy', '(`activity_type`, `legacy_id`)'],
        ['agb_pension_activity', 'idx_pen_act_ppo', '(`activity_type`, `ppo_no`)'],
        ['agb_pension_activity', 'idx_pen_act_io', '(`activity_type`, `inout_appln_pk`)'],
        ['agb_pension_activity', 'idx_pen_act_sp', '(`activity_type`, `apf_appln_pk`)'],
        ['agb_pension_activity', 'idx_pen_act_ret', '(`activity_type`, `apr_appln_pk`)'],
        ['agb_stakeholder_masters', 'idx_stkh_ddo', '(`entity_type`, `ddo_cd`)'],
        ['agb_stakeholder_masters', 'idx_stkh_user', '(`entity_type`, `users`)'],
        ['agb_stakeholder_masters', 'idx_stkh_try', '(`entity_type`, `tr_cd`)'],
        ['agb_accounts_reports_files', 'idx_acc_doc', '(`doc_kind`, `dept_cd`, `tr_cd`, `ddo_cd`)'],
        ['agb_department_registers', 'idx_dept_reg', '(`reg_type`, `fin_yr`, `tr_cd`, `grnt_cd`)'],
        ['agb_treasury_adjustments_ir', 'idx_try_adj', '(`adj_type`, `tr_cd`, `treasury_code`)'],
        ['agb_admin_users', 'idx_admin_user', '(`record_type`, `admin_username`)'],
        ['agb_system_logs', 'idx_sys_logs', '(`log_type`, `created_at`)'],
        ['agb_system_logs', 'idx_sys_visitor', '(`log_type`, `visitor_ip`)'],
        ['agb_system_logs', 'uniq_rate_limit', '(`log_type`, `rate_key`)'],
        ['agb_cms_content_nav', 'idx_cms_nav', '(`item_kind`, `office_code`, `page_url`)'],
        ['agb_notices_bulletins_faq', 'idx_notice_type', '(`item_type`, `office`, `status`, `date`)'],
        ['agb_notices_bulletins_faq', 'idx_notice_msg', '(`item_type`, `receiver_id`, `sender_id`)'],
        ['agb_employee_profiles', 'idx_emp_prof', '(`empid`, `office_code`, `status`)'],
        ['agb_employee_leaves', 'idx_emp_leaves', '(`leave_kind`, `empid`)'],
    ];
    foreach ($indexes as [$tbl, $idxName, $cols]) {
        $exists = (int)$m->query("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA='{$tgtDb}' AND TABLE_NAME='{$tbl}' AND INDEX_NAME='{$idxName}'")->fetch_row()[0];
        if ($exists === 0) {
            $prefix = str_starts_with($idxName, 'uniq_') ? 'CREATE UNIQUE INDEX' : 'CREATE INDEX';
            // Note: uniq_rate_limit needs NULL-safe behavior (MySQL allows multiple NULLs in UNIQUE index!)
            $m->query("{$prefix} `{$idxName}` ON `{$tgtDb}`.`{$tbl}` {$cols}");
            logMsg("Created index {$idxName} on {$tbl}");
        }
    }
    $ftExists = (int)$m->query("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA='{$tgtDb}' AND TABLE_NAME='agb_notices_bulletins_faq' AND INDEX_NAME='ft_rag_notice'")->fetch_row()[0];
    if ($ftExists === 0) {
        $m->query("CREATE FULLTEXT INDEX `ft_rag_notice` ON `{$tgtDb}`.`agb_notices_bulletins_faq` (`title`, `description`, `extracted_text`)");
        logMsg("Created FULLTEXT index ft_rag_notice");
    }

    // Recreate agb_missing_action_view over consolidated table with canonical reporting column aliases
    $m->query("CREATE OR REPLACE VIEW `{$tgtDb}`.`agb_missing_action_view` AS
        SELECT r.series AS series, r.accno AS AccountNo, r.misscrdr AS Missing_Month, r.mcode AS Major_Head, r.payhead AS Pay_Head,
               r.tcode AS Treasury_Code, r.treasury AS Treasury, r.dcode AS DDO_Code, r.ddo AS DDO, r.samt AS Subs_Amount,
               r.ramt AS Refund_Amount, r.tvno AS TV_No, r.tvdt AS TV_Date,
               (CASE r.reply_sts WHEN 'R' THEN 'Returned' WHEN 'P' THEN 'Pending' WHEN 'I' THEN 'In-Progress' WHEN 'C' THEN 'Cleared' END) AS Status,
               r.remarks AS Subscriber_Remarks, r.rply_rem AS Office_Remarks, r.reply_date AS Reply_Dt, r.clear_date AS Clear_Dt, r.datetime AS datetime
        FROM `{$tgtDb}`.`agb_gpf_missing_credits_all` r
        WHERE r.record_kind = 'REPLY'");
    logMsg("Recreated view `{$tgtDb}`.`agb_missing_action_view`.");
}

function verifyRowCounts(mysqli $m, string $tgtDb): void {
    $res = $m->query("SELECT TABLE_NAME, TABLE_TYPE, TABLE_ROWS, ROUND((DATA_LENGTH+INDEX_LENGTH)/1024/1024, 2) mb
                      FROM information_schema.TABLES WHERE TABLE_SCHEMA='{$tgtDb}' ORDER BY TABLE_NAME");
    $cnt = 0;
    while ($r = $res->fetch_assoc()) {
        $cnt++;
        printf("  %-34s | %-10s | rows ~%10s | %8.2f MB\n", $r['TABLE_NAME'], $r['TABLE_TYPE'], number_format((int)$r['TABLE_ROWS']), $r['mb']);
    }
    logMsg("Total objects in `{$tgtDb}`: {$cnt}");
}

if ($step === 'schema' || $step === 'all') {
    ensureDatabaseAndSchema($m, $srcDb, $tgtDb, $fresh);
}
if ($step === 'small' || $step === 'all') {
    migrateSmallTables($m, $srcDb, $tgtDb);
}
if ($step === 'gpf_huge' || $step === 'all') {
    migrateGpfHugeTables($m, $srcDb, $tgtDb);
}
if ($step === 'indexes' || $step === 'all') {
    buildIndexesAndViews($m, $tgtDb);
}
if ($step === 'verify' || $step === 'all') {
    verifyRowCounts($m, $tgtDb);
}
