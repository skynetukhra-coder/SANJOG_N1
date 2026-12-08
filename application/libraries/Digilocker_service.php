<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 - DigiLocker Document Issuer Service Adapter
 * Conforms to DigiLocker Pull URI Specification 2.0
 */
class Digilocker_service {

    protected $CI;
    protected $enabled;
    protected $orgId;
    protected $apiKey;
    protected $secretKey;
    protected $privateKeyPath;
    protected $docTypes;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->config('digilocker', true);
        $cfg = $this->CI->config->item('digilocker');

        $this->enabled        = $cfg['digilocker_enabled'] ?? false;
        $this->orgId          = $cfg['digilocker_org_id'] ?? 'IN-AGWB';
        $this->apiKey         = $cfg['digilocker_api_key'] ?? '';
        $this->secretKey      = $cfg['digilocker_secret_key'] ?? '';
        $this->privateKeyPath = $cfg['digilocker_private_key_path'] ?? '';
        $this->docTypes       = $cfg['digilocker_doctypes'] ?? [];
    }

    /**
     * Check if production DigiLocker credentials are fully loaded
     *
     * @return bool
     */
    public function is_ready() {
        return $this->enabled && !empty($this->apiKey) && !empty($this->secretKey);
    }

    /**
     * Verify incoming DigiLocker HMAC-SHA256 signature
     *
     * @param string $payload
     * @param string $signature
     * @return bool
     */
    public function verify_signature($payload, $signature) {
        if (!$this->is_ready()) {
            return false;
        }
        $expected = hash_hmac('sha256', $payload, $this->secretKey);
        return hash_equals($expected, $signature);
    }

    /**
     * Build standard DigiLocker XML response for Pull URI
     *
     * @param string $docType
     * @param array $metadata
     * @param string $pdfContent Raw binary PDF string
     * @return string
     */
    public function build_xml_response($docType, $metadata, $pdfContent = '') {
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $base64Pdf = base64_encode($pdfContent);

        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><PullURIResponse xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"/>');
        $respStatus = $xml->addChild('ResponseStatus');
        $respStatus->addAttribute('Status', '1');
        $respStatus->addAttribute('ts', $ts);
        $respStatus->addAttribute('txn', $metadata['txn'] ?? uniqid('TXN_'));

        $docDetails = $xml->addChild('DocDetails');
        $docDetails->addChild('DocType', htmlspecialchars($docType));
        $docDetails->addChild('OrgId', htmlspecialchars($this->orgId));
        $docDetails->addChild('Description', htmlspecialchars($this->docTypes[$docType] ?? 'AGWB Document'));

        if (!empty($metadata['doc_id'])) {
            $docDetails->addChild('DocId', htmlspecialchars($metadata['doc_id']));
        }
        if (!empty($metadata['name'])) {
            $docDetails->addChild('BeneficiaryName', htmlspecialchars($metadata['name']));
        }

        if (!empty($base64Pdf)) {
            $docContent = $docDetails->addChild('DocContent');
            $docContent->addAttribute('format', 'pdf');
            $docContent[0] = $base64Pdf;
        }

        return $xml->asXML();
    }

    /**
     * Build standard error response XML
     *
     * @param int $code
     * @param string $message
     * @param string $txn
     * @return string
     */
    public function build_error_xml($code, $message, $txn = '') {
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><PullURIResponse/>');
        $respStatus = $xml->addChild('ResponseStatus');
        $respStatus->addAttribute('Status', '0');
        $respStatus->addAttribute('ts', $ts);
        $respStatus->addAttribute('txn', $txn ?: uniqid('TXN_'));
        $respStatus->addChild('ErrorCode', (string)$code);
        $respStatus->addChild('ErrorMessage', htmlspecialchars($message));
        return $xml->asXML();
    }
}
