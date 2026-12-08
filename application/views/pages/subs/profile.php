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
				<?php echo $this->lang->line('subscriber'); ?> &raquo; 
				<span><?php echo $this->lang->line('update_profile') ?: 'Profile & Security'; ?></span>												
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

			<!-- Subscriber Master Profile Card -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-user-circle"></i>
						Subscriber Registered Profile
					</h3>
				</div>
				<div class="portal-card-body portal-card-body--flush">
					<div class="table-responsive">
						<table class="table modern-datatable-profile" style="margin-bottom: 0;">
							<tbody>
								<tr>
									<td class="lbl-cell">Subscriber Name</td>
									<td class="val-cell"><strong><?php echo htmlspecialchars(trim(($profile['fst_nme'] ?? '').' '.($profile['mid_nme'] ?? '').' '.($profile['lst_nme'] ?? ''))); ?></strong></td>
									<td class="lbl-cell">Date of Birth</td>
									<td class="val-cell"><?php echo get_datepicker_date($profile['dob'] ?? ''); ?></td>
								</tr>
								<tr>
									<td class="lbl-cell">GPF Series & A/C No.</td>
									<td class="val-cell">
										<span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 12.5px; padding: 4px 10px; border: 1px solid #bfdbfe;">
											<?php echo htmlspecialchars(($profile['series'] ?? '').' / WB / '.($profile['ac_code'] ?? '')); ?>
										</span>
									</td>
									<td class="lbl-cell">IFMS Employee ID</td>
									<td class="val-cell"><strong><?php echo htmlspecialchars($profile['emp_code'] ?? 'N/A'); ?></strong></td>
								</tr>
								<tr>
									<td class="lbl-cell">Registered Mobile</td>
									<td class="val-cell"><i class="fa fa-phone" style="color: #64748b; margin-right: 6px;"></i> <?php echo htmlspecialchars($profile['mobile_no'] ?? 'Not Provided'); ?></td>
									<td class="lbl-cell">Registered Email</td>
									<td class="val-cell"><i class="fa fa-envelope-o" style="color: #64748b; margin-right: 6px;"></i> <?php echo htmlspecialchars($profile['email_id'] ?? 'Not Provided'); ?></td>
								</tr>
								<tr>
									<td class="lbl-cell">Current Mapped DDO</td>
									<td class="val-cell" colspan="3"><?php echo htmlspecialchars($profile['cur_ddo'] ?? 'N/A'); ?></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Password & Security Update Card -->
			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-lock"></i>
						Update Portal Password
					</h3>
				</div>
				<div class="portal-card-body" style="max-width: 680px;">
					<form id="login_form" method="post">
						<div class="form-group row">
							<label for="fld_password" class="col-sm-4 control-label">New Password: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<input id="fld_password" type="password" name="password" class="form-control" placeholder="Enter new strong password" required autocomplete="new-password">
								<small style="color: #64748b; margin-top: 4px; display: block;">Use at least 8 characters with a mix of letters, numbers, and symbols.</small>
							</div>
						</div>
						<div class="form-group row">
							<label for="fld_confirm_password" class="col-sm-4 control-label">Confirm Password: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<input id="fld_confirm_password" type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required autocomplete="new-password">
							</div>
						</div>
						<div class="form-group row">
							<label for="fld_c_image" class="col-sm-4 control-label"><?php echo $this->lang->line('write_image_code'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<div class="captcha-control-wrap" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
									<div class="captcha-img-holder">
										<?php echo $cap['image'];?>
									</div>
									<button type="button" class="btn btn-default btn-refresh-captcha" onclick="reload_captcha()" title="Re-Generate Captcha" style="height: 38px; width: 38px; padding: 0;">
										<i class="fa fa-refresh"></i>
									</button>
								</div>
								<input id="fld_c_image" type="text" name="c_image" class="form-control captcha-input" placeholder="<?php echo $this->lang->line('write_image_code'); ?>" autocomplete="off" required>
							</div>
						</div>
						<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<div class="form-group row" style="margin-top: 18px;">
							<div class="col-sm-8 col-sm-offset-4">
								<button type="submit" class="btn btn-primary" style="padding: 9px 24px; border-radius: 6px; font-weight: 700;">
									<i class="fa fa-check-circle"></i> Update Password
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>

			<!-- Official Helpdesk & Update Advisory Notice -->
			<div class="advisory-notice advisory-notice--info">
				<i class="fa fa-info-circle fa-lg"></i>
				<div>
					<strong>Need to update your personal details (Name, DOB, Mobile, or Email)?</strong><br>
					Please submit a formal written request through your Drawing & Disbursing Officer (DDO) or email the Fund Section at: 
					<a href="mailto:edpfnd-agae-wb@nic.in" style="font-weight: 700; color: #0284c7; text-decoration: underline;">edpfnd-agae-wb@nic.in</a>.
				</div>
			</div>

		</div>
	</div>
</div>
