<div class="right-panel">
  	<div style="padding:50px; text-align:center;">
		<span style="font-size:70px; font-weight: 900;">404</span><br />
		<span style="font-size:35px; line-height:50px;">PAGE NOT FOUND!</span>
		<br><span style="font-size:18px; line-height:50px; color: red;">(This is the page of our old Website)</span></br>
	</div>
	<div style="padding:50px; text-align:center;"><span><button type="button" class="btn-success btn-lg" onclick="ppoView()">Go to Home Page</button></span></div>
</div>
<script>
function ppoView() {
  window.location.href = '<?php echo base_url(); ?>';
}
</script>