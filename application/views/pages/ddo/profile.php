<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/ddo_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; DDO &raquo; Profile												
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
			<div class="login-box" style="max-width:700px; margin:0 auto 25px;">
				<div class="heading"><i class="fa fa-user"></i> Update Profile</div>
				<div class="error" style="color:red; margin-bottom:10px; font-weight:600;"></div>
				<form id="login_form" method="post">
					<div class="form-group row">
						<label for="user_name" class="col-sm-4 control-label">Name: <span class="required_star">*</span></label>
						<div class="col-sm-8">
							<input id="user_name" type="text" name="user_name" class="form-control" value="<?php echo isset($profile['user_name']) ? $profile['user_name']: get_value('user_name')?>" placeholder="Enter full name" required>
						</div>
					</div>
					<div class="form-group row">
						<label for="user_desig" class="col-sm-4 control-label">Designation: <span class="required_star">*</span></label>
						<div class="col-sm-8">
							<input id="user_desig" type="text" name="user_desig" class="form-control" value="<?php echo isset($profile['user_desig']) ? $profile['user_desig']: get_value('user_desig')?>" placeholder="Enter official designation" required>
						</div>
					</div>
					<div class="form-group row">
						<label for="email" class="col-sm-4 control-label">Email: <span class="required_star">*</span></label>
						<div class="col-sm-8">
							<input id="email" type="email" name="email" class="form-control" value="<?php echo isset($profile['emailid']) ? $profile['emailid']: get_value('email')?>" placeholder="official.email@gov.in" required>
						</div>
					</div>
					<div class="form-group row">
						<label for="phone" class="col-sm-4 control-label">Phone: <span class="required_star">*</span></label>
						<div class="col-sm-8">
							<input id="phone" type="tel" name="phone" class="form-control" value="<?php echo isset($profile['mb_no']) ? $profile['mb_no']: get_value('phone')?>" placeholder="10-digit mobile number" maxlength="10" required> 
						</div>
					</div>
					<div class="form-group row">
						<label for="password" class="col-sm-4 control-label">New Password:</label>
						<div class="col-sm-8">
							<div class="password-toggle-group">
								<input type="password" id="password" name="password" class="form-control" placeholder="Leave blank if not changing" autocomplete="new-password">
								<button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password', 'pwdToggleIcon1')" title="Toggle Password Visibility" aria-label="Toggle Password Visibility">
									<i class="fa fa-eye" id="pwdToggleIcon1" aria-hidden="true"></i>
								</button>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<label for="confirm_password" class="col-sm-4 control-label">Confirm Password:</label>
						<div class="col-sm-8">
							<div class="password-toggle-group">
								<input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm new password" autocomplete="new-password">
								<button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('confirm_password', 'pwdToggleIcon2')" title="Toggle Password Visibility" aria-label="Toggle Password Visibility">
									<i class="fa fa-eye" id="pwdToggleIcon2" aria-hidden="true"></i>
								</button>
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
					<div class="form-group row" style="margin-top:20px;">
						<div class="col-sm-8 col-sm-offset-4">
							<button type="submit" class="btn btn-primary btn-block btn-login-submit">
								<i class="fa fa-save"></i> Save Changes
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
