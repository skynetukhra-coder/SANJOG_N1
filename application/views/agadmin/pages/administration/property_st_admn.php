<div class="row-fluid">
<table width="1250">
    <tr>
<td>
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
						<label class="control-label">Statement Year</label>
						<div class="controls">
							<select name="st_year" value="<?php echo html_escape((string)$this->input->get('search',true))?>" style="height:34px;">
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
</td>
<td>
	<div class="row-fluid">
	<div class="span12" id="filter-content">
        <div class="block">
            <div class="block-content">
                 <form method="post" action="<?php echo ADMIN_BASE_URL ?>administration/asset_declarations_download">
                    <div class="control-form" style="padding-right:40px;">
                        <label class="control-label">Year</label>
                        <div class="controls">
                            <select name="pst_year" style="height:34px;">
								<option value="">-- <?php echo $this->lang->line('select_year'); ?> --</option>
									<?php
									for($i = date('Y'); $i >= 2018; $i--){
									echo '<option value="'.$i.'" '.($this->input->get('pst_year',true) == $i ? 'selected': '').' >'.$i.'</option>';
									}?>
							</select>
                        </div>
                    </div>
                    <div class="control-form">
                        <label class="control-label">&nbsp;</label>
                        <div class="controls">
                            <input type="submit" value="Download Declarations" />
                        </div>
                    </div>
                    <input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				<div class="clearfix"></div>
                </form>
            </div>
        </div>
    </div>
	</div>
</td>
</tr>
</table>

</div>
<div class="row-fluid">
    <div class="span12" id="content">
        <div class="block">
            <div class="navbar navbar-inner block-header">
                <div class="muted pull-left">List of All Asset Declarations</div>
				 <div class="header-btn-wrap">
                    <button class="btn btn-success"
                        onclick="window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/property_st_list_total'">
                        <i class="icon-file icon-white"></i> View Total Submitted</button>
                </div>
            </div>
            <div class="block-content collapse in">
                <div class="span12">
                    <div class="table-scroll">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl no.</th>
                                    <th>PAN</th>
                                    <th>Name</th>
									<th>Designation</th>
									<th>Year</th>
									<th>Declaration For</th>
									<th>Submitted On</th>
                                    <th class="action" style="">View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
                                <tr>
                                    <td><?php echo $sl++ ?></td>
									<td><?php echo html_escape((string)($row['empid'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['emp_name'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['emp_desig'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['pst_year'] ?? "")); ?></td>
									<td><?php echo html_escape((string)($row['decl_for'] ?? "")); ?></td>
									<td><?php echo get_datepicker_date($row['decl_date']) ?></td>
									<td><button class="btn btn-mini btn-primary"
                                            onclick="goPrint('<?php echo html_escape((string)($row['pst_id'] ?? "")); ?>')" ><i
                                            class="icon-pencil icon-white"></i>PDF</button>
										<button class="btn btn-mini btn-warning"
                                            onclick="goEdit('<?php echo html_escape((string)($row['pst_id'] ?? "")); ?>')"><i
                                            class="icon-pencil icon-white"></i>Edit</button>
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
$(document).ready(function(){
	$('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
});
function goPrint(id, type) {
    if (id != undefined) {
//	    window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/asset_declarations_pdf/' + id;
var url  = '<?php echo ADMIN_BASE_URL ?>administration/asset_declarations_pdf/' + id;
//		target = "_blank"
        window.open(url, '_blank', 'noopener,noreferrer');
    }
}
function goEdit(id, type) {
    if (id != undefined) {
	    window.location.href = '<?php echo ADMIN_BASE_URL ?>administration/property_st_edit/' + id;
    }
}
</script>

