<div class="row-fluid">
    <div class="span12" id="filter-content">
        <div class="block">
            <div class="block-content">
                <form method="get">
                    <div class="control-form">
                        <label class="control-label">Search</label>
                        <div class="controls">
                            <input type="text" name="search" value="<?php echo html_escape((string)$this->input->get('search',true))?>"
                                placeholder="Search ......." />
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
                <form method="post" action="<?php echo ADMIN_BASE_URL ?>administration/all_employees_application_other">
                    <div class="control-form">
                        <label class="control-label">Application From</label>
                        <div class="controls">
                            <input type="text" name="date_from" data-required="1" class="datepicker" data-provide="datepicker" autocomplete="off" placeholder="DD-MM-YYYY" />
                        </div>
                    </div>
                    <div class="control-form">
                        <label class="control-label">to</label>
                        <div class="controls">
                            <input type="text" name="date_to"  data-required="1" class="datepicker" data-provide="datepicker" autocomplete="off" placeholder="DD-MM-YYYY" />
                        </div>
                    </div>
					<div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Examination</label>
                        <div class="col-sm-6">
							<select name="exam_appli_yr" class="form-control" >
								<option value="">-- <?php echo $this->lang->line('select_year'); ?> --</option>
								<?php
									for($i = date('Y'); $i >= 2020; $i--){
										echo '<option value="'.$i.'" '.($this->input->get('exam_appli_yr',true) == $i ? 'selected': '').' >'.$i.'</option>';
								}?>
								</select>
						</div>
                    </div>
                    <div class="control-form">
                        <label class="control-label">&nbsp;</label>
                        <div class="controls">
                            <input type="submit" value="Download Application" />
                        </div>
                    </div>
                    <input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<div class="clearfix"></div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row-fluid">
    <div class="span12" id="content">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">List of All Applications</div>
            </div>
            <div class="block-content collapse in">
                <div class="span12">
                    <div class="table-scroll">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl No.</th>
                                    <th>Application Date</th>
                                    <th>PAN</th>
                                    <th>Name</th>
									<th>Designation</th>
									<th>Applied For</th>
									<th>File</th>
									<th>Recommendation</th>
									<th>Status </th>
                                    <th class="action" style="">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
                                <tr>
                                    <td><?php echo $sl++ ?></td>
									<td><?php echo get_datepicker_date($row['appli_date']) ?></td>
									<td><?php echo html_escape((string)($row['empid'] ?? "")); ?></td>
                                    <td><?php echo html_escape((string)($row['name'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['desig'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['exam_name'] ?? "")); ?></td>
									<td><?php
										 if(trim($row['attachment']) != ''){
											echo '<a href="'.base_url().'files/agae/results/'.$row['attachment'].'" target="_blank" rel="noopener noreferrer"><img src="'.SITE_BASE_URL.'assets/images/PDF.png" style="max-height:40px;"/></a>';
									}?></td>
									<td><?php echo html_escape((string)($row['reccomendation'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['appli_status'] ?? "")); ?></td>
									<td><button class="btn btn-mini btn-primary" onclick="goEdit('<?php echo html_escape((string)($row['exam_odr_id'] ?? "")); ?>')"><i class="icon-pencil icon-white"></i> Edit</button>&nbsp;
									<button class="btn btn-mini btn-danger" onclick="goDelete('<?php //echo $row['exam_odr_id'] ?>')"><i class="icon-pencil icon-white"></i> Delete</button></td>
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
$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
});
function goEdit(id, type) {
    if (id != undefined) {
        window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/application_exam_other_list_edit/' + id;
    }
}
function goDelete(id){
	if(id != undefined){
		var conf = confirm('Do you want to delete?');
		if(conf){
			window.sanjogPostAction('<?php echo ADMIN_BASE_URL ?>administration/application_exam_other_delete/' + encodeURIComponent(id));
		}
		
	}
}
</script>