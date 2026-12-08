<div id="myModal" class="modal hide">
	<div class="modal-header">
		<button data-dismiss="modal" class="close" type="button">&times;</button>
		<h3>Details</h3>
	</div>
	<div id="row_details" class="modal-body">
		
	</div>
</div>
</div>
<script>
window.sanjogGetCookie = function(name) {
	var parts = ('; ' + document.cookie).split('; ' + name + '=');
	if (parts.length === 2) {
		return decodeURIComponent(parts.pop().split(';').shift());
	}
	return '';
};
window.sanjogPostAction = function(url) {
	var form = document.createElement('form');
	form.method = 'POST';
	form.action = url;
	var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
	var csrfVal = window.sanjogGetCookie('<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>') || '<?php echo $this->security->get_csrf_hash(); ?>';
	var input = document.createElement('input');
	input.type = 'hidden';
	input.name = csrfName;
	input.value = csrfVal;
	form.appendChild(input);
	document.body.appendChild(form);
	form.submit();
};
if (typeof jQuery !== 'undefined') {
	jQuery(function($) {
		var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
		var csrfCookie = '<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>';
		$.ajaxPrefilter(function(options) {
			if ((options.type || 'GET').toUpperCase() === 'POST') {
				var latest = window.sanjogGetCookie(csrfCookie);
				if (latest && typeof options.data === 'string' && options.data.indexOf(csrfName + '=') !== -1) {
					options.data = options.data.replace(new RegExp('(^|&)' + csrfName + '=[^&]*'), '$1' + csrfName + '=' + encodeURIComponent(latest));
				} else if (latest && options.data && typeof options.data === 'object' && !(options.data instanceof FormData)) {
					options.data[csrfName] = latest;
				}
			}
		});
		$(document).ajaxComplete(function() {
			var latest = window.sanjogGetCookie(csrfCookie);
			if (latest) {
				$('input[name="' + csrfName + '"]').val(latest);
			}
		});
	});
}
</script>
</body>
</html>