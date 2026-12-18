<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Leave Application (EL / HPL / Other) </div>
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
				<?php echo ehrms_archive_banner('Leave Application (EL / HPL / Other)'); ?>
				<?php echo ehrms_redirect_card('Earned Leave / HPL / Commuted / CCL Application', 'View Other Leave Credits & History', base_url('emp/leave_credit_others'), 'Historical Earned Leave, Half Pay Leave, CCL, Maternity/Paternity leave applications and joining reports remain preserved read-only on SANJOG. New leave applications must be submitted on Central Government e-HRMS 2.0.'); ?>
				<div style="display:flex; flex-wrap:wrap; gap:10px;">
					<a href="<?php echo base_url('emp/leave_history'); ?>" class="btn btn-default btn-sm"><i class="fa fa-history"></i> Leave History (Archive)</a>
					<a href="<?php echo base_url('emp/leave_balances'); ?>" class="btn btn-default btn-sm"><i class="fa fa-balance-scale"></i> Leave Balances</a>
				</div>
			</div>
		</div>
	</div>
</div>
