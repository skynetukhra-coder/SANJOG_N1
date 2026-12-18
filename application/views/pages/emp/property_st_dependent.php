<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Asset Declaration (Dependent) </div>
			<div class="login-box">
				<?php echo ehrms_archive_banner('Immovable Property / Asset Declarations (Dependent)'); ?>
				<div class="new-cont medium whats-new" style="margin-bottom:14px;">
					<ul class="nav nav-tabs">
						<li><a href="<?php echo base_url('emp/property_st_self'); ?>">Asset Declaration for Self</a></li>
						<li class="active"><a href="<?php echo base_url('emp/property_st_dependent'); ?>">Asset Declaration for Dependent</a></li>
						<li><a href="<?php echo base_url('emp/property_statement'); ?>">Property Statement Archive</a></li>
					</ul>
				</div>
				<?php echo ehrms_redirect_card('Annual Property Return (Dependent)', 'View Archived Property Statements', base_url('emp/property_statement'), 'Previously submitted dependent property declarations remain available for viewing and PDF download on SANJOG. All new annual property filings must be completed via Central Government e-HRMS 2.0.'); ?>
				<?php if (!empty($application['applied_on'])): ?>
					<p class="text-muted"><strong>Last recorded filing on SANJOG:</strong> <?php echo html_escape(get_datepicker_date($application['applied_on'])); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
