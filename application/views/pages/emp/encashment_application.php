<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Leave Encashment </div>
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
				<?php echo ehrms_archive_banner('Leave Encashment'); ?>
				<?php echo ehrms_redirect_card('Leave Encashment Application', 'View Leave Encashment Archive', base_url('emp/leave_encashment'), 'Historical leave encashment claims and sanction records remain preserved read-only on SANJOG. New leave encashment applications must be submitted on Central Government e-HRMS 2.0.'); ?>
			</div>
		</div>
	</div>
</div>
