<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_gssa_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>">G&amp;SSA Employee Dashboard</a> &raquo; <span>Leave Account & CCS Rules</span>
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp_gssa/dashboard'), 'G&amp;SSA Employee Dashboard', 'Leave Account & CCS Rules'); ?>
			<?php echo ehrms_archive_banner('Leave Account & CCS Rules'); ?>
			<div class="portal-card">
				<div class="portal-card-header" style="display:flex; justify-content:space-between; align-items:center;">
					<h3 class="portal-card-title" style="margin:0;"><i class="fa fa-info-circle"></i> Leave Account & CCS Rules</h3>
					<span class="label label-primary">e-HRMS 2.0</span>
				</div>
				<div class="portal-card-body">
					<p style="margin-bottom:14px;">Welcome, <strong><?php echo html_escape($emp_data['empname'] ?? 'Colleague'); ?></strong>. New Casual Leave (8 days/yr), Earned Leave, HPL, and Child Care Leave applications are processed on Central Government e-HRMS 2.0. Existing SANJOG records remain intact read-only.</p>
					<div>
						<a href="https://e-hrms.gov.in" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="margin-right:8px; margin-bottom:8px;">Apply / Check Leave on e-HRMS 2.0</a>
						<a href="<?php echo base_url('emp_gssa/information'); ?>" class="btn btn-default" style="margin-bottom:8px;">My Service Profile</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
