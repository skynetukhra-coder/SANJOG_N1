<?php 
$current_page = $this->uri->segment(2);
$is_status_sub = in_array($current_page, ['all_gpf_acnos', 'all_nominations', 'all_adjustments']);
?>
<div class="portal-sidebar-tree">
	<h3 class="sidebar-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-bottom-color: #3b82f6;">
		<i class="fa fa-briefcase"></i>
		<span><?php echo isset($name) && !empty($name) ? htmlspecialchars($name) : "DDO Portal Menu"; ?></span>
	</h3>
	<ul class="sidebar-nav-list">
		<li class="sidebar-nav-item <?php echo ($current_page == 'dashboard' || empty($current_page)) ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>ddo/dashboard" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-th-large"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('my_dashboard') ?: 'My Dashboard'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'subscriber_ddo') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>ddo/subscriber_ddo" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-user-plus"></i></span>
				<span class="nav-label">Update Subscriber's DDO</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'application_document') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>ddo/application_document" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-upload"></i></span>
				<span class="nav-label">Submit Application / Document</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>

		<!-- Collapsible View Status Group -->
		<li class="sidebar-nav-item <?php echo $is_status_sub ? 'active' : ''; ?>">
			<a class="sidebar-nav-link" data-toggle="collapse" href="#ddo-sub-1" role="button" aria-expanded="<?php echo $is_status_sub ? 'true' : 'false'; ?>">
				<span class="nav-icon"><i class="fa fa-tasks"></i></span>
				<span class="nav-label">View Application Status</span>
				<span class="nav-caret"><i class="fa fa-chevron-down"></i></span>
			</a>
			<ul class="collapse <?php echo $is_status_sub ? 'in' : ''; ?>" id="ddo-sub-1" style="list-style: none; padding-left: 18px; margin: 4px 0;">
				<li class="sidebar-nav-item <?php echo ($current_page == 'all_gpf_acnos') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>ddo/all_gpf_acnos" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-list-alt"></i></span>
						<span class="nav-label">GPF Allotment Status</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'all_nominations') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>ddo/all_nominations" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-users"></i></span>
						<span class="nav-label">Nomination Applications</span>
					</a>
				</li>
				<li class="sidebar-nav-item <?php echo ($current_page == 'all_adjustments') ? 'active' : ''; ?>">
					<a href="<?php echo SITE_BASE_URL?>ddo/all_adjustments" class="sidebar-nav-link" style="font-size: 12.5px; padding: 7px 12px;">
						<span class="nav-icon" style="width: 22px; height: 22px; font-size: 11px;"><i class="fa fa-exchange"></i></span>
						<span class="nav-label">Missing Cr./Dr. Status</span>
					</a>
				</li>
			</ul>
		</li>

		<li class="sidebar-nav-item <?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
			<a href="<?php echo SITE_BASE_URL?>ddo/profile" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-user-circle"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('my_profile') ?: 'My Profile'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo SITE_BASE_URL?>ddo/logout" class="sidebar-nav-link" style="color: #dc2626;">
				<span class="nav-icon" style="color: #dc2626; background: #fee2e2;"><i class="fa fa-sign-out"></i></span>
				<span class="nav-label"><?php echo $this->lang->line('logout') ?: 'Sign Out'; ?></span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	</ul>
</div>
