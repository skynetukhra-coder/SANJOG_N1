<div class="row">
	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<?php
				if(!empty($breadcrumb)){
					foreach($breadcrumb as $bread){
						echo htmlspecialchars($bread).' &raquo; ';
					}
				}
				?>
				<span><?php echo htmlspecialchars($row['page_title']); ?></span>
			</div>
			<div class="portal-card" style="padding: 26px; margin-bottom: 24px;">
				<h1 class="title" style="margin-top: 0;"><?php echo htmlspecialchars($row['page_title']); ?></h1>
				<div class="page-details" style="line-height: 1.75; font-size: 14px;">
					<?php echo sanitize_cms_html($row['page_desc']); ?>
				</div>
			</div>
		</div>
	</div>
	
	<div class="col-md-3 col-sm-4 col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
			<?php $this->load->view('layout/left_panel'); ?>
		</div>
	</div>
</div>
