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
				<div class="muted pull-left">List of Order / Documents</div>
				<div class="pull-right block-header-btn">
					<button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/document_order_add'"><i class="icon-plus icon-white"></i> Add Document to All Employee</button>
				</div>
			</div>
			<div class="block-content collapse in">
				<div class="span12">
                  <div class="table-scroll">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Sl no.</th>
								<th>Order Date</th>
								<th>Wing</th>
								<th>Title</th>
								<th>Description</th>
								<th>Attachment</th>
								<th>Status</th>
								<th style = "width: 6%">Star Flag</th>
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
								<td><?php echo date('d-m-Y',strtotime($row['order_dt'])) ?></td>
								<td><?php echo html_escape((string)($row['wing'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['title'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['details'] ?? "")); ?></td>
								
								<td>
								<?php
									if(trim($row['attachment']) != '')	{
										$attachments = explode(';',$row['attachment']);
										foreach($attachments as $filename){
											echo '<a target="_blank" rel="noopener noreferrer" href="'.base_url().'files/agae/circular_order/'.$filename.'"><img src="'.SITE_BASE_URL.'assets/images/PDF.png" style="max-height:40px;"/></a> &nbsp; &nbsp; &nbsp; &nbsp;';
										}
										
									}
								?>
								</td>
								<td><?php echo html_escape((string)($row['status'] ?? "")); ?></td>
								<td>
									<?php if (empty($row['i_flag'])){ ?>
										<span><button id ="updt" class="btn-mini btn-success" 
										onclick="goFlag('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')" ><i 
										class="icon-pencil icon-white"></i>&nbsp;ON&nbsp;</button></span>
										
									<?php } 
									else { ?>
										<img width="20" height="20" title="Less than 5 days" src="<?php echo base_url()?>assets/images/star_icon.png" alt="">
										<span><button id ="close" class="btn-mini btn-warning" 
										onclick="offFlag('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')" ><i 
										class="icon-pencil icon-white"></i>&nbsp;OFF&nbsp;</button></span>
									<?php } ?>
										
								<?php ?>
								</td>
								<td>
									<button class="btn btn-mini btn-primary" onclick="goEdit('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>
									<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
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
		window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/document_order_edit/'+id;
	}
}
function goDelete(id){
	if(id != undefined){
		window.sanjogConfirm('Do you want to delete this order?', function() {
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>administration/document_order_delete/' + encodeURIComponent(id));
		});
	}
}
function goFlag(id,type){
	if(id != undefined){
		window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>administration/all_office_order_flag/'+encodeURIComponent(id));
	}
}
function offFlag(id,type){
	if(id != undefined){
		window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>administration/all_office_order_flagoff/'+encodeURIComponent(id));
	}
}
</script>