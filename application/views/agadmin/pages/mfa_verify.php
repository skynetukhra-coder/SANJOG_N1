<div class="row-fluid">
  <div class="logo-block"><img src="<?php echo SITE_BASE_URL ?>assets/images/logo.png" alt="SANJOG 2.0" /></div>
  <div class="block">
    <div class="navbar navbar-inner block-header">
      <div class="muted pull-left"><i class="fa fa-shield" aria-hidden="true"></i>&nbsp;Two-Factor Authentication (2FA)</div>
    </div>
    <div class="block-content collapse in">
      <div class="span12">
        <p style="margin-bottom:12px;">Enter the 6-digit code from your Authenticator app (or an 8-character backup code) for <strong><?php echo html_escape($pending_name ?? 'Administrator'); ?></strong>.</p>
        <div class="error">
          <?php echo $errors; ?>
        </div>
        <form autocomplete="off" method="post" action="<?php echo ADMIN_BASE_URL . 'mfa-verify'; ?>" class="form-horizontal">
          <fieldset>
            <div class="control-group">
              <label for="mfa_code" style="display:block;font-weight:600;margin-bottom:6px;">Authenticator / Backup Code</label>
              <input id="mfa_code" name="mfa_code" type="text" required autofocus maxlength="16" class="span12 m-wrap" placeholder="123456 or BACKUPCODE" autocomplete="one-time-code" inputmode="numeric">
            </div>
            <div>
              <input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
            </div>
            <button type="submit" class="btn btn-block btn-success">Verify &amp; Sign In</button>
            <a class="small-anchor" href="<?php echo ADMIN_BASE_URL . 'adminlogin/logout'; ?>" style="display:inline-block;margin-top:10px;">Cancel and return to login</a>
          </fieldset>
        </form>
      </div>
    </div>
  </div>
</div>
