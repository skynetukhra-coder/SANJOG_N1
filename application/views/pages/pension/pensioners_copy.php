
<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/pension_left_panel', array('case' => $case ?? array())); ?>
		</div>
	</div>
<div class="col-md-9 col-sm-8">
	<div class="right-panel">
		<div class="breadcrumb"><a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <a href="<?php echo base_url('pension/dashboard'); ?>">Pension</a> &raquo; Pensioners Copy Download </div>
		<?php echo sanjog_portal_backbar(base_url('pension/dashboard'), 'Pensioner Dashboard', 'Intimation Letters'); ?>
		<div class="msg_cont">
			<div class="success">
				<?php if(isset($success) && !empty($success)){
							echo '<div class="msg">'.html_escape($success).'</div>';
						  }else if($this->session->flashdata('success')){
							echo '<div class="msg">'.html_escape($this->session->flashdata('success')).'</div>';
						  }
					 ?>
			</div>
			<div class="err">
				<?php if(isset($error) && !empty($error)){
							echo '<div class="msg">'.html_escape($error).'</div>';
						  }else if($this->session->flashdata('error')){
							echo '<div class="msg">'.html_escape($this->session->flashdata('error')).'</div>';
						  }
					 ?>
			</div>
		</div>
		<div class="login-box">
			<div class="text-right" style="margin-bottom:14px;"><button type="button" class="btn btn-primary" onclick="ppoView()">View Payment Orders</button></div>
			<div>
			<form id="icopy" method="post">
			<table border="1" style="width:100%">
				<thead>
					<tr style="text-align:center">
						<th class="text-center">Letter</th>
						<th class="text-center" style="width:25%">Download</th>
					</tr>
				</thead>
				<tbody>
					<?php
					if($error != ''){?>
					<tr>
						<td colspan="2"><strong class="text-danger"><?php echo 'Data for downloading copy of Intimation Letter is not found.'; ?></strong></td>
					</tr>
					<?php
					}else{
						if($is_ppo){?>
						<tr>
							<td>Intimation Letter Regarding Issue Of P.P.O.</td>
							<td class="text-center">
								<a href="<?php echo SITE_BASE_URL?>pension/ppo_download?q=<?php echo rawurlencode((string)$application_no)?>" target="_blank" rel="noopener noreferrer" aria-label="Download PPO Intimation PDF"><img src="<?php echo SITE_BASE_URL?>assets/images/PDF.png" alt="Download PDF" style="max-height:50px;"/></a></td>		
						</tr>
						<?php
						}
						if($is_fppo){
						?>
						<tr>
							<td>Intimation Letter Regarding Issuance Of FPPO</td>
							<td class="text-center"><a href="<?php echo SITE_BASE_URL?>pension/fppo_download?q=<?php echo rawurlencode((string)$application_no)?>" target="_blank" rel="noopener noreferrer" aria-label="Download FPPO Intimation PDF"><img src="<?php echo SITE_BASE_URL?>assets/images/PDF.png" alt="Download PDF" style="max-height:50px;"/></a></td>		
						</tr>
						<?php
						}
					}?>
					
				</tbody>
			</table>
			<div><input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
			</form>
			</div>
		</div>
	</div>
</div>
</div>

<script>
function ppoView() {
  window.location.href = '<?php echo SITE_BASE_URL ?>pension/ppogpocpo_view/';
 //  var likp = '<?php echo SITE_BASE_URL ?>pension/ppogpocpo_view/';
 // window.open(likp,'_blank');  //Un comment this line to open the PPO view page
}
</script>