<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/treasury_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"><a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; Treasury &raquo; Profile													
			</div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
							echo '<div class="msg">'.$success.'</div>';
						  }else if($this->session->flashdata('success')){
							echo '<div class="msg">'.$this->session->flashdata('success').'</div>';
						  }
					 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
							echo '<div class="msg">'.$error.'</div>';
						  }else if($this->session->flashdata('error')){
							echo '<div class="msg">'.$this->session->flashdata('error').'</div>';
						  }
					 ?>
				</div>
			</div>
			<div class="login-box">
				<h4><strong>My Profile</strong></h4>
				<hr />
				<div class="error" style="color:red; margin-bottom:5px;">
					
				</div>
				<div class="row">
					<form id="login_form" method="post">
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="user_name">Name :</label>
									</div>
									<div class="col-sm-8">
										<input id="user_name" type="text" name="user_name" class="form-control" value="<?php echo isset($profile['user_name']) ? $profile['user_name'] : get_value('user_name')?>" placeholder="Enter Name" required>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="user_desig">Designation :</label>
									</div>
									<div class="col-sm-8">
										<input id="user_desig" type="text" name="user_desig" class="form-control" value="<?php echo isset($profile['user_desig']) ? $profile['user_desig'] : get_value('user_desig')?>" placeholder="Enter Designation" required> 
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="email">Email :</label>
									</div>
									<div class="col-sm-8">
										<input id="email" type="text" name="email" class="form-control" value="<?php echo isset($profile['emailid']) ? $profile['emailid'] : get_value('email')?>" placeholder="Enter email id" required>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="phone">Phone :</label>
									</div>
									<div class="col-sm-8">
										<input id="phone" type="text" name="phone" class="form-control" value="<?php echo isset($profile['mb_no']) ? $profile['mb_no'] : get_value('phone')?>" placeholder="Enter Mobile No" required> 
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="password">New Password :</label>
									</div>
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
									<div class="col-sm-4">
										<label for="confirm_password">Confirm Password :</label>
									</div>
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
									<div class="col-sm-4">
										<label>Write Image Code:</label>
									</div>
									<div class="col-sm-8"> <div class="captcha-control-wrap">
											<div class="captcha-img-holder"><?php echo $cap['image'];?></div>
											<button type="button" class="btn btn-default btn-refresh-captcha" onclick="reload_captcha()" title="Re-Generate Captcha" aria-label="Reload Captcha">
												<i class="fa fa-refresh" aria-hidden="true"></i>
											</button>
										</div>
										
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4"></div>
									<div class="col-sm-8">
										<input type="text" name="c_image" class="form-control" placeholder="Write image code"  autocomplete="off" required >
									</div>
								</div>
								<div>
									<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
								<div class="form-group row">
									<div class="col-sm-4"></div>
									<div class="col-sm-8">
										<button type="submit" class="btn btn-primary btn-block btn-login-submit" style="max-width:280px;">
										<i class="fa fa-save"></i> Save Changes
									</button>
									</div>
								</div>
							</form>
				</div>
			</div>
		</div>
	</div>
</div>