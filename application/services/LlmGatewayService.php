<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once __DIR__ . '/PiiRedactor.php';
require_once __DIR__ . '/RagSearchService.php';

/**
 * SANJOG 2.0 Pluggable Sovereign LLM Gateway (AWS-Ready)
 *
 * Works locally with zero API credentials (falling back to local RAG + rules)
 * and activates AWS Bedrock Runtime or any AWS-hosted OpenAI-compatible
 * endpoint as soon as .env credentials/endpoint are configured.
 */
class LlmGatewayService {

    /** @var array<string, mixed> */
    protected $config = [];

    /** @var callable|null */
    protected $httpTransport;

    /**
     * @param array<string, mixed>|null $configOverride
     * @param callable|null             $httpTransport  Signature: fn(string $url, array $headers, string $jsonBody, int $timeout): array{status:int, body:string, error:?string}
     */
    public function __construct(?array $configOverride = null, ?callable $httpTransport = null) {
        $this->config = array_merge([
            'provider'          => strtolower(trim((string)($this->env('AI_PROVIDER', 'local')))),
            'endpoint'          => trim((string)($this->env('AI_ENDPOINT', ''))),
            'api_key'           => trim((string)($this->env('AI_API_KEY', ''))),
            'model'             => trim((string)($this->env('AI_MODEL', ''))),
            'aws_region'        => trim((string)($this->env('AWS_REGION', 'ap-south-1'))) ?: 'ap-south-1',
            'aws_access_key'    => trim((string)($this->env('AWS_ACCESS_KEY_ID', ''))),
            'aws_secret_key'    => trim((string)($this->env('AWS_SECRET_ACCESS_KEY', ''))),
            'aws_session_token' => trim((string)($this->env('AWS_SESSION_TOKEN', ''))),
            'timeout'           => max(3, min(30, (int)$this->env('AI_TIMEOUT_SECONDS', '12'))),
            'max_tokens'        => max(128, min(2048, (int)$this->env('AI_MAX_TOKENS', '512'))),
            'temperature'       => (float)$this->env('AI_TEMPERATURE', '0.1'),
        ], $configOverride ?? []);

        $this->httpTransport = $httpTransport;
    }

    public function getProviderMode(): string {
        $p = (string)$this->config['provider'];
        if (!$this->isRemoteConfigured()) {
            return 'local';
        }
        return $p;
    }

    /**
     * Determine whether an external/AWS LLM provider has enough config to be invoked.
     */
    public function isRemoteConfigured(): bool {
        $provider = (string)$this->config['provider'];
        if ($provider === '' || $provider === 'local' || $provider === 'none') {
            return false;
        }
        if ($provider === 'openai_compatible') {
            return $this->config['endpoint'] !== '' && $this->config['model'] !== '';
        }
        if ($provider === 'aws_bedrock') {
            $hasCreds = ($this->config['aws_access_key'] !== '' && $this->config['aws_secret_key'] !== '')
                || $this->config['api_key'] !== '';
            return $hasCreds && $this->config['model'] !== '';
        }
        return false;
    }

    /**
     * Synthesize a grounded answer from retrieved RAG sources via configured AWS/OpenAI endpoint.
     * Enforces mandatory PII scrubbing prior to egress and safe HTML formatting on return.
     *
     * @param string                            $userQuery
     * @param array<int, array<string, mixed>>  $ragDocs
     * @param int                               $languageId 1=English, 2=Hindi, 3=Bengali
     * @return array{ok:bool, html:string, provider:string, redacted_count:int, reason?:string}
     */
    public function synthesize(string $userQuery, array $ragDocs, int $languageId = 1, array $history = []): array {
        $scrubbedQuery = PiiRedactor::redact($userQuery);
        if (!$this->isRemoteConfigured()) {
            return [
                'ok'             => false,
                'html'           => '',
                'provider'       => 'local',
                'redacted_count' => $scrubbedQuery['redacted_count'],
                'reason'         => 'remote_not_configured',
            ];
        }

        $sanitizedDocs = [];
        $totalRedacted = $scrubbedQuery['redacted_count'];
        foreach ($ragDocs as $doc) {
            $sTitle = PiiRedactor::redact((string)($doc['title'] ?? ''));
            $sSnippet = PiiRedactor::redact((string)($doc['snippet'] ?? ''));
            $totalRedacted += $sTitle['redacted_count'] + $sSnippet['redacted_count'];
            $sanitizedDocs[] = array_merge($doc, [
                'title'   => $sTitle['text'],
                'snippet' => $sSnippet['text'],
            ]);
        }

        $sanitizedHistory = [];
        foreach (array_slice($history, -6) as $turn) {
            if (!is_array($turn)) continue;
            $role = strtolower((string)($turn['role'] ?? 'user'));
            if (!in_array($role, ['user', 'assistant'], true)) continue;
            $rawContent = trim((string)($turn['content'] ?? ''));
            if ($rawContent === '') continue;
            $scrubTurn = PiiRedactor::redact(mb_substr($rawContent, 0, 500, 'UTF-8'));
            $totalRedacted += $scrubTurn['redacted_count'];
            $sanitizedHistory[] = ['role' => $role, 'content' => $scrubTurn['text']];
        }

        $langName = $languageId === 2 ? 'Hindi' : ($languageId === 3 ? 'Bengali' : 'English');
        $contextBlock = RagSearchService::buildContextPrompt($sanitizedDocs);
        $systemPrompt = "You are SANJOG AI, the official institutional Help Desk Assistant for the Office of the Principal Accountant General (A&E), West Bengal (Comptroller and Auditor General of India / IA&AD). "
            . "Respond strictly in formal, polite, authoritative Government of India institutional {$langName} using ONLY the verified SANJOG Portal Sources provided below. "
            . "Structure answers clearly with a concise executive answer followed by verified rules, steps, or contacts, citing matching source numbers like [1], [2]. "
            . "Do not invent circular numbers, dates, monetary ceilings, officer names, or rules not present in the sources, and never use generic chatbot filler or robotic menu prompts. "
            . "If the provided sources do not answer the question, state clearly that the record is not available in the portal corpus and direct the user to agaewestbengal@cag.gov.in (or edppen-agae-wb@nic.in / edpfnd-agae-wb@nic.in for Pension / GPF).";

        $userPrompt = "Verified Sources:\n{$contextBlock}\n\nCitizen/Staff Question:\n{$scrubbedQuery['text']}";

        $provider = (string)$this->config['provider'];
        try {
            if ($provider === 'openai_compatible') {
                $rawText = $this->callOpenAiCompatible($systemPrompt, $userPrompt, $sanitizedHistory);
            } elseif ($provider === 'aws_bedrock') {
                $rawText = $this->callAwsBedrockConverse($systemPrompt, $userPrompt, $sanitizedHistory);
            } else {
                return [
                    'ok'             => false,
                    'html'           => '',
                    'provider'       => 'local',
                    'redacted_count' => $totalRedacted,
                    'reason'         => 'unsupported_provider',
                ];
            }
        } catch (\Throwable $e) {
            return [
                'ok'             => false,
                'html'           => '',
                'provider'       => $provider,
                'redacted_count' => $totalRedacted,
                'reason'         => $e->getMessage(),
            ];
        }

        $safeHtml = $this->formatLlmTextToSafeHtml($rawText);
        if ($safeHtml === '') {
            return [
                'ok'             => false,
                'html'           => '',
                'provider'       => $provider,
                'redacted_count' => $totalRedacted,
                'reason'         => 'empty_response',
            ];
        }

        return [
            'ok'             => true,
            'html'           => $safeHtml,
            'provider'       => $provider,
            'redacted_count' => $totalRedacted,
        ];
    }

    /**
     * Call OpenAI-compatible API (AWS EC2 vLLM / Ollama / TGI / Bedrock Access Gateway).
     */
    protected function callOpenAiCompatible(string $systemPrompt, string $userPrompt, array $history = []): string {
        $endpoint = rtrim((string)$this->config['endpoint'], '/');
        if (!preg_match('#/(?:chat/completions|completions)$#i', $endpoint)) {
            $endpoint .= '/v1/chat/completions';
        }

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($history as $turn) {
            $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
        }
        $messages[] = ['role' => 'user', 'content' => $userPrompt];

        $payload = json_encode([
            'model'       => (string)$this->config['model'],
            'temperature' => (float)$this->config['temperature'],
            'max_tokens'  => (int)$this->config['max_tokens'],
            'messages'    => $messages,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $headers = ['Content-Type: application/json'];
        if ($this->config['api_key'] !== '') {
            $headers[] = 'Authorization: Bearer ' . $this->config['api_key'];
        }

        $resp = $this->dispatchHttp($endpoint, $headers, (string)$payload, (int)$this->config['timeout']);
        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('OpenAI-compatible endpoint HTTP ' . $resp['status'] . ($resp['error'] ? ': ' . $resp['error'] : ''));
        }

        $decoded = json_decode($resp['body'], true);
        if (!is_array($decoded)) {
            throw new \RuntimeException('Invalid JSON from OpenAI-compatible endpoint');
        }
        return trim((string)($decoded['choices'][0]['message']['content'] ?? ($decoded['choices'][0]['text'] ?? '')));
    }

    /**
     * Call AWS Bedrock Runtime Converse API directly using pure-PHP SigV4 signing (or Bearer key).
     */
    protected function callAwsBedrockConverse(string $systemPrompt, string $userPrompt, array $history = []): string {
        $region = (string)$this->config['aws_region'];
        $modelId = (string)$this->config['model'];
        $host = "bedrock-runtime.{$region}.amazonaws.com";
        $path = '/model/' . rawurlencode($modelId) . '/converse';
        $url = $this->config['endpoint'] !== ''
            ? rtrim((string)$this->config['endpoint'], '/') . $path
            : "https://{$host}{$path}";

        $bedrockMsgs = [];
        foreach ($history as $turn) {
            $bedrockMsgs[] = [
                'role'    => $turn['role'],
                'content' => [['text' => $turn['content']]],
            ];
        }
        $bedrockMsgs[] = [
            'role'    => 'user',
            'content' => [['text' => $userPrompt]],
        ];

        $payload = (string)json_encode([
            'system' => [['text' => $systemPrompt]],
            'messages' => $bedrockMsgs,
            'inferenceConfig' => [
                'maxTokens'   => (int)$this->config['max_tokens'],
                'temperature' => (float)$this->config['temperature'],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($this->config['api_key'] !== '' && $this->config['aws_access_key'] === '') {
            $headers = [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->config['api_key'],
            ];
        } else {
            $parsed = parse_url($url);
            $signHost = (string)($parsed['host'] ?? $host);
            $signPath = (string)($parsed['path'] ?? $path);
            $headers = $this->buildAwsSigV4Headers(
                'POST',
                $signHost,
                $signPath,
                $payload,
                $region,
                'bedrock',
                (string)$this->config['aws_access_key'],
                (string)$this->config['aws_secret_key'],
                (string)$this->config['aws_session_token']
            );
        }

        $resp = $this->dispatchHttp($url, $headers, $payload, (int)$this->config['timeout']);
        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('AWS Bedrock HTTP ' . $resp['status'] . ($resp['error'] ? ': ' . $resp['error'] : ''));
        }

        $decoded = json_decode($resp['body'], true);
        if (!is_array($decoded)) {
            throw new \RuntimeException('Invalid JSON from AWS Bedrock endpoint');
        }
        return trim((string)($decoded['output']['message']['content'][0]['text'] ?? ''));
    }

    /**
     * Build AWS Signature Version 4 headers for Bedrock Runtime without heavy external SDKs.
     *
     * @return array<int, string>
     */
    public function buildAwsSigV4Headers(
        string $method,
        string $host,
        string $canonicalUri,
        string $payload,
        string $region,
        string $service,
        string $accessKey,
        string $secretKey,
        string $sessionToken = '',
        ?int $timestamp = null
    ): array {
        $ts = $timestamp ?? time();
        $amzDate = gmdate('Ymd\THis\Z', $ts);
        $dateStamp = gmdate('Ymd', $ts);
        $payloadHash = hash('sha256', $payload);

        // AWS requires canonical URI path segments double-encoded for non-S3 services (e.g. Bedrock model IDs with ':')
        $segments = explode('/', $canonicalUri);
        $encodedSegments = array_map(static function ($seg) {
            return rawurlencode(rawurlencode(rawurldecode($seg)));
        }, $segments);
        $canonicalUriNorm = implode('/', $encodedSegments);

        $canonicalHeadersMap = [
            'content-type'         => 'application/json',
            'host'                 => $host,
            'x-amz-content-sha256' => $payloadHash,
            'x-amz-date'           => $amzDate,
        ];
        if ($sessionToken !== '') {
            $canonicalHeadersMap['x-amz-security-token'] = $sessionToken;
        }
        ksort($canonicalHeadersMap);

        $canonicalHeadersStr = '';
        foreach ($canonicalHeadersMap as $k => $v) {
            $canonicalHeadersStr .= $k . ':' . trim($v) . "\n";
        }
        $signedHeaders = implode(';', array_keys($canonicalHeadersMap));

        $canonicalRequest = implode("\n", [
            strtoupper($method),
            $canonicalUriNorm,
            '',
            $canonicalHeadersStr,
            $signedHeaders,
            $payloadHash,
        ]);

        $credentialScope = "{$dateStamp}/{$region}/{$service}/aws4_request";
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            hash('sha256', $canonicalRequest),
        ]);

        $kDate    = hash_hmac('sha256', $dateStamp, 'AWS4' . $secretKey, true);
        $kRegion  = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', $service, $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $authHeader = "AWS4-HMAC-SHA256 Credential={$accessKey}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        $headers = [
            'Content-Type: application/json',
            'X-Amz-Date: ' . $amzDate,
            'X-Amz-Content-Sha256: ' . $payloadHash,
            'Authorization: ' . $authHeader,
        ];
        if ($sessionToken !== '') {
            $headers[] = 'X-Amz-Security-Token: ' . $sessionToken;
        }
        return $headers;
    }

    /**
     * Format plain/markdown LLM text into safe sanitized HTML with no raw tags allowed.
     */
    public function formatLlmTextToSafeHtml(string $text): string {
        $text = trim($text);
        if ($text === '') {
            return '';
        }
        $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escaped = (string)preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $escaped);
        $escaped = (string)preg_replace('/`([^`]+)`/', '<code>$1</code>', $escaped);
        $lines = preg_split('/\r?\n/', $escaped) ?: [];
        $out = [];
        foreach ($lines as $line) {
            $t = trim($line);
            if ($t === '') {
                $out[] = '';
                continue;
            }
            if (preg_match('/^[-*]\s+(.+)$/', $t, $bm)) {
                $out[] = '&bull; ' . $bm[1];
            } else {
                $out[] = $t;
            }
        }
        return implode('<br/>', $out);
    }

    /**
     * @param array<int, string> $headers
     * @return array{status:int, body:string, error:?string}
     */
    protected function dispatchHttp(string $url, array $headers, string $body, int $timeout): array {
        if ($this->httpTransport !== null) {
            return call_user_func($this->httpTransport, $url, $headers, $body, $timeout);
        }

        if (!function_exists('curl_init')) {
            return ['status' => 500, 'body' => '', 'error' => 'cURL extension unavailable'];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $respBody = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        return [
            'status' => $status,
            'body'   => $respBody === false ? '' : (string)$respBody,
            'error'  => $err !== '' ? $err : null,
        ];
    }

    protected function env(string $key, string $default = ''): string {
        $val = getenv($key);
        if ($val !== false) {
            return (string)$val;
        }
        if (isset($_ENV[$key])) {
            return (string)$_ENV[$key];
        }
        return $default;
    }
}
