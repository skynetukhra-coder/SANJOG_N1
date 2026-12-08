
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
			
			<div class="footer-office-addresses" style="margin-top:14px; font-size:12px; color:#94A3B8; line-height:1.6;">
				<div style="margin-bottom:6px;"><i class="fa fa-map-marker" style="color:#60A5FA;"></i> <strong>A&amp;E:</strong> <?php echo $this->lang->line('ftr_ae_info'); ?></div>
				<div style="margin-bottom:6px;"><i class="fa fa-map-marker" style="color:#60A5FA;"></i> <strong>Audit-I:</strong> <?php echo $this->lang->line('ftr_gssa_info'); ?></div>
				<div><i class="fa fa-map-marker" style="color:#60A5FA;"></i> <strong>Audit-II:</strong> <?php echo $this->lang->line('ftr_ersa_info'); ?></div>
			</div>

			<div style="margin-top:14px; display:flex; gap:10px; align-items:center;">
				<a href="https://cag.gov.in/" target="_blank" rel="noopener noreferrer" style="color:#60A5FA; font-size:12.5px; font-weight:600;"><i class="fa fa-external-link"></i> <?php echo $this->lang->line('footer_cag_portal') ?: 'CAG India Portal'; ?></a>
				<span style="color:#475569;">&bull;</span>
				<a href="https://india.gov.in/" target="_blank" rel="noopener noreferrer" style="color:#60A5FA; font-size:12.5px; font-weight:600;"><i class="fa fa-external-link"></i> <?php echo $this->lang->line('footer_national_portal') ?: 'National Portal'; ?></a>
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
			<div style="margin-top:14px; padding:10px; border-radius:8px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.1); font-size:11.5px; color:#CBD5E1;">
				<i class="fa fa-shield text-warning"></i> Certified GIGW 3.0 &bull; 256-Bit TLS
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
			<p style="font-size:12px; color:#94A3B8; margin-top:4px;">
				Government of India &bull; State Portal Initiative
			</p>
		</div>
		<div class="footer-stats-box" style="text-align:right; font-size:12.5px; color:#CBD5E1;">
			<div>
				<i class="fa fa-users" style="color:#38BDF8;"></i> <?php echo $this->lang->line('visitors'); ?>: 
				<strong class="vcd" style="font-size:15px; color:#38BDF8; font-family:monospace;"><?php echo get_total_visitor(); ?></strong>
			</div>
			<div style="margin-top:4px;">
				<i class="fa fa-calendar" style="color:#FCD34D;"></i> <?php echo $this->lang->line('last_updated'); ?>: 
				<strong class="vcd" style="font-size:13px; color:#FCD34D; font-family:monospace;"><?php echo get_last_updated(); ?></strong>
			</div>
		</div>
	</div>
  </div>
</footer>
<script type="text/javascript" src="<?php echo SITE_BASE_URL?>assets/js/jquery-ui.js"></script>
<script src="<?php echo SITE_BASE_URL?>assets/js/bootstrap.js"></script>
<script src="<?php echo SITE_BASE_URL?>assets/js/script.js?v=3.4"></script>
<script>
<?php
if($this->session->userdata('set_font')){
	if($this->session->userdata('set_font') == 'increase' || $this->session->userdata('set_font') == 'increse'){
		echo '$(document).ready(function(){increaseFont()});';
	}else if($this->session->userdata('set_font') == 'decrease' || $this->session->userdata('set_font') == 'decrese'){
		echo '$(document).ready(function(){decreaseFont()});';
	}else{
		echo '$(document).ready(function(){defaultFont()});';
	}	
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
					<strong>SANJOG AI Help Desk</strong>
					<span class="assistant-status"><i class="fa fa-circle text-success" aria-hidden="true"></i> Official Advisory &bull; AG (A&amp;E) West Bengal</span>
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
					Namaskar! Welcome to the <strong>SANJOG AI Help Desk</strong> of the Office of the Principal Accountant General (A&amp;E), West Bengal.<br/><br/>
					Please select your area of concern to view verified options and official guidance:
				</div>
				<span class="assistant-msg-time">Instant Support</span>
			</div>

			<!-- Primary Category Selection Menu Grid -->
			<div class="assistant-menu-grid" id="assistantMainMenuGrid">
				<button type="button" class="assistant-menu-card" data-wing="pension" data-title="Pension Concern" onclick="selectAssistantCategory('pension', 'Pension Concern')">
					<div class="menu-card-icon pension"><i class="fa fa-university"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title">Pension Concern <span class="menu-card-badge">WBS DCRB 1971</span></div>
						<div class="menu-card-desc">Retirement, Qualifying Service, Commutation, Gratuity, PPO Tracking</div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

				<button type="button" class="assistant-menu-card" data-wing="fund" data-title="GPF (Fund) Concern" onclick="selectAssistantCategory('fund', 'GPF (Fund) Concern')">
					<div class="menu-card-icon fund"><i class="fa fa-line-chart"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title">GPF (Fund) Concern <span class="menu-card-badge">7.1% Rate</span></div>
						<div class="menu-card-desc">Interest Rate, Missing Credits, Subscriptions, Final Payment</div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

				<button type="button" class="assistant-menu-card" data-wing="accounts" data-title="Accounts Concern" onclick="selectAssistantCategory('accounts', 'Accounts Concern')">
					<div class="menu-card-icon accounts"><i class="fa fa-book"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title">Accounts Concern <span class="menu-card-badge">Treasury &amp; VLC</span></div>
						<div class="menu-card-desc">State Accounts Compilation, VLC System, Annual Reports</div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>

				<button type="button" class="assistant-menu-card" data-wing="administration" data-title="Administrative Concern" onclick="selectAssistantCategory('administration', 'Administrative Concern')">
					<div class="menu-card-icon administration"><i class="fa fa-building"></i></div>
					<div class="menu-card-content">
						<div class="menu-card-title">Administrative Concern <span class="menu-card-badge">Rules &amp; Contacts</span></div>
						<div class="menu-card-desc">Leave Entitlements, Form-16 Tax, Office Helplines, RTI</div>
					</div>
					<div class="menu-card-arrow"><i class="fa fa-chevron-right"></i></div>
				</button>
			</div>

			<!-- Quick Suggestion Chips -->
			<div class="assistant-suggestions" id="assistantQuickSuggestions">
				<button type="button" class="assistant-chip" data-query="Check pension status" data-title="Track Pension Status" onclick="sendAssistantQuery('Check pension status', 'Track Pension Status')"><i class="fa fa-search"></i> Pension Status</button>
				<button type="button" class="assistant-chip" data-query="What is the current GPF interest rate?" data-title="GPF 7.1% Rules" onclick="sendAssistantQuery('What is the current GPF interest rate?', 'GPF 7.1% Rules')"><i class="fa fa-percent"></i> GPF 7.1% Rules</button>
				<button type="button" class="assistant-chip" data-query="What are the leave entitlements under WBSR?" data-title="Leave Entitlements" onclick="sendAssistantQuery('What are the leave entitlements under WBSR?', 'Leave Entitlements')"><i class="fa fa-calendar"></i> Leave Rules</button>
				<button type="button" class="assistant-chip" data-query="What are the office working hours and address?" data-title="Office Working Hours" onclick="sendAssistantQuery('What are the office working hours and address?', 'Office Working Hours')"><i class="fa fa-clock-o"></i> Office Hours</button>
			</div>
		</div>

		<div class="assistant-window-footer">
			<form id="assistantQueryForm" onsubmit="return handleAssistantSubmit(event);">
				<div class="assistant-input-group">
					<input type="text" id="assistantQueryInput" class="assistant-input" placeholder="Type a question or enter Case/PPO ID..." autocomplete="off" aria-label="Type your question" />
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
				<p id="sanjogConfirmMessage" style="margin:0;color:#1e293b;"></p>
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
window.sanjogPostAction = function(url) {
	var form = document.createElement('form');
	form.method = 'POST';
	form.action = url;
	var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
	var csrfVal = window.sanjogGetCookie('<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>') || '<?php echo $this->security->get_csrf_hash(); ?>';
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
		var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
		var csrfCookie = '<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>';
		$.ajaxPrefilter(function(options) {
			if ((options.type || 'GET').toUpperCase() === 'POST') {
				var latest = window.sanjogGetCookie(csrfCookie);
				if (latest && typeof options.data === 'string' && options.data.indexOf(csrfName + '=') !== -1) {
					options.data = options.data.replace(new RegExp('(^|&)' + csrfName + '=[^&]*'), '$1' + csrfName + '=' + encodeURIComponent(latest));
				} else if (latest && options.data && typeof options.data === 'object' && !(options.data instanceof FormData)) {
					options.data[csrfName] = latest;
				}
			}
		});
		$(document).ajaxComplete(function() {
			var latest = window.sanjogGetCookie(csrfCookie);
			if (latest) {
				$('input[name="' + csrfName + '"]').val(latest);
			}
		});
	});
}
</script>
<script src="<?php echo SITE_BASE_URL?>assets/js/sanjog_assistant.js?v=4.5"></script>
</div><!-- /#wrapper -->
</body></html>