<?php
declare(strict_types=1);

require_once APPPATH . 'services/PiiRedactor.php';
require_once APPPATH . 'services/LlmGatewayService.php';
require_once APPPATH . 'services/CacheService.php';
require_once APPPATH . 'services/TelemetryService.php';

class EnterpriseHardeningPhase5Test extends SanjogTestCaseBase {

    public function testExpandedPiiRedactorMasksBankingDobAndHonorificNames(): void {
        $input = 'Shri Rajesh Kumar (DOB: 14/05/1978, PIN: 700001) IFSC SBIN0001234 bank account no 123456789012';
        $res = PiiRedactor::redact($input);

        $this->assertGreaterThan(4, $res['redacted_count']);
        $this->assertStringContainsString('[REDACTED_PERSON_NAME]', $res['text']);
        $this->assertStringContainsString('[REDACTED_DOB]', $res['text']);
        $this->assertStringContainsString('[REDACTED_PIN_CODE]', $res['text']);
        $this->assertStringContainsString('[REDACTED_IFSC]', $res['text']);
        $this->assertStringContainsString('[REDACTED_BANK_ACCT]', $res['text']);
        $this->assertStringNotContainsString('SBIN0001234', $res['text']);
        $this->assertStringNotContainsString('123456789012', $res['text']);
    }

    public function testLlmGatewayScrubsMultiTurnHistoryBeforeEgress(): void {
        $capturedPayload = '';
        $gateway = new LlmGatewayService([
            'provider' => 'openai_compatible',
            'endpoint' => 'https://llm.internal.example/v1/chat/completions',
            'model'    => 'agwb-test-model',
            'api_key'  => 'dummy-token',
        ], static function (string $url, array $headers, string $body, int $timeout) use (&$capturedPayload): array {
            $capturedPayload = $body;
            return [
                'status' => 200,
                'body'   => json_encode(['choices' => [['message' => ['content' => 'Verified answer [1].']]]]),
                'error'  => null,
            ];
        });

        $docs = [['source_type' => 'faq', 'title' => 'GPF Rules', 'snippet' => 'Interest rate applies.', 'url' => '/faq']];
        $history = [
            ['role' => 'user', 'content' => 'My PAN is ABCDE1234F'],
            ['role' => 'assistant', 'content' => 'Please share general query.'],
        ];
        $resp = $gateway->synthesize('Follow up IFSC SBIN0009876', $docs, 1, $history);

        $this->assertTrue($resp['ok']);
        $this->assertStringNotContainsString('ABCDE1234F', $capturedPayload);
        $this->assertStringNotContainsString('SBIN0009876', $capturedPayload);
        $this->assertStringContainsString('[REDACTED_PAN]', $capturedPayload);
        $this->assertStringContainsString('[REDACTED_IFSC]', $capturedPayload);
    }

    public function testCacheServiceRemembersAndForgetsValuesCleanly(): void {
        $tmpDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sanjog_cache_test_' . bin2hex(random_bytes(4));
        $cache = new CacheService($tmpDir);

        $calls = 0;
        $val1 = $cache->remember('test_rate_key', 60, static function () use (&$calls) {
            $calls++;
            return '7.1';
        });
        $val2 = $cache->remember('test_rate_key', 60, static function () use (&$calls) {
            $calls++;
            return '7.9';
        });

        $this->assertSame('7.1', $val1);
        $this->assertSame('7.1', $val2);
        $this->assertSame(1, $calls);

        $cache->forget('test_rate_key');
        $found = false;
        $cache->get('test_rate_key', $found);
        $this->assertFalse($found);

        @rmdir($tmpDir);
    }

    public function testTelemetryServiceEmitsStructuredJsonLine(): void {
        TelemetryService::recordEvent('UNIT_TEST_EVENT', ['phase' => 5], 'INFO');
        $logPath = APPPATH . 'logs' . DIRECTORY_SEPARATOR . 'telemetry-' . date('Y-m-d') . '.jsonl';
        $this->assertFileExists($logPath);
        $contents = (string)file_get_contents($logPath);
        $this->assertStringContainsString('UNIT_TEST_EVENT', $contents);
    }

    public function testFaqModelAvoidsSelectStarWithGroupBy(): void {
        $src = (string)file_get_contents(APPPATH . 'models/Faq_model.php');
        $this->assertStringContainsString('MIN(COALESCE(legacy_id, id)) AS faq_id, {$cCol} AS category', $src);
        $this->assertStringContainsString("->from('notices_bulletins_faq')", $src);
        $this->assertStringNotContainsString("->select('*')\n\t\t\t\t\t\t ->from('faq f')", $src);
    }

    public function testNoUnprotectedDirectCaptchaOrLegacyForm16Remains(): void {
        $this->assertFalse(file_exists(APPPATH . 'views/pages/emp/form-16.php'));
        $this->assertFileExists(FCPATH . 'files/agae/results/.htaccess');
        $this->assertFileExists(FCPATH . 'files/agae/missingcr/.htaccess');

        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(APPPATH . 'controllers'));
        foreach ($it as $file) {
            if ($file->getExtension() !== 'php') continue;
            $lines = file($file->getPathname()) ?: [];
            foreach ($lines as $idx => $line) {
                $trimmed = ltrim($line);
                if (strpos($trimmed, '//') === 0 || strpos($trimmed, '/*') === 0 || strpos($trimmed, '*') === 0) {
                    continue;
                }
                if (preg_match('/\$cap_code\s*!=\s*\$this->input->post/', $line)) {
                    throw new AssertionFailedException('Active raw cap_data check found in ' . $file->getPathname() . ':' . ($idx + 1));
                }
            }
        }
        $this->assertTrue(true);
    }

    public function testWingControllersInheritSharedBaseAndAdminMfaIsWired(): void {
        $ersa = (string)file_get_contents(APPPATH . 'controllers/Emp_ersa.php');
        $gssa = (string)file_get_contents(APPPATH . 'controllers/Emp_gssa.php');
        $adminLogin = (string)file_get_contents(APPPATH . 'controllers/agadmin/Adminlogin.php');
        $profile = (string)file_get_contents(APPPATH . 'controllers/agadmin/Profile.php');

        $this->assertStringContainsString('extends MY_Emp_Controller', $ersa);
        $this->assertStringContainsString('extends MY_Emp_Controller', $gssa);
        $this->assertStringContainsString('TotpMfaService::verifyCode', $adminLogin);
        $this->assertStringContainsString('TotpMfaService::verifyCode', $profile);
    }

    public function testLogoImageWasCompressedBelow100KbAndUiScriptWired(): void {
        $logoPath = FCPATH . 'assets/images/logo1.png';
        $this->assertFileExists($logoPath);
        $size = filesize($logoPath);
        $this->assertTrue($size !== false && $size < 102400, 'Expected logo1.png < 100 KB, got ' . $size);

        $footer = (string)file_get_contents(APPPATH . 'views/layout/footer.php');
        $adminFooter = (string)file_get_contents(APPPATH . 'views/agadmin/layout/footer.php');
        $this->assertStringContainsString('sanjog_ui.js', $footer);
        $this->assertStringContainsString('sanjog_ui.js', $adminFooter);
    }
}
