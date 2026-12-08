<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set("Asia/Kolkata");
$config['base_url'] = SITE_BASE_URL;

$config['index_page'] = '';
$config['uri_protocol'] = 'AUTO';
$config['url_suffix'] = '';
$config['language'] = 'english';
$config['charset'] = 'UTF-8';

$config['enable_hooks'] = TRUE;
$config['subclass_prefix'] = 'MY_';

$config['composer_autoload'] = FCPATH . 'vendor/autoload.php';

$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';

$config['enable_query_strings'] = FALSE;
$config['controller_trigger'] = 'c';
$config['function_trigger'] = 'm';
$config['directory_trigger'] = 'd';

$config['allow_get_array'] = TRUE;

$config['log_threshold'] = 1;
$config['log_path'] = '';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['log_date_format'] = 'Y-m-d H:i:s';

$config['error_views_path'] = '';
$config['cache_path'] = '';
$config['cache_query_string'] = FALSE;

$appKey = getenv('APP_KEY') ?: getenv('ENCRYPTION_KEY');
if (empty($appKey)) {
	if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
		header('HTTP/1.1 503 Service Unavailable', TRUE, 503);
		exit('Application encryption key is not configured.');
	}
	// Non-production ephemeral fallback derived only when APP_KEY is absent locally
	$appKey = hash('sha256', __FILE__ . php_uname('n'));
}
$config['encryption_key'] = $appKey;

// SESSION SECURITY (Hybrid Redis / Database Architecture)
if (getenv('REDIS_ENABLED') === 'true') {
    $config['sess_driver'] = 'redis';
    $config['sess_save_path'] = 'tcp://' . (getenv('REDIS_HOST') ?: '127.0.0.1') . ':' . (getenv('REDIS_PORT') ?: 6379);
} else {
    $config['sess_driver'] = 'database';
    $config['sess_save_path'] = 'agb_sessions';       // DB table fallback
}
$config['sess_cookie_name'] = 'aegwbsess';        // Renamed to avoid CSRF collision
$config['sess_expiration'] = 1800;                // 30 minutes
$config['sess_match_ip'] = FALSE;                 // Optional: Set TRUE if you want IP match
$config['sess_time_to_update'] = 300;             // ID regen every 5 min
$config['sess_regenerate_destroy'] = TRUE;        // Destroy old session on ID change

// COOKIE SECURITY
$httpHostOnly = isset($_SERVER['HTTP_HOST']) ? strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'])) : '';
$config['cookie_prefix']    = 'agwb_';
$config['cookie_domain']    = ($httpHostOnly === 'agwb.cag.gov.in' || substr($httpHostOnly, -11) === '.cag.gov.in') ? 'agwb.cag.gov.in' : '';
$config['cookie_path']      = '/';
$config['cookie_secure']    = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');               // Only send over HTTPS
$config['cookie_httponly']  = TRUE;               // JS cannot access
$config['cookie_samesite']  = 'Lax';              // CSRF protection with smooth navigation

// CSRF PROTECTION
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'aegwbtk';
$config['csrf_cookie_name'] = 'aegwbcsrf';         // Renamed from session cookie
$config['csrf_expire'] = 1800;                     // 30 min
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = array(
	'digilocker_api(/.*)?',
	'api(/.*)?',
	'auth/meripehchan(/.*)?'
);

// OUTPUT
$config['compress_output'] = FALSE;
$config['time_reference'] = 'local';
$config['rewrite_short_tags'] = FALSE;

$config['proxy_ips'] = getenv('TRUSTED_PROXIES') ?: '';