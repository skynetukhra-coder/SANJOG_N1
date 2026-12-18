<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_gssa_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>">G&amp;SSA Employee Dashboard</a> &raquo; <span>Employee Loans & Advances (HBA / Festival / Computer)</span>
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp_gssa/dashboard'), 'G&amp;SSA Employee Dashboard', 'Employee Loans & Advances (HBA / Festival / Computer)'); ?>
			<?php echo ehrms_archive_banner('Employee Loans & Advances (HBA / Festival / Computer)'); ?>
			<div class="portal-card">
				<div class="portal-card-header" style="display:flex; justify-content:space-between; align-items:center;">
					<h3 class="portal-card-title" style="margin:0;"><i class="fa fa-info-circle"></i> Employee Loans & Advances (HBA / Festival / Computer)</h3>
					<span class="label label-primary">e-HRMS 2.0</span>
				</div>
				<div class="portal-card-body">
					<p style="margin-bottom:14px;">Welcome, <strong><?php echo html_escape($emp_data['empname'] ?? 'Colleague'); ?></strong>. Fresh applications for House Building Advance (HBA) and other employee advances have migrated to e-HRMS 2.0. For GPF Temporary Advances / Withdrawals, check the GPF Subscriber Portal.</p>
					<div>
						<a href="https://e-hrms.gov.in" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="margin-right:8px; margin-bottom:8px;">Apply on e-HRMS 2.0 Portal</a>
						<a href="<?php echo SITE_BASE_URL . "subs/login"; ?>" class="btn btn-default" style="margin-right:8px; margin-bottom:8px;">GPF Subscriber Portal</a>
						<a href="<?php echo base_url('emp_gssa/information'); ?>" class="btn btn-default" style="margin-bottom:8px;">My Service Profile</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
