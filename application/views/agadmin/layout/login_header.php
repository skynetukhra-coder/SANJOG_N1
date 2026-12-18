<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$adminIsDark = (isset($this->session) && $this->session->userdata('site_theme') == 'black');
$adminFontRaw = isset($this->session) ? strtolower((string) $this->session->userdata('set_font')) : '0';
$adminFontStep = ($adminFontRaw === 'increase' || $adminFontRaw === 'increse') ? 1 : (($adminFontRaw === 'decrease' || $adminFontRaw === 'decrese') ? -1 : (is_numeric($adminFontRaw) ? max(-3, min(3, (int)$adminFontRaw)) : 0));
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $adminIsDark ? 'dark' : 'light'; ?>" data-font-scale="<?php echo $adminFontStep; ?>" <?php if ($adminIsDark) echo 'class="theme-high-contrast"'; ?>>
<head>
<meta charset="utf-8">
<title>SANJOG 2.0 Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="referrer" content="origin">
<link rel="icon" href="<?php echo SITE_BASE_URL ?>assets/images/favicon.png" type="image/png" sizes="16x16">
<!-- Google Fonts: Inter & Outfit -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="<?php echo SITE_BASE_URL ?>assets/admin/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">

<link href="<?php echo SITE_BASE_URL ?>assets/admin/css/styles.css" rel="stylesheet" media="screen">
<link href="<?php echo SITE_BASE_URL ?>assets/admin/css/login_style.css" rel="stylesheet" media="screen">
<link rel="stylesheet" href="<?php echo SITE_BASE_URL ?>assets/css/font-awesome.css"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL ?>assets/css/design-tokens.css?v=5.0"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL ?>assets/css/modern_ui.css?v=5.5"/>
<?php if ($adminIsDark): ?>
<link id="high_contrast_theme_css" rel="stylesheet" href="<?php echo SITE_BASE_URL ?>assets/css/theme.css?v=5.1"/>
<?php endif; ?>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL ?>assets/css/sanjog_v2.css?v=2.9"/>
</head>
<body class="sanjog-admin-login-shell<?php if ($adminIsDark) echo ' theme-high-contrast black'; ?>">
<div class="login-container">
	