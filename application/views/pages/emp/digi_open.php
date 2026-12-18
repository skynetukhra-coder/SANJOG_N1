<div class="row">
	<style>
	label{margin-top:10px;}
	.button_div{max-width:300px;text-align:center; margin:25px auto;}
	</style>
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel', isset($header) ? $header : array()); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8" align="center">
		<div class="right-panel">
			<div class="breadcrumb" align="left">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
				<a href="<?php echo base_url('emp/dashboard'); ?>">Employee Portal</a> &raquo; Digital Library
			</div>
			<?php echo sanjog_portal_backbar(base_url('emp/dashboard'), 'Employee Dashboard', 'Digital Library (eDastavez)'); ?>
			<div class="login-box">
<!--			
				<div class="row light-green-bg" style="font-size:24px; font-weight:bold; ;letter-spacing:2.5px;">
					<span>SANJOG</span><span>&nbsp&nbsp::&nbsp&nbsp संयोग </span>&nbsp&nbsp::&nbsp&nbsp<span>সংযোগ</span>
				</div>
-->
				<div class="row">
						<div class="login">
							<p>&nbsp;</p>
							<div style="color: white; font-weight:bold; font-size: 34px; text-align: center;  background-color: #1E6A72; ">INAUGURATION OF DIGITAL LIBRARY (eDastavez)</div>

							<p>&nbsp;</p>

							<div><img alt="Inauguration of Digital Library" src="<?php echo SITE_BASE_URL; ?>assets/images/opn.jpg" style="height:330px; width:100%" />&nbsp;</div>
							<p style="color: #BF7E05; font-weight:bold; font-size: 28px; text-align: center; ">By</p>
							<p style="color: #031D9C; font-family:Stencil Std; font-weight:bold; font-size: 34px; text-align: center; ">Shri Girish Chandra Murmu</p>
							<p style="color: #91510C; font-weight:bold; font-size: 28px; text-align: center; ">Comptroller and Auditor General of India </p>
							<div >
							<div style="text-align: center;"><a href="<?php echo base_url('emp/digi_lib'); ?>" class="btn btn-primary btn-lg">OPEN</a></div>
							</div>				
						</div>
				</div>
			</div>
		</div>
	</div>
<!--	
	<div class="col-md-3 col-sm-4 col-md-pull-9 col-sm-pull-8">
		<div class="left-panel">
			<?php //$this->load->view('layout/left_panel');?>
		</div>
	</div>
-->
</div>