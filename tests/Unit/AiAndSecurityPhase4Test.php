<?php
declare(strict_types=1);

final class AiAndSecurityPhase4Test extends SanjogTestCaseBase {

    public function testPiiRedactorMasksIndianGovernmentAndPersonalIdentifiers(): void {
        $input = 'My PAN is ABCDE1234F, mobile +91 9876543210, email user@nic.in, GPF WB/123456, PPO/WB/998877, Aadhaar 2345 6789 0123.';
        $res = PiiRedactor::redact($input);

        $this->assertGreaterThan(4, $res['redacted_count']);
        $this->assertStringNotContainsString('ABCDE1234F', $res['text']);
        $this->assertStringNotContainsString('9876543210', $res['text']);
        $this->assertStringNotContainsString('user@nic.in', $res['text']);
        $this->assertStringNotContainsString('2345 6789 0123', $res['text']);
        $this->assertStringContainsString('[REDACTED_PAN]', $res['text']);
        $this->assertStringContainsString('[REDACTED_MOBILE]', $res['text']);
        $this->assertStringContainsString('[REDACTED_EMAIL]', $res['text']);
        $this->assertStringContainsString('[REDACTED_AADHAAR]', $res['text']);
    }

    public function testLlmGatewayDefaultsSafelyToLocalModeWithoutApiKey(): void {
        $gateway = new LlmGatewayService([
            'provider' => 'local',
            'endpoint' => '',
            'api_key'  => '',
            'model'    => '',
        ]);
        $this->assertFalse($gateway->isRemoteConfigured());
        $this->assertSame('local', $gateway->getProviderMode());

        $res = $gateway->synthesize('GPF rate?', [['source_type' => 'faq', 'title' => 'GPF Rate', 'snippet' => '7.1%']]);
        $this->assertFalse($res['ok']);
        $this->assertSame('local', $res['provider']);
    }

    public function testOpenAiCompatibleAdapterScrubsPiiAndSanitizesResponseHtml(): void {
        $capturedUrl = '';
        $capturedHeaders = [];
        $capturedPayload = '';

        $mockHttp = static function (string $url, array $headers, string $body, int $timeout) use (&$capturedUrl, &$capturedHeaders, &$capturedPayload): array {
            $capturedUrl = $url;
            $capturedHeaders = $headers;
            $capturedPayload = $body;
            return [
                'status' => 200,
                'body'   => (string)json_encode([
                    'choices' => [[
                        'message' => [
                            'content' => "**GPF Interest Rate [1]**\n- Rate is `7.1%`\n<script>alert('xss')</script>",
                        ],
                    ]],
                ]),
                'error'  => null,
            ];
        };

        $gateway = new LlmGatewayService([
            'provider' => 'openai_compatible',
            'endpoint' => 'https://aws-llm.internal.example',
            'api_key'  => 'test-secret-token',
            'model'    => 'llama-3.1-8b-instruct',
        ], $mockHttp);

        $this->assertTrue($gateway->isRemoteConfigured());
        $docs = [['source_type' => 'circular', 'title' => 'GPF Rate 2026', 'snippet' => 'Interest rate fixed at 7.1%', 'url' => 'https://localhost/SANJOG2/rates_of_interest']];
        $res = $gateway->synthesize('What is GPF rate for ABCDE1234F?', $docs, 1);

        $this->assertTrue($res['ok']);
        $this->assertSame('https://aws-llm.internal.example/v1/chat/completions', $capturedUrl);
        $this->assertTrue(in_array('Authorization: Bearer test-secret-token', $capturedHeaders, true));
        $this->assertStringNotContainsString('ABCDE1234F', $capturedPayload, 'Raw PAN leaked to LLM payload');
        $this->assertStringContainsString('[REDACTED_PAN]', $capturedPayload);
        $this->assertStringContainsString('<strong>GPF Interest Rate [1]</strong>', $res['html']);
        $this->assertStringNotContainsString('<script>', $res['html']);
    }

    public function testAwsBedrockAdapterSignsSigV4AndHandlesOutageGracefully(): void {
        $capturedUrl = '';
        $capturedHeaders = [];

        $mockHttpOk = static function (string $url, array $headers, string $body, int $timeout) use (&$capturedUrl, &$capturedHeaders): array {
            $capturedUrl = $url;
            $capturedHeaders = $headers;
            return [
                'status' => 200,
                'body'   => (string)json_encode([
                    'output' => ['message' => ['content' => [['text' => 'Verified answer from Bedrock [1].']]]],
                ]),
                'error'  => null,
            ];
        };

        $gateway = new LlmGatewayService([
            'provider'       => 'aws_bedrock',
            'aws_region'     => 'ap-south-1',
            'aws_access_key' => 'AKIAIOSFODNN7EXAMPLE',
            'aws_secret_key' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
            'model'          => 'anthropic.claude-3-5-sonnet-20240620-v1:0',
        ], $mockHttpOk);

        $this->assertTrue($gateway->isRemoteConfigured());
        $okRes = $gateway->synthesize('Leave entitlement rule', [['source_type' => 'faq', 'title' => 'WBSR', 'snippet' => 'EL credit 30 days']], 1);
        $this->assertTrue($okRes['ok']);
        $this->assertStringContainsString('bedrock-runtime.ap-south-1.amazonaws.com/model/', $capturedUrl);
        $headerBlob = implode("\n", $capturedHeaders);
        $this->assertStringContainsString('AWS4-HMAC-SHA256 Credential=AKIAIOSFODNN7EXAMPLE/', $headerBlob);
        $this->assertStringContainsString('X-Amz-Date:', $headerBlob);

        $mockHttpDown = static function (string $url, array $headers, string $body, int $timeout): array {
            return ['status' => 503, 'body' => '', 'error' => 'Service Unavailable'];
        };
        $downGateway = new LlmGatewayService([
            'provider'       => 'aws_bedrock',
            'aws_region'     => 'ap-south-1',
            'aws_access_key' => 'AKIAIOSFODNN7EXAMPLE',
            'aws_secret_key' => 'wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY',
            'model'          => 'anthropic.claude-3-5-sonnet-20240620-v1:0',
        ], $mockHttpDown);
        $failRes = $downGateway->synthesize('Leave entitlement rule', [['source_type' => 'faq', 'title' => 'WBSR', 'snippet' => 'EL']], 1);
        $this->assertFalse($failRes['ok']);
        $this->assertStringContainsString('503', (string)($failRes['reason'] ?? ''));
    }

    public function testTotpMfaGeneratesAndVerifiesRfc6238Codes(): void {
        $secret = TotpMfaService::generateSecret();
        $this->assertSame(32, strlen($secret));

        $fixedTime = 1700000000;
        $code = TotpMfaService::getCode($secret, $fixedTime);
        $this->assertSame(6, strlen($code));
        $this->assertTrue(TotpMfaService::verifyCode($secret, $code, 1, $fixedTime));
        $this->assertTrue(TotpMfaService::verifyCode($secret, $code, 1, $fixedTime + 29));
        $this->assertFalse(TotpMfaService::verifyCode($secret, '000000', 0, $fixedTime));

        $uri = TotpMfaService::getProvisioningUri('superadmin@agwb', $secret);
        $this->assertStringContainsString('otpauth://totp/', $uri);
        $this->assertStringContainsString('secret=' . $secret, $uri);
    }

    public function testPiiRedactorPreservesInstitutionalTermsWithoutFalsePositives(): void {
        $safeText = 'Appropriation Accounts ROPA-2019 application approved for pension rules and PPO copy guidance.';
        $res = PiiRedactor::redact($safeText);
        $this->assertSame(0, $res['redacted_count']);
        $this->assertSame($safeText, $res['text']);

        $sensitive = PiiRedactor::redact('Status for Mr. Rajesh Kumar GPF EDN 12345 ref 1234567890');
        $this->assertSame(3, $sensitive['redacted_count']);
        $this->assertStringNotContainsString('Rajesh Kumar', $sensitive['text']);
        $this->assertStringNotContainsString('EDN 12345', $sensitive['text']);
        $this->assertStringNotContainsString('1234567890', $sensitive['text']);
    }
}
