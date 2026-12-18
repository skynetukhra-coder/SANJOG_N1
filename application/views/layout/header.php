<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$siteLangSession = strtolower((string) $this->session->userdata('site_lang'));
$siteLangCode = ($siteLangSession === 'hindi') ? 'hi' : (($siteLangSession === 'bengali') ? 'bn' : 'en');
$siteFontRaw = strtolower((string) $this->session->userdata('set_font'));
if ($siteFontRaw === 'increase' || $siteFontRaw === 'increse') {
	$siteFontStep = 1;
} elseif ($siteFontRaw === 'decrease' || $siteFontRaw === 'decrese') {
	$siteFontStep = -1;
} elseif (is_numeric($siteFontRaw)) {
	$siteFontStep = max(-3, min(3, (int) $siteFontRaw));
} else {
	$siteFontStep = 0;
}
?>
<!doctype html>
<html lang="<?php echo $siteLangCode; ?>" dir="ltr" data-theme="<?php echo ($this->session->userdata('site_theme') == 'black') ? 'dark' : 'light'; ?>" data-font-scale="<?php echo $siteFontStep; ?>" <?php if($this->session->userdata('site_theme') == 'black') echo 'class="theme-high-contrast"'; ?>>

<head>
<meta charset="utf-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="referrer" content="origin">
<link rel="icon" href="<?php echo SITE_BASE_URL ?>assets/images/favicon.png" type="image/png" sizes="16x16">
<title><?php echo $this->lang->line('site_title'); ?></title>
<!-- Google Fonts: Inter & Outfit -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<!-- Core & Vendor CSS -->
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/bootstrap.css"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/bootstrap-theme.css"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/font-awesome.css"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/jquery-ui.css" />
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/admin/vendors/datatables/css/jquery.dataTables.css" />
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/design-tokens.css?v=5.0"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/menu.css?v=4.2"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/treemenu.css?v=4.2">
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/blue.css?v=5.0"/>
<!-- Main Design System & Responsive CSS -->
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/style.css?v=4.3" />
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/modern_ui.css?v=5.4"/>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/responsive.css?v=4.5"/>
<?php
$activePortal = function_exists('sanjog_active_portal_session') ? sanjog_active_portal_session() : null;
$bodyClasses = array();
if ($this->session->userdata('site_theme') == 'black') {
	$bodyClasses[] = 'theme-high-contrast';
}
if ($activePortal !== null) {
	$bodyClasses[] = 'sanjog-authenticated-shell';
	$bodyClasses[] = 'portal-' . preg_replace('/[^a-z0-9_-]/i', '', (string)$activePortal['prefix']);
}
?>
<link rel="stylesheet" href="<?php echo SITE_BASE_URL?>assets/css/sanjog_v2.css?v=2.9"/>
<?php
if(($this->session->userdata('site_theme') && $this->session->userdata('site_theme') == 'black')){
	echo '<link id="high_contrast_theme_css" rel="stylesheet" href="'.SITE_BASE_URL.'assets/css/theme.css?v=5.1">';
}
?>

<script>
var BASEPATH = '<?php echo SITE_BASE_URL?>';
</script>
<script type="text/javascript" src="<?php echo SITE_BASE_URL?>assets/js/jquery.min.js"></script>

</head>
<body <?php if (!empty($bodyClasses)) echo 'class="' . html_escape(implode(' ', $bodyClasses)) . '"'; ?>>
<a href="#main-content" class="skip-link"><?php echo $this->lang->line('skip_to_main'); ?></a>
<div class="wrapper" id="wrapper">
<header>

   <div class="header-top medium">
	<div class="container">
		<div class="header-top-flex">
			<div class="header-top-left-nav">
				<?php if ($activePortal !== null): ?>
				<div class="auth-header-session-summary">
					<span class="auth-role-pill"><i class="fa fa-shield" aria-hidden="true"></i> <?php echo html_escape($activePortal['role']); ?></span>
					<span class="auth-user-label"><?php echo html_escape($activePortal['name']); ?></span>
				</div>
				<?php else: ?>
				<ul class="quick-service-links">
					<li><a href="https://cag.gov.in" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" aria-hidden="true"></i> <?php echo $this->lang->line('cag'); ?></a></li>
					<li><a href="https://cag.eoffice.gov.in" target="_blank" rel="noopener noreferrer"><i class="fa fa-desktop" aria-hidden="true"></i> <?php echo $this->lang->line('e_office'); ?></a></li>
					<li><a href="https://email.gov.in" target="_blank" rel="noopener noreferrer"><i class="fa fa-envelope-o" aria-hidden="true"></i> <?php echo $this->lang->line('mail_srvr'); ?></a></li>
					<li><a href="https://saccess.nic.in/" target="_blank" rel="noopener noreferrer"><i class="fa fa-shield" aria-hidden="true"></i> <?php echo $this->lang->line('vpn'); ?></a></li>
					<li><a href="https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx" target="_blank" rel="noopener noreferrer"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $this->lang->line('pfms'); ?></a></li>
					<li><a href="<?php echo base_url('emp/login_page'); ?>"><i class="fa fa-user" aria-hidden="true"></i> <?php echo $this->lang->line('employee'); ?></a></li>
					<li><a href="<?php echo base_url('admin'); ?>" class="admin-login-pill"><i class="fa fa-lock" aria-hidden="true"></i> <?php echo $this->lang->line('login'); ?></a></li>
				</ul>
				<?php endif; ?>
			</div>
			<div class="header-top-right-tools">
				<a class="screen-reader-pill" href="<?php echo SITE_BASE_URL; ?>home/screen_reader_access" title="Screen Reader Access">
					<i class="fa fa-eye" aria-hidden="true"></i> <span><?php echo $this->lang->line('screen_reader'); ?></span>
				</a>
				<div class="theme-switch-box">
					<span class="theme-text"><?php echo $this->lang->line('select_theme'); ?></span>
					<button type="button" class="colorbox blue <?php if($this->session->userdata('site_theme') != 'black') echo 'active'; ?>" onclick="selectTheam('blue')" title="Light Mode" aria-label="Standard Light Theme"></button>
					<button type="button" class="colorbox black <?php if($this->session->userdata('site_theme') == 'black') echo 'active'; ?>" onclick="selectTheam('black')" title="Slate Grey Dark Mode" aria-label="Dark Grey Theme"></button>
				</div>
				<ul class="font-controls" aria-label="Font Resizer">
					<li data-font-btn="lg" class="<?php echo $siteFontStep > 0 ? 'active' : ''; echo $siteFontStep >= 3 ? ' is-at-limit' : ''; ?>"><a href="javascript:void(0)" onclick="increseFont(); return false;" title="Increase Font (up to +3)">A+</a></li>
					<li data-font-btn="md" class="<?php echo $siteFontStep === 0 ? 'active' : ''; ?>"><a href="javascript:void(0)" onclick="defaultFont(); return false;" title="Reset Default Font">A</a></li>
					<li data-font-btn="sm" class="<?php echo $siteFontStep < 0 ? 'active' : ''; echo $siteFontStep <= -3 ? ' is-at-limit' : ''; ?>"><a href="javascript:void(0)" onclick="decreseFont(); return false;" title="Decrease Font (down to -3)">A-</a></li>
					<li class="font-step-badge" id="fontStepBadge" style="<?php echo $siteFontStep !== 0 ? '' : 'display:none;'; ?>" aria-live="polite"><?php echo ($siteFontStep > 0 ? '+' : '') . $siteFontStep; ?></li>
				</ul>
				<div class="lang-selector-wrap">
					<i class="fa fa-globe lang-globe-icon" aria-hidden="true"></i>
					<select class="lang-selector" onchange="change_site_lang(this.value)" aria-label="Select Language">
						<option value="english" <?php if($this->session->userdata('site_lang') == 'english') echo 'selected="selected"'; ?> >English</option>
						<option value="hindi" <?php if($this->session->userdata('site_lang') == 'hindi') echo 'selected="selected"'; ?> >हिंदी</option>
						<option value="bengali" <?php if($this->session->userdata('site_lang') == 'bengali') echo 'selected="selected"'; ?> >বাংলা</option>
					</select>
				</div>
				<!-- In-App Notification Center Widget -->
				<div class="notification-dropdown-wrapper" id="notificationDropdownWrapper">
					<button type="button" class="notification-bell-btn" id="notificationBellBtn" title="Portal Notifications" aria-label="Portal Notifications" aria-expanded="false">
						<i class="fa fa-bell" aria-hidden="true"></i>
						<span class="notification-badge" id="notificationBadge" style="display:none;">0</span>
					</button>
					<div class="notification-popover-box" id="notificationPopoverBox" role="dialog" aria-label="<?php echo $this->lang->line('notif_title') ?: 'Notification Updates'; ?>" style="display:none;">
						<div class="notification-popover-header">
							<h5><i class="fa fa-bell text-warning"></i> <?php echo $this->lang->line('notif_title') ?: 'Notifications'; ?></h5>
							<span class="notification-header-count" id="notificationHeaderCount"><?php echo $this->lang->line('notif_recent') ?: 'Recent'; ?></span>
						</div>
						<div class="notification-popover-list" id="notificationPopoverList">
							<div class="notification-loading" style="padding:15px; text-align:center; color:#64748B;"><i class="fa fa-spinner fa-spin"></i> <?php echo $this->lang->line('notif_loading') ?: 'Loading notices...'; ?></div>
						</div>
						<div class="notification-popover-footer">
							<a href="<?php echo base_url('news'); ?>"><?php echo $this->lang->line('notif_view_all') ?: 'View All Notices'; ?> &raquo;</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
  </div>

  <div class="header-bottom medium1">
    <div class="container">
		<div class="header-brand-flex">
			<div class="brand-emblem-left flag">
				<a href="https://www.india.gov.in/" target="_blank" rel="noopener noreferrer" title="National Portal of India">
					<img src="<?php echo SITE_BASE_URL?>assets/images/logo1.png" alt="National Emblem of India" class="emblem-img" />
				</a>
			</div>
			<div class="brand-titles-center">
				<h1 class="brand-main-title"><?php echo $this->lang->line('main_title'); ?></h1>
				<p class="brand-sub-title"><?php echo $this->lang->line('iaad'); ?></p>
				<span class="brand-dept-tag"><?php echo html_escape($this->lang->line('iaad_cag_sub') ?: 'Comptroller and Auditor General of India • Govt. of India'); ?></span>
			</div>
			<div class="brand-logo-right">
				<a href="https://cag.gov.in/" target="_blank" rel="noopener noreferrer" title="Comptroller and Auditor General of India">
					<img src="<?php echo SITE_BASE_URL?>assets/images/logo2.png" alt="CAG of India Logo" class="cag-logo-img" />
				</a>
			</div>
		</div>
		<?php if ($activePortal === null): ?>
		<div class="mobile-menu-bar">
			<a class="toggleMenu" href="javascript:void(0)" aria-label="Toggle Navigation Menu">
				<i class="fa fa-bars" aria-hidden="true"></i> <span><?php echo $this->lang->line('menu'); ?></span>
			</a>
		</div>
		<?php endif; ?>
	</div>
  </div>
<?php if ($activePortal !== null): ?>
  <div class="auth-workspace-bar" role="navigation" aria-label="Authenticated Portal Workspace">
    <div class="auth-workspace-inner">
      <div class="auth-workspace-left">
        <a href="<?php echo html_escape($activePortal['dashboard_url']); ?>" class="auth-ws-btn auth-ws-btn--primary">
          <i class="fa fa-th-large" aria-hidden="true"></i> My Dashboard
        </a>
        <?php if (!empty($activePortal['profile_url'])): ?>
        <a href="<?php echo html_escape($activePortal['profile_url']); ?>" class="auth-ws-btn">
          <i class="fa fa-user" aria-hidden="true"></i> Profile
        </a>
        <?php endif; ?>
      </div>
      <div class="auth-workspace-center hidden-xs">
        <span class="auth-workspace-office"><i class="fa fa-shield" aria-hidden="true"></i> <?php echo html_escape($activePortal['role']); ?> &mdash; Authenticated Workspace</span>
      </div>
      <div class="auth-workspace-right">
        <a href="<?php echo html_escape($activePortal['logout_url']); ?>" class="auth-ws-btn auth-ws-btn--logout">
          <i class="fa fa-sign-out" aria-hidden="true"></i> Sign Out
        </a>
      </div>
    </div>
  </div>
<?php else: ?>
<?php
$seg1 = $this->uri->segment(1);
?>
  <div class="menupart charcoal" role="navigation" aria-label="Main Navigation">
    <nav>
     <ul class="navi">
		<li class="<?php echo (empty($seg1) || $seg1 == 'home') ? 'active' : ''; ?>">
			<a class="parent" href="<?php echo base_url(); ?>"><i class="fa fa-home" aria-hidden="true"></i> <?php echo $this->lang->line('home'); ?></a>
		</li>
		
		<!-- 1. About Us Menu (Multi-tier Cascading Flyouts matching Official Portal cag.gov.in/ae) -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-university" aria-hidden="true"></i> <?php echo $this->lang->line('menu_about_us') ?: 'About us'; ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-building-o nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_the_office') ?: 'The Office'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/our-vision"><i class="fa fa-compass nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_vision_mission') ?: 'Vision, Mission &amp; Core Values'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/the-office-history"><i class="fa fa-history nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_history') ?: 'History'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/mandate"><i class="fa fa-gavel nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_mandate') ?: 'Mandate'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/citizens-charter"><i class="fa fa-list-alt nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_citizens_charter') ?: 'Citizens Charter'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/organisation_chart"><i class="fa fa-sitemap nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_org_chart') ?: 'Organisation Chart'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/accountant-general"><i class="fa fa-user nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_ag_profile') ?: 'Profile of Accountant General'; ?></span></a></li>
						<li class="has-flyout">
							<a class="parent" href="javascript:void(0)">
								<i class="fa fa-users nav-menu-icon" aria-hidden="true"></i>
								<span><?php echo $this->lang->line('nav_group_officers') ?: 'Profile of Group Officers'; ?></span>
								<i class="fa fa-angle-right sub-indicator"></i>
							</a>
							<ul>
								<li><a href="<?php echo AGAE_BASE_URL; ?>page/deputy-accountant-general-admin"><i class="fa fa-user nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dag_admin') ?: 'DAG (Admin)'; ?></span></a></li>
								<li><a href="<?php echo AGAE_BASE_URL; ?>page/deputy-accountant-general-accounts"><i class="fa fa-calculator nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dag_accounts') ?: 'DAG (A/cs &amp; VLC)'; ?></span></a></li>
								<li><a href="<?php echo AGAE_BASE_URL; ?>page/deputy-accountant-general-fund"><i class="fa fa-line-chart nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dag_fund') ?: 'DAG (Fund)'; ?></span></a></li>
								<li><a href="<?php echo AGAE_BASE_URL; ?>page/deputy-accountant-general-pension"><i class="fa fa-file-text-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dag_pension') ?: 'DAG (Pension)'; ?></span></a></li>
								<li><a href="<?php echo AGAE_BASE_URL; ?>page/welfare-officer"><i class="fa fa-heart nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_welfare_officer') ?: 'Welfare Officer'; ?></span></a></li>
							</ul>
						</li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-branch-officers"><i class="fa fa-user nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_branch_officers') ?: 'Branch Officers'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-cogs nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_functions') ?: 'Functions'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/admin-introduction"><i class="fa fa-building nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_administration') ?: 'Administration'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/account-introduction"><i class="fa fa-book nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_accounts_vlc') ?: 'Accounts &amp; VLC'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-introduction"><i class="fa fa-calculator nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_fund_gpf') ?: 'Fund (GPF)'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-introduction"><i class="fa fa-file-text-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_sub') ?: 'Pension'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/training-introduction"><i class="fa fa-graduation-cap nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_training') ?: 'Training'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/press-release"><i class="fa fa-newspaper-o nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_newsletters') ?: 'News letters'; ?></span></a></li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/archive"><i class="fa fa-archive nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_archives') ?: 'Archives'; ?></span></a></li>
			</ul>
		</li>

		<!-- 2. State Account (Multi-tier Cascading Flyouts matching Image 2 & 6) -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-book" aria-hidden="true"></i> <?php echo $this->lang->line('nav_state_accounts') ?: 'State Account'; ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-sitemap nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_accounting_system') ?: 'Accounting System'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/account-introduction"><i class="fa fa-info-circle nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_intro') ?: 'Introduction'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/account-sections"><i class="fa fa-folder-open-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_accounts_sections') ?: 'Accounts Sections'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/structure-of-accounts"><i class="fa fa-th-list nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_structure_accounts') ?: 'Structure of Accounts'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/treasury-inspection-function"><i class="fa fa-check-square-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_treasury_inspection_func') ?: 'Treasury Inspection Functions'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-divisions"><i class="fa fa-tree nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_forest_divisions') ?: 'List of Forest Divisions with Code'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/treasury-inspection-programme"><i class="fa fa-road nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pw_divisions') ?: 'List of Public Works Divisions with Code'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/treasury-accounts-status"><i class="fa fa-university nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_treasuries_pao') ?: 'List of Treasuries / PAO with Code'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/reconciliation-status"><i class="fa fa-cubes nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_other_acct_func') ?: 'Other Accounting Functions'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-file-text-o nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_annual_accounts') ?: 'Annual Accounts'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-money nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_finance_accounts') ?: 'Finance Accounts'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-balance-scale nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_appropriation_accounts') ?: 'Appropriation Accounts'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-pie-chart nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_accounts_glance') ?: 'Accounts at a Glance'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-calendar nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_monthly_accounts') ?: 'Monthly Accounts'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-table nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_monthly_civil_accounts') ?: 'Monthly Civil Accounts'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-line-chart nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_monthly_key_indicators') ?: 'Monthly Key Indicators'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-bar-chart nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_reviews_reports') ?: 'Reviews / Reports'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/treasury-inspection"><i class="fa fa-file-text-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_treasury_inspection_reports') ?: 'Treasury Inspection Reports'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/voucher-level-computerization"><i class="fa fa-desktop nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_vlc_overview') ?: 'VLC System Overview'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-credit-card nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_loan_account') ?: 'Loan Account'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/reconciliation-status"><i class="fa fa-university nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_state_loan_accounts') ?: 'State Loan Accounts'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/reconciliation-status"><i class="fa fa-refresh nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_broadsheets_reconciliation') ?: 'Broadsheets &amp; Reconciliations'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/annual-accounts-and-reports"><i class="fa fa-leaf nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_nra') ?: 'Natural Resource Accounting'; ?></span></a></li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-forms"><i class="fa fa-download nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_download_forms') ?: 'Download Forms'; ?></span></a></li>
			</ul>
		</li>

		<!-- 3. GPF (Fund Wing - Image 3) -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-calculator" aria-hidden="true"></i> <?php echo $this->lang->line('nav_gpf_menu') ?: 'GPF'; ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-info-circle nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_about_gpf') ?: 'About GPF'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-introduction"><i class="fa fa-bookmark-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_gpf_intro') ?: 'Introduction &amp; Overview'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-subscription"><i class="fa fa-check-circle-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_gpf_subscription') ?: 'Subscription &amp; Eligibility'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-nomination"><i class="fa fa-users nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_gpf_nomination') ?: 'Nomination Guidelines'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-sections"><i class="fa fa-folder-open-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_gpf_sections') ?: 'Fund Sections'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-gavel nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_rules_provisions') ?: 'Rules &amp; Provisions'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-advance"><i class="fa fa-exchange nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_temp_advances') ?: 'Temporary Advances'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-withdrawal"><i class="fa fa-money nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_non_refundable_withdrawals') ?: 'Non-Refundable Withdrawals'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/final-payment"><i class="fa fa-flag-checkered nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_final_payment_procedure') ?: 'Final Payment Procedure'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/fund-missing-credit-and-missing-debits"><i class="fa fa-search-plus nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_missing_credits_debits') ?: 'Missing Credits / Debits'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>rates_of_interest"><i class="fa fa-percent nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_rates_of_interest') ?: 'Rates of Interest'; ?></span></a></li>
				<li><a href="<?php echo base_url('subs/login'); ?>"><i class="fa fa-sign-in nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_gpf_sub_login') ?: 'GPF Subscriber Portal Login'; ?></span></a></li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-forms"><i class="fa fa-download nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_download_gpf_forms') ?: 'Download GPF Forms'; ?></span></a></li>
			</ul>
		</li>

		<!-- 4. Pension Wing - Image 2 -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-file-text-o" aria-hidden="true"></i> <?php echo $this->lang->line('pension') ?: 'Pension'; ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-info-circle nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_about_pension') ?: 'About Pension'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-introduction"><i class="fa fa-bookmark-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_overview') ?: 'Pension Overview'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-sections"><i class="fa fa-folder-open-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_sections') ?: 'Pension Sections'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/authorities-concerned-with-pension-processing"><i class="fa fa-building-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_processing_authorities') ?: 'Processing Authorities'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-peripatetic-party"><i class="fa fa-users nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_ppp') ?: 'Pension Peripatetic Party'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-list-ol nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_pension_procedures') ?: 'Pension Procedures'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/documents-for-pension-processing"><i class="fa fa-file-text-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_documents') ?: 'Documents for Pension Processing'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-facilitation-cell"><i class="fa fa-life-ring nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pension_cell') ?: 'Pension Facilitation Cell'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/pension-dearness-of-states"><i class="fa fa-line-chart nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dearness_relief') ?: 'Dearness Relief (State DA Rates)'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo base_url('pension/login'); ?>"><i class="fa fa-search nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_track_pension_status') ?: 'Track Pension Status (Sanction / PPO)'; ?></span></a></li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-forms"><i class="fa fa-download nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_download_pension_forms') ?: 'Download Pension Forms'; ?></span></a></li>
			</ul>
		</li>

		<!-- 5. Online Services (Single Dropdown Portal Hub - Image 4) -->
		<li class="<?php echo in_array($seg1, ['subs', 'pension', 'emp', 'emp_dacadre', 'ddo', 'treasury', 'admin', 'agadmin']) ? 'active' : ''; ?>">
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-th-large" aria-hidden="true"></i> <?php echo $this->lang->line('online_services') ?: 'Online Services'; ?> <i class="fa fa-caret-down"></i>
			</a>
			<ul>
				<li><a href="<?php echo base_url('subs/login'); ?>"><i class="fa fa-calculator nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('subscriber_portal') ?: 'GPF Subscriber'; ?></span></a></li>
				<li><a href="<?php echo base_url('pension/login'); ?>"><i class="fa fa-file-text-o nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('pension_portal') ?: 'Pension Portal'; ?></span></a></li>
				<li><a href="<?php echo base_url('ddo/login'); ?>"><i class="fa fa-university nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('ddo_portal') ?: 'DDO Portal'; ?></span></a></li>
				<li><a href="<?php echo base_url('treasury/login'); ?>"><i class="fa fa-shield nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('treasury_portal') ?: 'Treasury Portal'; ?></span></a></li>
				<li><a href="<?php echo base_url('admin'); ?>"><i class="fa fa-lock nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('admin_portal') ?: 'Admin Portal'; ?></span></a></li>
			</ul>
		</li>

		<!-- 6. Employee Corner - Image 5 -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-user" aria-hidden="true"></i> <?php echo $this->lang->line('nav_employee_corner') ?: 'Employee Corner'; ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li><a href="<?php echo base_url('emp/login_page'); ?>"><i class="fa fa-sign-in nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('home_employee_login') ?: 'Employee Login'; ?></span></a></li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-sitemap nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_cadre_admin') ?: 'Cadre Administration (DA Cadre)'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/divisional-accountant-introduction"><i class="fa fa-info-circle nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_intro_da_cadre') ?: 'Introduction to DA Cadre'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-divisions"><i class="fa fa-list-alt nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_pw_forest_divisions') ?: 'List of Public Works &amp; Forest Divisions'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>circular_office_order"><i class="fa fa-file-text-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_circulars_seniority') ?: 'Circulars &amp; Seniority Orders'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-graduation-cap nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_training_exams') ?: 'Training &amp; Examinations'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/in-house-annual-training-programme"><i class="fa fa-calendar-check-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_inhouse_training') ?: 'In-House Annual Training'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/training-for-da-cadre"><i class="fa fa-users nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_da_training') ?: 'Training for DA Cadre'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/exam-application"><i class="fa fa-pencil-square-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_dept_exams') ?: 'Departmental Examinations'; ?></span></a></li>
					</ul>
				</li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-download nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_download_forms') ?: 'Download Forms'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo base_url('emp/form-16'); ?>"><i class="fa fa-file-pdf-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_form16') ?: 'Form-16 Access'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/list-of-forms"><i class="fa fa-folder-open-o nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_forms_repo') ?: 'Office Forms Repository'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/working-hours"><i class="fa fa-clock-o nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_working_hours') ?: 'Working Hours &amp; Holidays'; ?></span></a></li>
			</ul>
		</li>

		<!-- 7. Contact Us -->
		<li>
			<a class="parent" href="javascript:void(0)">
				<i class="fa fa-envelope" aria-hidden="true"></i> <?php echo $this->lang->line('contact_us'); ?> <i class="fa fa-angle-down"></i>
			</a>
			<ul>
				<li><a href="<?php echo AGAE_BASE_URL; ?>page/agae-contact-us"><i class="fa fa-map-marker nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_office_address') ?: 'Office Address &amp; EPABX'; ?></span></a></li>
				<li><a href="<?php echo AGAE_BASE_URL; ?>tender_notice"><i class="fa fa-bullhorn nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_tenders') ?: 'Tender Notices &amp; Quotations'; ?></span></a></li>
				<li class="has-flyout">
					<a class="parent" href="javascript:void(0)">
						<i class="fa fa-balance-scale nav-menu-icon" aria-hidden="true"></i>
						<span><?php echo $this->lang->line('nav_rti') ?: 'Right to Information (RTI)'; ?></span>
						<i class="fa fa-angle-right sub-indicator"></i>
					</a>
					<ul>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/right-to-information"><i class="fa fa-list-alt nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_rti_act') ?: 'RTI Act 2005 &amp; PIO Details'; ?></span></a></li>
						<li><a href="<?php echo AGAE_BASE_URL; ?>page/right-to-information"><i class="fa fa-bullseye nav-menu-icon"></i> <span><?php echo $this->lang->line('nav_proactive_rti') ?: 'Proactive Disclosure Under RTI'; ?></span></a></li>
					</ul>
				</li>
				<li><a href="<?php echo base_url('feedback'); ?>"><i class="fa fa-commenting-o nav-menu-icon" aria-hidden="true"></i> <span><?php echo $this->lang->line('nav_feedback') ?: 'Feedback &amp; Grievance'; ?></span></a></li>
			</ul>
		</li>

		<!-- 8. CAG-ICS Portal Link -->
		<li>
			<a href="https://cag.gov.in" target="_blank" rel="noopener noreferrer">
				CAG-ICS <i class="fa fa-external-link" style="font-size:10px; opacity:0.8; margin-left:3px;"></i>
			</a>
		</li>
      </ul>
    </nav>
	<div style="clear:both"></div>
  </div>
  <!-- Sub-navbar Announcement Ticker Ribbon (Faithful to Image 2) -->
  <div class="subnav-ticker-bar">
    <div class="container">
      <div class="subnav-ticker-flex">
        <span class="subnav-ticker-tag"><i class="fa fa-bullhorn text-warning" aria-hidden="true"></i> <?php echo $this->lang->line('ticker_latest_news') ?: 'Latest News:'; ?></span>
        <div class="subnav-ticker-marquee">
          <?php
          $tickerText = $this->lang->line('ticker_headline_text') ?: 'CAG - ICSSR Research Article Competition • Online Pension Verification & PPO Dispatch Status • Annual GPF Statements Available';
          if (!empty($whats_new) && is_array($whats_new)) {
              $titles = array();
              $langId = isset($language_id) ? (int)$language_id : 1;
              foreach (array_slice($whats_new, 0, 3) as $wnItem) {
                  $t = ($langId === 2 && !empty($wnItem['title_hindi'])) ? $wnItem['title_hindi']
                      : (($langId === 3 && !empty($wnItem['title_bengali'])) ? $wnItem['title_bengali'] : ($wnItem['title'] ?? ''));
                  $t = trim(strip_tags((string)$t));
                  if ($t !== '') {
                      $titles[] = $t;
                  }
              }
              if (!empty($titles)) {
                  $tickerText = implode(' • ', $titles);
              }
          }
          ?>
          <a href="<?php echo AGAE_BASE_URL; ?>circular_office_order" class="subnav-ticker-link">
            <?php echo html_escape($tickerText); ?>
          </a>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
</header>

<main id="main-content" class="bodysec main-content" role="main">
<div class="container">
