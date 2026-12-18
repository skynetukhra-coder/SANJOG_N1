<div class="row">
	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('home') ?: 'Home'; ?></a> &raquo; <?php echo $this->lang->line('mda_rles'); ?> &raquo; <?php echo $this->lang->line('news_events'); ?>
			</div>
			<div>
				<h1 class="title"><?php echo $this->lang->line('news_events'); ?></h1>
				<div class="page-details">
					<div class="row text-center">
						<div class="col-sm-4"><a class="pension-case dark div-anchor" style="display:block;" href="<?php echo AGAE_BASE_URL ?>page/news-and-events"><?php echo $this->lang->line('news_events_for'); ?><br /><?php echo $this->lang->line('agae'); ?></a></div>
						<div class="col-sm-4"><a class="pension-case saffron-bg div-anchor" style="display:block;" href="<?php echo AGGSSA_BASE_URL ?>page/news-and-events"><?php echo $this->lang->line('news_events_for'); ?><br /><?php echo $this->lang->line('pr_ag_ssa'); ?></a></div>
						<div class="col-sm-4"><a class="pension-case blue-dark-bg div-anchor" style="display:block;" href="<?php echo AGERSA_BASE_URL ?>page/news-and-events"><?php echo $this->lang->line('news_events_for'); ?><br /><?php echo $this->lang->line('age_rsa'); ?></a></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="col-md-3 col-sm-4  col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
	  <?php $this->load->view('layout/left_panel');?>
	   </div>
	</div>
</div>