<div class="row">
	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">
		<div class="right-panel">
			<div class="breadcrumb">
				<?php echo $this->lang->line('pic_vdo_glry'); ?> &raquo; <?php echo $this->lang->line('vdo_glry'); ?></div>
			<div>
				<h1 class="title"><?php echo $this->lang->line('vdo_glry'); ?></h1>
				<div class="gallery">
					<ul class="nav nav-tabs">
						<li class="active blue-dark-bg"><a data-toggle="tab" href="#tab1"><?php echo $this->lang->line('agae'); ?></a></li>
						<li class="blue-dark-bg"><a data-toggle="tab" href="#tab2"><?php echo $this->lang->line('pr_ag_ssa'); ?></a></li>
						<li class="blue-dark-bg"><a data-toggle="tab" href="#tab3"><?php echo $this->lang->line('age_rsa'); ?></a></li>
					</ul>
					<div class="tab-content">
						<div id="tab1" class="tab-pane fade in active">
							<div class="row">
							<?php
								$renderedAgae = 0;
								if(!empty($video_agae)){
									foreach($video_agae as $file){
										$vFile = basename((string)$file['file_name']);
										if ($vFile === '' || !is_file(FCPATH . 'videogallery/' . $vFile)) continue;
										$renderedAgae++;
										?>
										<div class="col-sm-6" style="margin-bottom:20px;">
											<div class="pic">
                                               <video style="width:100%; height:300px; background:#0f172a; border-radius:8px;" controls preload="metadata">
												  <source src="<?php echo base_url().'videogallery/'.rawurlencode($vFile) ?>" type="video/mp4">
												</video>
                                            </div>
										</div>
								<?php }
								}
								if ($renderedAgae === 0) {
									echo '<div class="col-xs-12"><p class="text-muted" style="padding:18px 0;">No videos are currently published in this section.</p></div>';
								} ?>
							</div>
						</div>
						<div id="tab2" class="tab-pane fade">
							<div class="row">
							<?php
								$renderedGssa = 0;
								if(!empty($video_aggssa)){
									foreach($video_aggssa as $file){
										$vFile = basename((string)$file['file_name']);
										if ($vFile === '' || !is_file(FCPATH . 'videogallery/' . $vFile)) continue;
										$renderedGssa++;
										?>
										<div class="col-sm-6" style="margin-bottom:20px;">
											<div class="pic">
                                               <video style="width:100%; height:300px; background:#0f172a; border-radius:8px;" controls preload="metadata">
												  <source src="<?php echo base_url().'videogallery/'.rawurlencode($vFile) ?>" type="video/mp4">
												</video>
                                            </div>
										</div>
								<?php }
								}
								if ($renderedGssa === 0) {
									echo '<div class="col-xs-12"><p class="text-muted" style="padding:18px 0;">No videos are currently published in this section.</p></div>';
								} ?>
							</div>
						</div>
						<div id="tab3" class="tab-pane fade">
							<div class="row">
							<?php
								$renderedErsa = 0;
								if(!empty($video_agersa)){
									foreach($video_agersa as $file){
										$vFile = basename((string)$file['file_name']);
										if ($vFile === '' || !is_file(FCPATH . 'videogallery/' . $vFile)) continue;
										$renderedErsa++;
										?>
										<div class="col-sm-6" style="margin-bottom:20px;">
											<div class="pic">
                                              <video style="width:100%; height:300px; background:#0f172a; border-radius:8px;" controls preload="metadata">
												  <source src="<?php echo base_url().'videogallery/'.rawurlencode($vFile) ?>" type="video/mp4">
												</video>
                                            </div>
										</div>
								<?php }
								}
								if ($renderedErsa === 0) {
									echo '<div class="col-xs-12"><p class="text-muted" style="padding:18px 0;">No videos are currently published in this section.</p></div>';
								} ?>
							</div>
						</div>   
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