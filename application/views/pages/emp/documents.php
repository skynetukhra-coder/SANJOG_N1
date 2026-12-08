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
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; <?php echo $this->lang->line('my_documents'); ?> &raquo; Orders </div>
			<div class="login-box">
					<div class="new-cont medium whats-new">
						<ul class="nav nav-tabs " style="background-color: ">
							<li class="active" ><a data-toggle="tab" href="#tab" onclick="myOrder()" >Office Order</a></li>
							<li><a data-toggle="tab" href="#tab1" onclick="myTrainingAll()" >Trainings</a></li>
							<li><a data-toggle="tab" href="#tab2" onclick="myTrainingOrder()" >Training Order</a></li>
							<li><a data-toggle="tab" href="#tab3" onclick="myFacultyOrder()" >Faculty Order</a></li>
							<li><a data-toggle="tab" href="#tab4" onclick="myTransfer()" >Transfer Order</a></li>
							<li><a data-toggle="tab" href="#tab5" onclick="myTryInsOrder()" >Try. Inspection Order</a></li>
						</ul>
					</div>
				<div>&nbsp;</div>
				<h4><strong><?php echo $this->lang->line('my_order'); ?>My Order</strong></h4>
				<hr />
					<form method="get">
							<div class="filter-form1">
									<div class="form-group row">
										<div class="col-sm-4">
											 <label class="name-label"><?php echo $this->lang->line('from_date'); ?> :</label>
											<input type="text" id="date_from" name="date_from" value="<?php echo html_escape((string)$this->input->get('date_from',true))?>" class="form-control"/>
										</div>
										<div class="col-sm-4">
											 <label class="name-label"><?php echo $this->lang->line('to_date'); ?> :</label>
											<input type="text" id="date_to" name="date_to" value="<?php echo html_escape((string)$this->input->get('date_to',true))?>" class="form-control"/>
										</div>
										<div class="col-sm-4">
										 <label class="name-label"><?php echo $this->lang->line('all_wing'); ?> :</label>
										 <select name="wing" class="form-control">
										 	<option value=""><?php echo $this->lang->line('all_wing'); ?></option>
											<option value="administration" <?php echo $this->input->get('wing') == 'administration' ? 'selected' : ''?> ><?php echo $this->lang->line('administrator_wing'); ?></option>
											<option value="record" <?php echo $this->input->get('wing') == 'record' ? 'selected' : ''?> ><?php echo $this->lang->line('record_wing'); ?></option>
											<option value="accounts" <?php echo $this->input->get('wing') == 'accounts' ? 'selected' : ''?> ><?php echo $this->lang->line('accounts_wing'); ?></option>
											<option value="fund" <?php echo $this->input->get('wing') == 'fund' ? 'selected' : ''?> ><?php echo $this->lang->line('fund_wing'); ?></option>
											<option value="pension" <?php echo $this->input->get('wing') == 'pension' ? 'selected' : ''?> ><?php echo $this->lang->line('pension_wing'); ?></option>
											<option value="training" <?php echo $this->input->get('wing') == 'training' ? 'selected' : ''?> ><?php echo $this->lang->line('training_wing'); ?></option>
											<option value="iad_wing" <?php echo $this->input->get('wing') == 'iad_wing' ? 'selected' : ''?> ><?php echo $this->lang->line('da_cadre_win'); ?>IAD Wing</option>
											<option value="da_cadre" <?php echo $this->input->get('wing') == 'da_cadre' ? 'selected' : ''?> ><?php echo $this->lang->line('da_cadre_wing'); ?></option>
										 </select>
										</div>
										<div class="col-sm-8">
										 <label class="name-label"><?php echo $this->lang->line('title'); ?> :</label>
										  <input type="text" id="details" name="details" value="<?php echo html_escape((string)$this->input->get('details',true))?>" class="form-control"/>
										</div>
										
										<div class="col-sm-4"><input type="submit" class="submit-btn" value="<?php echo $this->lang->line('search'); ?>" /></div>
									</div>
								</div>
						</form>
					<table class="table1" border="1" style="width:100%">
						<thead>
							<tr style="text-align:center">
								<th style="text-align:center">Sl No</th>
								<th style="text-align:center">Upload_Date</th>
								<th style="text-align:center">Title</th>
								<th style="text-align:center">Description</th>
								<th style="text-align:center">Attachment</th>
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
													<td><?php echo date(DATE_FORMAT,strtotime($row['order_dt']))?></td>
													<td><?php echo $row['title'] ?></td>
													<td><?php echo $row['details'] ?></td>
													<td class="text-center">
														<?php 
													if(trim($row['attachment']) != '')	{
														$attachments = explode(';',$row['attachment']);
														foreach($attachments as $filename){
															echo '<a target="_blank" rel="noopener noreferrer" href="'.base_url().'files/agae/circular_order/'.$filename.'"><img src="'.SITE_BASE_URL.'assets/images/PDF.png" style="max-height:40px;"/></a> &nbsp;';
														}
													}
														?>
													</td>
												</tr>
										<?php		
											}
										?>
							<?php
							}else{?>
							<tr>
								<td colspan="5">No data found!</td>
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

<script type="text/javascript" src="<?php echo SITE_BASE_URL?>assets/js/jquery.min.js"></script>
<script>
$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
});
function myOrder() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/documents/';
}
function myTrainingAll() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/training_details_all/';
}
function myTrainingOrder() {
  window.location.href = '<?php echo SITE_BASE_URL ?>emp/training_details/';
}
function myFacultyOrder(id, type) {
   window.location.href = '<?php echo SITE_BASE_URL ?>emp/faculty_details/';
}
function myTransfer(id, type) {
   window.location.href = '<?php echo SITE_BASE_URL ?>emp/transfer_order/';
}
function myTryInsOrder(id, type) {
   window.location.href = '<?php echo SITE_BASE_URL ?>emp/treasury_insp_details/';
}
</script>