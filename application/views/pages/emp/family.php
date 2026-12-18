<style>
.table1 td{text-align:center}
</style>

<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; <?php echo $this->lang->line('my_documents'); ?> </div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg">'.$success.'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg">'.$this->session->flashdata('success').'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg">'.$error.'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg">'.$this->session->flashdata('error').'</div>';
					  }
				 ?>
				</div>
			</div>
			<div class="login-box">
				<?php echo ehrms_archive_banner('Family Member & Dependent Records'); ?>
				
				<div class="row" style="margin-bottom:12px; align-items:center;">
					<div class="col-md-7 col-sm-12">
						<h4 style="margin:0;"><strong>My Family Members (Read-Only Archive)</strong></h4>
					</div>
					<div class="col-md-5 col-sm-12 text-right">
						<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="fa fa-external-link"></i> Update on e-HRMS 2.0</a>
						<button type="button" class="btn btn-default btn-sm" onclick="goClose()">Back to Dashboard</button>
					</div>
				</div>
				<hr />
					<table class="table1" border="1" style="width:100%">
						<thead>
							<tr style="text-align:center">
								<th style="text-align:center">Sl No</th>
								<th style="text-align:center">Name</th>
								<th style="text-align:center">Date of Birth</th>
								<th style="text-align:center">Relationship</th>
								<th style="text-align:center">Record</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if(!empty($members)){
									$sl = 1;
									foreach($members as $member){?>
										<tr>
											<td><?php echo $sl++ ?></td>
											<td><?php echo html_escape($member['member_name']) ?></td>
											<td><?php echo html_escape(get_datepicker_date($member['member_dob'])) ?></td>
											<td><?php echo html_escape($member['family_relation']) ?></td>
											<td>
											<button type="button" class="btn btn-info btn-xs" 
											onclick="goEdit('<?php echo (int)$member['family_member_id'] ?>')"><i class="fa fa-eye" aria-hidden="true"></i> View Record</button>
											</td>
										</tr>
								<?php	}
								}else{
									echo '<tr><td colspan="5">No archived family member records found!</td></tr>';
								}
							?>
						</tbody>
					</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
jQuery(function($){
	if ($.fn.datepicker) { $('.datepicker').datepicker({dateFormat:'dd-mm-yy'}); }
});

function goEdit(id) {
    if (id != undefined) {
        window.location.href = '<?php echo SITE_BASE_URL ?>emp/family_member_edit/' + encodeURIComponent(id);
    }
}
function goClose() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/dashboard';
}
</script>