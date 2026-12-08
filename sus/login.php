<?php
/**
 * SANJOG 2.0 - Backward Compatibility Shim
 * Redirects legacy direct /sus/login.php requests to the modernized CodeIgniter subscriber login portal.
 */
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$uri = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
$target = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $host . $uri . '/subs/login';

header("HTTP/1.1 301 Moved Permanently");
header("Location: " . $target);
exit;
