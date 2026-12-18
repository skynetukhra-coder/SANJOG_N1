<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_ersa_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>">E&amp;RSA Employee Dashboard</a> &raquo; <span>GPF Account & Annual Statements</span>
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp_ersa/dashboard'), 'E&amp;RSA Employee Dashboard', 'GPF Account & Annual Statements'); ?>
			<div class="portal-card">
				<div class="portal-card-header" style="display:flex; justify-content:space-between; align-items:center;">
					<h3 class="portal-card-title" style="margin:0;"><i class="fa fa-info-circle"></i> GPF Account & Annual Statements</h3>
					<span class="label label-primary">Fund Wing</span>
				</div>
				<div class="portal-card-body">
					<p style="margin-bottom:14px;">Welcome, <strong><?php echo html_escape($emp_data['empname'] ?? 'Colleague'); ?></strong>. Access your General Provident Fund (GPF) annual account statement, credit/debit ledgers, nomination status, and final payment rules directly via the GPF Subscriber Portal.</p>
					<div>
						<a href="<?php echo SITE_BASE_URL . "subs/login"; ?>" class="btn btn-primary" style="margin-right:8px; margin-bottom:8px;">GPF Subscriber Portal Login</a>
						<a href="<?php echo SITE_BASE_URL . "agae/rates_of_interest"; ?>" class="btn btn-default" style="margin-right:8px; margin-bottom:8px;">Rates of Interest</a>
						<a href="<?php echo base_url('emp_ersa/information'); ?>" class="btn btn-default" style="margin-bottom:8px;">My Service Profile</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
