<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/subscribers_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<?php echo $this->lang->line('subscriber'); ?> &raquo; 
				<span><?php echo $this->lang->line('gpf_ac_statement'); ?></span>										
			</div>

			<div class="msg_cont">
				<?php if(isset($success) && !empty($success)): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $success; ?></div>
				<?php elseif($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
				<?php endif; ?>

				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
				<?php elseif($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
				<?php endif; ?>
			</div>

			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-file-text-o"></i>
						<?php 
						if(count($subs_details) > 1){
							echo sprintf($this->lang->line('accoument_statment_for_last_multi_yr'), count($subs_details));
						} else {
							echo $this->lang->line('accoument_statment_for_last_y') ?: 'Annual GPF Account Statement';
						} ?>
					</h3>
				</div>
				<div class="portal-card-body">
					<!-- Filter Form -->
					<form method="get" class="filter-form-wrap" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 20px; margin-bottom: 24px;">
						<div class="row" style="display: flex; align-items: flex-end; flex-wrap: wrap; gap: 12px 0;">
							<div class="col-sm-5 col-xs-12">
								<label class="control-label" style="font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">Select Financial Closing Year:</label>
								<select name="year" class="form-control" required style="border-radius: 6px;">
									<option value="">-- <?php echo $this->lang->line('select_year') ?: 'Select Year'; ?> --</option>
									<?php
									for($i = date('Y') + 1; $i >= 1980; $i--){
										echo '<option value="'.$i.'" '.($this->input->get('year', true) == $i ? 'selected': '').' >'.$i.'</option>';
									}?>
								</select>
							</div>
							<div class="col-sm-7 col-xs-12" style="display: flex; gap: 10px; align-items: center;">
								<button type="submit" class="btn btn-primary" style="padding: 8px 20px; border-radius: 6px; font-weight: 700;">
									<i class="fa fa-search"></i> <?php echo $this->lang->line('search') ?: 'Search'; ?>
								</button>
								<a href="<?php echo base_url('subs/account_statement'); ?>" class="btn btn-default" style="padding: 8px 18px; border-radius: 6px; font-weight: 600; border: 1.5px solid #cbd5e1;">
									<i class="fa fa-refresh"></i> <?php echo $this->lang->line('clear') ?: 'Clear'; ?>
								</a>
							</div>
						</div>
					</form>

					<!-- Statements Table -->
					<div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 24px;">
						<table class="table modern-datatable" style="margin-bottom: 0;">
							<thead>
								<tr>
									<th>Description</th>
									<th style="text-align: center; width: 180px;"><?php echo $this->lang->line('fin_yr_end_on') ?: 'Financial Year Ended'; ?></th>
									<th style="text-align: center; width: 180px;"><?php echo $this->lang->line('download') ?: 'Download'; ?></th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($subs_details)): ?>
									<?php foreach($subs_details as $sub): ?>
										<tr>
											<td style="font-weight: 600; color: #0f172a;">
												<i class="fa fa-calendar-check-o" style="color: #2563eb; margin-right: 8px;"></i>
												Account statement for the year <?php echo (date('Y', strtotime($sub['fyear'])) - 1).' - '.date('Y', strtotime($sub['fyear'])); ?>
											</td>
											<td style="text-align: center; font-weight: 600; color: #475569;">
												<?php echo get_date($sub['fyear']); ?>
											</td>
											<td style="text-align: center;">
												<a href="<?php echo SITE_BASE_URL?>subs/save_download?fyear=<?php echo date('Y-m-d', strtotime($sub['fyear'])); ?>" target="_blank" class="btn btn-default btn-xs" style="border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 6px 14px; font-weight: 700; color: #b91c1c; display: inline-flex; align-items: center; gap: 6px;" title="Download Annual Statement PDF">
													<i class="fa fa-file-pdf-o"></i> Download PDF
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?> 
									<tr>
										<td colspan="3" style="text-align: center; padding: 30px; color: #64748b;">
											<i class="fa fa-folder-open-o fa-2x" style="display: block; margin-bottom: 8px; color: #94a3b8;"></i>
											<?php echo $this->lang->line('no_data_found') ?: 'No statement records found for the selected criteria.'; ?>
										</td>
									</tr>
								<?php endif; ?>					
							</tbody>
						</table>
					</div>

					<!-- Non-Tax / Tax Division Component -->
					<?php if(!empty($tax_details)): ?>
						<h4 style="font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;">
							1. Non-Taxable / Taxable Amount Breakdown
						</h4>
						<div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 20px;">
							<table class="table modern-datatable" style="margin-bottom: 0;">
								<thead>
									<tr>
										<th>Type</th>
										<th style="text-align: right;">Opening Balance</th>
										<th style="text-align: right;">Deposit</th>
										<th style="text-align: right;">Withdrawal</th>
										<th style="text-align: right;">Interest</th>
										<th style="text-align: right;">Closing Balance</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($tax_details as $taxnontax): ?>
										<tr>
											<td style="font-weight: 600;">Non-Taxable Portion</td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['ob_nt']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['dep_nt']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['with_nt']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['int_nt']); ?></td>
											<td style="text-align: right; font-weight: 700; color: #15803d;"><?php echo htmlspecialchars($taxnontax['cb_nt']); ?></td>
										</tr>
										<tr>
											<td style="font-weight: 600;">Taxable Portion</td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['ob_t']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['dep_t']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['with_t']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['int_t']); ?> <span style="color: #dc2626;">*</span></td>
											<td style="text-align: right; font-weight: 700; color: #d97706;"><?php echo htmlspecialchars($taxnontax['cb_t']); ?></td>
										</tr>
										<tr style="background: #f8fafc; font-weight: 700;">
											<td>Total Consolidated Amount</td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['tot_ob']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['tot_dep']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['tot_with']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['tot_int']); ?></td>
											<td style="text-align: right; color: #1e3a8a;"><?php echo htmlspecialchars($taxnontax['tot_cb']); ?></td>
										</tr>
										<tr>
											<td colspan="6" style="font-size: 12.5px; color: #475569; background: #fbfcfe; padding: 10px 18px;">
												<strong>Rupees in Words:</strong> <?php echo htmlspecialchars($taxnontax['tot_cb_in_wrd']); ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>

						<h4 style="font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;">
							2. Unauthorised Amount
						</h4>
						<div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; margin-bottom: 20px;">
							<table class="table modern-datatable" style="margin-bottom: 0;">
								<thead>
									<tr>
										<th>Type</th>
										<th style="text-align: right;">Opening Balance</th>
										<th style="text-align: right;">Deposit</th>
										<th style="text-align: right;">Closing Balance</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($tax_details as $taxnontax): ?>
										<tr>
											<td style="font-weight: 600;">Unauthorised Subscription</td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['ua_ob']); ?></td>
											<td style="text-align: right;"><?php echo htmlspecialchars($taxnontax['ua_dep']); ?></td>
											<td style="text-align: right; font-weight: 700;"><?php echo htmlspecialchars($taxnontax['ua_cb']); ?></td>
										</tr>
										<tr>
											<td colspan="4" style="font-size: 12.5px; color: #475569; background: #fbfcfe; padding: 10px 18px;">
												<strong>Rupees in Words:</strong> <?php echo htmlspecialchars($taxnontax['ua_cb_in_wrd']); ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>

						<div class="row" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-top: 10px;">
							<div class="col-sm-6">
								<span style="font-size: 12.5px; color: #64748b;">* Interest on Taxable Subscription only</span>
							</div>
							<div class="col-sm-6 text-right">
								<button type="button" class="btn btn-primary" onclick="goPrint('<?php echo $taxnontax['fyear'] ?>')" style="padding: 8px 18px; border-radius: 6px; font-weight: 700;">
									<i class="fa fa-file-pdf-o"></i> Download Non-Tax & Tax Component
								</button>
							</div>
						</div>
					<?php endif; ?>

				</div>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo SITE_BASE_URL?>assets/js/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	if ($.fn.datepicker) {
		$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
	}
});

function goPrint(id, type) {
    if (id != undefined) {
        window.location.href = '<?php echo SITE_BASE_URL ?>subs/tax_nontax_download/' + id;
    }
}
</script>
