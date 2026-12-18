
<div class="quick-link on-site-tree">
  <h3 class="medium"><?php echo isset($name) ? html_escape($name) : "Menu"; ?></h3>
	<div id="tree" class="span3">
		<ul id="menu-group-1" class="nav menu">  
			<li class="item-direct">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/dashboard">
					<span class="sign"><i class="fa fa-lg fa-th-large"></i></span>
					<span class="lbl">G&amp;SSA Dashboard</span>                      
				</a>
			</li>
			<li class="item-direct">
				<a class="ehrms-nav-highlight" href="<?php echo ehrms_portal_url(); ?>" target="_blank" rel="noopener noreferrer">
					<span class="sign"><i class="fa fa-lg fa-external-link"></i></span>
					<span class="lbl">e-HRMS 2.0 Portal &nearr;</span>                      
				</a>
			</li>
			<li class="deeper parent ">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/information">
					<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_information'); ?></span>                      
				</a>
			</li>
			<li class="deeper parent ">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/profile">
					<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_profile'); ?></span>                      
				</a>
			</li>
			<li class="deeper parent ">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/documents">
					<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_documents'); ?></span>                      
				</a>
			</li>
			<li class="deeper parent ">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/service_book">
					<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
					<span class="lbl"><?php echo $this->lang->line('my_service_book'); ?></span>                      
				</a>
			</li>
			<li class="deeper parent ">
				<a href="<?php echo SITE_BASE_URL?>emp_gssa/logout">
					<span class="sign"><i class="fa fa-lg fa-caret-right"></i></span>
					<span class="lbl"><?php echo $this->lang->line('logout'); ?></span>                      
				</a>
			</li>
		</ul>          
	</div>      
</div>