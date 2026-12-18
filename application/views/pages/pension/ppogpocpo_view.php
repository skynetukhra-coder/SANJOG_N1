<style>
.col_1{font-weight:bold;}
.hide_res{display:none;}
.show_res{display:block;}
.return_reason_li{
	border-bottom:1px solid gray;
	padding:5px 5px 5px 5px; 
	font-size:13px;
}
.show_more,.show_less{
	cursor: pointer;
    color: #c25700;
    font-weight: bold;
    font-size: 12px;
}
.show_less{
	display:none;
}
</style>
<?php
	$application_no = isset($user) ? $user: '';
?>
<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/pension_left_panel'); ?>
		</div>
	</div>
<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"><a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <a href="<?php echo base_url('pension/dashboard'); ?>">Pension</a> &raquo; Payment Orders</div>
			<?php echo sanjog_portal_backbar(base_url('pension/dashboard'), 'Pensioner Dashboard', 'Payment Orders (PPO/GPO/CPO)'); ?>
			<div class="msg_cont">
				<div class="success">
									</div>
				<div class="err">
									</div>
			</div>
			<div>
				<h3 class="title">Pension Payment Order (PPO) / Gratuity Payment Order (GPO) / Commutation Payment Order (CPO)</h3>
				<div class="page-details">
				<form id="fpa" method="post">
					<div class="row">
					<div class="col-md-1"></div>
<!--					
						<div class="col-md-2">
							<Label>Series</Label>
						</div>
						<div class="col-md-2">
							<input type="text" name="series" id="series" data-class="series" placeholder="Series" value='' class="form-control accno">
						</div>
-->					
						<div class="col-md-2">
							<label for="accno"><b>Application No:</b></label>
						</div>
						<div class="col-md-2">
							<input type="text" name="accno" id="accno" data-class="accno" placeholder="Application No" value="<?php echo html_escape($application_no)?>" class="form-control accno" readonly>
						</div>

					<div class="Search-Result" id="Result"></div>
					<div class="col-md-2"><input type="submit" class="submit-btn btn-success btn-lg" value="Search" /></div>
					</div>
					<div><input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" /></div>
				</form>
				<div>&nbsp;</div>

<?php
			$safe_app = preg_replace('/[^A-Za-z0-9_\-]/', '', (string)$application_no);
			$pname = strtoupper('PPO_' . $safe_app) . '.pdf';
			$gname = strtoupper('GPO_' . $safe_app) . '.pdf';
			$cname = strtoupper('CPO_' . $safe_app) . '.pdf';
			$ppoDir = FCPATH . 'pension/ppo/';
			$pgc = '<div class="row row-centered"><div class="col-md-12"></div>';
			if ($safe_app !== '' && is_file($ppoDir . $pname)) {
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/ppo')) . '" id="lnk">VIEW PPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No PPO</div>';
			}
			if ($safe_app !== '' && is_file($ppoDir . $gname)) {
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/gpo')) . '" id="lnk1">VIEW GPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No GPO</div>';
			}
			if ($safe_app !== '' && is_file($ppoDir . $cname)) {
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/cpo')) . '" id="lnk2">VIEW CPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No CPO</div>';
			}
			$pgc .= '</div>';
			echo $pgc;
			?>
			<div>
				<iframe id="ppogpocpo" title="Pension Order PDF Preview" width="90%" height="750"></iframe>
			</div>

				</div>
			</div>
		</div>
</div>
</div>
<script>
function show_all_return(){
 	$('.return_reason_li').each(function(){
		$(this).css('display','block');
	});
 }
</script>

<script type="text/javascript">
$(document).ready(function () {
	$("#lnk, #lnk1, #lnk2").on("click", function (e) {
		e.preventDefault();
		var url = $(this).attr('data-link');
		if (url) {
			$("#ppogpocpo").attr('src', url);
		}
	});
});
</script>