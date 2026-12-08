<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_gssa_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="login-box">
				<div class="heading">Welcome, <?php echo $emp_data['empname'] ?></div>
				<?php echo ehrms_archive_banner('Leave Management'); ?>
				<br />
				<div class="row">
					
				</div>
			</div>
		</div>
	</div>
</div>