<div class="row">
	<div class="col-xs-12">
		<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home" aria-hidden="true"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('status_for_GPF_final_payment_cases'); ?></span>
			</div>
			<h1 class="title"><?php echo $this->lang->line('status_for_GPF_final_payment_cases'); ?></h1>
			<div class="portal-card" style="max-width: 880px; margin: 0 auto 28px auto;">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-search" aria-hidden="true"></i>
						<?php echo $this->lang->line('search_to_know_final_cse_status'); ?>
					</h3>
				</div>
				<div class="portal-card-body">
					<div class="page-details">
						<?php if (!empty($error)): ?>
							<div class="alert alert-danger"><?php echo $error; ?></div>
						<?php endif; ?>
						<form method="post">
							<div class="filter-form">
								<div class="form-group row">
									<div class="col-md-3 col-sm-4">
										<label class="control-label"><?php echo $this->lang->line('gpf_ac_no'); ?>:</label>
									</div>
									<div class="col-md-4 col-sm-8">
										<input id="gpf_ac_no" type="text" name="gpf_ac_no" class="form-control" value="<?php echo !empty($gpf_ac_no) ? html_escape($gpf_ac_no) : ''; ?>" placeholder="e.g. AGR/WB/59095" required>
									</div>
									<?php if (empty($is_authenticated_subscriber) && !empty($cap['image'])): ?>
									<div class="col-md-3 col-sm-8">
										<div style="display:flex;align-items:center;gap:8px;">
											<span class="captcha-img-holder"><?php echo $cap['image']; ?></span>
											<input type="text" name="c_image" class="form-control" placeholder="Enter code" required autocomplete="off">
										</div>
									</div>
									<?php endif; ?>
									<input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
									<div class="col-md-2 col-sm-4">
										<button type="submit" class="btn btn-primary btn-block btn-login-submit" style="margin-top:0;">
											<i class="fa fa-search" aria-hidden="true"></i> <?php echo $this->lang->line('submit'); ?>
										</button>
									</div>
								</div>
							</div>
						</form>
						<?php
						 if($this->input->post() && empty($error)){
								if(!empty($row)){?>
									<div class="table-responsive">
									<table class="table table-bordered" style="width:100%">
										<tbody>
											<tr><td class="col_1">Financial Year Ending On:</td><td class="col_2"><?php echo !empty($row['f_year']) ? html_escape(date(DATE_FORMAT,strtotime($row['f_year']))) : '' ?></td></tr>
											<tr><td class="col_1">GPF A/c Number:</td><td class="col_2"><?php echo html_escape($row['gpf_ac_no']) ?></td></tr>
											<tr><td class="col_1">Name:</td><td class="col_2"><?php echo html_escape($row['subs_name']) ?></td></tr>
											<tr><td class="col_1">Designation:</td><td class="col_2"><?php echo html_escape($row['designation']) ?></td></tr>
											<tr><td class="col_1">Case Type:</td><td class="col_2"><?php echo html_escape($row['case_type']) ?></td></tr>
											<tr><td class="col_1">Date of Receipt:</td><td class="col_2"><?php echo !empty($row['dt_receipt']) ? html_escape(date(DATE_FORMAT,strtotime($row['dt_receipt']))) : '' ?></td></tr>
											<tr><td class="col_1">Communication Letter No and Date:</td><td class="col_2"><?php echo html_escape($row['letter_no_date']) ?></td></tr>
											<tr><td class="col_1">No &amp; Date of the Intimation:</td><td class="col_2"><?php echo html_escape($row['dt_intimation']) ?></td></tr>
											<?php if(strtolower((string)$row['case_type']) == 'reference'){?>
											<tr><td class="col_1">Reason of Reference:</td><td class="col_2"><?php echo html_escape($row['reference']) ?></td></tr>
											<?php }else if(strtolower((string)$row['case_type']) == 'authority'){?>
											<tr><td class="col_1">Authority to whom communicated:</td><td class="col_2"><?php echo html_escape($row['authority']) ?></td></tr>
											<?php } ?>
										</tbody>
									</table>
									</div>
							<?php
								} else { ?>
									<div class="alert alert-info">No final payment case record found for the entered GPF A/c Number.</div>
								<?php }
							}?>
					</div>
					<hr style="margin: 20px 0;">
					<div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
						<span style="font-size: 14px; font-weight: 600;">
							<?php echo $this->lang->line('click_to_view_gpf_statement') ?: 'Click to view GPF Statement, Current Balance &amp; Missing Credits:'; ?>
						</span>
						<a href="<?php echo base_url('subs/login'); ?>" class="btn btn-primary btn-sm">
							<i class="fa fa-sign-in" aria-hidden="true"></i> <?php echo $this->lang->line('login') ?: 'Subscriber Login'; ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>