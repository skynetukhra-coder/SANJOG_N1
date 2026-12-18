<style>
.secure-pdf-container {
    position: relative;
    width: 100%;
    min-height: 800px;
    background: #525659;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
    margin-bottom: 25px;
}
.secure-pdf-watermark-layer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 10;
    opacity: 0.18;
    background-repeat: repeat;
}
.secure-pdf-toolbar {
    background: #0A2540;
    color: #FFFFFF;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    flex-wrap: wrap;
    gap: 10px;
}
.secure-pdf-toolbar h4 {
    margin: 0;
    color: #FFFFFF;
    font-size: 16px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}
.secure-pdf-badge {
    background: rgba(249, 115, 22, 0.9);
    color: #FFFFFF;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 600;
    letter-spacing: 0.5px;
}
.secure-pdf-embed {
    width: 100%;
    height: 820px;
    border: none;
    display: block;
}
@media print {
    .secure-pdf-watermark-layer {
        opacity: 0.45 !important;
        background-color: transparent !important;
    }
}
</style>

<div class="row">
    <div class="col-xs-12">
        <div class="right-panel">
            <div class="breadcrumb">
                <a href="<?php echo base_url()?>"><?php echo $this->lang->line('principal_accountant_general_A_E'); ?></a> &raquo;
                <a href="<?php echo isset($back_url) ? $back_url : base_url('emp/dashboard'); ?>">Document Repository</a> &raquo;
                Secure Viewer
            </div>

            <!-- Toolbar Header -->
            <div class="secure-pdf-toolbar">
                <h4>
                    <i class="fa fa-shield text-warning"></i>
                    <span><?php echo isset($doc_title) ? htmlspecialchars($doc_title) : 'Official Document'; ?></span>
                    <span class="secure-pdf-badge"><i class="fa fa-lock"></i> Watermarked &amp; Audited</span>
                </h4>
                <div style="display:flex; gap:10px; align-items:center;">
                    <?php if(isset($download_url)): ?>
                        <a href="<?php echo $download_url; ?>" class="btn btn-warning btn-sm" style="font-weight:700;">
                            <i class="fa fa-download"></i> Download Original
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo isset($back_url) ? $back_url : base_url('emp/dashboard'); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left"></i> Return
                    </a>
                </div>
            </div>

            <!-- In-Browser Secure PDF Container with Dynamic SVG Watermark Overlay -->
            <div class="secure-pdf-container" id="securePdfContainer">
                <!-- Watermark Layer (Canvas/SVG pattern tiled infinitely) -->
                <div class="secure-pdf-watermark-layer" id="pdfWatermarkLayer"></div>

                <!-- Native PDF Stream Object / Fallback Iframe -->
                <object class="secure-pdf-embed" data="<?php echo $stream_url; ?>#toolbar=0&navpanes=0" type="application/pdf">
                    <iframe class="secure-pdf-embed" src="<?php echo $stream_url; ?>#toolbar=0&navpanes=0">
                        <div class="alert alert-warning" style="margin:20px;">
                            <p>Your browser does not support inline PDF inspection.</p>
                            <a href="<?php echo $download_url; ?>" class="btn btn-primary"><i class="fa fa-download"></i> Download PDF</a>
                        </div>
                    </iframe>
                </object>
            </div>

            <!-- Compliance Footer Notice -->
            <div class="alert alert-info" style="font-size:12px; margin-top:10px; background:#F0FDF4; border-color:#BBF7D0; color:#166534;">
                <i class="fa fa-shield" aria-hidden="true"></i> <strong>Audit Compliance:</strong> This document view has been logged under audit trail ID with User ID: <strong><?php echo htmlspecialchars($watermark_user); ?></strong>, IP: <strong><?php echo htmlspecialchars($watermark_ip); ?></strong>, Timestamp: <strong><?php echo date('d-M-Y H:i:s'); ?></strong>.
            </div>

        </div>
    </div>
</div>

<script>
// Generate Dynamic Multi-Line Diagonal Watermark Pattern via HTML5 Canvas
(function() {
    var canvas = document.createElement('canvas');
    canvas.width = 440;
    canvas.height = 240;
    var ctx = canvas.getContext('2d');

    ctx.rotate(-28 * Math.PI / 180);
    ctx.font = 'bold 13px -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif';
    ctx.fillStyle = '#0A2540';
    
    var line1 = "CONFIDENTIAL - O/O PR. AG (A&E) WB";
    var line2 = "PAN/ID: <?php echo addslashes($watermark_user); ?> | IP: <?php echo addslashes($watermark_ip); ?>";
    var line3 = "TIME: <?php echo date('d-m-Y H:i:s'); ?>";

    ctx.fillText(line1, -50, 160);
    ctx.fillText(line2, -50, 180);
    ctx.fillText(line3, -50, 200);

    var dataUrl = canvas.toDataURL('image/png');
    var wmLayer = document.getElementById('pdfWatermarkLayer');
    if (wmLayer) {
        wmLayer.style.backgroundImage = 'url(' + dataUrl + ')';
    }
})();
</script>
