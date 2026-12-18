<div class="row-fluid">
  <!-- block -->
  <div class="logo-block"><img src="<?php echo SITE_BASE_URL ?>assets/images/logo.png" alt="SANJOG Portal Logo" /></div>
  
  <div class="block">
    <div class="navbar navbar-inner block-header">
      <div class="muted pull-left"><img src="<?php echo SITE_BASE_URL ?>assets/images/key-icon.png" alt="" style="height:25px" />&nbsp;Member Login</div>
    </div>
    <div class="block-content collapse in">
      <div class="span12">
<?php if (!empty(trim((string) $errors))) : ?>
	  	<div class="error">
			<?php echo $errors ?>
		</div>
<?php endif; ?>
        <!-- BEGIN FORM-->
        <form autocomplete="off" method="post" class="form-horizontal">
          <fieldset>
          <div class="control-group">
            <div class="">
              <input autocomplete="off" type="text" name="username" value="<?php echo set_value('username'); ?>" required="required" class="span12 m-wrap" placeholder="Username">
            </div>
          </div>
          <div class="control-group">
            <div class="password-toggle-group">
              <input autocomplete="off" type="password" id="admin_password" name="password" required="required" class="span12 m-wrap" placeholder="Password">
              <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('admin_password', this)" title="Show/Hide Password" aria-label="Toggle password visibility"><i class="fa fa-eye"></i></button>
            </div>
          </div>
          <div class="control-group">
            <div class="admin-captcha-wrap">
              <?php echo $cap['image'];?>
              <button type="button" onclick="reload_captcha()" title="Re-Generate Captcha" aria-label="Reload Captcha"><i class="fa fa-refresh" style="font-size:18px" aria-hidden="true"></i></button>
            </div>
          </div>
          <div class="control-group">
            <div>
              <input type="text" name="c_image" class="span12 m-wrap" placeholder="<?php echo $this->lang->line('write_image_code'); ?>" autocomplete="off" required >
            </div>
          </div>
		      <div>
              <input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
          <button type="submit" class="btn btn-block btn-success">Login</button>
		  <a class="small-anchor" href="<?php echo ADMIN_BASE_URL.'forgot-password' ?>">Forgot Password?</a>
          </fieldset>
        </form>
        <!-- END FORM-->
      </div>
    </div>
  </div>
  <!-- /block -->
</div>

<script>
  window.togglePasswordVisibility = window.togglePasswordVisibility || function(inputId, iconOrBtn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var icon = (typeof iconOrBtn === 'string') ? document.getElementById(iconOrBtn) : (iconOrBtn && iconOrBtn.querySelector ? iconOrBtn.querySelector('i') : null);
    var show = (input.type === 'password');
    input.type = show ? 'text' : 'password';
    if (icon) {
      icon.classList.remove(show ? 'fa-eye' : 'fa-eye-slash');
      icon.classList.add(show ? 'fa-eye-slash' : 'fa-eye');
    }
  };
  document.addEventListener("DOMContentLoaded", function () {
    const usernameInput = document.querySelector('input[name="username"]');
    const userCaptchaInput = document.querySelector('input[name="c_image"]');

    usernameInput.addEventListener("input", function (e) {
      // Allow only letters, numbers, underscore, and hyphen
      this.value = this.value.replace(/[^a-zA-Z0-9_-]/g, "");
    });
    userCaptchaInput.addEventListener("input", function (e) {
      // Allow only letters, numbers, underscore, and hyphen
      this.value = this.value.replace(/[^a-zA-Z0-9_-]/g, "");
    });
  });
</script>