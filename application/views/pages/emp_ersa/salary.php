<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_ersa_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>">E&amp;RSA Employee Dashboard</a> &raquo; <span>Salary & Pay Slip Services</span>
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp_ersa/dashboard'), 'E&amp;RSA Employee Dashboard', 'Salary & Pay Slip Services'); ?>
			<?php echo ehrms_archive_banner('Salary & Pay Slip Services'); ?>
			<div class="portal-card">
				<div class="portal-card-header" style="display:flex; justify-content:space-between; align-items:center;">
					<h3 class="portal-card-title" style="margin:0;"><i class="fa fa-info-circle"></i> Salary & Pay Slip Services</h3>
					<span class="label label-primary">Salary & TDS</span>
				</div>
				<div class="portal-card-body">
					<p style="margin-bottom:14px;">Welcome, <strong><?php echo html_escape($emp_data['empname'] ?? 'Colleague'); ?></strong>. Monthly pay slips and salary disbursement statements are published through Government payment & HR systems. Income Tax Form-16 documents are accessible under your Documents section.</p>
					<div>
						<a href="https://e-hrms.gov.in" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="margin-right:8px; margin-bottom:8px;">Open e-HRMS 2.0 Portal</a>
						<a href="https://pfms.nic.in/Users/LoginDetails/NewLayoutLogin.aspx" target="_blank" rel="noopener noreferrer" class="btn btn-info" style="margin-right:8px; margin-bottom:8px;">Open PFMS Portal (Pay & Bills)</a>
						<a href="<?php echo base_url('emp_ersa/information'); ?>" class="btn btn-default" style="margin-bottom:8px;">My Service Profile</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
