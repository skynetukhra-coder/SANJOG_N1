<style>
.table1 td{
	text-align:left;
	font-size:11px;
}
</style>
<?php
$d = new DateTime(); 
//echo get_datepicker_date($d->format('Y-m-t' ));

?>
<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <a href="<?php echo base_url('emp/dashboard')?>"><?php echo $this->lang->line('employee'); ?></a> &raquo; Today's Birthdays</div>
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
					<div>
						<div class="col-md-5 col-sm-12" align="right" style="padding-top: 15px; float: right; display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
							<a href="<?php echo base_url('emp/dashboard'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Dashboard</a>
							<?php if(!empty($check_sms)){ ?>	
								<img width="30px" height="30px" title="SMS SENT" src="<?php echo base_url()?>assets/images/ok_mark.png" alt="SMS Sent" />
							<?php }else{
								if($empid == 'AUMPB6168Q' || $empid == 'ASPPG2056D' || $empid == 'CJAPM2653Q' || $empid == 'ASGPG7501A'){ ?>	
								<button type="button" class="btn btn-warning btn-sm" onclick="SendSMS()">Send Birthday SMS</button>
							<?php }
							} ?>	
						</div>
					</div>
					<div align = "center" style ="font-weight: bold; font-size: 20px; letter-spacing:6px; color: #fff" >&nbsp;</div>							
					<div class = "row " >
				<h4><strong>Today's Birthdays &amp; Wishes</strong></h4>
				<hr/>
					<div style="width:100%; height:150px;">
						<img width="100%" height="150" src="<?php echo base_url()?>assets/images/notice_header.jpg" alt="not_loaded.png">
					</div>	
					<div align = "center" style ="background-color:  #275e93; font-weight: bold; font-size: 3px; letter-spacing:3px; color: #fff" >&nbsp;</div>
					<div style="width:100%; height:300px;">
						<img width="100%" height="300" src="<?php echo base_url()?>assets/images/happy-birthday.jpg" alt="not_loaded.png">
					</div>	
					<div align = "center" style ="background-color:  #275e93; font-weight: bold; font-size: 22px; letter-spacing:1.5px; color: #fff" >Birth Day on <?php echo ($d->format('d-M')); ?>.</div>  
					<table class="table1" border="1" style="width:100%">
						<thead>
							<tr style="text-align:center">
								<th style="text-align:center">Sl No</th>
								<th style="text-align:center">Picture</th>
								<th style="text-align:center">Name </th>
								<th style="text-align:center">Designation</th>
								<th style="text-align:center">Section</th>
								<th style="text-align:center">Contact Details</th>
								
							</tr>
						</thead>
						<tbody>
							<?php
							if(!empty($results)){?>		
										<?php
										$sl = intval($this->input->get('per_page',true)) + 1;
											foreach($results as $row){?>
												<tr>
													<td><?php echo $sl++ ?></td>
													<td>
														<span>
															<?php $bAvatar = sanjog_employee_avatar_url($row['picture'] ?? '', $row['gender'] ?? 'MALE'); ?>
															<span><img width="80" height="80" src="<?php echo html_escape($bAvatar); ?>" onerror="<?php echo sanjog_employee_avatar_onerror($row['gender'] ?? 'MALE'); ?>" alt="<?php echo html_escape($row['empname'] ?? 'Employee Photo'); ?>" style="border-radius: 50%; object-fit: cover;"></span>
														</span>
													</td>
													<td style="text-align: center"><?php echo html_escape($row['empname'] ?? ''); ?></td>
													<td><?php echo html_escape($row['desig'] ?? ''); ?></td>
													<td><?php echo html_escape($row['section'] ?? ''); ?></td>
													<td><?php echo html_escape($row['mbno'] ?? ''); ?></td>
													
												</tr>
										<?php		
											}
										?>
							<?php
							}else{?>
							<tr>
								<td colspan="6">No data found!</td>
							</tr>
						<?php
							}?>
							</tbody>
					</table>
			</div>
			<div class="pagination"><?php echo $this->pagination->create_links();?></div>
		</div>
	</div>
</div>

<script>
function myFunction() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/dashboard';
}
function SendSMS() {
  if (typeof window.sanjogPostAction === 'function') {
    window.sanjogPostAction('<?php echo SITE_BASE_URL ?>emp/BirthDaySMS/');
  }
}
</script>