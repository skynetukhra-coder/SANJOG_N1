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
<!--	<div class="col-md-9 col-sm-8 col-md-push-3 col-sm-push-4">		-->
<div align= "center" >
		<div class="right-panel">
			<div class="breadcrumb" align= "left"><a href="https://agwb.cag.gov.in/" role="link">Principal Accountant General (A & E)</a> &raquo; Pension &raquo; Pensioner Copy Download</div>
			<div class="msg_cont">
				<div class="success">
									</div>
				<div class="err">
									</div>
			</div>
			<div>
				<h3 class="title">Pension Payment Order(PPO) / Graguity Payment Order(GPO) / Comutation Payment Order</h3>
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
							<Label><b>Appliction No:</b></Label>
						</div>
						<div class="col-md-2">
							<input type="text" name="accno" id="accno" data-class="accno" placeholder="Appliction No" value="<?php echo $application_no?>" class="form-control accno" readonly>
						</div>

					<div class="Search-Result" id="Result"></div>
					<div class="col-md-2"><input type="submit" class="submit-btn btn-success btn-lg" value="Search" /></div>
					</div>
					</div>
					</div>
					<div><input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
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
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/ppo')) . '" id="lnk" style="width:25%;">VIEW PPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No PPO</div>';
			}
			if ($safe_app !== '' && is_file($ppoDir . $gname)) {
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/gpo')) . '" id="lnk1" style="width:25%;">VIEW GPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No GPO</div>';
			}
			if ($safe_app !== '' && is_file($ppoDir . $cname)) {
				$pgc .= '<div class="col-md-4 col-centered"><a class="btn btn-primary" href="#" data-link="' . html_escape(base_url('pension/serve_order/cpo')) . '" id="lnk2" style="width:25%;">VIEW CPO</a></div>';
			} else {
				$pgc .= '<div class="col-md-4 col-centered">No CPO</div>';
			}
			$pgc .= '</div>';
			echo $pgc;
			?>
			<div>
				<iframe id="ppogpocpo" width="90%" height="750px;"></iframe>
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
  	$("#lnk, #lnk1, #lnk2").click(function (e) {
		e.preventDefault();
    	var url = $(this).attr('data-link');
      $("#ppogpocpo").attr('src', url);
    });
    });
    $("#lnk2").click(function () {
    	var url = $(this).attr('data-link');
		var f_url = b_url.concat(url);
      $("#ppogpocpo").attr('src', f_url);
    });
  });
</script>

<div id="myBtn" class="scroll-top-btn" onclick="topFunction()"><i class="fa fa-angle-up" style="font-size:35px;"></i></div>