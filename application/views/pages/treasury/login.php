<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator"></i>
				<a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
				<i class="fa fa-angle-right breadcrumb-separator"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('treasury_login') ?: 'Treasury Portal Login'; ?></span>
			</div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg alert alert-success">'.$success.'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg alert alert-success">'.$this->session->flashdata('success').'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg alert alert-danger">'.$error.'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg alert alert-danger">'.$this->session->flashdata('error').'</div>';
					  }
				 ?>
				</div>
			</div>
			<div class="login-box">
				<div class="portal-auth-header-band portal-band--blue">
					<div class="band-left">
						<div class="band-icon"><i class="fa fa-university"></i></div>
						<div>
							<h2>Treasury Officers &amp; Staff Portal</h2>
							<p>State Accounts, Monthly Accounts Compilation &amp; Inspection Reports</p>
						</div>
					</div>
					<div class="band-right hidden-xs">
						<span class="band-badge"><i class="fa fa-shield"></i> Treasury Officer</span>
					</div>
				</div>
				<div class="row">
					<div class="col-md-7 col-sm-12">
						<div class="login-inner-card">
							<div class="heading">
								<i class="fa fa-university"></i> <?php echo $this->lang->line('treasury_login'); ?>
							</div>
							<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
							<form id="login_form" method="post">
								<div class="form-group row">
									<label for="users" class="col-sm-4 control-label"><?php echo $this->lang->line('treasury_user_id'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<input id="users" type="text" name="users" class="form-control" placeholder="<?php echo $this->lang->line('enter_treasury_user_id'); ?>" required>
									</div>
								</div>
								<div class="form-group row">
									<label for="fld_password" class="col-sm-4 control-label"><?php echo $this->lang->line('password'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<input id="fld_password" type="password" name="password" autocomplete="off" class="form-control" placeholder="******" required>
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
								<div class="subheading"><i class="fa fa-university text-primary"></i> Treasury Officer Services</div>
								<ul class="instruction-list">
									<li>Monthly State Accounts Compilation &amp; Submissions</li>
									<li>Treasury Inspection Reports (IR) &amp; Compliance Slips</li>
									<li>Audit Matrix, Misclassification Review &amp; OB Suspense</li>
									<li>GIGW 3.0 Certified Institutional Treasury Gateway</li>
								</ul>
							</div>
							<div>
								<div class="subheading" style="margin-top:16px;"><i class="fa fa-link text-primary"></i> Treasury Actions</div>
								<div class="action-links-list">
									<a href="<?php echo base_url()?>treasury/forgot_password" class="action-link-item">
										<i class="fa fa-key"></i> <div><strong><?php echo $this->lang->line('forgot_pass'); ?> ?</strong><br><small style="color:#64748b; font-weight:normal;">Password reset for Treasury Officials</small></div>
									</a>
									<a href="<?php echo base_url()?>treasury/registration" class="action-link-item">
										<i class="fa fa-user-plus"></i> <div><strong><?php echo $this->lang->line('first_time_login'); ?> ? <?php echo $this->lang->line('click_here'); ?></strong><br><small style="color:#64748b; font-weight:normal;">New Treasury account activation</small></div>
									</a>
									<a href="<?php echo base_url()?>files/agae/circular_order/User_Manual_Treasury_Login.pdf" target="_blank" class="action-link-item manual-download-link" rel="noopener noreferrer">
										<i class="fa fa-file-pdf-o" style="color:#dc2626; background:#fee2e2;"></i> <div><strong>Download User Manual (PDF)</strong><br><small style="color:#64748b; font-weight:normal;">Official Treasury Portal operations manual</small></div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="login-note-card">
					<i class="fa fa-info-circle text-info"></i> <strong><u><?php echo $this->lang->line('note'); ?>:</u></strong> <?php echo $this->lang->line('submit_your'); ?> <strong>"<?php echo $this->lang->line('email_and_mobile'); ?>"</strong> to <a href="mailto:aoam.wbl.ae@cag.gov.in">aoam.wbl.ae@cag.gov.in</a>. <?php echo $this->lang->line('ignore_already_submited'); ?>.
				</div>
			</div>
		</div>
	</div>
</div>