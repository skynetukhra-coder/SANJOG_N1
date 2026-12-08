<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/subscribers_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<?php echo $this->lang->line('subscriber')?> &raquo; 
				<span><?php echo $this->lang->line('dashboard')?></span>										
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

			<!-- Subscriber Hero Welcome Banner -->
			<div class="portal-hero-banner">
				<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
					<div class="col-sm-8">
						<span class="portal-hero-badge">
							<i class="fa fa-shield"></i> GPF Subscriber Portal
						</span>
						<h2 class="portal-hero-title">
							Welcome, <?php echo htmlspecialchars($subscribers_data['fst_nme'].' '.$subscribers_data['mid_nme'].' '.$subscribers_data['lst_nme']); ?>
						</h2>
						<p class="portal-hero-meta">
							GPF A/C: <strong><?php echo htmlspecialchars($subscribers_data['series'].'/WB/'.$subscribers_data['ac_code']); ?></strong> | Employee Code: <strong><?php echo htmlspecialchars($subscribers_data['emp_code'] ?: 'N/A'); ?></strong>
						</p>
					</div>
					<div class="col-sm-4 text-right" style="margin-top: 10px;">
						<span style="font-size: 12.5px; opacity: 0.9; display: block; margin-bottom: 4px;">Nomination Status</span>
						<?php if($subscribers_data['nomination'] == 'Y'): ?>
							<span class="status-pill status-pill--success">
								<i class="fa fa-check-circle"></i> Registered
							</span>
						<?php else: ?>
							<span class="status-pill status-pill--warning">
								<i class="fa fa-clock-o"></i> Pending
							</span>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Quick Actions Grid -->
			<h4 class="portal-actions-heading">
				<i class="fa fa-th-large" style="color: #2563eb;"></i> Quick Services & Statements
			</h4>
			<div class="row" style="margin-bottom: 24px;">
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('subs/account_statement_last_year'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--blue">
							<i class="fa fa-file-text-o"></i>
						</div>
						<strong>Annual Statement</strong>
						<span>Latest FY Record</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('subs/account_statement_last_five_year'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--emerald">
							<i class="fa fa-history"></i>
						</div>
						<strong>Past Statements</strong>
						<span>Last 5 Financial Years</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('subs/missing_debit_credit'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--amber">
							<i class="fa fa-search-plus"></i>
						</div>
						<strong>Missing Credits</strong>
						<span>Unadjusted Subscriptions</span>
					</a>
				</div>
				<div class="col-sm-3 col-xs-6" style="margin-bottom: 14px;">
					<a href="<?php echo base_url('subs/final_payment_authority'); ?>" class="portal-action-tile">
						<div class="tile-icon-chip tile-icon-chip--purple">
							<i class="fa fa-check-square-o"></i>
						</div>
						<strong>Final Payment</strong>
						<span>Authority Status</span>
					</a>
				</div>
			</div>

			<!-- Subscriber Master Details Profile -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-user-circle"></i>
						Subscriber Profile Information
					</h3>
				</div>
				<div class="portal-card-body portal-card-body--flush">
					<div class="table-responsive">
						<table class="table modern-datatable-profile" style="margin-bottom: 0;">
							<tbody>
								<tr>
									<td class="lbl-cell">Full Name</td>
									<td class="val-cell"><strong><?php echo htmlspecialchars($subscribers_data['fst_nme'].' '.$subscribers_data['mid_nme'].' '.$subscribers_data['lst_nme']); ?></strong></td>
									<td class="lbl-cell">Father / Husband Name</td>
									<td class="val-cell"><?php echo htmlspecialchars($subscribers_data['nm_father_e'] ?: 'N/A'); ?></td>
								</tr>
								<tr>
									<td class="lbl-cell">GPF Series</td>
									<td class="val-cell"><span class="badge" style="background: #2563eb;"><?php echo htmlspecialchars($subscribers_data['series']); ?></span></td>
									<td class="lbl-cell">GPF A/C Number</td>
									<td class="val-cell"><strong><?php echo htmlspecialchars($subscribers_data['series'].'/WB/'.$subscribers_data['ac_code']); ?></strong></td>
								</tr>
								<tr>
									<td class="lbl-cell">Date of Birth</td>
									<td class="val-cell"><?php echo ($subscribers_data['dob'] != '1970-01-01 00:00:00' && !empty($subscribers_data['dob'])) ? get_date($subscribers_data['dob']) : 'N/A'; ?></td>
									<td class="lbl-cell">Date of Joining</td>
									<td class="val-cell"><?php echo ($subscribers_data['date_o_join'] != '1970-01-01 00:00:00' && !empty($subscribers_data['date_o_join'])) ? get_date($subscribers_data['date_o_join']) : 'N/A'; ?></td>
								</tr>
								<tr>
									<td class="lbl-cell">Gender</td>
									<td class="val-cell"><?php echo ($subscribers_data['sex'] == 'F') ? 'Female' : (($subscribers_data['sex'] == 'M') ? 'Male' : 'N/A'); ?></td>
									<td class="lbl-cell">Allotment Date</td>
									<td class="val-cell"><?php echo ($subscribers_data['allot_dt'] != '1970-01-01 00:00:00' && !empty($subscribers_data['allot_dt'])) ? get_date($subscribers_data['allot_dt']) : 'N/A'; ?></td>
								</tr>
								<tr>
									<td class="lbl-cell">Registered Mobile</td>
									<td class="val-cell"><i class="fa fa-phone" style="color: #64748b; margin-right: 6px;"></i> <?php echo htmlspecialchars($subscribers_data['mobile_no'] ?: 'Not Provided'); ?></td>
									<td class="lbl-cell">Registered Email</td>
									<td class="val-cell"><i class="fa fa-envelope-o" style="color: #64748b; margin-right: 6px;"></i> <?php echo htmlspecialchars($subscribers_data['email_id'] ?: 'Not Provided'); ?></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Official Helpdesk & Update Advisory Notice -->
			<div class="advisory-notice advisory-notice--info">
				<i class="fa fa-info-circle fa-lg"></i>
				<div>
					<strong>Need to update your registered mobile number or email ID?</strong><br>
					Please submit a written request through your DDO or send an official email mentioning your Full Name, Date of Birth, and GPF Account Number to: 
					<a href="mailto:edpfnd-agae-wb@nic.in" style="font-weight: 700; color: #0284c7; text-decoration: underline;">edpfnd-agae-wb@nic.in</a>.
				</div>
			</div>

		</div>
	</div>
</div>
