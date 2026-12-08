<?php
declare(strict_types=1);

if (!defined('BASEPATH')) {
    define('BASEPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR);
}
if (!defined('APPPATH')) {
    define('APPPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR);
}
if (!defined('FCPATH')) {
    define('FCPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}
if (!defined('DATE_FORMAT')) {
    define('DATE_FORMAT', 'd-m-Y');
}

date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/TestCaseBase.php';
require_once APPPATH . 'helpers/site_helper.php';
require_once APPPATH . 'helpers/ehrms_helper.php';
require_once APPPATH . 'helpers/admin_helper.php';
require_once APPPATH . 'services/PiiRedactor.php';
require_once APPPATH . 'services/RagSearchService.php';
require_once APPPATH . 'services/LlmGatewayService.php';
require_once APPPATH . 'services/TotpMfaService.php';
