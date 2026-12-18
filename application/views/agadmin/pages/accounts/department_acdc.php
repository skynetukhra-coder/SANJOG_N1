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
	</div>
		<div class="block">
			<div class="navbar navbar-inner block-header">
				<div class="muted pull-left">List of AC Bills</div>
				<div class="pull-right block-header-btn">
					<button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>accounts/department_acdc_upload'"><i class="icon-plus icon-white"></i>Upload Department AC Bills</button>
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
								<th>AC Bill Amt</th>
								<th>Balance Amt</th>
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
								<td><?php echo html_escape((string)($row['acbl_amt'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['amt_bal'] ?? "")); ?></td>
								<td>
									<button class="btn btn-mini btn-primary" onclick="PgoEdit('<?php echo html_escape((string)($row['recd_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>
									<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['recd_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
								</td>
							</tr>
							<?php
						}
					}else{
						echo '<tr><td colspan="11">No data found!</td></tr>';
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
		window.location.href = '<?php echo ADMIN_BASE_URL ?>accounts/department_acdc_update/'+id;
	}
}
function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>accounts/department_acdc_delete/' + encodeURIComponent(id));
		}
		
	}
}
function PgoEdit(id){
	if(id == undefined){
		alert('Wrong input!');
	}
	type = $('#acbl_amt_'+id).html();
	var html = '<div class="control-form">';
	html += '<div class="controls">';
	html += '<label class="control-label" style="font-weight:bold">AC Bill Aount :</label>';
	html += '<label><input type="text" name="acbl_amt" value="" style="margin: 0 5px;"></label>';
   	html += '</div>';
	html += '<div class="controls">';
	html += '<label class="control-label" style="font-weight:bold">Balance Amount :</label>';
	html += '<label><input type="text" name="amt_bal"  value="" style="margin: 0 5px;"></label>';
   	html += '</div>';

   	html += '</div>';
	html += '<br/>';
	html += '<div class="control-form">';
	html += '<div class="controls">';
	html += '<input type="submit" value="Update" onclick="updateRecord('+id+')" />';
	html += '</div>';
	html += '</div>';
	$('#row_details').html(html);
	$("#myModal").modal("toggle");
}
function updateRecord(id){
	var acbl_amt= $('input[name=acbl_amt]').val();
	var amt_bal= $('input[name=amt_bal]').val();
	var token = window.sanjogGetCsrfToken ? window.sanjogGetCsrfToken() : '<?php echo $csrf['hash'];?>';
	$.post('<?php echo base_url()?>admin/accounts/department_acdc_update/'+id,{'acbl_amt':acbl_amt, 'amt_bal':amt_bal,'<?php echo $csrf['name'];?>':token},function(data){
		var obj = (typeof data === 'string') ? $.parseJSON(data) : data;
		$('#acbl_amt_'+id).text(acbl_amt);
		$("#myModal").modal("toggle");
		alert(obj.msg);
	});
}

</script>