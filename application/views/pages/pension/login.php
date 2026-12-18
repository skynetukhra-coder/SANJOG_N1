<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator"></i>
				<a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
				<i class="fa fa-angle-right breadcrumb-separator"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('pen_login') ?: 'Pension Status & Login'; ?></span>
			</div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
							echo '<div class="msg alert alert-success">'.html_escape($success).'</div>';
						  }else if($this->session->flashdata('success')){
							echo '<div class="msg alert alert-success">'.html_escape($this->session->flashdata('success')).'</div>';
						  }
					 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
							echo '<div class="msg alert alert-danger">'.html_escape($error).'</div>';
						  }else if($this->session->flashdata('error')){
							echo '<div class="msg alert alert-danger">'.html_escape($this->session->flashdata('error')).'</div>';
						  }
					 ?>
				</div>
			</div>
			<div class="login-box">
				<div class="portal-auth-header-band portal-band--emerald">
					<div class="band-left">
						<div class="band-icon"><i class="fa fa-list-alt"></i></div>
						<div>
							<h2>Pension Verification &amp; Tracking Portal</h2>
							<p>Final Payment Cases, PPO Dispatch Status &amp; Pensioner Services</p>
						</div>
					</div>
					<div class="band-right hidden-xs">
						<span class="band-badge"><i class="fa fa-shield"></i> Pensioner Desk</span>
					</div>
				</div>
				<div class="row">
					<div class="col-md-7 col-sm-12">
						<div class="login-inner-card">
							<div class="heading">
								<i class="fa fa-user"></i> <?php echo $this->lang->line('pen_login') ? $this->lang->line('pen_login') : 'Pension Login'; ?>
							</div>
							<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
							<form id="login_form" method="post">
								<div class="form-group row">
									<label for="ddo_code" class="col-sm-4 control-label"><?php echo $this->lang->line('pen_user_id') ? $this->lang->line('pen_user_id') : 'Pension User ID'; ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<input id="ddo_code" type="text" name="ddo_code" class="form-control" placeholder="Enter Pension ID" required>
									</div>
								</div>
								<div class="form-group row">
									<label for="fld_password" class="col-sm-4 control-label"><?php echo $this->lang->line('password'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<div class="password-toggle-group">
											<input id="fld_password" type="password" name="password" autocomplete="off" class="form-control" placeholder="******" required>
											<button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('fld_password', this)" title="Show/Hide Password" aria-label="Toggle password visibility"><i class="fa fa-eye" aria-hidden="true"></i></button>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<label for="fld_c_image" class="col-sm-4 control-label"><?php echo $this->lang->line('write_image_code'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<div class="captcha-control-wrap">
											<div class="captcha-img-holder">
												<?php echo $cap['image'];?>
											</div>
											<button type="button" class="btn btn-default btn-refresh-captcha" onclick="reload_captcha()" title="Re-Generate Captcha" aria-label="Reload Captcha">
												<i class="fa fa-refresh" aria-hidden="true"></i>
											</button>
										</div>
										<input id="fld_c_image" type="text" name="c_image" class="form-control captcha-input" placeholder="<?php echo $this->lang->line('write_image_code'); ?>" autocomplete="off" required>
									</div>
								</div>
								<div>
									<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
								<div class="form-group row">
									<div class="col-sm-8 col-sm-offset-4">
										<button type="submit" class="btn btn-primary btn-block btn-login-submit">
											<i class="fa fa-sign-in"></i> <?php echo $this->lang->line('submit'); ?>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="col-md-5 col-sm-12">
						<div class="instruction-box">
							<div>
								<div class="subheading"><i class="fa fa-list-alt text-primary"></i> Pension Tracking &amp; Entitlements</div>
								<ul class="instruction-list">
									<li>Track Final Payment Cases &amp; Pension Sanctions</li>
									<li>Real-time PPO / FPPO Dispatch Status Check</li>
									<li>Online Verification &amp; Pensioner's Half Download</li>
									<li>GIGW 3.0 Compliant Citizen Entitlement Services</li>
								</ul>
							</div>
							<div>
								<div class="subheading" style="margin-top:16px;"><i class="fa fa-link text-primary"></i> Direct Citizen Services</div>
								<div class="action-links-list">
									<a href="<?php echo base_url('pension/final_payment_cases'); ?>" class="action-link-item">
										<i class="fa fa-search"></i> <div><strong>Track Final Payment Cases</strong><br><small style="color:#64748b; font-weight:normal;">Direct search by Receipt No or Employee Name</small></div>
									</a>
									<a href="<?php echo base_url('pension/pensioners_copy_download'); ?>" class="action-link-item">
										<i class="fa fa-download"></i> <div><strong>Download Pensioner Copy</strong><br><small style="color:#64748b; font-weight:normal;">Access authenticated PPO / FPPO documents</small></div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="login-note-card">
					<i class="fa fa-info-circle text-info"></i> <strong><u><?php echo $this->lang->line('note'); ?>:</u></strong> <?php echo $this->lang->line('submit_your'); ?> <strong>"<?php echo $this->lang->line('email_and_mobile'); ?>"</strong> to <a href="mailto:edpfnd-agae-wb@nic.in">edpfnd-agae-wb@nic.in</a>. <?php echo $this->lang->line('ignore_already_submited'); ?>.
				</div>
			</div>
		</div>
	</div>
</div>