<div class="row">
<style>
</style>
<!--	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">			-->
<div>
	<div class="right-panel">
		<div class="breadcrumb">
			<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
			<span><?php echo $this->lang->line('status_for_pension_cases') ?: 'Pension Case Status'; ?></span>
		</div>
		
		<h1 class="title"><?php echo $this->lang->line('status_for_pension_cases') ?: 'Status of Pension Cases'; ?></h1>
		
		<div class="portal-card" style="max-width: 820px; margin: 0 auto 30px auto;">
			<div class="portal-card-header">
				<h3 class="portal-card-title">
					<i class="fa fa-search"></i>
					<?php echo $this->lang->line('search_to_know_cse_status') ?: 'Search to Track Pension Case Status'; ?>
				</h3>
			</div>
			<div class="portal-card-body">
				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
				<?php elseif($this->input->post('c_image') && isset($results) && empty($results[0])): ?>
					<div class="alert alert-warning"><i class="fa fa-info-circle"></i> No records found. Please verify the application number, mobile number, or name and dates entered.</div>
				<?php endif; ?>

				<form action="<?php echo base_url()?>pension/final_payment_cases" method="post">
					<!-- Option 1: Application No -->
					<div class="form-group row" style="margin-bottom: 14px;">
						<label class="col-sm-5 control-label"><?php echo $this->lang->line('enter_application_no') ?: 'Application Number'; ?>:</label>
						<div class="col-sm-7">
							<input type="number" name="application_no" class="form-control" value="<?php echo html_escape((string)$this->input->post('application_no', true)); ?>" placeholder="Enter 10-digit Application No" maxlength="10" autocomplete="off">
						</div>
					</div>

					<div style="text-align: center; margin: 10px 0; position: relative;">
						<hr style="margin: 0; border-top: 1px dashed #cbd5e1;">
						<span style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: #ffffff; padding: 0 12px; font-weight: 700; color: #64748b; font-size: 11px; text-transform: uppercase;">
							— <?php echo $this->lang->line('or_option') ?: 'OR'; ?> —
						</span>
					</div>

					<!-- Option 2: Mobile No -->
					<div class="form-group row" style="margin-top: 16px; margin-bottom: 14px;">
						<label class="col-sm-5 control-label"><?php echo $this->lang->line('enter_mobile_no') ?: 'Registered Mobile Number'; ?>:</label>
						<div class="col-sm-7">
							<input type="number" name="mobile" class="form-control" value="<?php echo html_escape((string)$this->input->post('mobile', true)); ?>" placeholder="Enter 10-digit Mobile No" autocomplete="off" maxlength="10">
						</div>
					</div>

					<div style="text-align: center; margin: 10px 0; position: relative;">
						<hr style="margin: 0; border-top: 1px dashed #cbd5e1;">
						<span style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: #ffffff; padding: 0 12px; font-weight: 700; color: #64748b; font-size: 11px; text-transform: uppercase;">
							— <?php echo $this->lang->line('or_option') ?: 'OR'; ?> —
						</span>
					</div>

					<!-- Option 3: Name + DOA + DOB -->
					<div style="margin-top: 16px;">
						<div class="form-group row" style="margin-bottom: 12px;">
							<label class="col-sm-5 control-label">
								<?php echo $this->lang->line('first_name') ?: 'First Name'; ?>:
								<small style="color: #64748b; font-weight: 400; display: block;"><?php echo $this->lang->line('first_name_eg') ?: '(e.g. Ramesh)'; ?></small>
							</label>
							<div class="col-sm-7">
								<input id="inp_name" type="text" name="fname" class="form-control" value="<?php echo html_escape((string)$this->input->post('fname', true)); ?>" onkeypress="allowAlpha(this)" autocomplete="off" placeholder="Pensioner First Name">
							</div>
						</div>
						<div class="form-group row" style="margin-bottom: 12px;">
							<label class="col-sm-5 control-label">
								<?php echo $this->lang->line('date_appointment') ?: 'Date of Appointment'; ?>:
								<small style="color: #64748b; font-weight: 400; display: block;">Format: dd-mm-yyyy</small>
							</label>
							<div class="col-sm-7">
								<input type="text" name="doa" class="datepicker_slash form-control" value="<?php echo html_escape((string)$this->input->post('doa', true)); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
							</div>
						</div>
						<div class="form-group row" style="margin-bottom: 12px;">
							<label class="col-sm-5 control-label">
								<?php echo $this->lang->line('date_birth') ?: 'Date of Birth'; ?>:
								<small style="color: #64748b; font-weight: 400; display: block;">Format: dd-mm-yyyy</small>
							</label>
							<div class="col-sm-7">
								<input type="text" name="dob" class="datepicker_slash form-control" value="<?php echo html_escape((string)$this->input->post('dob', true)); ?>" placeholder="dd-mm-yyyy" autocomplete="off">
							</div>
						</div>
					</div>

					<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<!-- Captcha -->
					<div class="form-group row" style="margin-top: 18px;">
						<label class="col-sm-5 control-label"><?php echo $this->lang->line('write_image_code') ?: 'Security Code'; ?>: <span class="required_star">*</span></label>
						<div class="col-sm-7">
							<div class="captcha-control-wrap" style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
								<div class="captcha-img-holder">
									<?php echo $cap['image'];?>
								</div>
								<button type="button" class="btn btn-default btn-refresh-captcha" onclick="reload_captcha()" title="Re-Generate Captcha" style="height: 38px; width: 38px; padding: 0;">
									<i class="fa fa-refresh"></i>
								</button>
							</div>
							<input type="text" name="c_image" class="form-control captcha-input" placeholder="<?php echo $this->lang->line('write_image_code') ?: 'Enter Captcha Code'; ?>" autocomplete="off" required>
						</div>
					</div>

					<div class="form-group row" style="margin-top: 20px;">
						<div class="col-sm-7 col-sm-offset-5">
							<button type="submit" class="btn btn-primary btn-block" style="padding: 10px 24px; font-weight: 700; border-radius: 6px;">
								<i class="fa fa-search"></i> <?php echo $this->lang->line('submit') ?: 'Search Case Status'; ?>
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>

		<div>
			<span>
							<?php
							if(isset($results) && !empty($results[0])){
								foreach($results as $row){
									$inout_dispatch_artical_no = '';
									$status_lower = strtolower($row['status_des']);
									$is_finalized = ($status_lower == 'finalized');
									$is_pending = (strpos($status_lower, 'clarification') !== false || strpos($status_lower, 'pending') !== false);
							?>
							
							<div class="panel panel-default" style="border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); margin-top: 25px; overflow: hidden; text-align: left;">
								<div class="panel-heading" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #ffffff; padding: 16px 20px;">
									<div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
										<div class="col-sm-8">
											<span style="font-size: 11px; text-transform: uppercase; background: rgba(255,255,255,0.2); padding: 3px 8px; border-radius: 12px; font-weight: 600;">Pension Case Status</span>
											<h3 style="margin: 6px 0 2px 0; font-size: 18px; font-weight: 700; color: #ffffff;"><?php echo htmlspecialchars($row['pnsr_name']); ?></h3>
											<span style="font-size: 13px; opacity: 0.9;">Application No: <strong><?php echo htmlspecialchars($row['application_no']); ?></strong> | File No: <strong><?php echo htmlspecialchars($row['file_no']); ?></strong></span>
										</div>
										<div class="col-sm-4 text-right" style="margin-top: 6px;">
											<?php if($is_finalized): ?>
												<span class="label label-success" style="font-size: 14px; padding: 6px 14px; border-radius: 4px; display: inline-block;">
													<i class="fa fa-check-circle"></i> Finalized
												</span>
											<?php elseif($is_pending): ?>
												<span class="label label-warning" style="font-size: 14px; padding: 6px 14px; border-radius: 4px; display: inline-block;">
													<i class="fa fa-clock-o"></i> <?php echo htmlspecialchars($row['status_des']); ?>
												</span>
											<?php else: ?>
												<span class="label label-info" style="font-size: 14px; padding: 6px 14px; border-radius: 4px; display: inline-block;">
													<?php echo htmlspecialchars($row['status_des']); ?>
												</span>
											<?php endif; ?>
										</div>
									</div>
								</div>

								<!-- 5-Stage Stepper -->
								<div style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 18px 20px;">
									<div class="row" style="display: flex; text-align: center; font-size: 12px; font-weight: 600; color: #475569;">
										<div class="col-xs-2 col-xs-offset-1" style="color: #16a34a;">
											<div style="width: 28px; height: 28px; border-radius: 50%; background: #dcfce7; color: #16a34a; line-height: 28px; margin: 0 auto 6px auto; font-size: 13px;">1</div>
											Received
										</div>
										<div class="col-xs-2" style="color: #16a34a;">
											<div style="width: 28px; height: 28px; border-radius: 50%; background: #dcfce7; color: #16a34a; line-height: 28px; margin: 0 auto 6px auto; font-size: 13px;">2</div>
											Scrutinized
										</div>
										<div class="col-xs-2" style="color: #16a34a;">
											<div style="width: 28px; height: 28px; border-radius: 50%; background: #dcfce7; color: #16a34a; line-height: 28px; margin: 0 auto 6px auto; font-size: 13px;">3</div>
											Calculated
										</div>
										<div class="col-xs-2" style="color: <?php echo $is_finalized ? '#16a34a' : '#2563eb'; ?>;">
											<div style="width: 28px; height: 28px; border-radius: 50%; background: <?php echo $is_finalized ? '#dcfce7' : '#eff6ff'; ?>; color: <?php echo $is_finalized ? '#16a34a' : '#2563eb'; ?>; line-height: 28px; margin: 0 auto 6px auto; font-size: 13px;">4</div>
											PPO Sanction
										</div>
										<div class="col-xs-2" style="color: <?php echo $is_finalized ? '#16a34a' : '#94a3b8'; ?>;">
											<div style="width: 28px; height: 28px; border-radius: 50%; background: <?php echo $is_finalized ? '#dcfce7' : '#f1f5f9'; ?>; color: <?php echo $is_finalized ? '#16a34a' : '#94a3b8'; ?>; line-height: 28px; margin: 0 auto 6px auto; font-size: 13px;">5</div>
											Dispatched
										</div>
									</div>
								</div>

								<div class="panel-body" style="padding: 0;">
									<table class="table table-bordered table-striped" style="margin-bottom: 0; width: 100%;">
										<tbody>
											<tr><td style="width: 35%; font-weight: 600; color: #475569;">Designation</td><td style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($row['designation']); ?></td></tr>
											<tr><td style="font-weight: 600; color: #475569;">Office where last worked</td><td style="color: #0f172a;"><?php echo htmlspecialchars($row['psa_name']); ?></td></tr>
											<tr><td style="font-weight: 600; color: #475569;">Treasury for Pension</td><td style="color: #0f172a;"><?php echo htmlspecialchars($row['treasury_pension']); ?></td></tr>
											<tr><td style="font-weight: 600; color: #475569;">Treasury for Gratuity / Commutation</td><td style="color: #0f172a;"><?php echo htmlspecialchars($row['treasury_gratuity']); ?></td></tr>
											
											<?php if($status_lower == 'pending for clarification'): ?>
												<?php if(!empty($row['dispatched'])): ?>
													<?php foreach($row['dispatched'] as $dispatched): ?>
														<?php if(trim(strtoupper($dispatched['inout_out_type'])) == 'A'): ?>
															<tr><td style="font-weight: 600; color: #dc2626;">Return Memo No.</td><td style="color: #dc2626; font-weight: 700;"><?php echo htmlspecialchars($dispatched['inout_no']); ?></td></tr>
															<tr><td style="font-weight: 600; color: #dc2626;">Return Memo Dispatch No. & Date</td><td style="color: #dc2626;"><?php echo htmlspecialchars($dispatched['inout_dispatch_artical_no'] .' - '.get_date($dispatched['inout_dspch_date'])); ?></td></tr>
														<?php endif; ?>
													<?php endforeach; ?>
												<?php endif; ?>
												<tr>
													<td style="font-weight: 600; color: #dc2626;">Return Reasons</td>
													<td style="color: #b91c1c;">
														<ul style="padding-left: 18px; margin: 0;">
															<?php $fl = 0; $tot_return = count($row['return']); foreach($row['return'] as $return): ?>
																<li class="return_reason_li <?php echo ($tot_return - 1 > $fl++) ? 'hide_res': 'show_res'; ?>"><?php echo htmlspecialchars($return['apr_rem']); ?></li>
															<?php endforeach; ?>
														</ul>
														<?php if(count($row['return']) > 1): ?>
															<span class="show_more btn btn-xs btn-link" style="color: #2563eb; font-weight: 600;">+ Show More</span>
															<span class="show_less btn btn-xs btn-link" style="color: #2563eb; font-weight: 600;">- Show Less</span>
														<?php endif; ?>
													</td>
												</tr>
											<?php elseif($is_finalized): ?>
												<tr style="background: #f0fdf4;">
													<td style="font-weight: 700; color: #15803d; font-size: 14px;">Your PPO Number</td>
													<td>
														<span class="badge" style="background: #16a34a; font-size: 14px; padding: 6px 14px;">
															<?php echo htmlspecialchars($row['ppo_no'] ?: 'Generated'); ?>
														</span>
													</td>
												</tr>
												<?php if(!empty($row['dispatched'])): ?>
													<?php foreach($row['dispatched'] as $dispatched): ?>
														<?php $inout_dispatch_artical_no = $dispatched['f_get_lov_name_inout_dispatch_mode']; ?>
														<?php if(trim(strtoupper($dispatched['inout_out_type'])) == 'X'): ?>
															<tr><td style="font-weight: 600; color: #475569;">PPO Dispatch No. & Date</td><td><?php echo htmlspecialchars($dispatched['inout_dispatch_artical_no'].' - ' .get_date($dispatched['inout_dspch_date'])); ?></td></tr>
														<?php endif; ?>
														<?php if(trim(strtoupper($dispatched['inout_out_type'])) == 'A'): ?>
															<tr><td style="font-weight: 600; color: #475569;">PSA Dispatch No. & Date</td><td><?php echo htmlspecialchars($dispatched['inout_dispatch_artical_no'].' - ' .get_date($dispatched['inout_dspch_date'])); ?></td></tr>
														<?php endif; ?>
													<?php endforeach; ?>
												<?php else: ?>
													<tr><td style="font-weight: 600; color: #475569;">PPO Dispatch Status</td><td style="color: #d97706; font-style: italic;">Under dispatch processing</td></tr>
													<tr><td style="font-weight: 600; color: #475569;">PSA Dispatch Status</td><td style="color: #d97706; font-style: italic;">Under dispatch processing</td></tr>
												<?php endif; ?>
											<?php endif; ?>
										</tbody>
									</table>
								</div>

								<?php if(!empty($inout_dispatch_artical_no)): ?>
									<div class="panel-footer" style="background: #f8fafc; padding: 14px 20px; font-size: 13px; color: #334155; line-height: 1.5;">
										<i class="fa fa-info-circle text-primary"></i> 
										<?php if($status_lower == 'pending for clarification'): ?>
											Please contact the office from where your pension application was forwarded to the Pr. AG office for re-submission after compliance with the observations.
										<?php elseif($is_finalized): ?>
											Please contact the office / Treasury from where your pension application was forwarded to receive your pensionary benefits.
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
							<?php
								}
							}
							?>
					</span>
				</div>
			</div>
		</div>
	</div>
<!--
	<div class="col-md-3 col-sm-4  col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
			<?php //$this->load->view('layout/left_panel');?>
		</div>
	</div>
-->
</div>
<script>
/*
function valid(f) {
  !(/^[A-z&#209;&#241;0-9 ]*$/i).test(f.value)?f.value = f.value.replace(/[^A-z&#209;&#241;0-9 ]/ig,''):null;
} 
*/
function allowAlpha(thisInput) {
  thisInput.value = thisInput.value.split(/[^a-zA-Z ]/).join('');
}
function show_all_return(){
 	$('.return_reason_li').each(function(){
		$(this).css('display','block');
	});
 }
window.onload = function() {
    $('#results').scrollTop(0);
}
    // or to execute some function
    //window.onload = myFunction; //notice no parenthesis
</script>