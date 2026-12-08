<?php
declare(strict_types=1);

final class SecurityAuthTest extends SanjogTestCaseBase {

    public function testNoWeakOrLegacyHardcodedEncryptionKeysInCodebase(): void {
        $configPhp = (string) file_get_contents(APPPATH . 'config/config.php');
        $this->assertStringNotContainsString("= 'supersecretkey'", $configPhp, 'Hardcoded encryption_key must not exist in config.php');
        $this->assertStringNotContainsString('Asia/Jakarta', $configPhp, 'Timezone must be Asia/Kolkata, not Asia/Jakarta');
    }

    public function testXmlRpcNoLongerCallsUnprotectedXmlParserFreeOnPhp85(): void {
        $xmlrpc = (string) file_get_contents(BASEPATH . 'libraries/Xmlrpc.php');
        $xmlrpcs = (string) file_get_contents(BASEPATH . 'libraries/Xmlrpcs.php');
        $this->assertFalse((bool) preg_match('/^\s*xml_parser_free\s*\(/m', $xmlrpc), 'Xmlrpc.php has unguarded xml_parser_free()');
        $this->assertFalse((bool) preg_match('/^\s*xml_parser_free\s*\(/m', $xmlrpcs), 'Xmlrpcs.php has unguarded xml_parser_free()');
    }

    public function testCsrfProtectionAndSecureSessionSettingsEnabled(): void {
        $configPhp = (string) file_get_contents(APPPATH . 'config/config.php');
        $this->assertStringContainsString("\$config['csrf_protection'] = TRUE;", $configPhp);
        $this->assertStringContainsString("\$config['cookie_httponly']  = TRUE;", $configPhp);
    }

    public function testMyControllerDeclaresProtectedRequirePostMethod(): void {
        $myCtrl = (string) file_get_contents(APPPATH . 'core/MY_Controller.php');
        $this->assertStringContainsString('protected function _require_post_method()', $myCtrl);
    }
}
