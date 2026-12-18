<div class="row-fluid">
	<div class="block">
		<div class="navbar navbar-inner block-header">
			<div class="muted pull-left">My Profile</div>
		</div>
		<div class="block-content collapse in">
			<div class="span12">
				<form id="form_sample_1" method="post" class="form-horizontal" novalidate="novalidate">
					<fieldset>
					<div class="control-group">
						<label class="control-label" for="old_password">Current Password<span class="required">*</span></label>
						<div class="controls">
							<input id="old_password" name="old_password" type="password" class="span12 m-wrap" required autocomplete="current-password">
						</div>
					</div>
					<div class="control-group">
						<label class="control-label" for="new_password">Password<?php echo (!empty($row) ? '' : '<span class="required">*</span>')?></label>
						<div class="controls">
							<input id="new_password" name="password" type="password" class="span12 m-wrap" <?php echo (!empty($row) ? 'required' : 'required')?> autocomplete="new-password">
						</div>
					</div>
					<div class="control-group">
						<label class="control-label" for="confirm_password">Confirm Password<?php echo (!empty($row) ? '' : '<span class="required">*</span>')?></label>
						<div class="controls">
							<input id="confirm_password" name="confirm_password" type="password" class="span12 m-wrap" required autocomplete="new-password">
						</div>
					</div>
					<div>
						<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
					<div class="form-actions">
						<button type="submit" class="btn btn-success"><?php echo $this->uri->segment(4) > 0 ? 'Update' : 'Submit' ?></button>
					</div>
					</fieldset>
				</form>
			</div>
		</div>
	</div>
</div>
