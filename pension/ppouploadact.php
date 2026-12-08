<?php
/**
 * SANJOG 2.0 - PPO / GPO / CPO Batch Upload Receiver
 * Hardened endpoint supporting multi-file batch uploads for pensioner authority PDFs.
 */

// Initialize session if not active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure destination PPO directory exists
$output_dir = dirname(__FILE__) . '/ppo/';
$output_dir = str_replace('\\', '/', $output_dir);
if (!is_dir($output_dir)) {
    mkdir($output_dir, 0755, true);
}

// Protect directory from direct listing if index.html missing
if (!file_exists($output_dir . 'index.html')) {
    file_put_contents($output_dir . 'index.html', '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory access forbidden.</body></html>');
}

$ret = array();

if (isset($_FILES["myfile"])) {
    $allowed_extensions = array('pdf');
    $allowed_mimes = array(
        'application/pdf',
        'application/x-pdf',
        'application/acrobat',
        'applications/vnd.pdf',
        'text/pdf',
        'binary/octet-stream'
    );

    // Support both single file and multi-file arrays
    if (!is_array($_FILES["myfile"]['name'])) {
        $files = array($_FILES["myfile"]['name']);
        $tmp_names = array($_FILES["myfile"]['tmp_name']);
        $errors = array($_FILES["myfile"]['error']);
        $sizes = array($_FILES["myfile"]['size']);
    } else {
        $files = $_FILES["myfile"]['name'];
        $tmp_names = $_FILES["myfile"]['tmp_name'];
        $errors = $_FILES["myfile"]['error'];
        $sizes = $_FILES["myfile"]['size'];
    }

    $fileCount = count($files);

    for ($i = 0; $i < $fileCount; $i++) {
        if ($errors[$i] === UPLOAD_ERR_OK && is_uploaded_file($tmp_names[$i])) {
            $rawName = basename($files[$i]);
            // Strip any illegal characters but preserve valid PPO identifiers (e.g. CPO_1013005348.pdf)
            $cleanName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $rawName);
            $extension = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));

            // Validate extension
            if (!in_array($extension, $allowed_extensions, true)) {
                continue;
            }

            // Validate MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $tmp_names[$i]);
            finfo_close($finfo);

            // Allow valid PDF MIME types or check PDF header bytes (%PDF-)
            $handle = fopen($tmp_names[$i], 'rb');
            $headerBytes = fread($handle, 5);
            fclose($handle);

            if ($headerBytes === '%PDF-' || in_array($mime, $allowed_mimes, true)) {
                $destination = $output_dir . $cleanName;
                if (move_uploaded_file($tmp_names[$i], $destination)) {
                    $ret[$cleanName] = 'pension/ppo/' . $cleanName;
                }
            }
        }
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($ret);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode(array('status' => 'idle'));
exit;
