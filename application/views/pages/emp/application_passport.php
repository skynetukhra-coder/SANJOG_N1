<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Passport / Visa NOC </div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg">'.html_escape($success).'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg">'.html_escape($this->session->flashdata('success')).'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg">'.html_escape($error).'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg">'.$this->session->flashdata('error').'</div>';
					  }
				 ?>
				</div>
			</div>
			<div class="login-box">
				<?php echo ehrms_archive_banner('NOC for Passport / VISA'); ?>
				<div class="new-cont medium whats-new" style="margin-bottom:14px;">
					<ul class="nav nav-tabs">
						<li><a href="<?php echo base_url('emp/foreign_visits'); ?>">Foreign Visit Archive</a></li>
						<li><a href="<?php echo base_url('emp/family'); ?>">Family Records (Archive)</a></li>
						<li class="active"><a href="<?php echo base_url('emp/application_passport'); ?>">Passport NOC (Archive)</a></li>
					</ul>
				</div>
				<?php echo ehrms_redirect_card('Passport / VISA NOC Application', 'View Submitted Passport NOC Status', base_url('emp/application_passport_info'), 'Previously submitted Passport/VISA NOC applications and approvals remain available read-only on SANJOG. New NOC and foreign travel applications must be submitted on Central Government e-HRMS 2.0.'); ?>
			</div>
		</div>
	</div>
</div>
