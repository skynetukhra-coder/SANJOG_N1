<?php 
$current_page = $this->uri->segment(2);
$is_ir_group = in_array($current_page, ['treasury_ir', 'outstanding_paras']);
$is_rep_group = in_array($current_page, ['treasury_report', 'treasury_reports_all']);
$is_corr_group = in_array($current_page, ['correction_slip_issue', 'all_correction_slips', 'misclassification']);
?>
<div class="portal-sidebar-tree">
	<h3 class="sidebar-header" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 100%); border-bottom-color: #14b8a6;">
		<i class="fa fa-university"></i>
		<span><?php echo isset($user_name) && !empty($user_name) ? htmlspecialchars($user_name) : "Treasury Menu"; ?></span>
	</h3>
	
	<ul class="sidebar-nav-list">
		<li class="sidebar-nav-item <?php echo ($current_page == 'dashboard' || empty($current_page)) ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/dashboard" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-th-large"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('my_dashboard') ?: 'Dashboard'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>

	<?php if (!empty($treasury_data['users']) && $treasury_data['users'] != 'AUDIT1'): ?>
		<li class="sidebar-nav-item <?php echo ($current_page == 'treasury_review_report') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/treasury_review_report" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-file-text-o"></i></span>
				<span class="nav-label">Treasury Review Report</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'orders') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/orders" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-bullhorn"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('crclr_ofc_ordr') ?: 'Circulars & Orders'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'documents') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/documents" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-folder-open-o"></i></span>
				<span class="nav-label">Treasury Documents</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>

		<!-- Inspection Reports Group -->
		<li class="sidebar-nav-item <?php echo $is_ir_group ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#try-sub-1" role="button" aria-expanded="<?php echo $is_ir_group ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-search"></i></span>
				<span class="nav-label">Inspection Reports</span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_ir_group ? 'in' : ''; ?>" id="try-sub-1" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'treasury_ir') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/treasury_ir" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-file-text-o"></i></span>
						<span class="nav-label">View TI Report</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'outstanding_paras') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/outstanding_paras" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-list-ol"></i></span>
						<span class="nav-label">Status of TI Paras</span>
					</a>
				</li>
			</ul>
		</li>

		<!-- Treasury Reports Group -->
		<li class="sidebar-nav-item <?php echo $is_rep_group ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#try-sub-2" role="button" aria-expanded="<?php echo $is_rep_group ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-bar-chart"></i></span>
				<span class="nav-label">Treasury Reports</span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_rep_group ? 'in' : ''; ?>" id="try-sub-2" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'treasury_report') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/treasury_report" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-upload"></i></span>
						<span class="nav-label">Submit Report</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'treasury_reports_all') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/treasury_reports_all" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-list"></i></span>
						<span class="nav-label">Submitted Reports</span>
					</a>
				</li>
			</ul>
		</li>

		<!-- Accounts Correction Group -->
		<li class="sidebar-nav-item <?php echo $is_corr_group ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#try-sub-3" role="button" aria-expanded="<?php echo $is_corr_group ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-pencil-square-o"></i></span>
				<span class="nav-label">Accounts Correction</span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_corr_group ? 'in' : ''; ?>" id="try-sub-3" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'correction_slip_issue') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/correction_slip_issue" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-plus-circle"></i></span>
						<span class="nav-label">Submit Correction Memo</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'all_correction_slips') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/all_correction_slips" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-check-square-o"></i></span>
						<span class="nav-label">View Correction Memos</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'misclassification') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>treasury/misclassification" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-exclamation-triangle"></i></span>
						<span class="nav-label">Proposed by Pr. AG (A&E)</span>
					</a>
				</li>
			</ul>
		</li>

		<li class="sidebar-nav-item <?php echo ($current_page == 'ob_suspense') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/ob_suspense" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-file-text-o"></i></span>
				<span class="nav-label">Treasury Missing Vouchers</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	<?php endif; ?>

		<li class="sidebar-nav-item <?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>treasury/profile" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-user-circle"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('my_profile') ?: 'My Profile'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo SITE_BASE_URL?>treasury/logout" class="sidebar-nav-link" style="color: #dc2626;">
				<span class="nav-icon" style="color: #dc2626; background: #fee2e2;"><i class="fa fa-sign-out"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('logout') ?: 'Sign Out'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	</ul>
</div>
