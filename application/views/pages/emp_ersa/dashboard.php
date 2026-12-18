<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_ersa_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
				E&amp;RSA Employee Portal &raquo;
				<span>Dashboard</span>
			</div>

			<div class="portal-hero-banner">
				<div class="row" style="display:flex;align-items:center;flex-wrap:wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge"><i class="fa fa-user" aria-hidden="true"></i> E&amp;RSA Employee Portal</span>
						<h1 class="portal-hero-title" style="margin-top:8px;">Welcome, <?php echo html_escape($emp_data['empname'] ?? 'Colleague'); ?></h1>
						<p class="portal-hero-meta">
							Employee ID: <strong><?php echo html_escape($emp_data['empid'] ?? 'N/A'); ?></strong>
							<?php if (!empty($emp_data['desig'])) : ?>
								| Designation: <strong><?php echo html_escape($emp_data['desig']); ?></strong>
							<?php endif; ?>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top:10px;">
						<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-default" style="background:#ffffff;color:#1e3a8a;border:none;font-weight:700;padding:8px 18px;border-radius:8px;">
							<i class="fa fa-external-link" aria-hidden="true"></i> Open e-HRMS 2.0
						</a>
					</div>
				</div>
			</div>

			<?php echo $ehrms_archive_notice ?? ehrms_archive_banner('E&RSA HR Records'); ?>

			<h2 class="portal-actions-heading"><i class="fa fa-flash" aria-hidden="true"></i> Quick Self-Service Actions</h2>
			<div class="row" style="margin-bottom:24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom:14px;">
					<a href="<?php echo SITE_BASE_URL; ?>emp_ersa/information" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue"><i class="fa fa-user" aria-hidden="true"></i></div>
						<strong>My Information</strong>
						<span>Personal &amp; Posting Details</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom:14px;">
					<a href="<?php echo SITE_BASE_URL; ?>emp_ersa/documents" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></div>
						<strong>My Documents</strong>
						<span>Office Orders &amp; Slips</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom:14px;">
					<a href="<?php echo SITE_BASE_URL; ?>emp_ersa/service_book" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--amber"><i class="fa fa-book" aria-hidden="true"></i></div>
						<strong>Service Book</strong>
						<span>Archived Historical Copy</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom:14px;">
					<a href="<?php echo SITE_BASE_URL; ?>emp_ersa/profile" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple"><i class="fa fa-cog" aria-hidden="true"></i></div>
						<strong>Update Profile</strong>
						<span>Contact &amp; Password</span>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
