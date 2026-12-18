<div class="row-fluid">
	<div class="span12" id="content">
		<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
		<div class="block-content">
			<form method="get">
			  <div class="control-form">
				<label class="control-label">Search</label>
				<div class="controls">
				 <input type="text" name="search" value="<?php echo html_escape((string)$this->input->get('search',true))?>" placeholder="Search ......."/>
				</div>
			  </div>
			  <div class="control-form">
			  	<label class="control-label">&nbsp;</label>
				<div class="controls">
					<input type="submit" value="Filter" />
				</div>
			  </div>
<div class="clearfix"></div>
			 </form>
		</div>
		<div class="block-content">
			<form method="post" action="<?php echo ADMIN_BASE_URL ?>accounts/gia_download">
                    <div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Demand No </label>
                        <div class="controls">
                            <select id="grnt_cd" name="grnt_cd" class="form-control" >
								<option value=""> -- Select Fin Year--</option>
								<?php
								if(isset($demand_list) && !empty($demand_list)){
									foreach($demand_list as $demand){
										echo '<option value="'.$demand['grnt_cd'].'">'.$demand['grnt_cd'].'</option>';
									}
								}
								?>
							</select>
						</div>
					 </div>
					<div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Financial Year</label>
                        <div class="controls">
                           <select id="fin_yr" name="fin_yr" class="form-control" >
								<option value=""> -- Select Fin Year--</option>
								<?php
								if(isset($fin_yr_list) && !empty($fin_yr_list)){
									foreach($fin_yr_list as $yr_list){
										echo '<option value="'.$yr_list['fin_yr'].'">'.$yr_list['fin_yr'].'</option>';
									}
								}
								?>
							</select>
                        </div>
                    </div>
                    <div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Treasury Month</label>
                        <div class="controls">
                             <select class="form-control" name="tr_mn" >
								<option value="">-----Select Month----</option>
								<option value="January" >January</option>
								<option value="February" >February</option>
								<option value="March"  >March</option>
								<option value="April"  >April</option>
								<option value="May"  >May</option>
								<option value="June" >June</option>
								<option value="July" >July</option>
								<option value="August"  >August</option>
								<option value="September"  >September</option>
								<option value="October"  >October</option>
								<option value="November" >November</option>
								<option value="December" >December</option>
						  </select>
                        </div>
                    </div>
                    <div class="control-form" style="padding-right:40px;">
                        <label class="control-label">&nbsp;</label>
                        <div class="controls">
                            <input type="submit" value="Download GIA List" />
                        </div>
                    </div>
                    <input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<div class="clearfix"></div>
              </form>
		</div>
	</div>
		<div class="block">
			<div class="navbar navbar-inner block-header">
				<div class="muted pull-left">List of GIA</div>
				<div class="pull-right block-header-btn">
					<button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>accounts/department_gia_upload'"><i class="icon-plus icon-white"></i>Upload Department GIA</button>
				</div>
			</div>
			<div class="block-content collapse in">
				<div class="span12">
                  <div class="table-scroll">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Sl no.</th>
								<th>Fin Year</th>
								<th>TR month</th>
								<th>Grant</th>
								<th>TR Code</th>
								<th>DDO Code</th>
								<th>Classification</th>
								<th>TV TC NO</th>
								<th>GIA Amt</th>
								<th>Bal Amt</th>
								<th>Utilised</th>
								<th>UC Ref</th>
								<th>Ref Date</th>
								<th>To Bank</th>
								<th>Remark</th>
								<th class="action">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
							<tr>
								<td><?php echo $sl++ ?></td>
								<td><?php echo html_escape((string)($row['fin_yr'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['tr_mn'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['grnt_cd'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['tr_cd'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['ddo'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['mjh_cd'] ?? "")); ?>-<?php echo html_escape((string)($row['smjh_cd'] ?? "")); ?>-<?php echo html_escape((string)($row['mih_cd'] ?? "")); ?>-<?php echo html_escape((string)($row['sbh_cd'] ?? "")); ?>-<?php echo html_escape((string)($row['dtlh_cd'] ?? "")); ?>-<?php echo html_escape((string)($row['sdtlh_cd'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['tv_tc_no'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['gia_amt'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['bal_amt'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['utilised_amt'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['uc_ref_no'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['uc_ref_date'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['credit_to_bank'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['dept_remark'] ?? "")); ?></td>
								<td>
									<button class="btn btn-mini btn-primary" onclick="goEdit('<?php echo html_escape((string)($row['recd_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>
									<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['recd_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
								</td>
							</tr>
							<?php
						}
					}else{
						echo '<tr><td colspan="8">No data found!</td></tr>';
					}
				?>
						</tbody>
					</table>
                  </div>
				</div>
				<div class="pagination"><?php echo $this->pagination->create_links();?></div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
function goEdit(id,type){
	if(id != undefined){
		window.location.href = '<?php echo ADMIN_BASE_URL ?>accounts/gia_update/'+id;
	}
}
function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>accounts/department_gia_delete/' + encodeURIComponent(id));
		}
		
	}
}
function PgoEdit(id){
	if(id == undefined){
		alert('Wrong input!');
		return;
	}
	goEdit(id);
}
function updateRecord(id){
	var invst_category = $('input[name=invst_category]').val();
	var token = window.sanjogGetCsrfToken ? window.sanjogGetCsrfToken() : '<?php echo $csrf['hash'];?>';
	$.post('<?php echo base_url()?>admin/accounts/department_gia_update/'+id,{'invst_category':invst_category,'<?php echo $csrf['name'];?>':token},function(data){
		var obj = (typeof data === 'string') ? $.parseJSON(data) : data;
		$("#myModal").modal("toggle");
		alert(obj.msg);
	});
}

</script>