<!-- SANJOG 2.0 - PPO / GPO / CPO Batch Document Upload -->
<link href="<?php echo base_url()?>pension/css/fileupload.css" rel="stylesheet">
<script src="<?php echo base_url()?>pension/js/fileupload.min.js"></script>

<style>
.upload-card-wrapper {
	border: none;
	border-radius: 12px;
	box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
	background: #ffffff;
	overflow: hidden;
}
.upload-card-header {
	background: linear-gradient(135deg, #002244 0%, #0d47a1 100%);
	color: #ffffff;
	padding: 16px 24px;
	border-bottom: none;
	display: flex;
	align-items: center;
	justify-content: space-between;
}
.upload-card-header h5 {
	margin: 0;
	font-size: 1.15rem;
	font-weight: 600;
	letter-spacing: 0.3px;
	display: flex;
	align-items: center;
	gap: 10px;
}
.upload-card-body {
	padding: 28px 24px;
}
.guideline-alert {
	background: #f8fafc;
	border-left: 4px solid #0d47a1;
	border-radius: 6px;
	padding: 14px 18px;
	margin-bottom: 24px;
	color: #334155;
	font-size: 0.92rem;
	display: flex;
	align-items: center;
	gap: 12px;
}
.guideline-alert i {
	font-size: 1.25rem;
	color: #0d47a1;
}
.upload-dropzone-container {
	border: 2px dashed #cbd5e1;
	border-radius: 10px;
	padding: 30px;
	text-align: center;
	background: #fafcff;
	transition: all 0.2s ease;
}
.upload-dropzone-container:hover {
	border-color: #0d47a1;
	background: #f0f7ff;
}
.ajax-upload-dragdrop {
	border: none !important;
	background: transparent !important;
	width: 100% !important;
	padding: 0 !important;
}
.ajax-file-upload {
	background: linear-gradient(135deg, #002244 0%, #0d47a1 100%) !important;
	color: #fff !important;
	font-weight: 600 !important;
	padding: 10px 24px !important;
	border-radius: 25px !important;
	box-shadow: 0 4px 12px rgba(13, 71, 161, 0.25) !important;
	cursor: pointer !important;
	display: inline-block !important;
	transition: transform 0.15s ease, box-shadow 0.15s ease !important;
}
.ajax-file-upload:hover {
	transform: translateY(-2px);
	box-shadow: 0 6px 18px rgba(13, 71, 161, 0.35) !important;
}
.upload-status-box {
	margin-top: 15px;
	font-size: 0.95rem;
	font-weight: 500;
}
</style>

<div class="row">
	<div class="col-12">
		<div class="upload-card-wrapper mb-4">
			<div class="upload-card-header">
				<h5><i class="fa fa-cloud-upload"></i> PPO / GPO / CPO Bulk Upload Portal</h5>
				<span class="badge badge-light px-3 py-2 text-primary font-weight-bold" style="border-radius: 20px;">Pension Wing</span>
			</div>
			<div class="upload-card-body">
				<div class="guideline-alert">
					<i class="fa fa-info-circle"></i>
					<div>
						<strong>Upload Instructions:</strong> Maximum of <strong>200 PDF files</strong> per batch upload. Maximum batch upload size is <strong>280 MB</strong>. Only valid digitally generated <code>.pdf</code> authority documents are permitted.
					</div>
				</div>

				<div class="upload-dropzone-container">
					<div id="mulitplefileuploader">Choose or Drag Files Here</div>
					<div id="status" class="upload-status-box"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function()
	{
		var csrfName = <?php echo json_encode($csrf['name']); ?>;
		var csrfHash = <?php echo json_encode($csrf['hash']); ?>;
		var settings = {
			url: "<?php echo base_url(ADMIN_BASE . '/pension/ppouploadact'); ?>",
			method: "POST",
			allowedTypes: "pdf",
			fileName: "myfile",
			multiple: true,
			sequential: true,
			sequentialCount: 1,
			dynamicFormData: function() {
				var fd = {};
				fd[csrfName] = csrfHash;
				return fd;
			},
			showStatusAfterSuccess: true,
			showProgress: true,
			onSuccess: function(files, data, xhr)
			{
				try {
					var parsed = (typeof data === 'string') ? JSON.parse(data) : data;
					if (parsed && parsed.csrf_hash) {
						csrfHash = parsed.csrf_hash;
					}
				} catch (e) {}
				$("#status").html("<div class='alert alert-success mt-3 py-2'><i class='fa fa-check-circle mr-1'></i> <strong>Success!</strong> All selected PPO/GPO/CPO files uploaded successfully.</div>");
			},
			onError: function(files, status, errMsg)
			{
				$("#status").html("<div class='alert alert-danger mt-3 py-2'><i class='fa fa-exclamation-triangle mr-1'></i> <strong>Upload Failed:</strong> Please verify file size, naming (PPO_/GPO_/CPO_*.pdf), and PDF format.</div>");
			}
		};
		$("#mulitplefileuploader").uploadFile(settings);
	});
</script>
