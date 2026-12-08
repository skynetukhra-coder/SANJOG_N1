<?php 
$current_page = $this->uri->segment(2);
?>
<div class="portal-sidebar-tree">
	<h3 class="sidebar-header">
		<i class="fa fa-bars"></i>
		<span><?php echo isset($name) && !empty($name) ? htmlspecialchars($name) : "Subscriber Menu"; ?></span>
	</h3>
	<ul class="sidebar-nav-list">
		<li class="sidebar-nav-item <?php echo ($current_page == 'dashboard' || empty($current_page)) ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/dashboard" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-th-large"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('dashboard') ?: 'Dashboard'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'account_statement' || $current_page == 'account_statement_last_year' || $current_page == 'account_statement_last_five_year') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/account_statement" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-file-text-o"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('gpf_ac_statement') ?: 'GPF Account Statement'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'missing_debit_credit' || $current_page == 'missing_credits') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/missing_debit_credit" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-search-plus"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('missing_debit_credit') ?: 'Missing Debits / Credits'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'final_payment_authority') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/final_payment_authority" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-check-square-o"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('final_payment_authority') ?: 'Final Payment Authority'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'rates_of_interest') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/rates_of_interest" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-percent"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('rate_of_interest') ?: 'Rates of Interest'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>subs/profile" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-user-circle"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('update_profile') ?: 'Update Profile / Password'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo SITE_BASE_URL?>subs/logout" class="sidebar-nav-link" style="color: #dc2626;">
				<span class="nav-icon" style="color: #dc2626; background: #fee2e2;"><i class="fa fa-sign-out"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('logout') ?: 'Sign Out'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	</ul>
</div>
