</div>
<script src="<?php echo SITE_BASE_URL ?>assets/js/jquery.min.js"></script>
<script src="<?php echo SITE_BASE_URL ?>assets/admin/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo SITE_BASE_URL ?>assets/admin/assets/scripts.js"></script>
<script>
window.SANJOG_CSRF_NAME = "<?php echo $this->security->get_csrf_token_name(); ?>";
window.SANJOG_CSRF_COOKIE = "<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>";
window.SANJOG_CSRF_HASH = "<?php echo $this->security->get_csrf_hash(); ?>";
window.sanjogGetCookie = function(name) {
	var parts = ('; ' + document.cookie).split('; ' + name + '=');
	return parts.length === 2 ? decodeURIComponent(parts.pop().split(';').shift()) : '';
};
window.sanjogGetCsrfToken = function() {
	var ck = window.SANJOG_CSRF_COOKIE ? window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) : '';
	return ck || window.SANJOG_CSRF_HASH || '';
};
window.sanjogUpdateCsrf = function(h) {
	if (!h) return;
	window.SANJOG_CSRF_HASH = String(h);
	jQuery('input[name="' + window.SANJOG_CSRF_NAME + '"]').val(window.SANJOG_CSRF_HASH);
};
  function reload_captcha(){
	  $.get('<?php echo base_url()?>ajax/regenerate_captcha',function(data){
	    var res = (typeof data === 'string') ? $.parseJSON(data) : data;
	    var image = '<?php echo base_url()?>'+res.image;
	    $('#capId').attr('src',image);
	  });
 }
</script>
</body>
</html>