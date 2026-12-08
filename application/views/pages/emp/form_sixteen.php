<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url(); ?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
				<a href="<?php echo base_url('emp/dashboard'); ?>"><?php echo $this->lang->line('employee'); ?></a> &raquo;
				Form-16 Portal
			</div>
			<div class="login-box">
				<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
					<div>
						<h4 style="margin:0;"><strong>Form-16 Tax Certificates</strong></h4>
						<small class="text-muted">Authenticated Employee ID / PAN: <strong><?php echo htmlspecialchars($pan ?? ''); ?></strong> (<?php echo htmlspecialchars($emp_name ?? 'Employee'); ?>)</small>
					</div>
					<a href="<?php echo base_url('emp/emp_form_sixteen'); ?>" class="btn btn-default btn-sm">&laquo; Historical Table View</a>
				</div>
				<hr />

				<?php if (!empty($error)): ?>
					<div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
				<?php endif; ?>

				<?php if (!empty($files)): ?>
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th style="width:60px;">Sl No</th>
								<th>Document File</th>
								<th style="width:160px; text-align:center;">Download</th>
							</tr>
						</thead>
						<tbody>
							<?php $sl = 1; foreach ($files as $file): ?>
								<tr>
									<td><?php echo $sl++; ?></td>
									<td><i class="fa fa-file-pdf-o text-danger"></i> <?php echo htmlspecialchars($file); ?></td>
									<td style="text-align:center;">
										<a href="<?php echo base_url('emp/form_sixteen?download=' . rawurlencode($file)); ?>" class="btn btn-primary btn-sm">
											<i class="fa fa-download"></i> Download PDF
										</a>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php elseif (empty($error)): ?>
					<div class="alert alert-info">No Form-16 PDF files matching PAN <strong><?php echo htmlspecialchars($pan ?? ''); ?></strong> were found on the server.</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
