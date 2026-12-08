<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<?php echo $this->lang->line('employee'); ?> &raquo; 
				<span><?php echo $this->lang->line('my_dash') ?: 'Dashboard'; ?></span> 
			</div>

			<div class="msg_cont">
				<?php if(isset($success) && !empty($success)): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $success; ?></div>
				<?php elseif($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
				<?php endif; ?>

				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
				<?php elseif($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
				<?php endif; ?>
			</div>

			<!-- Employee Executive Hero Banner -->
			<div class="portal-hero-banner">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-id-badge"></i> Employee Self-Service Portal
						</span>
						<h2 class="portal-hero-title">
							Welcome, <?php echo htmlspecialchars($this->session->userdata('emp_name') ?: ($header['name'] ?? 'Colleague')); ?>
						</h2>
						<p class="portal-hero-meta">
							Employee ID: <strong><?php echo htmlspecialchars($header['empid'] ?? $this->session->userdata('empid') ?? 'N/A'); ?></strong> 
							<?php if(!empty($header['desig'])): ?>
								| Designation: <strong><?php echo htmlspecialchars($header['desig']); ?></strong>
							<?php endif; ?>
							<?php if(!empty($header['section'])): ?>
								| Section: <strong><?php echo htmlspecialchars($header['section']); ?></strong>
							<?php endif; ?>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-default" style="background: #ffffff; color: #1e3a8a; border: none; font-weight: 700; padding: 8px 18px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
							<i class="fa fa-external-link"></i> Open e-HRMS 2.0 Portal
						</a>
					</div>
				</div>
			</div>

			<?php echo ehrms_archive_banner('Leave, Service Book, APAR, Property & Transfers'); ?>

			<!-- Self-Service Action Center -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-flash" style="color: #2563eb;"></i> Quick Action Center
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/leave_credit_clrh'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-calendar-check-o"></i>
						</div>
						<strong>Leave Balance</strong>
						<span>CL / RH & Other Leaves</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/documents'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-file-pdf-o"></i>
						</div>
						<strong>My Orders</strong>
						<span>Office Orders & Slips</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/circular'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--amber">
							<i class="fa fa-bullhorn"></i>
						</div>
						<strong>Circulars</strong>
						<span>Notices & Notifications</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/epabx'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple">
							<i class="fa fa-phone"></i>
						</div>
						<strong>EPABX Directory</strong>
						<span>Internal Extensions</span>
					</a>
				</div>
			</div>

			<!-- Official Notice Board & Announcements -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-newspaper-o"></i>
						Latest Official Notice & Examination Information
					</h3>
				</div>
				<div class="portal-card-body" style="line-height: 1.7; color: #334155;">
					<?php if(!empty($details['page_desc'])): ?>
						<?php echo $details['page_desc']; ?>
					<?php else: ?>
						<p style="color: #64748b; font-style: italic; margin-bottom: 0;">
							No new official notices posted at this moment. Please check the Circular / Office Orders section for recent notifications.
						</p>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
</div>
