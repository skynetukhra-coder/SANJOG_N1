<div class="row-fluid">
	<div class="span12" id="content">
		<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
			<div class="block-content">
				<form method="get">
					<div class="control-form">
						<label class="control-label">Search</label>
						<div class="controls">
							<input type="text" name="search" value="<?php echo html_escape((string)$this->input->get('search', true)); ?>" placeholder="Search by Training ID, EMP ID or Name..."/>
						</div>
					</div>
					<div class="control-form">
						<label class="control-label">&nbsp;</label>
						<div class="controls">
							<input type="submit" class="btn btn-primary" value="Filter" />
						</div>
					</div>
					<div class="clearfix"></div>
				</form>
			</div>
		</div>
		<div class="block">
			<div class="navbar navbar-inner block-header">
				<div class="muted pull-left">Employee Training Records</div>
				<div class="header-btn-wrap">
					<button type="button" class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL; ?>training/training_upload'">
						<i class="icon-plus icon-white"></i> Upload Trainings
					</button>
				</div>
				<div class="header-btn-wrap">
					<button type="button" class="btn btn-primary" onclick="window.location.href = '<?php echo ADMIN_BASE_URL; ?>training/training_program'">
						<i class="icon-list icon-white"></i> Training Programmes
					</button>
				</div>
			</div>
			<div class="block-content collapse in">
				<div class="span12">
					<div class="table-scroll">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Sl no.</th>
									<th>Training ID</th>
									<th>Emp ID</th>
									<th>Name</th>
									<th>Type</th>
									<th>From</th>
									<th>To</th>
									<th class="action">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($results) && count($results) > 0):
									$sl = intval($this->input->get('per_page', true)) + 1;
									foreach ($results as $row): ?>
								<tr>
									<td><?php echo $sl++; ?></td>
									<td><?php echo html_escape((string)($row['training_id'] ?? '')); ?></td>
									<td><?php echo html_escape((string)($row['empid'] ?? '')); ?></td>
									<td><?php echo html_escape((string)($row['name'] ?? '')); ?></td>
									<td><?php echo html_escape((string)($row['training_type'] ?? '')); ?></td>
									<td><?php echo !empty($row['training_from']) ? date('d-m-Y', strtotime($row['training_from'])) : '-'; ?></td>
									<td><?php echo !empty($row['training_to']) ? date('d-m-Y', strtotime($row['training_to'])) : '-'; ?></td>
									<td>
										<button type="button" class="btn btn-mini btn-primary" onclick="window.location.href='<?php echo ADMIN_BASE_URL; ?>training/training_edit/<?php echo rawurlencode((string)($row['emp_training_id'] ?? $row['id'] ?? '')); ?>'">
											<i class="icon-pencil icon-white"></i> Edit
										</button>
									</td>
								</tr>
								<?php endforeach; else: ?>
								<tr>
									<td colspan="8" style="text-align:center;">No training records found.</td>
								</tr>
								<?php endif; ?>
							</tbody>
						</table>
						<?php echo $this->pagination->create_links(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
