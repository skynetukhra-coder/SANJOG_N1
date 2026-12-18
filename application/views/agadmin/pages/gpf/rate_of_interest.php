<div class="row-fluid">
  <div class="span12" id="content">
  	<div class="block">
		<div class="navbar navbar-inner block-header">
		  <div class="muted pull-left">Upload Interest Rate File</div>
		  <div class="header-btn-wrap"><button class="btn btn-primary" onclick="downloadSample('sample_interest_rate.xls')"><i class="icon-download icon-white"></i> Download  sample file</button></div>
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
    <div class="block">
      <div class="navbar navbar-inner block-header">
        <div class="muted pull-left">Rate of Interest</div>
      </div>
      <div class="block-content collapse in">
        <div class="span12">
         <div class="table-scroll">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Interest From</th>
				<th>Interest To</th>
                <th>Int Rate</th>
              </tr>
            </thead>
            <tbody>
			  	<?php
					if(count($results) > 0){
						$sl = intval($this->input->get('per_page',true)) + 1;
						foreach($results as $row){?>
						 <tr>
							<td><?php echo $sl++ ?></td>
							<td><?php echo date(DATE_FORMAT,strtotime($row['intrst_from']))?></td>
							<td><?php echo date(DATE_FORMAT,strtotime($row['intrst_to']))?></td>
							<td><?php echo html_escape((string)($row['intrst_rate'] ?? "")); ?></td>
						</tr>
				<?php
						}
					}else{
						echo '<tr><td colspan="4">No data found!</td></tr>';
					}
				?>
            </tbody>
          </table>
         </div>
        </div>
		<div class="pagination"><?php echo $this->pagination->create_links();?></div>
      </div>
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
  let length = files.length;
  let type = files[0].type;
  if(length > 1){
 	alert('Multiple file not allowed');
  }else if(type != 'application/vnd.ms-excel'){
  	alert('Only excel files allowed');
  }else{
   handleFiles(files);
  }
}
function handleSelect(e) {
  let files = e.target.files;
  console.log(files);
  let length = files.length;
  let type = files[0].type;
  if(length > 1){
 	alert('Multiple file not allowed');
  }else if(type != 'application/vnd.ms-excel'){
  	alert('Only excel files allowed');
  }else{
   handleFiles(files);
  }
}
function handleFiles(files) {
  ([...files]).forEach(uploadFile)
}
function uploadFile(file) {
	$('#upload-file').hide();
	$('#upload-status').show();
  var url = '<?php echo ADMIN_BASE_URL ?>gpf/rate_of_interest_ajax_upload';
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