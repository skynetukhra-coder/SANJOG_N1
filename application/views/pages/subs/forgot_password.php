<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('gpf_status_login'); ?> &raquo; <?php echo $this->lang->line('forgot_pass'); ?>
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
						<i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_pass'); ?>
					</div>
					<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
					<form id="login_form" method="post" onsubmit="return check_validation()">
						<div class="form-group row">
							<label for="series_code" class="col-sm-4 control-label"><?php echo $this->lang->line('series_code'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<select class="form-control" id="series_code" name="series" required>
									<option value="">--- <?php echo $this->lang->line('choose_series_code'); ?> ---</option>
									<?php
										if(isset($series_codes)){
											foreach($series_codes as $code){
												echo '<option value="'.$code['series'].'">'.$code['series'].'</option>';
											}
										}
									?>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="gpf_no" class="col-sm-4 control-label"><?php echo $this->lang->line('gpf_no'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<input id="gpf_no" type="number" name="gpf_account" class="form-control" placeholder="9999 (Numeric part only)" required>
							</div>
						</div>
						<div class="form-group row">
							<label for="datepicker" class="col-sm-4 control-label"><?php echo $this->lang->line('date_of_birth'); ?>: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<input id="datepicker" type="text" name="dob" class="form-control" placeholder="dd-mm-yyyy" autocomplete="bday" data-lpignore="true" required>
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
									<i class="fa fa-paper-plane"></i> <?php echo $this->lang->line('submit'); ?>
								</button>
							</div>
						</div>
						<div class="text-center" style="margin-top:15px;">
							<a href="<?php echo base_url('subs/login'); ?>" style="font-size:13px; font-weight:600; color:var(--cag-blue-600);">
								<i class="fa fa-arrow-left"></i> Back to Subscriber Login
							</a>
						</div>
					</form>
				</div>
				<div class="login-note-card" style="margin-top:20px;">
					<i class="fa fa-info-circle text-info"></i> <strong><u><?php echo $this->lang->line('note'); ?>:</u></strong> <?php echo $this->lang->line('email_to_register_msg'); ?><a href="mailto:edpfnd-agae-wb@nic.in">edpfnd-agae-wb@nic.in</a>.
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function check_validation(){
	var error = false;
	if($('#series_code').val() == ''){
		error = true;
	}
	if($('#gpf_no').val() == ''){
		error = true;
	}
	if($('#datepicker').val() == ''){
		error = true;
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
