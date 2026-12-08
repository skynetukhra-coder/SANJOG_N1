<div class="row">
	<div class="col-md-3 col-sm-4">
		<div class="left-panel">
			<?php $this->load->view('layout/subscribers_left_panel', $header); ?>
		</div>
	</div>
	<div class="col-md-9 col-sm-8">
		<div class="right-panel">
			<div class="breadcrumb">
				<a href="<?php echo base_url()?>" role="link"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo; 
				<?php echo $this->lang->line('subscriber'); ?> &raquo; 
				<span><?php echo $this->lang->line('missing_debit_credit') ?: 'Missing Debits / Credits'; ?></span>											
			</div>

			<div class="msg_cont">
				<?php if(isset($success) && !empty($success)): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $success; ?></div>
				<?php elseif($this->session->flashdata('success')): ?>
					<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
				<?php endif; ?>

				<?php if(isset($error) && !empty($error)): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
				<?php elseif($this->session->flashdata('error')): ?>
					<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
				<?php endif; ?>
			</div>

			<!-- Mandatory Guidelines Advisory Notice -->
			<div class="advisory-notice advisory-notice--warning">
				<i class="fa fa-exclamation-circle fa-lg"></i>
				<div>
					<strong style="display: block; margin-bottom: 4px; font-size: 14px;">Mandatory Guidelines for Adjustment of Missing Credits:</strong>
					<ul style="margin: 0; padding-left: 18px; line-height: 1.6;">
						<li>Supporting documents for adjustment of missing credits viz. IFMS generated payslip/duly authenticated manual pay slip containing all information of deductions etc., GPF deduction schedule/voucher/challan as applicable, should be attached as a single PDF.</li>
						<li>The supporting document should be of the previous month of the missing credit month (i.e. if the Missing Credit is for February 2022, the document of subscription deduction of January 2022 should be uploaded for adjustment).</li>
					</ul>
				</div>
			</div>

			<div class="portal-card">
				<div class="portal-card-header">
					<h3 class="portal-card-title">
						<i class="fa fa-search-plus"></i>
						<?php echo $this->lang->line('credit_debit_details_fin_yr') ?: 'Credit / Debit Details for Financial Year'; ?>
					</h3>
				</div>
				<div class="portal-card-body portal-card-body--flush">
					<div class="table-responsive">
						<table class="table modern-datatable" style="margin-bottom: 0;">
							<thead>
								<tr>
									<th style="text-align: center; width: 220px;"><?php echo $this->lang->line('missing_credit_on') ?: 'Missing Month / Year'; ?></th>
									<th>Remarks / Observations</th>
									<th style="text-align: center; width: 140px;">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($missing_credits)): ?>
									<?php foreach($missing_credits as $credits): 
										$id = $credits['id'];
										$series = $credits['series'];
										$accno = $credits['accno'];
										$misscrdr = $credits['misscrdr'];
										$misscdmnth = $credits['misscdmnth'];
										$crdr_flag = $credits['crdr_flag'];
										$remarks = $credits['remarks'];
									?>
										<tr>
											<td style="text-align: center; font-weight: 700; color: #1e3a8a;">
												<span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 12.5px; padding: 5px 12px; border: 1px solid #bfdbfe;">
													<?php echo htmlspecialchars($misscdmnth); ?> / <?php echo htmlspecialchars($misscrdr); ?>
												</span>
											</td>
											<td style="color: #334155; font-size: 13.5px;">
												<?php echo htmlspecialchars($remarks ?: 'Pending verification'); ?>
											</td>
											<td style="text-align: center;">
												<?php if($crdr_flag == 'I'): ?>
													<button type="button" class="btn btn-default btn-xs" style="border: 1px solid #e2e8f0; color: #94a3b8; cursor: not-allowed; padding: 5px 12px; border-radius: 6px;" disabled title="Already in process">
														<i class="fa fa-lock"></i> In Process
													</button>
												<?php else: ?>
													<button type="button" class="btn btn-primary btn-xs" style="padding: 5px 14px; border-radius: 6px; font-weight: 700;" onclick="get_details('<?php echo $id; ?>,<?php echo $series; ?>,<?php echo $accno; ?>,<?php echo $misscrdr; ?>,<?php echo $misscdmnth; ?>')" title="Update Details & Upload Documents">
														<i class="fa fa-edit"></i> Update
													</button>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="3" style="text-align: center; padding: 40px; color: #64748b;">
											<i class="fa fa-check-circle-o fa-2x" style="display: block; margin-bottom: 8px; color: #16a34a;"></i>
											<?php echo $this->lang->line('no_data_found') ?: 'No missing credit or debit entries found for your account.'; ?>
										</td>
									</tr>
								<?php endif; ?>					
							</tbody>
						</table>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- Modernized Update Modal -->
<div class="modal fade" id="Updt_Rec" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.25);">
      <div class="modal-header" style="background: linear-gradient(135deg, #0A2540 0%, #1e3a8a 100%); color: #ffffff; padding: 16px 24px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85; font-size: 24px;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel" style="font-family: 'Outfit', sans-serif; font-size: 16px; font-weight: 700;">
			<i class="fa fa-pencil-square-o" style="margin-right: 8px;"></i> Update Information for Missing Credit
		</h4>
      </div>
      <div class="modal-body" style="padding: 24px;">
		<div id="missClaimAlert" class="alert" role="alert" style="display:none; margin-bottom:14px;"></div>
		<form class="control-form" id="updmiss" name="updmiss" method="post" enctype="multipart/form-data">
			<input type="hidden" name="id" id="id">
			<input type="hidden" name="ser" id="ser">
			<input type="hidden" name="acc" id="acc">
			<input type="hidden" name="mcode" id="mcode">
			<input type="hidden" name="tcode" id="tcode">
			<input type="hidden" name="dcode" id="dcode">
			<input type="hidden" class="txt_csrfname" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

			<div class="row">
				<div class="col-sm-6 form-group">
					<label class="control-label">Missing Year</label>
					<input type="text" class="form-control" name="misscrdr" id="misscrdr" readonly style="background: #f8fafc;">
				</div>
				<div class="col-sm-6 form-group">
					<label class="control-label">Missing Month</label>
					<input type="text" class="form-control" name="misscdmnth" id="misscdmnth" readonly style="background: #f8fafc;">
				</div>	
			</div>

			<div class="row">
				<div class="col-sm-12 form-group">	
					<label class="control-label">Pay Major Head <span class="required_star">*</span></label>
					<input type="text" class="form-control" name="payhead" id="payhead" placeholder="Start typing to search Pay Head..." required>
				</div>	
			</div>

			<div class="row">
				<div class="col-sm-6 form-group">
					<label class="control-label">Treasury <span class="required_star">*</span></label>
					<input type="text" class="form-control" name="treasury" id="treasury" placeholder="Start typing Treasury name..." required>
				</div>
				<div class="col-sm-6 form-group">
					<label class="control-label">DDO Office <span class="required_star">*</span></label>
					<input type="text" class="form-control" name="ddo" id="ddo" placeholder="Start typing DDO code or description..." required>
				</div>	
			</div>
			
			<div class="row">
				<div class="col-sm-6 form-group">
					<label class="control-label">Subscription Amount (₹) <span class="required_star">*</span></label>
					<input type="hidden" name="scat" value="1" id="scat">
					<input type="number" step="0.01" class="form-control" name="samt" id="samt" placeholder="e.g. 5000" onfocusout="CheckAmt();" required>
				</div>	
				<div class="col-sm-6 form-group">
					<label class="control-label">Recovery Amount (₹)</label>
					<input type="hidden" name="othcat" value="2" id="othcat">
					<input type="number" step="0.01" class="form-control" name="ramt" id="ramt" placeholder="e.g. 0" onfocusout="CheckRec();">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 form-group">
					<label class="control-label">Treasury Voucher (T.V.) No. <span class="required_star">*</span></label>
					<input type="text" class="form-control" name="tvno" id="tvno" placeholder="Enter T.V. Number" required>
				</div>		
				<div class="col-sm-6 form-group">
					<label class="control-label">T.V. Date <span class="required_star">*</span></label>
					<input type="text" class="form-control datepicker" name="tvdt" id="tvdt" placeholder="dd-mm-yyyy" required autocomplete="off">
				</div>	
			</div>

			<div class="row">
				<div class="col-sm-12 form-group">
					<label class="control-label">Supporting Document (PDF only) <span class="required_star">*</span></label>
					<input name="file" id="file" type="file" class="form-control" accept="application/pdf" required style="padding: 6px 12px; height: auto;">
					<small style="color: #64748b; margin-top: 4px; display: block;">Attach authenticated payslip/challan as a single PDF.</small>
				</div>	
			</div>
						
			<div class="row">
				<div class="col-sm-12 form-group" style="margin-bottom: 0;">				
					<label class="control-label">Remarks</label>
					<textarea class="form-control" name="remarks" id="remarks" rows="3" placeholder="Enter any specific observations or voucher details..."></textarea>
				</div>	
			</div>
		</form>
      </div>
	  <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
		<button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 6px; font-weight: 600;">Cancel</button>
		<button type="button" class="btn btn-primary" onclick="submitReplyForm();" style="border-radius: 6px; font-weight: 700; padding: 8px 22px;">
			<i class="fa fa-check-circle"></i> Submit Missing Credit Claim
		</button>
	  </div> 		
	</div>
  </div>
</div>

<script type='text/javascript'>
function showMissAlert(msg, type) {
	var $box = $('#missClaimAlert');
	if ($box.length && $('#Updt_Rec').hasClass('in')) {
		$box.removeClass('alert-success alert-danger alert-warning').addClass('alert-' + (type || 'danger')).text(msg).show();
	} else if (typeof window.sanjogNotify === 'function') {
		window.sanjogNotify(msg, type || 'danger');
	}
}

window.addEventListener('DOMContentLoaded', function(){
	if (typeof jQuery === 'undefined') return;
	if (jQuery.fn.datepicker) {
		jQuery('.datepicker').datepicker({dateFormat:'dd-mm-yy'});
	}

	jQuery("#payhead").autocomplete({
		source: function( request, response ) {
			$.ajax({
				url: "<?=base_url()?>subs/mhList",
				type: 'post',
				dataType: "json",
				data: {mh: request.term},
				success: function( data ) {
					response( data.data );
				}
			});
		},
		appendTo : $('#Updt_Rec'),
		select: function (event, ui) {
			$('#payhead').val(ui.item.label);
			$('#mcode').val(ui.item.value);
			return false;
		},
		focus: function(event, ui){
			$("#payhead").val( ui.item.label );
			$("#mcode").val( ui.item.value );
			return false;
		}
	});

	$("#treasury").autocomplete({
		source: function( request, response ) {
			$.ajax({
				url: "<?=base_url()?>subs/tryList",
				type: 'post',
				dataType: "json",
				data: {tryt: request.term},
				success: function( data ) {
					response( data.data );
				}
			});
		},
		appendTo : $('#Updt_Rec'),
		select: function (event, ui) {
			$('#treasury').val(ui.item.label);
			$('#tcode').val(ui.item.value);
			return false;
		},
		focus: function(event, ui){
			$("#treasury").val( ui.item.label );
			$("#tcode").val( ui.item.value );
			return false;
		}
	});

	$("#ddo").autocomplete({
		source: function( request, response ) {
			$.ajax({
				url: "<?=base_url()?>subs/ddoList",
				type: 'post',
				dataType: "json",
				data: {ddo: request.term},
				success: function( data ) {
					response( data.data );
				}
			});
		},
		appendTo : $('#Updt_Rec'),
		select: function (event, ui) {
			$('#ddo').val(ui.item.label);
			$('#dcode').val(ui.item.value);
			return false;
		},
		focus: function(event, ui){
			$("#ddo").val( ui.item.label );
			$("#dcode").val( ui.item.value );
			return false;
		}
	});
});
	
function submitReplyForm(){
	var formData = new FormData();
    var d = $('#file')[0].files[0];
    formData.append('file', d);
    formData.append('id', $('#id').val());
    formData.append('ser', $('#ser').val());
    formData.append('acc', $('#acc').val());
	formData.append('misscrdr', $('#misscrdr').val());
	formData.append('misscdmnth', $('#misscdmnth').val());
	formData.append('mcode', $('#mcode').val());
    formData.append('payhead', $('#payhead').val());
	formData.append('tcode', $('#tcode').val());
	formData.append('treasury', $('#treasury').val());
	formData.append('dcode', $('#dcode').val());
	formData.append('ddo', $('#ddo').val());
	formData.append('scat', $('#scat').val());
	formData.append('samt', $('#samt').val());
	formData.append('othcat', $('#othcat').val());
	formData.append('ramt', $('#ramt').val());
	formData.append('tvno', $('#tvno').val());
	formData.append('tvdt', $('#tvdt').val());
    formData.append('remarks', $('#remarks').val());
	if (window.SANJOG_CSRF_NAME) {
		var csrfVal = (typeof window.sanjogGetCookie === 'function' && window.SANJOG_CSRF_COOKIE)
			? (window.sanjogGetCookie(window.SANJOG_CSRF_COOKIE) || window.SANJOG_CSRF_HASH || '')
			: (window.SANJOG_CSRF_HASH || '');
		formData.append(window.SANJOG_CSRF_NAME, csrfVal);
	}

	$.ajax({
		type: "POST",
		url: "<?php echo base_url()?>subs/missreplyadd",
		cache: false,
		data: formData,
		processData: false,
		contentType: false,
		success: function(response){
			$("#Updt_Rec").modal('hide');
			if (response && response.csrf_hash) {
				window.SANJOG_CSRF_HASH = response.csrf_hash;
			}
			var okMsg = (response && response.message) ? response.message : "Claim submitted successfully for missing credit adjustment.";
			if (typeof window.sanjogNotify === 'function') {
				window.sanjogNotify(okMsg, 'success');
			}
			setTimeout(function() { window.location.reload(); }, 1000);
		},
		error: function(xhr){
			var msg = "Error submitting claim. Please verify all fields and retry.";
			try {
				var res = JSON.parse(xhr.responseText);
				if (res && res.message) msg = res.message;
			} catch (e) {}
			showMissAlert(msg, 'danger');
		}
	});
}	

function get_details(id){
	if(id == undefined){
		if (typeof window.sanjogNotify === 'function') window.sanjogNotify('Invalid entry selected.', 'danger');
		return;
	}
	$('#missClaimAlert').hide();
	var fields = id.split(',');
	$("#id").val(fields[0]);
	$("#ser").val(fields[1]);
	$("#acc").val(fields[2]);
	$("#misscrdr").val(fields[3]);
	$("#misscdmnth").val(fields[4]);
	$("#Updt_Rec").modal("show");
}

function CheckAmt() {
	var amount = parseFloat(document.getElementById('samt').value);
	if(amount < 0 || isNaN(amount)){
		showMissAlert("Subscription amount cannot be negative.", 'warning');
		document.getElementById('samt').value = 0;
	}
}

function CheckRec() {
	var amount = parseFloat(document.getElementById('ramt').value);
	if(amount < 0 || isNaN(amount)){
		showMissAlert("Recovery amount cannot be negative.", 'warning');
		document.getElementById('ramt').value = 0;
	}
}

function goRefresh() {
	window.location.href = '<?php echo SITE_BASE_URL ?>subs/missing_debit_credit/';
}
</script>
