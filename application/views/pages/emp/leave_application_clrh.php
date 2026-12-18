<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; Leave Application (CL / RH) </div>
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
				<?php echo ehrms_archive_banner('Leave Application (CL / RH)'); ?>
				<?php echo ehrms_redirect_card('Casual Leave & Restricted Holiday Application', 'View CL / RH Balances & History', base_url('emp/leave_credit_clrh'), 'All historical CL/RH applications, balances, and sanction orders remain preserved read-only on SANJOG. New CL/RH leave applications and approvals are processed on Central Government e-HRMS 2.0.'); ?>
				<div style="display:flex; flex-wrap:wrap; gap:10px;">
					<a href="<?php echo base_url('emp/leave_clrh'); ?>" class="btn btn-default btn-sm"><i class="fa fa-list"></i> Availed CL / RH History</a>
					<a href="<?php echo base_url('emp/leave_balances'); ?>" class="btn btn-default btn-sm"><i class="fa fa-balance-scale"></i> Consolidated Leave Balances</a>
				</div>
			</div>
		</div>
	</div>
</div>
