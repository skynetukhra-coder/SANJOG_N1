<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('department'); ?> &raquo; <?php echo $this->lang->line('reset_pass'); ?>													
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
			<div class="login-box-single">
				<div class="login-inner-card">
					<div class="heading">
						<i class="fa fa-lock"></i> <?php echo $this->lang->line('reset_pass'); ?>
					</div>
					<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
					<form id="login_form" method="post" onsubmit="return check_validation()">
						<div class="form-group row">
							<label for="password" class="col-sm-4 control-label"><?php echo $this->lang->line('new_pass'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<div class="password-toggle-group">
									<input id="password" type="password" name="pass" class="form-control" placeholder="Enter new password" autocomplete="new-password" required>
									<button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password', 'pwdToggleIcon1')" title="Toggle Password Visibility" aria-label="Toggle Password Visibility">
										<i class="fa fa-eye" id="pwdToggleIcon1" aria-hidden="true"></i>
									</button>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label for="confirm_password" class="col-sm-4 control-label"><?php echo $this->lang->line('confirm_pass'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<div class="password-toggle-group">
									<input id="confirm_password" type="password" name="confirm_password" class="form-control" placeholder="Confirm new password" autocomplete="new-password" required>
									<button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('confirm_password', 'pwdToggleIcon2')" title="Toggle Password Visibility" aria-label="Toggle Password Visibility">
										<i class="fa fa-eye" id="pwdToggleIcon2" aria-hidden="true"></i>
									</button>
								</div>
							</div>
						</div>
						<div>
							<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
						<div class="form-group row" style="margin-top:20px;">
							<div class="col-sm-8 col-sm-offset-4">
								<button type="submit" class="btn btn-primary btn-block btn-login-submit">
									<i class="fa fa-check-circle"></i> <?php echo $this->lang->line('submit'); ?>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function check_validation(){
	var error = false;
	if($.trim($('#password').val()) == ''){
		error = true;
	}
	if($.trim($('#confirm_password').val()) == ''){
		error = true;
	}
	if($.trim($('#password').val()) != $.trim($('#confirm_password').val())){
		$('.error').text('<?php echo $this->lang->line('pass_conf_pass_not_matched'); ?>');
		return false;
	}
	if(error){
		$('.error').text('<?php echo $this->lang->line('all_maindatory_fields'); ?>');
		return false;
	}else{
		$('.error').text('');
		return true;
	}
	return false;
}
</script>
