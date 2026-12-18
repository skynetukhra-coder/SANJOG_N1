<style>
.input-label{line-height:40px;}
</style>
<div class="row">
<div class="col-xs-12">
	<div class="right-panel">
			<div class="breadcrumb" role="navigation" aria-label="Breadcrumb">
				<a href="<?php echo base_url()?>"><i class="fa fa-home" aria-hidden="true"></i> <?php echo $this->lang->line('home') ?: 'Home'; ?></a>
				<i class="fa fa-angle-right breadcrumb-separator" aria-hidden="true"></i>
				<span class="breadcrumb-active"><?php echo $this->lang->line('feedback'); ?> &amp; Survey</span>
			</div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg alert alert-success">'.$success.'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg alert alert-success">'.$this->session->flashdata('success').'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg alert alert-danger">'.$error.'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg alert alert-danger">'.$this->session->flashdata('error').'</div>';
					  }
				 ?>
				</div>
			</div>
			<div class="login-box">
				<div class="portal-auth-header-band portal-band--blue">
					<div class="band-left">
						<div class="band-icon"><i class="fa fa-star" aria-hidden="true"></i></div>
						<div>
							<h2><?php echo $this->lang->line('feedback_title'); ?></h2>
							<p>Citizen Satisfaction Survey &amp; Service Quality Rating &bull; IA&amp;AD West Bengal</p>
						</div>
					</div>
					<div class="band-right hidden-xs">
						<span class="band-badge"><i class="fa fa-shield" aria-hidden="true"></i> Public Survey</span>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12">
						<div class="login-inner-card">
							<div class="heading"><i class="fa fa-star" aria-hidden="true"></i> <?php echo $this->lang->line('feedback_title'); ?></div>
							<div class="error text-danger" style="margin-bottom:10px; font-weight:600;"></div>
							<form id="feedback_form" onsubmit="return check_validation_feed()" method="post">
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="name" class="input-label"><?php echo $this->lang->line('name'); ?>  <span class="required_star">*</span>:</label>
									</div>
									<div class="col-sm-8">
										<input id="name" type="text" name="name" class="form-control" value="<?php echo set_value('name')?>" placeholder=""/>
										<span id="name_err" class="error"></span>
									</div>
								</div>
								
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="mobile" class="input-label"><?php echo $this->lang->line('mobile_number'); ?>  <span class="required_star">*</span>:</label>
									</div>
									<div class="col-sm-8">
										<input  id="mobile" type="text" name="mobile" class="form-control" value="<?php echo set_value('mobile')?>" placeholder="" >
										<span id="mobile_err" class="error"></span>
									</div>
								</div>
                                
                                <div class="form-group row">
									<div class="col-sm-4">
										<label for="email" class="input-label"><?php echo $this->lang->line('email'); ?>:</label>
									</div>
									<div class="col-sm-8">
										<input id="email" type="text" name="email" class="form-control" value="<?php echo set_value('email')?>" placeholder="">
									</div>
								</div>
                                
                                <div class="form-group row">
									<div class="col-sm-4">
										<label class="select-label"><?php echo $this->lang->line('office'); ?></label>
									</div>
									<div class="col-sm-8">
                                        <label class="radio-inline"><input type="radio" name="office" <?php echo $this->input->post('office') == 'Pr. AG (A&E)' ? 'checked': '' ?> value="Pr. AG (A&amp;E)" ><?php echo $this->lang->line('agae'); ?></label>
                                        <label class="radio-inline"><input type="radio" name="office" <?php echo $this->input->post('office') == 'Pr. AG (G&SSA)' ? 'checked': '' ?> value="Pr. AG (G&amp;SSA)" ><?php echo $this->lang->line('pr_ag_ssa'); ?></label>
                                        <label class="radio-inline"><input type="radio" name="office"  <?php echo $this->input->post('office') == 'AG (E&RSA)' ? 'checked': '' ?> value="AG (E&amp;RSA)" ><?php echo $this->lang->line('age_rsa'); ?></label>
										<br />
										<span id="office_err" class="error"></span>
									</div>
								</div>
                                
                                <div class="form-group row">
									<div class="col-sm-4">
										<label class="rating-label"><?php echo $this->lang->line('how_rate_overall_service'); ?> ?</label>
									</div>
									<div class="col-sm-8">
									  	<div class='rating-widget'>
                                              <div class='rating-stars'>
                                                <ul id='stars-survey' class="stars">
                                                  <li class='star' title='Poor' data-value='1'>
                                                    <i class='fa fa-star fa-fw'></i>
                                                  </li>
                                                  <li class='star' title='Fair' data-value='2'>
                                                    <i class='fa fa-star fa-fw'></i>
                                                  </li>
                                                  <li class='star' title='Good' data-value='3'>
                                                    <i class='fa fa-star fa-fw'></i>
                                                  </li>
                                                  <li class='star' title='Excellent' data-value='4'>
                                                    <i class='fa fa-star fa-fw'></i>
                                                  </li>
                                                  <li class='star' title='WOW!!!' data-value='5'>
                                                    <i class='fa fa-star fa-fw'></i>
                                                  </li>
                                                </ul>
												<input type="hidden" class="input_rating" name="overall_rating" />
                                              </div> 
                                        </div>

									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label for="feed" class="textbox-label"><?php echo $this->lang->line('comments_suggestion_to_improve'); ?>  <span class="required_star">*</span>:</label>
									</div>
									<div class="col-sm-8">
										<textarea  id="feed" name="feed" class="form-control" maxlength="500" placeholder="<?php echo $this->lang->line('comments_suggestion_to_improve'); ?> (max 500 characters)" ><?php echo set_value('feed')?></textarea>
										<span id="feed_err" class="error"></span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4">
										<label class="input-label"><?php echo $this->lang->line('write_image_code'); ?>  <span class="required_star">*</span>:</label>
									</div>
									<div class="col-sm-8">
										<div class="captcha-control-wrap">
											<div class="captcha-img-holder"><?php echo $cap['image'];?></div>
											<button type="button" class="btn btn-default btn-refresh-captcha captcha-reload-btn" onclick="reload_captcha()" title="Re-Generate" aria-label="Re-Generate Captcha"><i class="fa fa-refresh" aria-hidden="true"></i></button>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-4"></div>
									<div class="col-sm-8">
										<input id="c_image" type="text" name="c_image" class="form-control" placeholder="<?php echo $this->lang->line('write_image_code'); ?>"  autocomplete="off" >
										<span id="c_image_err" class="error"></span>
									</div>
								</div>
								<div>
									<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
				</div>
								<div class="form-group row">
									<div class="col-sm-4"></div>
									<div class="col-sm-4">
										<input type="reset" class="btn btn-warning" Value="<?php echo $this->lang->line('cancel'); ?>" onclick="window.location.href='<?php echo base_url()?>'"/>
									</div>
									<div class="col-sm-4">
										<input type="submit" class="btn btn-primary" Value="<?php echo $this->lang->line('submit'); ?>" />
									</div>
								</div>
							</form>
						</div>
					</div>
					
				</div>
			</div>
		</div>
	</div>
</div>
<script>
function check_validation_feed(){
	var error = false;
	if($.trim($('#name').val()) == ''){
		$('#name_err').text('<?php echo $this->lang->line('this_field_required'); ?>');
		error = true;
	}else{
		$('#name_err').text('');
	}
	if($.trim($('#feed').val()) == ''){
		$('#feed_err').text('<?php echo $this->lang->line('this_field_required'); ?>');
		error = true;
	}else{
		$('#feed_err').text('');
	}
	if($('input[name=office]').is(':checked')){
		$('#office_err').text('');
	}else{
		$('#office_err').text('<?php echo $this->lang->line('this_field_required'); ?>');
		error = true;
	}
	if($.trim($('#mobile').val()) == ''){
		$('#mobile_err').text('<?php echo $this->lang->line('this_field_required'); ?>');
		error = true;
	}else{
		$('#mobile_err').text('');
	}
	if($.trim($('#c_image').val()) == ''){
		$('#c_image_err').text('<?php echo $this->lang->line('this_field_required'); ?>');
		error = true;
	}else{
		$('#c_image_err').text('');
	}
	if(!error){
		return true;
	}
	return false;
}
</script>

<script>
window.addEventListener('DOMContentLoaded', function() {
if (typeof jQuery === 'undefined') return;
jQuery(document).ready(function($){
  
  /* 1. Visualizing things on Hover - See next part for action on click */
  $('.stars li').on('mouseover', function(){
    var onStar = parseInt($(this).data('value'), 10); // The star currently mouse on
   
    // Now highlight all the stars that's not after the current hovered star
    $(this).parent().children('li.star').each(function(e){
      if (e < onStar) {
        $(this).addClass('hover');
      }
      else {
        $(this).removeClass('hover');
      }
    });
    
  }).on('mouseout', function(){
    $(this).parent().children('li.star').each(function(e){
      $(this).removeClass('hover');
    });
  });
  
  
  /* 2. Action to perform on click */
  $('.stars li').on('click', function(){
    var onStar = parseInt($(this).data('value'), 10); // The star currently selected
    var stars = $(this).parent().children('li.star');
    var rating = onStar;
	$(this).parents('.rating-stars').find('.input_rating').val(rating);
    for (i = 0; i < stars.length; i++) {
      $(stars[i]).removeClass('selected');
    }
    for (i = 0; i < onStar; i++) {
      $(stars[i]).addClass('selected');
    }
  });
  
  
});
});
</script>
