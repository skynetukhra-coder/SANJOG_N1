<?php
/**
 * SANJOG 2.0 - Backward Compatibility Shim
 * Redirects legacy /sus/admin/gpf/missreplyqry.php calls to the modernized agadmin/Gpf::missreplyqry controller.
 */
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Up 3 directories: sus/admin/gpf -> root
$uri = rtrim(dirname(dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])))), '/\\');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $host . $uri . '/admin/gpf/missreplyqry';
    header("HTTP/1.1 307 Temporary Redirect");
    header("Location: " . $target);
    exit;
} else {
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $host . $uri . '/admin/gpf/missingcract';
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: " . $target);
    exit;
}
