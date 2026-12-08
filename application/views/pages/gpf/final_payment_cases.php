<div class="row">
<style>
.col_1{font-weight:bold;}
</style>
<!--	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">			-->
<div align= "center" >
		<div class="right-panel">
			<div class="breadcrumb" align= "left"><a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('status_for_GPF_final_payment_cases'); ?></div>
			<div>
				<h1 class="title"><?php echo $this->lang->line('status_for_GPF_final_payment_cases'); ?></h1>
				<div class="page-details">
					<h3><?php echo $this->lang->line('search_to_know_final_cse_status'); ?>:</h3>
					<?php if (!empty($error)): ?>
						<div class="alert alert-danger"><?php echo $error; ?></div>
					<?php endif; ?>
					<form method="post">
						<div class="filter-form">
							<div class="form-group row">
								<div class="col-md-2 col-sm-4">
									<label class="name-label"><?php echo $this->lang->line('gpf_ac_no'); ?>:</label>
								</div>
								<div class="col-md-3 col-sm-8">
									<input id="gpf_ac_no" type="text" name="gpf_ac_no" class="form-control" value="<?php echo !empty($gpf_ac_no) ? html_escape($gpf_ac_no) : ''; ?>" placeholder="e.g. AGR/WB/59095" required>
								</div>
								<?php if (empty($is_authenticated_subscriber) && !empty($cap['image'])): ?>
								<div class="col-md-4 col-sm-8">
									<div style="display:flex;align-items:center;gap:8px;">
										<span><?php echo $cap['image']; ?></span>
										<input type="text" name="c_image" class="form-control" placeholder="Enter image code" required autocomplete="off">
									</div>
								</div>
								<?php endif; ?>
								<div>
									<input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
								</div>
								<div class="col-md-offset-0 col-md-2 col-sm-offset-4 col-sm-8">
									<input type="submit" class="submit-btn" value="<?php echo $this->lang->line('submit'); ?>" />
								</div>
							</div>
						</div>
					</form>
					<?php
					 if($this->input->post() && empty($error)){
							if(!empty($row)){?>
								<table border="1" style="width:100%">
									<tbody>
										<tr><td class="col_1">Financial Year Ending On:</td><td class="col_2"><?php echo !empty($row['f_year']) ? html_escape(date(DATE_FORMAT,strtotime($row['f_year']))) : '' ?></td></tr>										
										<tr><td class="col_1">GPF A/c Number:</td><td class="col_2"><?php echo html_escape($row['gpf_ac_no']) ?></td></tr>			
										<tr><td class="col_1">Name:</td><td class="col_2"><?php echo html_escape($row['subs_name']) ?></td></tr>	
										<tr><td class="col_1">Designation:</td><td class="col_2"><?php echo html_escape($row['designation']) ?></td></tr>	
										<tr><td class="col_1">Case Type:</td><td class="col_2"><?php echo html_escape($row['case_type']) ?></td></tr>	
										<tr><td class="col_1">Date of Receipt:</td><td class="col_2"><?php echo !empty($row['dt_receipt']) ? html_escape(date(DATE_FORMAT,strtotime($row['dt_receipt']))) : '' ?></td></tr>	
										<tr><td class="col_1">Communication Letter No and Date:</td><td class="col_2"><?php echo html_escape($row['letter_no_date']) ?></td></tr>	
										<tr><td class="col_1">No & Date of the Intimation:</td><td class="col_2"><?php echo html_escape($row['dt_intimation']) ?></td></tr>	
										<?php
										if(strtolower((string)$row['case_type']) == 'reference'){?>
										<tr><td class="col_1">Reason of Reference:</td><td class="col_2"><?php echo html_escape($row['reference']) ?></td></tr>
										<?php }else if(strtolower((string)$row['case_type']) == 'authority'){?>
										<tr><td class="col_1">Authority to whom communicated:</td><td class="col_2"><?php echo html_escape($row['authority']) ?></td></tr>
										<?php } ?>	
									</tbody>
								</table>
						<?php
							} else { ?>
								<div class="alert alert-info">No final payment case record found for the entered GPF A/c Number.</div>
							<?php }
						}?>
				</div>
			</div >
			<div>***************</div>
			<div class="form-group row" style="margin-top: 20px;">
				<div class="col-md-8 col-sm-12">
					<p style="font-size: 14px; color: #334155;">
						<b><?php echo $this->lang->line('click_to_view_gpf_statement') ?: 'Click to view GPF Statement, Current Balance &amp; Missing Credits:'; ?></b>
						<a href="<?php echo base_url('subs/login'); ?>" class="btn btn-primary btn-sm" style="margin-left: 8px;">
							<i class="fa fa-sign-in"></i> <?php echo $this->lang->line('login') ?: 'Login'; ?>
						</a>
					</p>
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