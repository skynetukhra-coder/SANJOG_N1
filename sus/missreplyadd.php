<?php
/**
 * SANJOG 2.0 - Backward Compatibility Shim
 * Redirects legacy /sus/missreplyadd.php requests to the modernized CodeIgniter Subs::missreplyadd controller.
 */
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$uri = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Forward POST requests to the MVC route
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $host . $uri . '/subs/missreplyadd';
    header("HTTP/1.1 307 Temporary Redirect");
    header("Location: " . $target);
    exit;
} else {
    // Redirect GET requests to the subscriber missing credits dashboard
    $target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $host . $uri . '/subs/missing_debit_credit';
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: " . $target);
    exit;
}
