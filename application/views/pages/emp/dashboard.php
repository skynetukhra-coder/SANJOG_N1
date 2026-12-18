<?php
$empName   = $header['name'] ?? ($profile['empname'] ?? ($emp_data['empname'] ?? 'Colleague'));
$empId     = $header['empid'] ?? ($profile['empid'] ?? ($emp_data['empid'] ?? 'N/A'));
$officeId  = $header['office_id'] ?? ($profile['office_id'] ?? ($emp_data['office_id'] ?? ''));
$desig     = $header['desig'] ?? ($profile['desig'] ?? ($emp_data['desig'] ?? ''));
$section   = $header['section'] ?? ($profile['section'] ?? ($emp_data['section'] ?? ''));
$gender    = $profile['gender'] ?? ($emp_data['gender'] ?? 'MALE');
$picture   = $profile['picture'] ?? ($emp_data['picture'] ?? '');
$avatarUrl = sanjog_employee_avatar_url($picture, $gender);
$avatarErr = sanjog_employee_avatar_onerror($gender);
$bdayCount = isset($birthday_count) ? (int)$birthday_count : 0;
$unreadCnt = isset($unread_msgs) ? (int)$unread_msgs : 0;
$leaveBal  = isset($leave_balances) && is_array($leave_balances) ? $leave_balances : array();
$orders    = isset($recent_orders) && is_array($recent_orders) ? $recent_orders : array();
?>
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
				<span><?php echo $this->lang->line('my_dash') ?: 'My Dashboard'; ?></span>
			</div>

			<div class="msg_cont">
				<?php if(isset($success) && !empty($success)): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo html_escape($success); ?></div>
				<?php elseif($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo html_escape($this->session->flashdata('success')); ?></div>
				<?php endif; ?>

				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo html_escape($error); ?></div>
				<?php elseif($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo html_escape($this->session->flashdata('error')); ?></div>
				<?php endif; ?>
			</div>

			<!-- Employee Personal Hero Banner -->
			<div class="portal-hero-banner">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8" style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
						<img src="<?php echo html_escape($avatarUrl); ?>" onerror="<?php echo $avatarErr; ?>" alt="<?php echo html_escape($empName); ?>" width="76" height="76" style="border-radius: 50%; border: 3px solid rgba(255,255,255,0.85); object-fit: cover; flex-shrink: 0;">
						<div>
							<span class="portal-hero-badge">
								<i class="fa fa-user"></i> <?php echo $this->lang->line('ess_portal_badge') ?: 'Employee Self-Service Portal'; ?>
							</span>
							<h2 class="portal-hero-title" style="margin-top: 4px;">
								Welcome, <?php echo html_escape($empName); ?>
							</h2>
							<p class="portal-hero-meta" style="margin-bottom: 0;">
								Employee PAN/ID: <strong><?php echo html_escape($empId); ?></strong>
								<?php if($officeId !== ''): ?> | Office ID: <strong><?php echo html_escape($officeId); ?></strong><?php endif; ?>
								<?php if($desig !== ''): ?> | <strong><?php echo html_escape($desig); ?></strong><?php endif; ?>
								<?php if($section !== ''): ?> (<?php echo html_escape($section); ?>)<?php endif; ?>
							</p>
						</div>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 12px; display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap;">
						<a href="<?php echo base_url('emp/birthday_list'); ?>" class="btn btn-warning portal-bday-btn" style="position: relative; font-weight: 700; border-radius: 8px; padding: 8px 14px;" title="View Colleagues Celebrating Birthdays Today">
							<i class="fa fa-birthday-cake" aria-hidden="true"></i> Today's Birthdays
							<?php if ($bdayCount > 0): ?>
								<span class="badge sanjog-bday-badge" style="position: absolute; top: -8px; right: -8px; background: #dc2626; color: #fff; border: 2px solid #fff; font-size: 11px; padding: 2px 6px; border-radius: 999px;"><?php echo $bdayCount; ?></span>
							<?php endif; ?>
						</a>
						<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-default portal-hero-btn">
							<i class="fa fa-external-link"></i> <?php echo $this->lang->line('open_ehrms_portal') ?: 'e-HRMS 2.0 Portal'; ?>
						</a>
					</div>
				</div>
			</div>

			<?php echo ehrms_archive_banner('Leave, Service Book, APAR, Property & Transfers'); ?>

			<!-- Logged-In Employee Profile & Archive Summary Cards -->
			<div class="row" style="margin-bottom: 20px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 10px;">
					<div class="portal-card" style="padding: 14px; text-align: center; height: 100%;">
						<div style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.72;">EL Archive Balance</div>
						<div style="font-size: 24px; font-weight: 800; color: var(--v2-sapphire, #1d5fa7); margin-top: 4px;"><?php echo isset($leaveBal['EL']) && $leaveBal['EL'] !== null ? html_escape((string)$leaveBal['EL']) : '—'; ?></div>
						<small style="opacity: 0.72;">HPL: <?php echo isset($leaveBal['HPL']) && $leaveBal['HPL'] !== null ? html_escape((string)$leaveBal['HPL']) : '—'; ?></small>
					</div>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 10px;">
					<div class="portal-card" style="padding: 14px; text-align: center; height: 100%;">
						<div style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.72;">CL / RH (<?php echo date('Y'); ?> Archive)</div>
						<div style="font-size: 24px; font-weight: 800; color: var(--v2-teal-700, #0f766e); margin-top: 4px;">
							<?php echo (isset($leaveBal['CL']) && $leaveBal['CL'] !== null ? html_escape((string)$leaveBal['CL']) : '—') . ' / ' . (isset($leaveBal['RH']) && $leaveBal['RH'] !== null ? html_escape((string)$leaveBal['RH']) : '—'); ?>
						</div>
						<small style="opacity: 0.72;">CCS Rules (8 CL / 2 RH)</small>
					</div>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 10px;">
					<a href="<?php echo base_url('emp/message_box'); ?>" class="portal-card" style="display: block; padding: 14px; text-align: center; text-decoration: none; height: 100%;">
						<div style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.72;">Unread Messages</div>
						<div style="font-size: 24px; font-weight: 800; color: var(--v2-sapphire, #1d5fa7); margin-top: 4px;"><?php echo $unreadCnt; ?></div>
						<small style="color: var(--v2-link, #0f766e);">Open Message Box &raquo;</small>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 10px;">
					<a href="<?php echo base_url('emp/documents'); ?>" class="portal-card" style="display: block; padding: 14px; text-align: center; text-decoration: none; height: 100%;">
						<div style="font-size: 11px; text-transform: uppercase; font-weight: 700; opacity: 0.72;">My Recent Orders</div>
						<div style="font-size: 24px; font-weight: 800; color: var(--v2-gold-600, #b45309); margin-top: 4px;"><?php echo count($orders); ?></div>
						<small style="color: var(--v2-link, #0f766e);">View My Documents &raquo;</small>
					</a>
				</div>
			</div>

			<!-- My Personal Details Card -->
			<div class="portal-card" style="margin-bottom: 22px;">
				<div class="portal-card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
					<h3 class="portal-card-title" style="margin: 0;"><i class="fa fa-user"></i> My Service &amp; Contact Profile</h3>
					<a href="<?php echo base_url('emp/information'); ?>" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> View / Edit Profile</a>
				</div>
				<div class="portal-card-body">
					<div class="row">
						<div class="col-sm-6">
							<p><strong>Designation:</strong> <?php echo html_escape($desig ?: 'Not specified'); ?></p>
							<p><strong>Section:</strong> <?php echo html_escape($section ?: 'Not specified'); ?></p>
							<p style="margin-bottom: 0;"><strong>Date of Birth:</strong> <?php echo !empty($profile['dob']) ? html_escape(get_datepicker_date($profile['dob'])) : 'N/A'; ?></p>
						</div>
						<div class="col-sm-6">
							<p><strong>Mobile No:</strong> <?php echo !empty($profile['mbno']) ? html_escape($profile['mbno']) : 'N/A'; ?></p>
							<p><strong>Official / NIC Email:</strong> <?php echo !empty($profile['nicmail']) ? html_escape($profile['nicmail']) : (!empty($profile['email']) ? html_escape($profile['email']) : 'N/A'); ?></p>
							<p style="margin-bottom: 0;"><strong>Date of Retirement:</strong> <?php echo !empty($profile['dor']) ? html_escape(get_datepicker_date($profile['dor'])) : 'N/A'; ?></p>
						</div>
					</div>
				</div>
			</div>

			<!-- Self-Service Action Center -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-flash" style="color: #2563eb;"></i> <?php echo $this->lang->line('quick_action_center') ?: 'Personal Action Center & Archives'; ?>
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/emp_form_sixteen'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-file-pdf-o"></i>
						</div>
						<strong>Form-16</strong>
						<span>My Tax Certificates</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/leave_balances'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-calendar-check-o"></i>
						</div>
						<strong>Leave Archive</strong>
						<span>Balances &amp; History</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('emp/documents'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--amber">
							<i class="fa fa-folder-open-o"></i>
						</div>
						<strong>My Orders</strong>
						<span>Office Orders Issued</span>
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

			<!-- Recent Office Orders Issued To Logged-in Employee -->
			<div class="portal-card">
				<div class="portal-card-header" style="display: flex; justify-content: space-between; align-items: center;">
					<h3 class="portal-card-title" style="margin: 0;"><i class="fa fa-file-text-o"></i> Office Orders Issued to You</h3>
					<a href="<?php echo base_url('emp/documents'); ?>" class="btn btn-default btn-xs">View All &raquo;</a>
				</div>
				<div class="portal-card-body">
					<?php if (!empty($orders)): ?>
						<div class="table-responsive">
							<table class="table table-bordered table-striped" style="margin-bottom: 0;">
								<thead>
									<tr>
										<th>Order ID</th>
										<th>Date</th>
										<th>Title / Details</th>
										<th>Attachment</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($orders as $ord): ?>
										<tr>
											<td>#<?php echo intval($ord['order_id'] ?? 0); ?></td>
											<td><?php echo !empty($ord['order_dt']) ? html_escape(get_datepicker_date($ord['order_dt'])) : '-'; ?></td>
											<td><?php echo html_escape(strip_tags((string)($ord['details'] ?? $ord['title'] ?? '-'))); ?></td>
											<td>
												<?php if (!empty(trim((string)($ord['attachment'] ?? '')))): ?>
													<?php foreach (explode(';', (string)$ord['attachment']) as $attFile): $attFile = trim($attFile); if ($attFile === '') continue; ?>
														<a href="<?php echo base_url('files/agae/circular_order/' . rawurlencode($attFile)); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-primary" style="margin-bottom:2px;"><i class="fa fa-download"></i> View</a>
													<?php endforeach; ?>
												<?php else: ?>
													<span>-</span>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php else: ?>
						<p style="color: #64748b; font-style: italic; margin-bottom: 0;">
							No personal office orders are linked to your Employee ID yet. General departmental circulars are available under <a href="<?php echo base_url('emp/circular'); ?>">Circular / Office Orders</a>.
						</p>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>
</div>
