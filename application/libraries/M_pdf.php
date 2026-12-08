<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * SANJOG 2.0 mPDF Library Wrapper
 * Backed by Composer mpdf/mpdf v8.3+ with Arial font configuration.
 */
#[\AllowDynamicProperties]
class m_pdf {

    public function __construct() {
        if (!class_exists('\Mpdf\Mpdf', false) && file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }
    }

    public function load($param = NULL) {
        return $this->generate();
    }

    private function createInstance($format = 'A4', $marginTop = 16, $marginLeft = 1) {
        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $fontsPath = FCPATH . 'assets/fonts';
        $tempDir = sys_get_temp_dir();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'stretch',
            'format' => $format,
            'autoMarginPadding' => 1,
            'margin_top' => $marginTop,
            'margin_left' => $marginLeft,
            'tempDir' => $tempDir,
            'fontDir' => array_merge($fontDirs, [$fontsPath]),
            'fontdata' => $fontData + [
                'arial' => array(
                    'R' => 'arial.ttf',
                    'B' => 'Arial Bold.ttf',
                    'I' => 'Arial Italic.ttf',
                    'BI' => 'Arial Bold Italic.ttf',
                ),
            ],
            'default_font' => 'arial',
            'autoLangToFont' => true
        ]);
        $mpdf->SetDisplayMode('fullwidth');
        return $mpdf;
    }

    public function generate() {
        return $this->createInstance('A4', 16, 1);
    }

    public function letterPdfCreate() {
        return $this->createInstance('A4', 45, 14);
    }

    public function letterTempCreate() {
        return $this->createInstance('A4', 10, 15);
    }

    public function pdfgenerate() {
        return $this->createInstance('A4-L', 16, 1);
    }
}