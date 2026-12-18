<?php
$deptName = $department_data['user_name'] ?? 'Department User';
$grntCode = trim((string)($department_data['grnt_cd'] ?? '') . '-' . (string)($department_data['grnt_d'] ?? ''), '-');
?>
<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/department_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('department'); ?> &raquo; <?php echo $this->lang->line('dashboard'); ?> </div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg">'.html_escape($success).'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg">'.html_escape($this->session->flashdata('success')).'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg">'.html_escape($error).'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg">'.html_escape($this->session->flashdata('error')).'</div>';
					  }
				 ?>
				</div>
			</div>

			<!-- Department Personal Hero Banner -->
			<div class="portal-hero-banner portal-hero-banner--unified">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-building-o"></i> State Government Department Portal
						</span>
						<h2 class="portal-hero-title">
							Welcome, <?php echo html_escape($deptName); ?>
						</h2>
						<p class="portal-hero-meta">
							Grant / Department Code: <strong><?php echo html_escape($grntCode !== '' ? $grntCode : 'N/A'); ?></strong>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<a href="<?php echo SITE_BASE_URL; ?>department/reconciliation" class="btn btn-default portal-hero-btn">
							<i class="fa fa-check-circle"></i> Reconciliation Desk
						</a>
					</div>
				</div>
			</div>

			<!-- Quick Department Actions -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-th-large" style="color: #6d28d9;"></i> Departmental Reports &amp; Accounts Services
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo SITE_BASE_URL; ?>department/civil_accounts" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-book"></i>
						</div>
						<strong>Civil Accounts</strong>
						<span>Monthly Schedules</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo SITE_BASE_URL; ?>department/expenditure_report" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-line-chart"></i>
						</div>
						<strong>Expenditure</strong>
						<span>Grant Progress Reports</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo SITE_BASE_URL; ?>department/reconciliation" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple">
							<i class="fa fa-check-circle-o"></i>
						</div>
						<strong>Reconciliation</strong>
						<span>AC / DC &amp; Voucher Check</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo SITE_BASE_URL; ?>department/orders" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--amber">
							<i class="fa fa-bullhorn"></i>
						</div>
						<strong>Circulars</strong>
						<span>Departmental Notices</span>
					</a>
				</div>
			</div>

			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title" style="margin: 0;"><i class="fa fa-info-circle"></i> Departmental Reconciliation &amp; Accounts Guidelines</h3>
				</div>
				<div class="portal-card-body">
					<?php echo !empty($details['page_desc']) ? sanitize_cms_html((string)$details['page_desc']) : '<p style="margin-bottom:0;color:#64748b;">Select a departmental report or reconciliation service from the tiles above or left navigation menu.</p>'; ?>
				</div>
			</div>
		</div>
	</div>
</div>
