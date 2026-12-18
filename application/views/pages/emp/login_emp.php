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
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; <?php echo $this->lang->line('circular_office_'); ?> Search Employee</div>
			<div class="login-box">
					<div>
						<div class="col-md-1 col-sm-12" align= "center" style="padding-top: 15px; float: right">
							<button type="button" class="btn-primary btn-xm" onclick="myFunction()" style="padding-top: 5px"> BACK </button>
						</div>
					</div>
					<div align = "center" style ="background-color:  ; font-weight: bold; font-size: 20px; letter-spacing:6px; color: #fff" >&nbsp;</div>							
					<div class = "row " >	
				<h4><strong><?php echo $this->lang->line('circular_office_orde'); ?></strong></h4>
				<hr/>
					<div style="width:100%;">
						<img style="width:100%; height:auto; max-height:150px; object-fit:cover;" src="<?php echo base_url()?>assets/images/notice_header.jpg" alt="Institutional Banner">
					</div>	
					<div align = "center" style ="background-color:  #275e93; font-weight: bold; font-size: 3px; letter-spacing:3px; color: #fff" >&nbsp;</div>
					<div style="width:100%;">
						<img style="width:100%; height:auto; max-height:300px; object-fit:cover;" src="<?php echo base_url()?>assets/images/notice_user.jpg" alt="Today's Users Banner">
					</div>	
					<div align = "center" style ="background-color:  #275e93; font-weight: bold; font-size: 22px; letter-spacing:1.5px; color: #fff" >Today's Users</div>  
					<div  >&nbsp;</div>
					<table class="table1" border="" style="width:100%">
						<thead>
							<tr style="border: ; text-align:center">
								
								
<!--								
								<th style="text-align:center">Total Users</th>
-->								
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
												
												<tr style = " border: ;">
											<!--		
													<td style = " border: none; text-align: center; font-size: 22px;"><?php echo $row['emp_usr']?></td>
											-->	
													<td style="text-align:center" ><?php echo $sl++ ?></td>
													<td>
														<span>
															<?php if($row['picture']!==''){ ?>
																<span><img width="80" height="80" src="<?php echo html_escape(sanjog_employee_avatar_url($row['picture'] ?? '', $row['gender'] ?? 'MALE')); ?>" onerror="<?php echo sanjog_employee_avatar_onerror($row['gender'] ?? 'MALE'); ?>" alt="Employee Photo"></span>
																<?php }else{ 
																		if($row['gender']=='MALE'){ ?>
																			<span><img width="80" height="80" src="<?php echo SITE_BASE_URL?>assets/images/dummy-profile-pic-male.jpg" alt=""></span>
																		<?php }else{ ?>
																			<span><img width="80" height="80" src="<?php echo SITE_BASE_URL?>assets/images/dummy-female.png" alt=""></span>
																		<?php } 
																} ?>
														</span>
													</td>
													<td style = "text-align: center"><?php echo $row['empname']?></td>
													<td><?php echo $row['desig'] ?></td>
													<td><?php echo $row['section'] ?></td>
													<td><?php //echo $row['mbno'] ?><?php echo $row['nicmail'] ?><br> <?php echo $row['email'] ?></td>
												
												</tr>
										<?php		
											}
										?>
							<?php
							}else{?>
							<tr>
								<td colspan="6">No User!</td>
							</tr>
						<?php
							}?>
							</tbody>
					</table>
				</div>
			</div>
			<div class="pagination"><?php echo $this->pagination->create_links();?></div>
		</div>
	</div>
</div>

<script>
function myFunction() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/dashboard';
}
</script>