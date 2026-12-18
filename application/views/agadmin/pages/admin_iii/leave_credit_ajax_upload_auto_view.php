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
					<div class="control-form" style="padding-right:40px;">
						<label class="control-label">Leave Type</label>
						<div class="controls">
							<select name="leave_search" style="height:34px;">
								<option value=""> -- Select --</option>
								<option data-value="1" value="Casual Leave"> Casual Leave </option>	
								<option data-value="2" value="Restricted Holiday"> Restricted Holiday </option>
							</select>
						</div>
					</div>
					<div class="control-form" style="padding-right:40px;">
						<label class="control-label">Leave Year</label>
						<div class="controls">
							<select name="leave_year" style="height:34px;">
								<option value=""> -- Select --</option>
										<?php
										for($i = date('Y')+1; $i >= 2019; $i--){
											echo '<option value="'.$i.'" '.($this->input->get('year',true) == $i ? 'selected': '').' >'.$i.'</option>';
										}?>
							</select>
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
    </div>
</div>
<div class="row-fluid">
    <div class="span12" id="content">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">List of Credit (CL / RH)</div>
                <div class="header-btn-wrap">
                   <button class="btn btn-success"
                        onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>admin_iii/leave_debit_upload'">
                        <i class="icon-plus icon-white"></i> Add or Update Leave</button>
                </div>
            </div>
            <div class="block-content collapse in">
                <div class="span12">
                    <div class="table-scroll">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl no.</th>
                                    <th>Employee PAN</th>
                                    <th>Name</th>
                                    <th>Designation</th>
									<th>Year</th>
									<th>Leave Type</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Credit</th>
									<th>Balance</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){
								?>
                                <tr>
                                    <td><?php echo $sl++ ?></td>
                                    <td><?php echo html_escape((string)($row['empid'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['empname'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['desig'] ?? "")); ?></td>
                                    <td><?php echo html_escape((string)($row['leave_cr_year'] ?? "")); ?></td>
                                    <td><?php echo html_escape((string)($row['leave_type'] ?? "")); ?></td>
                                    <td><?php echo get_datepicker_date($row['cr_from_date'])?></td>.
									<td><?php echo get_datepicker_date($row['cr_to_date'])?></td>
                                    <td><?php echo html_escape((string)($row['no_days'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['leave_cb'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['status'] ?? "")); ?></td>
									<td><button class="btn btn-mini btn-warning"
                                            onclick="goEdit('<?php echo html_escape((string)($row['leavcr_id'] ?? "")); ?>')"><i
                                            class="icon-pencil icon-white"></i>Edit</button>
									</td>
                                </tr>
                                <?php
						}    
					}			
					else{
						echo '<tr><td colspan="12">No data found!</td></tr>';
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
        window.location.href = '<?php echo ADMIN_BASE_URL ?>admin_iii/leave_credit_admin_edit/' + id;
    }
}
</script>