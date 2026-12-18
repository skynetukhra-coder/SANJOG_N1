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
        <div class="muted pull-left">Debit/Credit ledger adjustment of Subscribers</div>
		<div class="header-btn-wrap"><button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>gpf/ledger_upload'"><i class="icon-upload icon-white"></i> Upload Cr./Dr. Data</button></div>
      </div>
      <div class="block-content collapse in">
        <div class="span12">
         <div class="table-scroll">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Series/Code</th>
                <th>Month/Year</th>
                <th>Subscription</th>
				<th>Refund</th>
				<th>Other</th>
				<th>Debit</th>
              </tr>
            </thead>
            <tbody>
			  	<?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
						 <tr>
						 	<td><?php echo $sl++ ?></td>
							<td><?php echo get_gpf_subscribers_name($row['series'],$row['ac_code']) ?></td>
							<td><?php echo $row['series'].'/'.$row['ac_code'] ?></td>
							<td><?php echo $row['month'].'/'.$row['yr'] ?></td>
							<td><?php echo html_escape((string)($row['subscription'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['refund'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['other'] ?? "")); ?></td>
							<td><?php echo html_escape((string)($row['debit'] ?? "")); ?></td>
						</tr>
				<?php
						}
					}else{
						echo '<tr><td colspan="9">No data found!</td></tr>';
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