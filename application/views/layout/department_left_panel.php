<?php 
$current_page = $this->uri->segment(2);
$is_rep_group = in_array($current_page, ['civil_accounts', 'expenditure_report', 'appreciation_note']);
$is_dept_group = in_array($current_page, ['documents', 'reconciliation', 'warning_slip', 'ac_dc_bills', 'investment', 'gia_uc', 'loan_advance']);
?>
<div class="portal-sidebar-tree">
	<h3 class="sidebar-header" style="background: linear-gradient(135deg, #4c1d95 0%, #5b21b6 100%); border-bottom-color: #7c3aed;">
		<i class="fa fa-building-o"></i>
		<span><?php echo isset($user_name) && !empty($user_name) ? htmlspecialchars($user_name) : "Department Menu"; ?></span>
	</h3>
	
	<ul class="sidebar-nav-list">
		<li class="sidebar-nav-item <?php echo ($current_page == 'dashboard' || empty($current_page)) ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>department/dashboard" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-th-large"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('my_dashboard') ?: 'Dashboard'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'orders') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>department/orders" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-bullhorn"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('crclr_ofc_ordr') ?: 'Circulars & Orders'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>

		<!-- Reports Group -->
		<li class="sidebar-nav-item <?php echo $is_rep_group ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#dept-sub-1" role="button" aria-expanded="<?php echo $is_rep_group ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-bar-chart"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('reports') ?: 'Financial Reports'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_rep_group ? 'in' : ''; ?>" id="dept-sub-1" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'civil_accounts') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/civil_accounts" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-book"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('civil_accounts') ?: 'Civil Accounts'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'expenditure_report') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/expenditure_report" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-line-chart"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('expenditure_report') ?: 'Expenditure Report'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'appreciation_note') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/appreciation_note" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-sticky-note-o"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('appreciation_note') ?: 'Appreciation Note'; ?></span>
					</a>
				</li>
			</ul>
		</li>

		<!-- Department Services Group -->
		<li class="sidebar-nav-item <?php echo $is_dept_group ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#dept-sub-2" role="button" aria-expanded="<?php echo $is_dept_group ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-folder-open-o"></i></span>
				<span class="nav-label">Department Services</span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_dept_group ? 'in' : ''; ?>" id="dept-sub-2" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'documents') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/documents" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-file-text-o"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('documents') ?: 'Documents'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'reconciliation') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/reconciliation" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-check-circle-o"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('reconciliation') ?: 'Reconciliation'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'warning_slip') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/warning_slip" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-exclamation-triangle"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('warning') ?: 'Warning Slips'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'ac_dc_bills') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/ac_dc_bills" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-calculator"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('ac_dc_bills') ?: 'AC / DC Bills'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'investment') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/investment" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-money"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('investment') ?: 'Investment'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'gia_uc') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/gia_uc" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-certificate"></i></span>
						<span class="nav-label"><?php echo $this->lang->line('gia_uc') ?: 'GIA / UC'; ?></span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'loan_advance') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>department/loan_advance" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-handshake-o"></i></span>
						<span class="nav-label">Loans & Advances</span>
					</a>
				</li>
			</ul>
		</li>

		<li class="sidebar-nav-item <?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>department/profile" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-user-circle"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('update_profile') ?: 'Update Profile'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo SITE_BASE_URL?>department/logout" class="sidebar-nav-link" style="color: #dc2626;">
				<span class="nav-icon" style="color: #dc2626; background: #fee2e2;"><i class="fa fa-sign-out"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('logout') ?: 'Sign Out'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	</ul>
</div>
