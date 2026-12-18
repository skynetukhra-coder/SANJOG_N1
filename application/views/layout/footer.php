
</div>
</main>
<footer class="footer-top">
<div class="container">
	<div class="footer-grid-modern">
		<!-- Column 1: Institutional Authority & Office Addresses -->
		<div class="footer-brand-col">
			<h4>O/o Principal Accountant General (A&amp;E), West Bengal</h4>
			<p>
				Indian Audit and Accounts Department (IA&amp;AD), Comptroller and Auditor General of India. Delivering accountable, transparent, and digital public governance.
			</p>
			
			<div class="footer-office-addresses">
				<div><i class="fa fa-map-marker" aria-hidden="true"></i> <strong>A&amp;E:</strong> <?php echo $this->lang->line('ftr_ae_info'); ?></div>
				<div><i class="fa fa-map-marker" aria-hidden="true"></i> <strong>Audit-I:</strong> <?php echo $this->lang->line('ftr_gssa_info'); ?></div>
				<div><i class="fa fa-map-marker" aria-hidden="true"></i> <strong>Audit-II:</strong> <?php echo $this->lang->line('ftr_ersa_info'); ?></div>
			</div>

			<div class="footer-ext-links">
				<a href="https://cag.gov.in/" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" aria-hidden="true"></i> <?php echo $this->lang->line('footer_cag_portal') ?: 'CAG India Portal'; ?></a>
				<span>&bull;</span>
				<a href="https://india.gov.in/" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link" aria-hidden="true"></i> <?php echo $this->lang->line('footer_national_portal') ?: 'National Portal'; ?></a>
			</div>
		</div>

		<!-- Column 2: Core Portals -->
		<div class="footer-nav-col">
			<h5><?php echo $this->lang->line('footer_core_portals') ?: 'Core Portals'; ?></h5>
			<ul class="footer-nav-list">
				<li><a href="<?php echo base_url('emp/login_page'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('footer_emp_portal') ?: 'Employee Portal'; ?></a></li>
				<li><a href="<?php echo base_url('pension/login'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('footer_pension_tracking') ?: 'Pension Tracking'; ?></a></li>
				<li><a href="<?php echo base_url('subs/login'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('footer_gpf_subs') ?: 'GPF Subscribers'; ?></a></li>
				<li><a href="<?php echo base_url('ddo/login'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('footer_ddo_treasury') ?: 'DDO &amp; Treasury'; ?></a></li>
				<li><a href="<?php echo base_url('admin'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('footer_admin_gateway') ?: 'Admin Gateway'; ?></a></li>
			</ul>
		</div>

		<!-- Column 3: Legal & Regulatory Policies -->
		<div class="footer-nav-col">
			<h5><?php echo $this->lang->line('footer_legal_policy') ?: 'Legal &amp; Policy'; ?></h5>
			<ul class="footer-nav-list">
				<li><a href="<?php echo base_url('content/terms-condition'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('terms_condition'); ?></a></li>
				<li><a href="<?php echo base_url('content/accessibility-statement'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('accessibility_statement'); ?></a></li>
				<li><a href="<?php echo base_url('content/privacy-policy'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('privacy_policy'); ?></a></li>
				<li><a href="<?php echo base_url('content/copyright-policy'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('copyright_policy'); ?></a></li>
				<li><a href="<?php echo base_url('content/hyperlink-policy'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('hyperlink_policy'); ?></a></li>
				<li><a href="<?php echo base_url('content/help'); ?>"><i class="fa fa-angle-right"></i> <?php echo $this->lang->line('help'); ?></a></li>
			</ul>
		</div>

		<!-- Column 4: Standards & Verification -->
		<div class="footer-nav-col">
			<h5><?php echo $this->lang->line('footer_standards_assist') ?: 'Standards &amp; Assistance'; ?></h5>
			<ul class="footer-nav-list">
				<li><a href="<?php echo base_url('home/screen_reader_access'); ?>"><i class="fa fa-universal-access"></i> <?php echo $this->lang->line('footer_screen_reader') ?: 'Screen Reader Access'; ?></a></li>
				<li><a href="<?php echo base_url('sitemap'); ?>"><i class="fa fa-sitemap"></i> <?php echo $this->lang->line('sitemap'); ?></a></li>
				<li><a href="mailto:sao1admn.wbl.ae@cag.gov.in"><i class="fa fa-envelope"></i> <?php echo $this->lang->line('footer_helpdesk_contact') ?: 'Helpdesk Contact'; ?></a></li>
			</ul>
			<div class="footer-security-pill">
				<i class="fa fa-shield text-warning" aria-hidden="true"></i> Certified GIGW 3.0 &bull; 256-Bit TLS
			</div>
		</div>
	</div>
</div>
</footer>

<footer class="footer-bottom">
  <div class="container">
	<div class="footer-bottom-flex">
		<div>
			<p class="footer-copyright-text">
				&copy; <?php echo date('Y'); ?> &mdash; <?php echo $this->lang->line('content_owned_by'); ?> O/o <?php echo $this->lang->line('ag_ae'); ?>. All Rights Reserved.
			</p>
			<p class="footer-gov-sub">
				Government of India &bull; State Portal Initiative
			</p>
		</div>
		<div class="footer-stats-box">
			<div>
				<i class="fa fa-users" aria-hidden="true"></i> <?php echo $this->lang->line('visitors'); ?>: 
				<strong class="vcd stat-visitors"><?php echo get_total_visitor(); ?></strong>
			</div>
			<div>
				<i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $this->lang->line('last_updated'); ?>: 
				<strong class="vcd stat-updated"><?php echo get_last_updated(); ?></strong>
			</div>
		</div>
	</div>
  </div>
</footer>
<script type="text/javascript" src="<?php echo SITE_BASE_URL?>assets/js/jquery-ui.js"></script>
<script src="<?php echo SITE_BASE_URL?>assets/admin/vendors/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?php echo SITE_BASE_URL?>assets/js/bootstrap.js"></script>
<script src="<?php echo SITE_BASE_URL?>assets/js/script.js?v=3.9"></script>
<script>
<?php
$sfRaw = strtolower((string)$this->session->userdata('set_font'));
$sfStep = ($sfRaw === 'increase' || $sfRaw === 'increse') ? 1 : (($sfRaw === 'decrease' || $sfRaw === 'decrese') ? -1 : (is_numeric($sfRaw) ? max(-3, min(3, (int)$sfRaw)) : 0));
if ($sfStep !== 0) {
	echo '$(document).ready(function(){ _applySanjogFontScale(' . $sfStep . '); });';
}
?>
</script>
<!-- SANJOG 2.0 Automated Self-Service Query Assistant Floating Widget -->
<div class="sanjog-assistant-container" id="sanjogAssistantContainer">
	<!-- Floating Trigger Bubble -->
	<button type="button" class="sanjog-assistant-toggle" id="sanjogAssistantToggle" aria-label="Open SANJOG Automated Query Assistant" title="Need help? Ask SANJOG Assistant" aria-expanded="false" aria-controls="sanjogAssistantWindow">
		<span class="assistant-icon"><i class="fa fa-comments-o" aria-hidden="true"></i></span>
		<span class="assistant-label"><?php echo $this->lang->line('ai_help_label') ?: 'SANJOG AI Help'; ?></span>
	</button>

	<!-- Interactive Chat Window -->
	<div class="sanjog-assistant-window" id="sanjogAssistantWindow" role="dialog" aria-modal="false" aria-label="SANJOG Query Assistant" style="display:none;">
		<div class="assistant-window-header">
			<div class="assistant-header-title">
				<div class="assistant-avatar-badge"><i class="fa fa-shield" aria-hidden="true"></i></div>
				<div>
					<strong><?php echo $this->lang->line('ai_desk_title') ?: 'SANJOG AI Help Desk'; ?></strong>
					<span class="assistant-status"><i class="fa fa-circle text-success" aria-hidden="true"></i> <?php echo $this->lang->line('ai_official_advisory') ?: 'Official Advisory &bull; AG (A&amp;E) West Bengal'; ?></span>
				</div>
			</div>
			<div class="assistant-header-actions">
				<button type="button" class="assistant-header-btn" id="sanjogAssistantClear" title="Clear Conversation History" aria-label="Clear Conversation History"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
				<button type="button" class="assistant-header-btn" id="sanjogAssistantRestart" title="Return to Main Categories" aria-label="Restart / Main Menu"><i class="fa fa-refresh" aria-hidden="true"></i></button>
				<button type="button" class="assistant-close-btn" id="sanjogAssistantClose" title="Close Assistant" aria-label="Close Assistant">&times;</button>
			</div>
		</div>

		<div class="assistant-window-body" id="assistantMessagesList" tabindex="0" role="log" aria-live="polite" aria-label="Conversation with SANJOG AI Help Desk">
			<!-- Welcome Bot Message -->
			<div class="assistant-msg bot">
				<div class="assistant-msg-header">
					<span class="assistant-avatar-sm bot"><i class="fa fa-shield"></i></span>
					<span class="assistant-author-name">SANJOG Assistant</span>
					<span class="assistant-wing-badge">Official Advisory</span>
				</div>
				<div class="assistant-msg-bubble">
					<?php echo $this->lang->line('ai_welcome_greeting') ?: 'Namaskar! Welcome to the <strong>SANJOG AI Help Desk</strong> of the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>Please select your area of concern to view verified options and official guidance:'; ?>
				</div>
				<span class="assistant-msg-time"><?php echo html_escape($this->lang->line('ai_instant_support') ?: 'Instant Support'); ?></span>
			</div>

			<!-- Primary Category Selection Menu Grid -->
			<div class="assistant-menu-grid" id="assistantMainMenuGrid">
				<button type="button" class="assistant-menu-card" data-wing="pension" data-title="<?php echo html_escape($this->lang->line('ai_cat_pension') ?: 'Pension Concern'); ?>" onclick="selectAssistantCategory('pension', <?php echo htmlspecialchars(json_encode($this->lang->line('ai_cat_pension') ?: 'Pension Concern'), ENT_QUOTES, 'UTF-8'); ?>)">
					<div class="menu-card-icon pension"><i class="fa fa-university"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title"><?php echo html_escape($this->lang->line('ai_cat_pension') ?: 'Pension Concern'); ?> <span class="menu-card-badge">WBS DCRB 1971</span></div>
						<div class="menu-card-desc"><?php echo html_escape($this->lang->line('ai_cat_pension_desc') ?: 'Retirement, Qualifying Service, Commutation, Gratuity, PPO Tracking'); ?></div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

<?php
$footerGpfRate = '7.1%';
if (isset($this->db) && $this->db->table_exists('gpf_cases_and_refs')) {
	$gpfRow = $this->db->select('intrst_rate')->where('record_type', 'ROI')->order_by('COALESCE(legacy_id, id)', 'DESC', false)->limit(1)->get('gpf_cases_and_refs')->row_array();
	if (!empty($gpfRow['intrst_rate']) && is_numeric($gpfRow['intrst_rate'])) {
		$footerGpfRate = rtrim(rtrim(number_format((float)$gpfRow['intrst_rate'], 2, '.', ''), '0'), '.') . '%';
	}
}
?>
				<button type="button" class="assistant-menu-card" data-wing="fund" data-title="<?php echo html_escape($this->lang->line('ai_cat_fund') ?: 'GPF (Fund) Concern'); ?>" onclick="selectAssistantCategory('fund', <?php echo htmlspecialchars(json_encode($this->lang->line('ai_cat_fund') ?: 'GPF (Fund) Concern'), ENT_QUOTES, 'UTF-8'); ?>)">
					<div class="menu-card-icon fund"><i class="fa fa-line-chart"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title"><?php echo html_escape($this->lang->line('ai_cat_fund') ?: 'GPF (Fund) Concern'); ?> <span class="menu-card-badge"><?php echo html_escape($footerGpfRate); ?> <?php echo html_escape($this->lang->line('ai_rate_label') ?: 'Rate'); ?></span></div>
						<div class="menu-card-desc"><?php echo html_escape($this->lang->line('ai_cat_fund_desc') ?: 'Interest Rate, Missing Credits, Subscriptions, Final Payment'); ?></div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

				<button type="button" class="assistant-menu-card" data-wing="accounts" data-title="<?php echo html_escape($this->lang->line('ai_cat_accounts') ?: 'Accounts Concern'); ?>" onclick="selectAssistantCategory('accounts', <?php echo htmlspecialchars(json_encode($this->lang->line('ai_cat_accounts') ?: 'Accounts Concern'), ENT_QUOTES, 'UTF-8'); ?>)">
					<div class="menu-card-icon accounts"><i class="fa fa-book"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title"><?php echo html_escape($this->lang->line('ai_cat_accounts') ?: 'Accounts Concern'); ?> <span class="menu-card-badge">Treasury &amp; VLC</span></div>
						<div class="menu-card-desc"><?php echo html_escape($this->lang->line('ai_cat_accounts_desc') ?: 'State Accounts Compilation, VLC System, Annual Reports'); ?></div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

				<button type="button" class="assistant-menu-card" data-wing="administration" data-title="<?php echo html_escape($this->lang->line('ai_cat_admin') ?: 'Administrative Concern'); ?>" onclick="selectAssistantCategory('administration', <?php echo htmlspecialchars(json_encode($this->lang->line('ai_cat_admin') ?: 'Administrative Concern'), ENT_QUOTES, 'UTF-8'); ?>)">
					<div class="menu-card-icon administration"><i class="fa fa-building"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title"><?php echo html_escape($this->lang->line('ai_cat_admin') ?: 'Administrative Concern'); ?> <span class="menu-card-badge">Rules &amp; Contacts</span></div>
						<div class="menu-card-desc"><?php echo html_escape($this->lang->line('ai_cat_admin_desc') ?: 'Leave Entitlements, Form-16 Tax, Office Helplines, RTI'); ?></div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>
			</div>

			<!-- Quick Suggestion Chips -->
			<div class="assistant-suggestions" id="assistantQuickSuggestions">
				<button type="button" class="assistant-chip" data-query="Check pension status" data-title="Track Pension Status" onclick="sendAssistantQuery('Check pension status', 'Track Pension Status')"><i class="fa fa-search"></i> <?php echo $this->lang->line('ai_quick_pension') ?: 'Pension Status'; ?></button>
				<button type="button" class="assistant-chip" data-query="What is the current GPF interest rate?" data-title="GPF Rules" onclick="sendAssistantQuery('What is the current GPF interest rate?', 'GPF Rules')"><i class="fa fa-percent"></i> <?php echo $this->lang->line('ai_quick_gpf') ?: 'GPF Rules'; ?></button>
				<button type="button" class="assistant-chip" data-query="What are the leave entitlements under CCS Rules?" data-title="Leave Entitlements" onclick="sendAssistantQuery('What are the leave entitlements under CCS Rules?', 'Leave Entitlements')"><i class="fa fa-calendar"></i> <?php echo $this->lang->line('ai_quick_leave') ?: 'Leave Rules'; ?></button>
				<button type="button" class="assistant-chip" data-query="What are the office working hours and address?" data-title="Office Working Hours" onclick="sendAssistantQuery('What are the office working hours and address?', 'Office Working Hours')"><i class="fa fa-clock-o"></i> <?php echo $this->lang->line('ai_quick_hours') ?: 'Office Hours'; ?></button>
			</div>
		</div>

		<div class="assistant-window-footer">
			<form id="assistantQueryForm">
				<div class="assistant-input-group">
					<input type="text" id="assistantQueryInput" class="assistant-input" placeholder="<?php echo html_escape($this->lang->line('ai_input_placeholder') ?: 'Ask about Pension, GPF, Officers, Leave, Circulars...'); ?>" autocomplete="off" aria-label="Type your question" />
					<button type="submit" class="assistant-send-btn" id="assistantSendBtn" aria-label="Send Query">
						<i class="fa fa-paper-plane" aria-hidden="true"></i>
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="sanjogConfirmModal" tabindex="-1" role="dialog" aria-labelledby="sanjogConfirmTitle" aria-hidden="true">
	<div class="modal-dialog modal-sm" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="sanjogConfirmTitle">Confirm Action</h4>
			</div>
			<div class="modal-body">
				<p id="sanjogConfirmMessage" class="sanjog-confirm-msg" style="margin:0;"></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary btn-sm" id="sanjogConfirmOkBtn">Confirm</button>
			</div>
		</div>
	</div>
</div>
<div id="myBtn" class="scroll-top-btn" onclick="topFunction()"><i class="fa fa-angle-up" style="font-size:35px;"></i></div>
<script>
window.SANJOG_BASE_URL = "<?php echo base_url(); ?>";
window.SANJOG_CSRF_NAME = "<?php echo $this->security->get_csrf_token_name(); ?>";
window.SANJOG_CSRF_COOKIE = "<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>";
window.SANJOG_CSRF_HASH = "<?php echo $this->security->get_csrf_hash(); ?>";
window.sanjogGetCookie = function(name) {
	var parts = ('; ' + document.cookie).split('; ' + name + '=');
	if (parts.length === 2) {
		return decodeURIComponent(parts.pop().split(';').shift());
	}
	return '';
};
window.sanjogUpdateCsrf = function(newHash) {
	if (!newHash) return;
	window.SANJOG_CSRF_HASH = String(newHash);
	if (typeof jQuery !== 'undefined' && window.SANJOG_CSRF_NAME) {
		jQuery('input[name="' + window.SANJOG_CSRF_NAME + '"]').val(window.SANJOG_CSRF_HASH);
	}
};
window.sanjogGetCsrfToken = function() {
	var ck = (window.sanjogGetCookie && window.SANJOG_CSRF_COOKIE) ? window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) : '';
	return ck || window.SANJOG_CSRF_HASH || '';
};
window.sanjogPostAction = function(url) {
	var form = document.createElement('form');
	form.method = 'POST';
	form.action = url;
	var csrfName = window.SANJOG_CSRF_NAME || '<?php echo $this->security->get_csrf_token_name(); ?>';
	var csrfVal = window.sanjogGetCsrfToken();
	var input = document.createElement('input');
	input.type = 'hidden';
	input.name = csrfName;
	input.value = csrfVal;
	form.appendChild(input);
	document.body.appendChild(form);
	form.submit();
};
if (typeof jQuery !== 'undefined') {
	jQuery(function($) {
		var csrfName = window.SANJOG_CSRF_NAME || '<?php echo $this->security->get_csrf_token_name(); ?>';
		$.ajaxPrefilter(function(options) {
			if ((options.type || 'GET').toUpperCase() === 'POST') {
				var latest = window.sanjogGetCsrfToken();
				if (!latest) return;
				if (typeof options.data === 'string') {
					if (options.data.indexOf(csrfName + '=') !== -1) {
						options.data = options.data.replace(new RegExp('(^|&)' + csrfName + '=[^&]*'), '$1' + csrfName + '=' + encodeURIComponent(latest));
					} else {
						options.data = (options.data ? options.data + '&' : '') + encodeURIComponent(csrfName) + '=' + encodeURIComponent(latest);
					}
				} else if (typeof FormData !== 'undefined' && options.data instanceof FormData) {
					options.data.set(csrfName, latest);
				} else if (options.data && typeof options.data === 'object') {
					options.data[csrfName] = latest;
				} else if (!options.data) {
					options.data = {};
					options.data[csrfName] = latest;
				}
			}
		});
		$(document).ajaxComplete(function(event, xhr) {
			var headerHash = xhr && typeof xhr.getResponseHeader === 'function' ? xhr.getResponseHeader('X-CSRF-Hash') : '';
			var jsonHash = (xhr && xhr.responseJSON && xhr.responseJSON.csrf_hash) ? xhr.responseJSON.csrf_hash : '';
			var ckHash = window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE);
			var latest = headerHash || jsonHash || ckHash;
			if (latest) {
				window.sanjogUpdateCsrf(latest);
			}
		});
	});
}
</script>
<script src="<?php echo SITE_BASE_URL?>assets/js/sanjog_ui.js?v=1.5"></script>
<script src="<?php echo SITE_BASE_URL?>assets/js/sanjog_assistant.js?v=5.1"></script>
</div><!-- /#wrapper -->
</body></html>