
<div class="row-fluid">
	 <div class="block">
		<div class="navbar navbar-inner block-header">
		  <div class="muted pull-left">Upload file of Part III</div>
		  <div class="header-btn-wrap"><button class="btn btn-primary" onclick="downloadSample('sample_ac_slip_part_3.xls')"><i class="icon-download icon-white"></i> Download  sample file</button></div>
		</div>
		<div class="block-content collapse in">
		  <div class="span12">
		  	<div class="uplaod-container">
				<div id="upload-file" class="upload-file">
					<div class="upload-icon">
						<i class="fa fa-cloud-upload-alt" style="font-size:50px;"></i>
					</div>
					<div>
						Drag file here or click to browse
						<form enctype="multipart/form-data">
							<input id="browse_file" type="file" style="display:none" name="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"/>
						</form>
					</div>
					<div>
						
					</div>
				</div>
				<div id="upload-status" class="upload-status">
					<div id="loader_message" class="upload-icon"><img src="<?php echo SITE_BASE_URL ?>assets/admin/images/loader.gif" /></div>
				</div>
			</div>
		  </div>
		  <p style="text-align:center; color:red">** Note: File size should be less than 4MB</p>
		</div>
	</div>
</div>
<script>
function downloadSample($sample_file){
	window.open('<?php echo SITE_BASE_URL ?>excel/sample/'+$sample_file,'_blank');
}
let dropArea = document.getElementById('upload-file');
var fileselect = document.getElementById('browse_file');
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
  dropArea.addEventListener(eventName, preventDefaults, false)
});
function preventDefaults (e) {
  e.preventDefault()
  e.stopPropagation()
}
['dragenter', 'dragover'].forEach(eventName => {
  dropArea.addEventListener(eventName, highlight, false)
})

;['dragleave', 'drop'].forEach(eventName => {
  dropArea.addEventListener(eventName, unhighlight, false)
})

function highlight(e) {
  dropArea.classList.add('highlight');
}

function unhighlight(e) {
  dropArea.classList.remove('highlight')
}
//dropArea.addEventListener('dragenter', handlerFunction, false);
//dropArea.addEventListener('dragleave', handlerFunction, false);
//dropArea.addEventListener('dragover', handlerFunction, false);
dropArea.addEventListener('drop', handleDrop, false);
dropArea.addEventListener('click', clickUpload, false);
fileselect.addEventListener('change', handleSelect, false);
function clickUpload(){
	fileselect.click();
}
function handleDrop(e) {
  let dt = e.dataTransfer;
  let files = dt.files;
  if (!files || !files.length) return;
  validateAndUploadCsv(files);
}
function handleSelect(e) {
  let files = e.target.files;
  if (!files || !files.length) return;
  validateAndUploadCsv(files);
}
function validateAndUploadCsv(files) {
  var allowedTypes = ['text/x-comma-separated-values', 'text/comma-separated-values', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain'];
  var file = files[0];
  var fileType = file.type || '';
  var ext = (file.name || '').split('.').pop().toLowerCase();
  if (files.length > 1) {
    if(window.sanjogToast)sanjogToast('Multiple files are not allowed.','warning');else alert('Multiple file not allowed');
  } else if (!allowedTypes.includes(fileType) && ext !== 'csv') {
    if(window.sanjogToast)sanjogToast('Only CSV files are allowed.','error');else alert('Only CSV files allowed');
  } else {
    handleFiles(files);
  }
}

function handleFiles(files) {
  ([...files]).forEach(uploadFile)
}
function uploadFile(file) {
	$('#upload-file').hide();
	$('#upload-status').show();
  var url = '<?php echo ADMIN_BASE_URL ?>gpf/part_3_ajax_upload_temp';
  var xhr = new XMLHttpRequest();
  var formData = new FormData();
  xhr.open('POST', url, true);

    xhr.addEventListener('readystatechange', function(e) {
    if (xhr.readyState == 4) {
      var hdrToken = xhr.getResponseHeader('X-CSRF-Hash');
      if (hdrToken && window.sanjogUpdateCsrf) {
        window.sanjogUpdateCsrf(hdrToken);
      }
      if (xhr.status == 200) {
        try {
          var response = JSON.parse(xhr.response);
          if (response && response.csrf_hash && window.sanjogUpdateCsrf) {
            window.sanjogUpdateCsrf(response.csrf_hash);
          }
          var cleanMsg = String((response && response.message) || 'Upload completed.').replace(/<[^>]+>/g, '');
          $('#loader_message').empty().append($('<p>').text(cleanMsg));
        } catch (err) {
          $('#loader_message').empty().append($('<p class="text-error">').text('Unexpected server response.'));
        }
      } else {
        $('#loader_message').empty().append($('<p class="text-error">').text('Upload failed (HTTP ' + xhr.status + '). Please refresh and retry.'));
      }
    }
  });
    formData.append('file', file);
  var _csrfName = window.SANJOG_CSRF_NAME || '<?=$csrf['name'];?>';
  var _csrfVal = (window.sanjogGetCsrfToken ? window.sanjogGetCsrfToken() : '') || '<?=$csrf['hash'];?>';
  formData.append(_csrfName, _csrfVal);
  xhr.send(formData)
}
</script>


