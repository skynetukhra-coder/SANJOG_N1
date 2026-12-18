<div class="row-fluid">
  <div class="span12" id="content">
  	<div class="block" style="padding:10px 0; border-top:1px solid #ccc">
		<div class="block-content">
			<form method="get">
			<?php
			if($this->session->userdata('admin_details')['admin_type_name'] == 'superadmin'){?>
				<div class="control-form">
					<label class="control-label">Wing</label>
					<div class="controls">
					  <select name="wing" class="span12 m-wrap" >
						<option value="all" <?php echo $this->input->get('wing') == 'all' ? 'selected' : '' ?> >All Wing</option>
						<option value="administration" <?php echo $this->input->get('wing') == 'administration' ? 'selected' : '' ?> >Administration</option>
						<option value="accounts" <?php echo $this->input->get('wing') == 'accounts' ? 'selected' : '' ?>  >Accounts</option>
						<option value="fund" <?php echo $this->input->get('wing') == 'fund' ? 'selected' : '' ?> >Fund</option>
						<option value="pension" <?php echo $this->input->get('wing') == 'pension' ? 'selected' : '' ?> >Pension</option>
						<option value="da_cadre" <?php echo $this->input->get('wing') == 'da_cadre' ? 'selected' : '' ?> >Divisional Accountant</option>
					  </select>
					</div>
				  </div>
		  <?php
		  }?>
			  <div class="control-form">
				<label class="control-label">Page Name</label>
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
        <div class="muted pull-left">FAQ</div>
		<div class="pull-right block-header-btn"><button class="btn btn-success" onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>faq/add'"><i class="icon-plus icon-white"></i>Add</button></div>
      </div>
      <div class="block-content collapse in">
        <div class="span12">
          <div class="table-scroll">
           <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
				<th>Category</th>
				<th>Wing</th>
                <th style="width:50%;">FAQ</th>
                <th>Updated Date</th>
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
							<td><?php echo html_escape((string)($row['category'] ?? "")); ?></td>
							<td><?php echo ucfirst($row['wing']) ?></td>
							<td><?php echo html_escape((string)($row['question'] ?? "")); ?></td>
							<td><?php echo date('d/m/Y',strtotime($row['update_date'])) ?></td>
							<td>
								<button class="btn btn-mini btn-primary" onclick="goEdit('<?php echo html_escape((string)($row['faq_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>
								<button class="btn btn-mini btn-danger" onclick="goDelete('<?php echo html_escape((string)($row['faq_id'] ?? "")); ?>')"><i class="icon-remove icon-white"></i> Delete</button>
							</td>
						</tr>
				<?php
						}
					}else{
						echo '<tr><td colspan="6">No data found!</td></tr>';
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
		window.location.href = '<?php echo ADMIN_BASE_URL ?>faq/edit/'+id;
	}
}
function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>faq/delete/' + encodeURIComponent(id));
		}
		
	}
}
</script>