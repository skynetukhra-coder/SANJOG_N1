<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('department'); ?> &raquo; <?php echo $this->lang->line('submit'); ?> OTP													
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
						<i class="fa fa-key"></i> <?php echo $this->lang->line('submit'); ?> OTP
					</div>
					<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
					<form id="login_form" method="post" onsubmit="return check_validation()">
						<div class="form-group row">
							<label for="otp" class="col-sm-4 control-label">OTP: <span class="required_star">*</span></label>
							<div class="col-sm-8">
								<input id="otp" type="text" name="otp" class="form-control" placeholder="<?php echo $this->lang->line('enter'); ?> OTP" required>
								<div style="margin-top:8px; display:flex; justify-content:space-between; align-items:center;">
									<a href="javascript:void(0)" id="resend_otp" style="font-size:12.5px; font-weight:600; color:var(--cag-blue-600);"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('re-send'); ?> OTP</a>
									<?php 
										$otp_time = $this->session->userdata('count_time');
										$now = time();
										$seconds = $now - $otp_time;
										$min = intval($seconds / 60);
										$sec = ($seconds - (($min) * 60));
										$remaining_min = (2 - $min) >= 0 ? (2 - $min): 0;
										$remaining_sec = (60 - $sec) >= 0 ? (60 - $sec): 0;
									?>
									<span style="font-size:12.5px; color:#64748b;"><i class="fa fa-clock-o"></i> <?php echo $this->lang->line('time_left'); ?>: <strong id="timer" style="color:#dc2626;" data-minute="<?php echo $remaining_min ?>" data-seconds="<?php echo $remaining_sec ?>"><?php echo sprintf('%02d:%02d', $remaining_min, $remaining_sec); ?></strong></span>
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
	if($.trim($('#otp').val()) == ''){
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
