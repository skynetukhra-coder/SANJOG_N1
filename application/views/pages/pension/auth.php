<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home" aria-hidden="true"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('pension') ? $this->lang->line('pension') : 'Pension'; ?> Authentication</span>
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
				<div class="portal-auth-header-band portal-band--blue">
					<div class="band-left">
						<div class="band-icon"><i class="fa fa-shield" aria-hidden="true"></i></div>
						<div>
							<h2>Pensioner Copy &amp; e-PPO Verification</h2>
							<p>OTP-Protected Pension Payment Order (PPO / FPPO) Self-Service</p>
						</div>
					</div>
					<div class="band-right hidden-xs">
						<span class="band-badge"><i class="fa fa-lock" aria-hidden="true"></i> Pension Desk</span>
					</div>
				</div>
				<div class="row">
					<div class="col-md-7 col-sm-12">
						<div class="login-inner-card">
							<div class="heading">
								<i class="fa fa-shield" aria-hidden="true"></i> <?php echo $this->lang->line('authentication'); ?>
							</div>
							<div class="error text-danger" style="margin-bottom:10px; font-weight:600;">
								<?php if(isset($error) && !empty($error)) echo html_escape($error); ?>
							</div>
							<form method="post">
								<div class="form-group row">
									<label for="gpf_ac_no" class="col-sm-4 control-label"><?php echo $this->lang->line('enter_application_no'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<input id="gpf_ac_no" type="text" name="application_no" class="form-control" value="<?php echo html_escape((string)$this->input->post('application_no',true))?>" placeholder="10-digit Application No" autocomplete="off" required>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-4 control-label"><?php echo $this->lang->line('write_image_code'); ?>: <span class="required_star">*</span></label>
									<div class="col-sm-8">
										<div class="captcha-control-wrap">
											<div class="captcha-img-holder">
												<?php echo $cap['image'];?>
											</div>
											<button type="button" class="btn btn-default btn-refresh-captcha" onclick="reload_captcha()" title="Re-Generate Captcha" aria-label="Reload Captcha">
												<i class="fa fa-refresh" aria-hidden="true"></i>
											</button>
										</div>
										<input type="text" name="c_image" class="form-control captcha-input" placeholder="<?php echo $this->lang->line('write_image_code'); ?>" autocomplete="off" required>
									</div>
								</div>
								<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
								<div class="form-group row">
									<div class="col-sm-8 col-sm-offset-4">
										<button type="submit" class="btn btn-primary btn-block btn-login-submit">
											<i class="fa fa-check-circle" aria-hidden="true"></i> <?php echo $this->lang->line('submit'); ?>
										</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<div class="col-md-5 col-sm-12">
						<div class="instruction-box">
							<div class="subheading"><i class="fa fa-info-circle text-primary" aria-hidden="true"></i> Pensioner Self-Service</div>
							<ul class="instruction-list">
								<li>Verify with your 10-digit Pension Application Number &amp; mobile OTP</li>
								<li>Download digitally verified Pensioner's Copy (PPO / FPPO)</li>
								<li>Check return memos, Treasury dispatch &amp; GPO/CPO status</li>
							</ul>
							<div class="action-links-list" style="margin-top: 12px;">
								<a href="<?php echo base_url('pension/final_payment_cases'); ?>" class="action-link-item">
									<i class="fa fa-search" aria-hidden="true"></i> <strong>Public Case Status Tracker</strong>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function show_all_return(){
 	$('.return_reason_li').each(function(){
		$(this).css('display','block');
	});
 }
</script>