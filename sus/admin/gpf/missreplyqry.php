<?php
/**
 * SANJOG 2.0 - Backward Compatibility Shim
 * Redirects legacy /sus/admin/gpf/missreplyqry.php calls to the modernized agadmin/Gpf::missreplyqry controller.
 */
$allowedHosts = array_values(array_unique(array_filter(array_merge(
    array('localhost', '127.0.0.1', 'agwb.cag.gov.in'),
    array_map('strtolower', array_map('trim', explode(',', (string)(getenv('APP_ALLOWED_HOSTS') ?: ''))))
))));
$rawHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? 'localhost')));
$hostOnly = preg_replace('/:\d+$/', '', $rawHost);
$safeHost = in_array($hostOnly, $allowedHosts, true) ? $rawHost : 'localhost';
$uri = rtrim(dirname(dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])))), '/\\');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $safeHost . $uri . '/admin/gpf/missreplyqry';
    header("HTTP/1.1 307 Temporary Redirect");
    header("Location: " . $target);
    exit;
} else {
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $safeHost . $uri . '/admin/gpf/missingcract';
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: " . $target);
    exit;
}
