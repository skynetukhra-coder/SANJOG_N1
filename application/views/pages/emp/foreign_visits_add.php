<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Foreign Visits </div>
			<div class="login-box">
				<?php echo ehrms_archive_banner('Foreign Visits & Passport NOC'); ?>
				<?php echo ehrms_redirect_card('Add Foreign Visit Record', 'View Foreign Visit Records (Archive)', base_url('emp/foreign_visits'), 'All past foreign visit declarations remain archived read-only on SANJOG. New prior intimations, NOC applications, and foreign travel entries are processed on Central Government e-HRMS 2.0.'); ?>
			</div>
		</div>
	</div>
</div>
