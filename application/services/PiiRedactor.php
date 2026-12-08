<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Privacy & PII Redaction Filter (CERT-In / DPDP Act Compliance)
 *
 * Ensures no citizen, pensioner, subscriber, or employee PII (PAN, Aadhaar,
 * mobile numbers, GPF/PPO identifiers, emails) is transmitted to external or
 * AWS-hosted LLM APIs or logged in plaintext AI prompts.
 */
class PiiRedactor {

    /**
     * Redact sensitive Indian government & personal identifiers from prompt text.
     *
     * @param string $text
     * @return array{text: string, redacted_count: int, redacted_types: array<int, string>}
     */
    public static function redact(string $text): array {
        $redactedTypes = [];
        $totalCount = 0;

        $patterns = [
            'PAN'        => '/\b[A-Z]{5}[0-9]{4}[A-Z]\b/i',
            'AADHAAR'    => '/\b[2-9][0-9]{3}[\s-]?[0-9]{4}[\s-]?[0-9]{4}\b/',
            'EMAIL'      => '/[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}/',
            'MOBILE'     => '/(?:\+?91[\s\-]?)?\b[6-9][0-9]{9}\b/',
            'GPF_ACCT'   => '/\b[A-Z]{2,6}\s*[\/\-]\s*\d{4,8}\b/i',
            'PPO_APP_NO' => '/\b(?:PPO|GPO|CPO|APP(?:LN)?)[\s\-\/:]*[A-Z0-9\-\/]{4,18}\b/i',
        ];

        $sanitized = $text;
        foreach ($patterns as $type => $regex) {
            $count = 0;
            $replacement = '[REDACTED_' . $type . ']';
            $result = preg_replace($regex, $replacement, $sanitized, -1, $count);
            if ($result !== null && $count > 0) {
                $sanitized = $result;
                $totalCount += $count;
                $redactedTypes[] = $type;
            }
        }

        return [
            'text'           => $sanitized,
            'redacted_count' => $totalCount,
            'redacted_types' => $redactedTypes,
        ];
    }

    /**
     * Quick check if text appears to contain sensitive PII patterns.
     */
    public static function containsPii(string $text): bool {
        $res = self::redact($text);
        return $res['redacted_count'] > 0;
    }
}
