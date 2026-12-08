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
				<span><?php echo $this->lang->line('rate_of_interest') ?: 'Rates of Interest'; ?></span>									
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
						<i class="fa fa-percent"></i>
						Historical GPF Rates of Interest
					</h3>
				</div>
				<div class="portal-card-body">
					<!-- Filter Form -->
					<form method="get" class="filter-form-wrap" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 20px; margin-bottom: 24px;">
						<div class="row" style="display: flex; align-items: flex-end; flex-wrap: wrap; gap: 12px 0;">
							<div class="col-sm-5 col-xs-12">
								<label class="control-label" style="font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">Select Financial Year:</label>
								<select name="year" class="form-control" required style="border-radius: 6px;">
									<option value="">-- <?php echo $this->lang->line('select_year') ?: 'Select Year'; ?> --</option>
									<?php
									for($i = date('Y'); $i >= 1967; $i--){
										echo '<option value="'.$i.'" '.($this->input->get('year', true) == $i ? 'selected': '').' >'.$i.'</option>';
									}?>
								</select>
							</div>
							<div class="col-sm-7 col-xs-12" style="display: flex; gap: 10px; align-items: center;">
								<button type="submit" class="btn btn-primary" style="padding: 8px 20px; border-radius: 6px; font-weight: 700;">
									<i class="fa fa-search"></i> <?php echo $this->lang->line('search') ?: 'Search'; ?>
								</button>
								<a href="<?php echo base_url('subs/rates_of_interest'); ?>" class="btn btn-default" style="padding: 8px 18px; border-radius: 6px; font-weight: 600; border: 1.5px solid #cbd5e1;">
									<i class="fa fa-refresh"></i> <?php echo $this->lang->line('clear') ?: 'Clear'; ?>
								</a>
							</div>
						</div>
					</form>

					<!-- Table -->
					<div class="table-responsive" style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
						<table class="table modern-datatable" style="margin-bottom: 0;">
							<thead>
								<tr>
									<th style="text-align: center; width: 80px;">#</th>
									<th style="text-align: center;">Effective From</th>
									<th style="text-align: center;">Effective To</th>
									<th style="text-align: center; width: 180px;">Rate of Interest (%)</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($results)): ?>
									<?php $sl = 1; foreach($results as $row): ?>
										<tr>
											<td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo $sl++; ?></td>
											<td style="text-align: center; font-weight: 600; color: #0f172a;"><?php echo get_datepicker_date($row['intrst_from']); ?></td>
											<td style="text-align: center; font-weight: 600; color: #0f172a;"><?php echo get_datepicker_date($row['intrst_to']); ?></td>
											<td style="text-align: center;">
												<span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 13.5px; padding: 5px 14px; border: 1px solid #bfdbfe; font-weight: 700;">
													<?php echo htmlspecialchars(rtrim(rtrim(number_format((float)$row['intrst_rate'], 2, '.', ''), '0'), '.')); ?> %
												</span>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="4" style="text-align: center; padding: 40px; color: #64748b;">
											<i class="fa fa-folder-open-o fa-2x" style="display: block; margin-bottom: 8px; color: #94a3b8;"></i>
											<?php echo $this->lang->line('no_data_found') ?: 'No interest rate records found for the selected criteria.'; ?>
										</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>

				</div>
			</div>

		</div>
	</div>
</div>
