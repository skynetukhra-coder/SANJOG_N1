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
				<label class="control-label">Series</label>
				<div class="controls">
				 <input type="text" name="series" value="<?php echo html_escape((string)$this->input->get('series',true))?>" placeholder="Series"/>
				</div>
			  </div>
			  <div class="control-form">
				<label class="control-label">AC Code</label>
				<div class="controls">
				 <input type="text" name="ac_code" value="<?php echo html_escape((string)$this->input->get('ac_code',true))?>" placeholder="Ac code"/>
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
        <div class="muted pull-left">List of Part II Data</div>
		<div class="header-btn-wrap"><button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>gpf/part_2_upload_temp'"><i class="icon-upload icon-white"></i> Upload Part II Data (CSV)</button></div>
      </div>
      <div class="block-content collapse in">
        <div class="span12">
         <div class="table-scroll">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Year</th>
                <th>Series</th>
				<th>Ac Code</th>
                <th>Month</th>
                <th>Sub Year</th>
				<th>Sub</th>
				<th>USub</th>
				<th>Ref</th>
				<th>Oth</th>
				<th>Debit</th>
				<th style = "width: 10%">Oth Cat / Dr Cat</th>
				<th style = "width: 7%">Action</th>
              </tr>
            </thead>
            <tbody>
			  	<?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
						 <tr>
							<td><?php echo $sl++ ?></td>
							<td><?php echo date(DATE_FORMAT,strtotime($row['fyear']))?></td>
							<td><?php echo html_escape((string)($row['series'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['ac_code'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['month'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['sub_year'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['sub'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['usub'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['ref'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['oth'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['dr'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['oth_cat'] ?? "")); ?> / <?php echo html_escape((string)($row['dr_cat'] ?? "")); ?></td>
							<td>
								<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['gpf_transaction_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
							</td>
						</tr>
				<?php
						}
					}else{
						echo '<tr><td colspan="13">No data found!</td></tr>';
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

<script>

function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>gpf/part_2_temp_delete/' + encodeURIComponent(id));
		}
		
	}
}

</script>