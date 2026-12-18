<?php
$current_page = $this->uri->segment(2);
$caseRow = (!empty($case) && is_array($case[0] ?? null)) ? $case[0] : (is_array($case ?? null) ? $case : array());
$pName = !empty($caseRow['pnsr_name']) ? $caseRow['pnsr_name'] : 'Pensioner Portal';
?>
<div class="portal-sidebar-tree">
	<h3 class="sidebar-header" style="background: linear-gradient(135deg, #065f46 0%, #047857 100%); border-bottom-color: #10b981;">
		<i class="fa fa-university"></i>
		<span><?php echo html_escape($pName); ?></span>
	</h3>

	<ul class="sidebar-nav-list">
		<li class="sidebar-nav-item <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
			<a href="<?php echo base_url('pension/dashboard'); ?>" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-th-large"></i></span>
				<span class="lbl nav-label">Pensioner Dashboard</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'pensioners_copy_download') ? 'active' : ''; ?>">
			<a href="<?php echo base_url('pension/pensioners_copy_download'); ?>" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-file-pdf-o"></i></span>
				<span class="lbl nav-label">Intimation Letters (PPO/FPPO)</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item <?php echo ($current_page == 'ppogpocpo_view') ? 'active' : ''; ?>">
			<a href="<?php echo base_url('pension/ppogpocpo_view'); ?>" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-certificate"></i></span>
				<span class="lbl nav-label">Payment Orders (PPO/GPO/CPO)</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo base_url('pension/final_payment_cases'); ?>" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-search"></i></span>
				<span class="lbl nav-label">Public Case Tracker</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="https://bhavishya.nic.in/Login.aspx" target="_blank" rel="noopener noreferrer" class="sidebar-nav-link">
				<span class="nav-icon"><i class="fa fa-external-link"></i></span>
				<span class="lbl nav-label">Bhavishya Portal</span>
				<span class="nav-caret"><i class="fa fa-external-link"></i></span>
			</a>
		</li>
		<li class="sidebar-nav-item">
			<a href="<?php echo base_url('pension/logout'); ?>" class="sidebar-nav-link" style="color: #dc2626;">
				<span class="nav-icon" style="color: #dc2626;"><i class="fa fa-sign-out"></i></span>
				<span class="lbl nav-label">Sign Out</span>
				<span class="nav-caret"><i class="fa fa-chevron-right"></i></span>
			</a>
		</li>
	</ul>
</div>
