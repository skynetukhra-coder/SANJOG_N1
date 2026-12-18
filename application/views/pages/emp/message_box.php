<div id="show_msg" class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/emp_left_panel',$header);?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb"> <a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; <?php echo $this->lang->line('employee'); ?> &raquo; <?php echo $this->lang->line('my_application'); ?> </div>
			<div class="msg_cont">
				<div class="success">
					<?php if(isset($success) && !empty($success)){
						echo '<div class="msg">'.$success.'</div>';
					  }else if($this->session->flashdata('success')){
					  	echo '<div class="msg">'.$this->session->flashdata('success').'</div>';
					  }
				 ?>
				</div>
				<div class="err">
					<?php if(isset($error) && !empty($error)){
						echo '<div class="msg">'.$error.'</div>';
					  }else if($this->session->flashdata('error')){
					  	echo '<div class="msg">'.$this->session->flashdata('error').'</div>';
					  }
				 ?>
				</div>
			</div>
			<div class="login-box">
				<div class="application-formwrap">
						<div class="row">
						<div class="col-sm-12">
							<div class="top-box">
							<h2 style="text-align:center; color: orange; padding-bottom: 3px; font-family: Georgia;">OFFICIAL MESSAGES</h2>
								<div class="row">
									<div id="other_exam_name" class="row" style="display:none;">
										<div class="col-md-8 col-sm-6">
											<div class="form-group">
											
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						</div>
					<div class="row">
					<table class="table1" border="0" style="width:100%">
						<tbody>
							<?php
							if(!empty($emp_messages)){?>		
										<?php
											foreach($emp_messages as $row){?>
												<tr>
													<?php 
													if(trim($row['receiver_id']) !== trim($profile['empid'])){ 
													?>
													<td class="chat-box-container darker">
														<span class="time-right"><img width="40" height="40" style="border-radius:50%; object-fit:cover;" src="<?php echo html_escape(sanjog_employee_avatar_url($row['picture'] ?? '', $row['gender'] ?? 'MALE')); ?>" onerror="<?php echo sanjog_employee_avatar_onerror($row['gender'] ?? 'MALE'); ?>" alt="Sender Avatar" /></span>
														<span class="time-right" style = "color: grey; font-size: 12px; padding-right: 5px;" >Sender : <?php echo html_escape($row['empname']) ?></span>
														<span style = "color: grey; font-size: 12px">
															<?php  if($row['read_unread'] =='Read'){?>
															<img width="20px" height="20px" src="<?php echo base_url()?>assets/images/read.png" alt=""  />
															<?php }else{} ?>
														</span>
														<span><br><p style="padding-right: 90px; font-family: arial; text-align: right;"> <?php echo nl2br(html_escape($row['message'])) ?></p></span>
														<p class="time-left">To :<?php echo html_escape($row['received_by']) ?> [<?php echo html_escape($row['createdAt']) ?>]</p>
													</td>																							
													<?php }else{ ?>
													<td class="chat-box-container">
														<span class="left"><img width="40" height="40" style="border-radius:50%; object-fit:cover;" src="<?php echo html_escape(sanjog_employee_avatar_url($row['picture'] ?? '', $row['gender'] ?? 'MALE')); ?>" onerror="<?php echo sanjog_employee_avatar_onerror($row['gender'] ?? 'MALE'); ?>" alt="Recipient Avatar" /></span>
														<span style = "color: grey; font-size: 12px">From : <?php echo html_escape($row['sent_by']) ?></span>
														<span class="time-right" style = "color: grey; font-size: 12px">
															<?php  if($row['read_unread'] =='Read'){?>
															<img width="20px" height="20px" src="<?php echo base_url()?>assets/images/read.png" alt=""  />
															<?php }else{} ?>
														</span>
														<span><p style = "font-family: arial;" ><?php echo nl2br(html_escape($row['message'])) ?></p></span>
														<p class="time-right">[<?php echo html_escape($row['createdAt']) ?>]</p>
													</td>
													<?php } ?>
													
													<td style = "width: 7%">
														<?php 
														if(trim($row['sender_id']) !== trim($profile['empid'])){ 
														?>
														<img onclick="goRead('<?php echo intval($row['msg_id']) ?>')" width="40px" height="40px"  title="Mark Read" src="<?php echo base_url()?>assets/images/read1_icon.png" alt=""  />
														<?php } ?>
														<img onclick="goDelete('<?php echo intval($row['msg_id']) ?>')" width="40px" height="40px"  title="Delete Message" src="<?php echo base_url()?>assets/images/del3_icon.jpg" alt=""  />
													</td>
												</tr>
												<tr style = "height: 4px;">
													<td>
														<p>&nbsp;</p>
													</td>
												</tr>
										<?php		
											}
										?>
							<?php
							}else{?>
							<tr>
								<td colspan="2">No data found!</td>
							</tr>
						<?php
							}?>
							</tbody>
					</table>				
	<!--    Message Box  ----->
					<button type="button" class="open-button btn-success" onclick="openForm()">W R I T E</button>
					<div class="chat-popup" id="myForm">
					  <form action="<?php echo base_url('emp/message_box'); ?>" method="post" autocomplete="off" class="chat-container">
						<input type="hidden" name="<?php echo html_escape($csrf['name']); ?>" value="<?php echo html_escape($csrf['hash']); ?>" />
						<h1 class="medium" style="color: #fff; text-align: center;">Message</h1>
						<hr class="rounded" />
						<div>
						<span><label for="EpName"><b>To</b></label></span>

<!--This will show employee list with checkbox
						
						<span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						</span>
						<span>
							<div class="filter" style="display: inline-block; margin: 0px 0px 0px 10px;">
								  <input id="selected-only1" type="checkbox" onclick="checkSelectedOnly1()" /> &nbsp; Selected Only
							</div>
						</span>					
						<span>
							<div class="epmloyees-list" style=" border: 3px solid #ddd; width:100%; max-height: 150px; overflow: auto;" required >
								 <?php
									  foreach($employees as $emp){
										echo '<div class="emp-row" data-designation="'.strtolower($emp['desig']).'"><input type="checkbox" name="receiver_id['.$emp['empid'].']" value="'.$emp['empname'].'" />&nbsp; '.$emp['empname'].'  ['.$emp['empid'].'  ]</div>';
									  }?>
							  </div>
						</span>
 -->							
<!--This will autocomplete list with checkbox 	-->			
						<span>
							<input style="width:100%;" type="text"  name="received_by" id="EpName" autofocus placeholder="Type & Select Name" />
							<input style="width:100%; background: grey;" type="hidden"  name="receiver_id" id="EpId"  readonly />
						</span>

						</div>
						<textarea id="msg" class="chat-textarea" placeholder="Type your message here....." name="message" aria-label="Message content" required></textarea>

						<button type="submit" class="btn btn-success">Send</button>
						<button type="button" class="btn btn-danger" onclick="closeForm();">Close</button>
					  </form>
					</div>
				</div>

				</div>
			</div>
		</div>
	</div>
</div>

<script type='text/javascript'>
function openForm() {
  document.getElementById("myForm").style.display = "block";
}

function closeForm() {
  document.getElementById("myForm").style.display = "none";
}

function checkSelectedOnly1(){
  var isChecked = $('#selected-only1').is(':checked');
  $('.emp-row').each(function(){
    $(this).css('display', (!isChecked || $(this).find('input').prop('checked')) ? 'block' : 'none');
  });
}
function goRead(id) {
    if (id != undefined) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo SITE_BASE_URL ?>emp/message_read/' + encodeURIComponent(id);
        var csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '<?php echo html_escape($csrf['name']); ?>';
        csrf.value = (window.sanjogGetCookie && window.SANJOG_CSRF_COOKIE) ? (window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) || '<?php echo html_escape($csrf['hash']); ?>') : '<?php echo html_escape($csrf['hash']); ?>';
        form.appendChild(csrf);
        document.body.appendChild(form);
        form.submit();
    }
}
function goDelete(id){
	if(id != undefined){
		window.sanjogConfirm('Do you want to delete this message?', function() {
			var form = document.createElement('form');
			form.method = 'POST';
			form.action = '<?php echo SITE_BASE_URL ?>emp/message_delete/' + encodeURIComponent(id);
			var csrf = document.createElement('input');
			csrf.type = 'hidden';
			csrf.name = '<?php echo html_escape($csrf['name']); ?>';
			csrf.value = (window.sanjogGetCookie && window.SANJOG_CSRF_COOKIE) ? (window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) || '<?php echo html_escape($csrf['hash']); ?>') : '<?php echo html_escape($csrf['hash']); ?>';
			form.appendChild(csrf);
			document.body.appendChild(form);
			form.submit();
		});
	}
}

window.addEventListener('DOMContentLoaded', function() {
	if (typeof jQuery === 'undefined') return;
	jQuery('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
	jQuery('#EpName').autocomplete({
        source: function( request, response ) {
          jQuery.ajax({
            url: "<?=base_url()?>emp/empList",
            type: 'get',
            dataType: "json",
			data: {elist: request.term},
            success: function( data ) {
              response( data );
            }
          });
        },
        select: function (event, ui) {
          jQuery('#EpName').val(ui.item.label);
          jQuery('#EpId').val(ui.item.value);
          return false;
        },
        focus: function(event, ui){
          jQuery('#EpName').val(ui.item.label);
          jQuery('#EpId').val(ui.item.value);
          return false;
        }
     });
});

</script>