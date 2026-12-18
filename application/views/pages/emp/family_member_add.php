<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Family Member Records </div>
			<div class="login-box">
				<?php echo ehrms_archive_banner('Family Member & Service Book Records'); ?>
				<?php echo ehrms_redirect_card('Add / Update Family Member', 'View Family Records (Archive)', base_url('emp/family'), 'Previously recorded family member and dependent details remain preserved read-only on SANJOG. New family member additions or nominations are handled on Central Government e-HRMS 2.0.'); ?>
			</div>
		</div>
	</div>
</div>
