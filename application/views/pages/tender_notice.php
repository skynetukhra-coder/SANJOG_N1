<div class="row">
	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">
		<div class="right-panel">
			<div class="breadcrumb"><a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; Tender Notice</div>
			<div>
				<h1 class="title">Tender Notice</h1>
				<div class="page-details">
					<form method="get">
						<div class="filter-form1">
									<div class="form-group row">
										<div class="col-sm-4">
											 <label class="name-label">From Date :</label>
											<input type="text" id="date_from" name="date_from" value="<?php echo html_escape((string)$this->input->get('date_from',true))?>" class="form-control"/>
										</div>
										<div class="col-sm-4">
											 <label class="name-label">To Date :</label>
											<input type="text" id="date_to" name="date_to" value="<?php echo html_escape((string)$this->input->get('date_to',true))?>" class="form-control"/>
										</div>
										<div class="col-sm-4">
										 <label class="name-label">Wing :</label>
										 <select name="wing" class="form-control">
										 	<option value="">All Wing</option>
											<option value="administration" <?php echo $this->input->get('wing') == 'administration' ? 'selected' : ''?> >Administration Wing</option>
											<option value="accounts" <?php echo $this->input->get('wing') == 'accounts' ? 'selected' : ''?> >Accounts Wing</option>
											<option value="fund" <?php echo $this->input->get('wing') == 'fund' ? 'selected' : ''?> >Fund Wing</option>
											<option value="pension" <?php echo $this->input->get('wing') == 'pension' ? 'selected' : ''?> >Pension Wing</option>
										 </select>
										</div>
										<div class="col-sm-8">
										 <label class="name-label">Title :</label>
										  <input type="text" id="" name="title" value="<?php echo html_escape((string)$this->input->get('title',true))?>" class="form-control"/>
										</div>
										
										<div class="col-sm-4"><input type="submit" class="submit-btn" value="Search" /></div>
									</div>
                                </div>
					</form>
					 	<table border="1" style="width:100%">
							<thead>
								<tr style="text-align:center">
									<th style="text-align:center">Title</th>
									<th style="text-align:center;">Wing</th>
									<th style="text-align:center;">Date</th>
									<th style="text-align:center;" >Download</th>
								</tr>
							</thead>
							<tbody>
							<?php
							if(!empty($results)){?>
								
										<?php
											foreach($results as $row){?>
												<tr>
													<td><?php echo html_escape($row['description']) ?></td>
													<td><?php echo html_escape(ucfirst((string)$row['wing'])) ?></td>
													<td><?php echo !empty($row['date']) ? html_escape(date(DATE_FORMAT,strtotime($row['date']))) : '' ?></td>
													<td class="text-center"><a href="<?php echo html_escape(base_url().'files/'.ltrim((string)$row['pdf_name'], '/')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Download PDF"><img src="<?php echo SITE_BASE_URL?>assets/images/PDF.png" alt="Download PDF" style="max-height:50px;"/></a></td>
												</tr>
										<?php		
											}
										?>
									
						<?php
							}else{?>
							<tr>
								<td colspan="4">No data found!</td>
							</tr>
						<?php
							}?>
							</tbody>
						</table>	
				</div>
				<?php echo $this->pagination->create_links();?>
			</div>
		</div>
	</div>
	<div class="col-md-3 col-sm-4  col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
			<?php $this->load->view('layout/left_panel');?>
		</div>
	</div>
</div>