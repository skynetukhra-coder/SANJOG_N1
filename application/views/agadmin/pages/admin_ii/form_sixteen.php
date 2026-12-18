<div class="row-fluid">
	<div class="span12" id="content">
		<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
		<div class="block-content">
			<form method="get">
			  <div class="control-form">
				<label class="control-label">Search</label>
				<div class="controls">
				 <input type="text" name="search" value="<?php echo html_escape((string)$this->input->get('search',true))?>" placeholder="Search ........"/>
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
				<div class="muted pull-left">List of Form-16</div>
				<div class="pull-right block-header-btn">
					<button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>admin_ii/form_sixteen_add'"><i class="icon-plus icon-white"></i> Upload Form-16 to Employee</button>
				</div>
			</div>
			<div class="block-content collapse in">
				<div class="span12">
                  <div class="table-scroll">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Sl no.</th>
								<th>Order ID</th>
								<th>Upload Date</th>
								<th>Year</th>
								<th>Title</th>
								<th>Description</th>
								<th>Attachment</th>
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
								<td><?php echo html_escape((string)($row['order_id'] ?? "")); ?></td>
								<td><?php echo date('d-m-Y',strtotime($row['order_dt'])) ?></td> 
								<td><?php echo html_escape((string)($row['ord_year'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['title'] ?? "")); ?></td>
								<td><?php echo html_escape((string)($row['details'] ?? "")); ?></td>
								<td>
								<?php
									if(trim($row['attachment']) != '')	{
										$attachments = explode(';',$row['attachment']);
										foreach($attachments as $filename){
											echo '<a target="_blank" rel="noopener noreferrer" href="'.base_url().'files/agae/form_sixteen/'.$filename.'">'.$filename.'</a> &nbsp; &nbsp; &nbsp; &nbsp;';
										}
										
									}
								?>
								</td>
								<td>
									<button class="btn btn-mini btn-primary" onclick="goEdit('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>
									<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['order_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
								</td>
							</tr>
							<?php
						}
					}else{
						echo '<tr><td colspan="7">No data found!</td></tr>';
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
		var conf = confirm('Do not upload file once uploaded, unless you want to replace it. Do you want to continue?');
		if(conf){
			window.location.href = '<?php echo ADMIN_BASE_URL ?>admin_ii/form_sixteen_edit/'+id;
		}
	}
}
function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>admin_ii/form_sixteen_delete/' + encodeURIComponent(id));
		}
		
	}
}
</script>