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
				<span><?php echo $this->lang->line('final_payment_authority') ?: 'Final Payment Authority'; ?></span>											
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
						<i class="fa fa-check-square-o"></i>
						<?php echo $this->lang->line('final_payment_authority') ?: 'Final Payment Authority Status'; ?>
					</h3>
				</div>
				<div class="portal-card-body portal-card-body--flush">
					<div class="table-responsive">
						<table class="table modern-datatable" style="margin-bottom: 0;">
							<thead>
								<tr>
									<th>Description</th>
									<th style="text-align: center; width: 220px;">Status / Download</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td style="font-weight: 600; color: #0f172a;">
										<i class="fa fa-file-text-o" style="color: #2563eb; margin-right: 8px;"></i>
										Final Payment Authority Letter
									</td>
									<td style="text-align: center;">
										<?php if(!empty($results)): ?>
											<a href="<?php echo SITE_BASE_URL; ?>subs/final_payment_authority_pdf" target="_blank" class="btn btn-default btn-xs" style="border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 6px 14px; font-weight: 700; color: #b91c1c; display: inline-flex; align-items: center; gap: 6px;" title="Download Final Payment Authority PDF">
												<i class="fa fa-file-pdf-o"></i> Download Authority (PDF)
											</a>
										<?php else: ?>
											<span class="status-pill status-pill--neutral">
												<i class="fa fa-clock-o"></i> No Authority Issued Yet
											</span>
										<?php endif; ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Advisory Information Box -->
			<div class="advisory-notice advisory-notice--info">
				<i class="fa fa-info-circle fa-lg"></i>
				<div>
					<strong>About Final Payment Authority:</strong><br>
					Final Payment Authority is issued upon superannuation, retirement, voluntary retirement, resignation, or death in harness of the GPF subscriber after receipt and verification of the final withdrawal application from the concerned DDO.
				</div>
			</div>

		</div>
	</div>
</div>
