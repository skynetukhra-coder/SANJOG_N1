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
				<?php echo ehrms_archive_banner('Foreign Visits & Passport NOC'); ?>
					<div class="new-cont medium whats-new">
						<ul class="nav nav-tabs">
							<li class="active"><a data-toggle="tab" href="#tab1" onclick="myVisit()">Foreign Visit Archive</a></li>
							<li><a data-toggle="tab" href="#tab1" onclick="myFamily()">Family Records (Archive)</a></li>
							<li><a data-toggle="tab" href="#tab" onclick="AppForm()">Passport NOC (Archive)</a></li>
						</ul>
					</div>
				<div class="row" style="margin:14px 0 8px 0; align-items:center;">
					<div class="col-md-8 col-sm-12">
						<h4 style="margin:0;"><strong>My Foreign Visit Records (Read-Only Archive)</strong></h4>
					</div>
					<div class="col-md-4 col-sm-12 text-right">
						<a href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="fa fa-external-link"></i> Apply on e-HRMS 2.0</a>
					</div>
				</div>
				<hr />
					<table class="table1" border="1" style="width:100%">
						<thead>
							<tr style="text-align:center">
								<th style="text-align:center">Sl No</th>
								<th style="text-align:center">Country</th>
								<th style="text-align:center">Period</th>
								<th style="text-align:center">Purpose</th>
								<th style="text-align:center">Expenditure</th>
								<th style="text-align:center">Source</th>
								<th style="text-align:center">Record</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if(!empty($visits)){
									$sl = 1;
									foreach($visits as $visit){?>
										<tr>
											<td><?php echo $sl++ ?></td>
											<td><?php echo html_escape($visit['emp_name']) ?></td>
											<td><?php echo html_escape(get_datepicker_date($visit['visit_fm'])) ?> To <?php echo html_escape(get_datepicker_date($visit['visit_to'])) ?></td>
											<td><?php echo html_escape($visit['visit_purpose']) ?></td>
											<td><?php echo html_escape($visit['est_expnd']) ?></td>
											<td><?php echo html_escape($visit['source_fnd']) ?></td>
											<td>
											<button type="button" class="btn btn-info btn-xs" 
											onclick="goEdit('<?php echo (int)$visit['visit_id'] ?>')"><i class="fa fa-eye" aria-hidden="true"></i> View Record</button>
											</td>
										</tr>
								<?php	}
								}else{
									echo '<tr><td colspan="7">No archived foreign visit records found!</td></tr>';
								}
							?>
						</tbody>
					</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
});

function goEdit(id, type) {
    if (id != undefined) {
        window.location.href = '<?php echo SITE_BASE_URL ?>emp/foreign_visits_edit/' + id;
    }
}
function goAdd() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/foreign_visits_add/';
}
function AppForm() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/application_passport/';
}
function myVisit() {
    //if (id != undefined) {
		window.location.href = '<?php echo SITE_BASE_URL ?>emp/foreign_visits/';
    //}
}
function myFamily() {
    //if (id != undefined) {
		window.location.href = '<?php echo SITE_BASE_URL ?>emp/family/';
    //}
}

</script>