<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/department_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('department')?>  &raquo; <?php echo $this->lang->line('investment'); ?> </div>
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
				<h4><strong><?php echo $this->lang->line('investment'); ?></strong></h4>
					<form method="get">
							<div class="filter-form1">
									<div class="form-group row">
										
										<div class="col-sm-2">
											<label class="name-label"><?php echo $this->lang->line('year'); ?>:</label>
											<select id="yr_ta" name="yr_ta" class="form-control" >
												<option value="">---- Year ----</option>
												<?php
												if(isset($fin_yr_list) && !empty($fin_yr_list)){
													foreach($fin_yr_list as $yr_list){
														echo '<option value="'.$yr_list['yr_ta'].'">'.$yr_list['yr_ta'].'</option>';
													}
												}
												?>
											</select>
										
										</div>
										<div class="col-sm-3">
											<label class="name-label"><?php echo $this->lang->line('month'); ?> :</label>
											<select class="form-control" name="tr_mn" >
												<option value="">----- Month ----</option>
												<option value="1" >January</option>
												<option value="2" >February</option>
												<option value="3" >March</option>
												<option value="4" >April</option>
												<option value="5" >May</option>
												<option value="6" >June</option>
												<option value="7" >July</option>
												<option value="8" >August</option>
												<option value="9" >September</option>
												<option value="10" >October</option>
												<option value="11" >November</option>
												<option value="12" >December</option>
												<option value="13" >March Supplimentary</option>
											  </select>
										</div>
										<div class="col-sm-3">
											 <label class="name-label"><?php echo $this->lang->line('ddo'); ?> Code :</label>
											<input type="text" id="ddo" name="ddo" value="<?php echo html_escape((string)$this->input->get('ddo',true))?>" class="form-control"/>
										</div>
										<div class="col-sm-2">
										 <label class="name-label"><?php echo $this->lang->line('descriptio'); ?>TV TC No :</label>
										  <input type="text" id="tv_tc_no" name="tv_tc_no" value="<?php echo html_escape((string)$this->input->get('tv_tc_no',true))?>" class="form-control"/>
										</div>
										
										<div class="col-sm-2"><input type="submit" class="submit-btn" value="<?php echo $this->lang->line('search'); ?>" /></div>
									</div>
								</div>
						</form>
					<table class="table1 table table-bordered table-striped table-hover" border="1" style="width:100% font-size:12px">
						<thead>
							<tr style="text-align:center ">
								<th >Sl no.</th>
								<th >Fin Year</th>
								<th >TR month</th>
								<th >Grant</th>
								<th >TR Code</th>
								<th >DDO Code</th>
								<th >Classification</th>
								<th >TV TC No</th>
								<th >Invst Amt</th>
								<th >Invst Cat</th>
								<th >Share</th>
								<th >Face Value</th>
								<th >Govt.%</th>
								<th >Dividend</th>
								<th >Interest</th>
								<th class="action">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
								if(!empty($results)){
									$sl = 1;
									foreach($results as $row){?>
									  <tr>
										<td ><?php echo $sl++ ?></td>
										<td ><?php echo $row['yr_ta'] ?></td>
										<td ><?php echo $row['tr_mn'] ?></td>
										<td ><?php echo $row['grnt_cd'] ?></td>
										<td style="font-size:9px"><?php echo $row['tr_cd'] ?></td>
										<td style="font-size:9px"><?php echo $row['ddo'] ?></td>
										<td ><?php echo $row['mjh_cd'] ?>-<?php echo $row['smjh_cd'] ?>-<?php echo $row['mih_cd'] ?>-<?php echo $row['sbh_cd'] ?>-<?php echo $row['dtlh_cd'] ?>-<?php echo $row['sdtlh_cd'] ?></td>
										<td ><?php echo $row['tv_tc_no'] ?></td>
										<td ><?php echo $row['g_paymt'] ?></td>
										<td style="font-size:12px"><?php echo $row['invst_category'] ?></td>
										<td ><?php echo $row['share_no'] ?></td>
										<td ><?php echo $row['share_face_val'] ?></td>
										<td ><?php echo $row['govt_percentagee'] ?></td>
										<td ><?php echo $row['dividend_recpt'] ?></td>
										<td ><?php echo $row['interest_recpt'] ?></td>
										<td align="center">
											<?php
											if(strtolower($row['invst_category']) == ''|| $row['share_no'] == '' || $row['share_face_val'] == '' || $row['govt_percentagee'] == '' || $row['interest_recpt'] == '' || $row['dividend_recpt'] == '' ){?>
												<button type="button" class="btn btn-sm btn-primary" onclick="goEdit('<?php echo $row['recd_id'] ?>')"><i 
												class="icon-pencil icon-white"></i> Update</button>
												&nbsp;
											<?php } else {?>
												<?php echo 'Updated' ?>	
											<?php }?>
										</td>
									  </tr>
								<?php	}
								}else{
									echo '<tr><td colspan="16">No documents found!</td></tr>';
								}
							?>
						</tbody>
					</table>
			</div>
			<div class="pagination"><?php echo $this->pagination->create_links();?></div>
		</div>
	</div>
</div>

<script type="text/javascript">

$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
});
function goEdit(id, type) {
    if (id != undefined) {
        window.location.href = '<?php echo SITE_BASE_URL ?>department/department_invesment_update/' + id;
    }
}

</script>