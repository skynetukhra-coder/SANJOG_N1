<?php
$username = isset($row['admin_username']) ? $row['admin_username'] : '';
$admin_type_name = isset($row['admin_type_name']) ? $row['admin_type_name'] : '';
$name = isset($row['admin_name']) ? $row['admin_name'] : '';
$email = isset($row['admin_email']) ? $row['admin_email'] : '';
$wing = isset($row['admin_type_id']) ? $row['admin_type_id'] : '';
$status = isset($row['admin_status']) ? $row['admin_status'] : '';
?>
<div class="row-fluid">
	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">My Profile</div>
		</div>
		<div class="block-content collapse in">
			<div class="span12">
				<form id="form_sample_1" method="post" class="form-horizontal" novalidate="novalidate">
					<fieldset>
					<div class="control-group">
						<label class="control-label">Admin Type<span class="required">*</span></label>
						<div class="controls">
							<input name="username" type="text" value="<?php echo set_value('admin_type_name',$admin_type_name)?>" class="span12 m-wrap" readonly>
						</div>
					</div>
					<div class="control-group">
						<label class="control-label">Username<span class="required">*</span></label>
						<div class="controls">
							<input name="username" type="text" value="<?php echo set_value('username',$username)?>" class="span12 m-wrap" readonly>
						</div>
					</div>
					<div class="control-group">
						<label class="control-label">Name<span class="required">*</span></label>
						<div class="controls">
							<input type="text" name="name" value="<?php echo set_value('name',$name)?>" data-required="1" class="span12 m-wrap" required>
						</div>
					</div>
					<div class="control-group">
						<label class="control-label">Email<span class="required">*</span></label>
						<div class="controls">
							<input name="email" type="email" value="<?php echo set_value('email',$email)?>" class="span12 m-wrap" required>
						</div>
					</div>
					<div>
						<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
					<div class="form-actions">
						<button type="submit" class="btn btn-success"><?php echo $this->uri->segment(4) > 0 ? 'Update' : 'Submit' ?></button>
					</div>
					</fieldset>
				</form>
			</div>
		</div>
	</div>

	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">Two-Factor Authentication (TOTP MFA)</div>
		</div>
		<div class="block-content collapse in">
			<div class="span12">
				<?php $newBackupCodes = $this->session->flashdata('mfa_backup_codes'); ?>
				<?php if (!empty($newBackupCodes) && is_array($newBackupCodes)) : ?>
					<div class="alert alert-warning" role="alert">
						<strong>One-Time Backup Codes (save securely — shown only once):</strong>
						<p style="margin:6px 0 0;font-family:monospace;"><?php echo html_escape(implode('  |  ', $newBackupCodes)); ?></p>
					</div>
				<?php endif; ?>

				<?php if (!empty($row['mfa_enabled'])) : ?>
					<p><span class="label label-success">2FA Enabled</span> &nbsp; Your admin account requires an authenticator code on every login.</p>
					<form method="post" action="<?php echo ADMIN_BASE_URL . 'profile/disable_mfa'; ?>" class="form-horizontal" style="margin-top:12px;">
						<input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
						<div class="control-group">
							<label class="control-label" for="disable_mfa_password">Current Password<span class="required">*</span></label>
							<div class="controls">
								<input id="disable_mfa_password" name="current_password" type="password" required class="span6 m-wrap" autocomplete="current-password" placeholder="Confirm current password to disable 2FA">
							</div>
						</div>
						<div class="form-actions">
							<button type="submit" class="btn btn-danger">Disable 2FA</button>
						</div>
					</form>
				<?php else : ?>
					<p><span class="label label-important">2FA Not Enabled</span> &nbsp; Scan the QR code below using Google/Microsoft Authenticator or FreeOTP, then enter the 6-digit code to activate.</p>
					<?php if (!empty($mfa_qr_data_uri)) : ?>
						<div style="margin:12px 0;">
							<img src="<?php echo $mfa_qr_data_uri; ?>" alt="TOTP MFA QR Code" style="border:1px solid #cbd5e1;padding:6px;background:#fff;border-radius:6px;" />
						</div>
					<?php endif; ?>
					<?php if (!empty($mfa_setup_secret)) : ?>
						<p>Manual setup key: <code><?php echo html_escape($mfa_setup_secret); ?></code></p>
					<?php endif; ?>
					<form method="post" action="<?php echo ADMIN_BASE_URL . 'profile/enable_mfa'; ?>" class="form-horizontal">
						<input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
						<div class="control-group">
							<label class="control-label" for="totp_code">6-Digit Verification Code<span class="required">*</span></label>
							<div class="controls">
								<input id="totp_code" name="totp_code" type="text" required maxlength="8" class="span4 m-wrap" placeholder="123456" autocomplete="one-time-code" inputmode="numeric">
							</div>
						</div>
						<div class="form-actions">
							<button type="submit" class="btn btn-primary">Verify &amp; Enable 2FA</button>
						</div>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
