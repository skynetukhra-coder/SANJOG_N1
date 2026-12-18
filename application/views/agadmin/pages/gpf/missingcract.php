<div>
	<div class="row-fluid">
		<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
			<div class="block-content">
				<form method="get">
				  <div class="row-fluid">
				  <div class="control-form" style="padding-right:40px;">
					 <label class="control-label">Reply Date *</label>
						<div class="controls">
							 <input type="text" name="date_filter" value="<?php echo date('Y-m-d')?>" data-required="1" class="datepicker" data-provide="datepicker" autocomplete="off" placeholder="DD-MM-YYYY" />
						</div>
				  </div>
				  <div class="control-form" style="padding-right:40px;">
					 <label class="control-label">Status </label>
						<div class="controls">
							<select class="form-control" name="vstatus" id="vstatus" >
								<option value="">-----Select  Type----</option>
								<option value="A" >All</option>
								<option value="P" >Pending</option>
								<option value="I" >In-Progress</option>
								<option value="R" >Returned</option>
								<option value="C" >Cleared</option>
							</select>						
						</div>
				  </div>
				  <div class="control-form">
					<label class="control-label">Search</label>
					<div class="controls">
					 <input type="text" name="search" value="<?php echo html_escape((string)$this->input->get('search',true))?>" placeholder="Search ......."/>
					</div>
				  </div>
				  </div>
				  <div class="row-fluid">
					<div class="control-form">
						<label class="control-label">&nbsp;</label>
						<div class="controls">
							<input type="submit" value="Filter" />
						</div>
					 </div>
<div class="clearfix"></div>
				  </div>
				</form>
			</div>
		</div>	
		<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
			<div class="block-content">
			   <form id="downReport" method="post" action="<?php echo ADMIN_BASE_URL ?>gpf/missing_reports_download" >
			   <div class="row-fluid">
                    <div class="control-form">
                        <label class="control-label">From </label>
                        <div class="controls">
                            <input type="text" name="date_from" data-required="1" class="datepicker" data-provide="datepicker" autocomplete="off" placeholder="DD-MM-YYYY" />
                        </div>
                    </div>
                    <div class="control-form">
                        <label class="control-label">To</label>
                        <div class="controls">
                            <input type="text" name="date_to"  data-required="1" class="datepicker" data-provide="datepicker" autocomplete="off" placeholder="DD-MM-YYYY" />
                        </div>
                    </div>
                    <div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Status </label>
                        <div class="controls">
                            <select class="form-control" name="rstatus" id="rstatus" >
								<option value="">-----Select  Type----</option>
								<option value="" >All</option>
								<option value="Pending" >Pending</option>
								<option value="In-Progress" >In-Progress</option>
								<option value="Returned" >Returned</option>
								<option value="Cleared" >Cleared</option>
<!--							
								<option value="P" >Pending</option>
								<option value="I" >In-Progress</option>
								<option value="R" >Returned</option>
								<option value="C" >Cleared</option>
-->
							 </select>
                        </div>
                    </div>
				</div>
				<div class="row-fluid">
					<div class="control-form">
						<label class="control-label">&nbsp;</label>
						<div class="controls">
							<input type="submit" value="Download Report" />
						</div>
					 </div>
                    <input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<div class="clearfix"></div>
				</div>
               </form>
			</div>
		</div>
	</div>	
</div>
<div class="row-fluid">
	<div class="span12" id="content">
    <div class="block">
      <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Missing Credits Action</div>
      </div>
      <div class="block-content collapse in">
        <div class="span12">
         <div class="table-scroll">
          <table class="table table-bordered">
            <thead>
              <tr>
        		<th>#</th>
				<th>Reply Date</th>
                <th>Series</th>
                <th>Account No</th>
				<th>Missing Month/Year</th>
                <th>File</th>				
				<th>Major Head</th>
				<th>Description</th>
				<th>Trea. Code</th>
				<th>Treasury</th>
				<th>DDO</th>
				<th>DDO Code</th>
				<th>Subs Amt</th>
				<th>T.V. No.</th>
				<th>T.V. Dt.</th>
				<th>Remarks</th>
				<th>Status</th>
				<th>Action Date</th>
				<th>Action</th>
              </tr>
            </thead>
            <tbody>
			  	<?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){
							$id = $row['id'];
							$missing_id = $row['missing_id'];
							$series = $row['series'];
							$accno = $row['accno'];
							$misscrdr = $row['misscrdr'];
							$misscdmnth = $row['misscdmnth'];
							$samt = $row['samt'];
							$ramt = $row['ramt'];
							$remarks = $row['remarks'];
							$reply_date = $row['reply_date'];
							$clear_date = $row['clear_date'];
							$mc = $row['mcode'];
							$ph = $row['payhead'];
							$tc = $row['tcode'];
							$tr = $row['treasury'];
							$dc = $row['dcode'];
							$dd = $row['ddo'];
							$sa = $row['samt'];
							$tn = $row['tvno'];
							$td = $row['tvdt'];
							$ppath= $row['file_location'];
							$inu=strpos($ppath,'/');
							$ppath=substr($ppath,$inu + 1,strlen($ppath));
							$rsts = $row['reply_sts'];
							$udt = Date('d-m-Y',strtotime($row['datetime']));
							if ($rsts=='C') {$st='Cleared';}
							if ($rsts=='R') {$st='Returned';}
							if ($rsts=='P') {$st='Pending';}
							if ($rsts=='I') {$st='In-Progress';}
							$fl=BASE_URL().$row['file_location'];
							
							?>
						 <tr>
						 	<td><?php echo $sl++ ?></td>
							<td><?php echo html_escape(get_datepicker_date($row['reply_date'])) ?></td>
							<td><?php echo html_escape($row['series']) ?></td>
							<td><?php echo html_escape($row['accno']) ?></td>
							<td><?php echo html_escape($row['misscrdr']) ?></td>
							<td><a href="<?php echo html_escape($fl); ?>" target="_blank" rel="noopener noreferrer" aria-label="Download PDF"><i class="glyphicon glyphicon-zoom-in text-green"></i><img src="<?php echo SITE_BASE_URL; ?>assets/images/PDF.png" alt="Download PDF" style="max-height:35px;"/></a></td>
							<td><?php echo html_escape($row['mcode']) ?></td>
							<td><?php echo html_escape($row['payhead']) ?></td>
							<td><?php echo html_escape($row['tcode']) ?></td>
							<td><?php echo html_escape($row['treasury']) ?></td>
							<td><?php echo html_escape($row['dcode']) ?></td>
							<td><?php echo html_escape($row['ddo']) ?></td>
							<td><?php echo html_escape($row['samt']) ?></td>
							<td><?php echo html_escape($row['tvno']) ?></td>
							<td><?php echo html_escape($row['tvdt']) ?></td>
							<td><?php echo html_escape($row['remarks']) ?></td>
							<td><?php echo html_escape($st) ?></td>
							<td><?php echo html_escape(get_datepicker_date($row['clear_date'])) ?></td>
							<td style="text-align:right"><button type="button" style="font-size:24px" onclick="get_details(<?php echo html_escape(json_encode($id . ',' . $missing_id . ',' . $series . ',' . $accno . ',' . $misscrdr . ',' . $misscdmnth . ',' . $samt . ',' . $ramt . ',' . $reply_date)); ?>)" aria-label="Update Missing Credit"><i class="fa fa-edit" style="font-size:18px;color:#275E93" aria-hidden="true"></i></button></td>
						</tr>
				<?php
						}
					}else{
						echo '<tr><td colspan="19">No data found!</td></tr>';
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

<!-- Modal -->
<div id="Updt_Rec" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="UpdateModal" aria-hidden="true">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
			<span aria-hidden="true">&times;</span>
		</button>
		<h5 class="modal-title" id="UpdateModal">Update Information for Missing Credit</h5>
	</div>
	<div class="modal-body">
		<form class="control-form" id="updmiss" name="updmiss" method="post" onsubmit="return submitReplyForm();">
			<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>" />
						<div >
							<div class="form-group">
								<table class="table table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th>Series</th>
											<th>Account No</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><input type="text" class="form-control pull-left"  max="6" name="ser"	id="ser" tabindex="1" placeholder="Series"  readonly> </td>
											<td><input type="text" class="form-control pull-left"  max="6" name="acc"	id="acc" tabindex="2" placeholder="Account No" readonly> </td>
											<td><input type="hidden" class="form-control pull-left"  max="6" name="reply_date"	id="reply_date" readonly> </td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="form-group">
								<table class="table table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th>Missing Year</th>
											<th>Missing Month</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><input type="text" class="form-control pull-left"  max="6" name="misscrdr"	id="misscrdr" tabindex="3" placeholder="misscrdr" readonly> </td>
											<td><input type="text" class="form-control pull-left"  max="6" name="misscdmnth"	id="misscdmnth" tabindex="3" placeholder="misscdmnth" readonly> </td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="form-group">
								<table class="table table-striped table-bordered table-hover">
									<thead>
										<tr>
											<th>Subscription Amount</th>
											<th>Recovery Amount</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td><input type="text" class="form-control pull-left"  max="6" name="samt"	id="samt" tabindex="3" placeholder="Subscription" readonly> </td>
											<td><input type="text" class="form-control pull-left"  max="6" name="ramt"	id="ramt" tabindex="3" placeholder="Recovery" readonly> </td>
										</tr>
									</tbody>
								</table>
							</div>
							
							<input type="hidden" class="form-control pull-right"  name="id"	id="id" tabindex="1" placeholder="id" readonly>
							<input type="hidden" class="form-control pull-right"  name="mid"	id="mid" tabindex="1" placeholder="mid" readonly>
							
							<div class="form-group">
									<label for="missmonth">Missing Month</label>
									<select  class="form-control  " name="sts" required tabindex="4">
										<option value="I">In-Progress</option>
										<option value="C">Clear</option>
										<option value="R">Return</option>
									</select>
							</div><!-- /.form group -->
							<div style ="form-group">
								<label for = "replyremarks">Reply Remarks</label>
								<textarea class="form-group" tabindex="5" cols="100" rows="3" name="remarks" id="remarks"></textarea>
							</div>	
						</div>
						
						<div class="modal-footer">
							<button type="button" class="btn" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary" name="Update">Update</button>
						</div>
				</form>
			</div>
</div>

<script>
$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'}); 
});
function get_details(id){
	if(!id){
		if (window.sanjogToast) sanjogToast('Invalid missing credit record.', 'warning');
		return;
	}
	var fields = String(id).split(',');
	var recId = fields[0] || '';
	var mid = fields[1] || '';
	var series = fields[2] || '';
	var accno = fields[3] || '';
	var misscrdr = fields[4] || '';
	var misscdmnth = fields[5] || '';
	var samt = fields[6] || '';
	var ramt = fields[7] || '';
	var reply_date = fields[8] || '';
	$("#id").val(recId);
	$("#unid").val(recId);
	$("#mid").val(mid);
	$("#ser").val(series);
	$("#acc").val(accno);
	$("#misscrdr").val(misscrdr);
	$("#misscdmnth").val(misscdmnth);
	$("#samt").val(samt);
	$("#ramt").val(ramt);
	$("#reply_date").val(reply_date);
	$("#Updt_Rec").modal("show");
}

function submitReplyForm(){
	$.ajax({
		type: "POST",
		url: "<?php echo ADMIN_BASE_URL?>gpf/missreplyqry",
		cache: false,
		data: $('form#updmiss').serialize(),
		success: function(response){
			$("#Updt_Rec").modal('hide');
			if (window.sanjogToast) { sanjogToast('Missing credit status updated.', 'success'); }
			ReLoadWindow();
		},
		error: function(){
			$("#Updt_Rec").modal('hide');
			if (window.sanjogToast) { sanjogToast('Failed to update record. Please retry.', 'error'); }
		}
	});
	return false;
}	

function ReLoadWindow() {
    var dt = document.getElementById('reply_date').value || '';
    window.location.href = '<?php echo base_url()?>admin/gpf/missingcract/' + encodeURIComponent(dt);
}
</script>