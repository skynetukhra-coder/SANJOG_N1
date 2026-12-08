<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;

if (!defined('QR_ECLEVEL_L')) define('QR_ECLEVEL_L', 'L');
if (!defined('QR_ECLEVEL_M')) define('QR_ECLEVEL_M', 'M');
if (!defined('QR_ECLEVEL_Q')) define('QR_ECLEVEL_Q', 'Q');
if (!defined('QR_ECLEVEL_H')) define('QR_ECLEVEL_H', 'H');

/**
 * Modern QR Code Generator Bridge for SANJOG 2.0
 * Wraps Endroid\QrCode (v5.1) with legacy QRcode::png API compatibility.
 */
if (!class_exists('QRcode', false)) {
    class QRcode {
        public static function png($text, $outfile = false, $level = 'L', $size = 3, $margin = 2) {
            $qrCode = EndroidQrCode::create($text)
                ->setSize((int)($size * 35))
                ->setMargin((int)$margin);

            $writer = new PngWriter();
            $result = $writer->write($qrCode);

            if ($outfile !== false) {
                $dir = dirname($outfile);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                $result->saveToFile($outfile);
                return true;
            }

            return $result->getString();
        }
    }
}

#[\AllowDynamicProperties]
class Ci_qrcode {
    public function __construct() {
        if (!class_exists('Endroid\QrCode\QrCode', false) && file_exists(FCPATH . 'vendor/autoload.php')) {
            require_once FCPATH . 'vendor/autoload.php';
        }
    }

    public function generate($params = array()) {
        $data = $params['data'] ?? '';
        $savename = $params['savename'] ?? false;
        $size = $params['size'] ?? 3;
        return QRcode::png($data, $savename, 'L', $size);
    }
}
