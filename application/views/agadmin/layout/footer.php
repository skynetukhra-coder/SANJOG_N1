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
window.togglePasswordVisibility = function(inputId, iconOrBtn) {
	var input = document.getElementById(inputId);
	if (!input) return;
	var icon = null;
	if (typeof iconOrBtn === 'string') {
		icon = document.getElementById(iconOrBtn);
	} else if (iconOrBtn && iconOrBtn.nodeType === 1) {
		icon = (iconOrBtn.tagName === 'I') ? iconOrBtn : iconOrBtn.querySelector('i');
	}
	var show = (input.type === 'password');
	input.type = show ? 'text' : 'password';
	if (icon) {
		icon.classList.remove(show ? 'fa-eye' : 'fa-eye-slash');
		icon.classList.add(show ? 'fa-eye-slash' : 'fa-eye');
	}
};
window.SANJOG_CSRF_NAME = "<?php echo $this->security->get_csrf_token_name(); ?>";
window.SANJOG_CSRF_COOKIE = "<?php echo $this->config->item('cookie_prefix') . $this->config->item('csrf_cookie_name'); ?>";
window.SANJOG_CSRF_HASH = "<?php echo $this->security->get_csrf_hash(); ?>";
window.sanjogGetCookie = function(name) {
	var parts = ('; ' + document.cookie).split('; ' + name + '=');
	if (parts.length === 2) {
		return decodeURIComponent(parts.pop().split(';').shift());
	}
	return '';
};
window.sanjogUpdateCsrf = function(newHash) {
	if (!newHash) return;
	window.SANJOG_CSRF_HASH = String(newHash);
	if (typeof jQuery !== 'undefined' && window.SANJOG_CSRF_NAME) {
		jQuery('input[name="' + window.SANJOG_CSRF_NAME + '"]').val(window.SANJOG_CSRF_HASH);
	}
};
window.sanjogGetCsrfToken = function() {
	var ck = (window.sanjogGetCookie && window.SANJOG_CSRF_COOKIE) ? window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) : '';
	return ck || window.SANJOG_CSRF_HASH || '';
};
window.sanjogPostAction = function(url) {
	var form = document.createElement('form');
	form.method = 'POST';
	form.action = url;
	var csrfName = window.SANJOG_CSRF_NAME;
	var csrfVal = window.sanjogGetCsrfToken();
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
		var csrfName = window.SANJOG_CSRF_NAME;
		$.ajaxPrefilter(function(options) {
			if ((options.type || 'GET').toUpperCase() === 'POST') {
				var latest = window.sanjogGetCsrfToken();
				if (!latest) return;
				if (typeof options.data === 'string') {
					if (options.data.indexOf(csrfName + '=') !== -1) {
						options.data = options.data.replace(new RegExp('(^|&)' + csrfName + '=[^&]*'), '$1' + csrfName + '=' + encodeURIComponent(latest));
					} else {
						options.data = (options.data ? options.data + '&' : '') + encodeURIComponent(csrfName) + '=' + encodeURIComponent(latest);
					}
				} else if (typeof FormData !== 'undefined' && options.data instanceof FormData) {
					options.data.set(csrfName, latest);
				} else if (options.data && typeof options.data === 'object') {
					options.data[csrfName] = latest;
				} else if (!options.data) {
					options.data = {};
					options.data[csrfName] = latest;
				}
			}
		});
		$(document).ajaxComplete(function(event, xhr) {
			var headerHash = xhr && typeof xhr.getResponseHeader === 'function' ? xhr.getResponseHeader('X-CSRF-Hash') : '';
			var jsonHash = (xhr && xhr.responseJSON && xhr.responseJSON.csrf_hash) ? xhr.responseJSON.csrf_hash : '';
			var ckHash = window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE);
			var latest = headerHash || jsonHash || ckHash;
			if (latest) {
				window.sanjogUpdateCsrf(latest);
			}
		});
	});
}
if (typeof window.goEdit !== 'function') {
	window.goEdit = function(id, type) {
		if (id === undefined || id === null) return;
		var safeId = encodeURIComponent(id);
		if (type === 'BLOG') {
			window.location.href = '<?php echo ADMIN_BASE_URL ?>blogs/edit_agae/' + safeId;
		} else if (type === 'LINK') {
			window.location.href = '<?php echo ADMIN_BASE_URL ?>links/edit_agae/' + safeId;
		} else {
			window.location.href = '<?php echo ADMIN_BASE_URL ?>pages/edit_agae/' + safeId;
		}
	};
}
</script>
<div id="sanjogConfirmModal" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="sanjogConfirmTitle" aria-hidden="true">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
		<h3 id="sanjogConfirmTitle">Confirm Action</h3>
	</div>
	<div class="modal-body">
		<p id="sanjogConfirmMessage" style="margin:0;"></p>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
		<button type="button" class="btn btn-primary" id="sanjogConfirmOkBtn">Confirm</button>
	</div>
</div>
<script src="<?php echo SITE_BASE_URL ?>assets/admin/vendors/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?php echo SITE_BASE_URL ?>assets/js/sanjog_ui.js?v=1.5"></script>
</body>
</html>