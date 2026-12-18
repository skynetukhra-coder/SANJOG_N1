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
            'PAN'         => '/\b[A-Z]{5}[0-9]{4}[A-Z]\b/i',
            'AADHAAR'     => '/\b[2-9][0-9]{3}[\s\-]?[0-9]{4}[\s\-]?[0-9]{4}\b/',
            'EMAIL'       => '/[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}/',
            'MOBILE'      => '/(?:\+?91[\s\-]?)?\b[6-9][0-9]{9}\b/',
            'IFSC'        => '/\b[A-Z]{4}0[A-Z0-9]{6}\b/i',
            'BANK_ACCT'   => '/\b(?:bank\s+)?(?:a\/c|acct|account)\s*(?:no\.?|number|#|:)?\s*\d{9,18}\b/i',
            'DOB'         => '/\b(?:dob|date\s+of\s+birth)\s*[:\-]?\s*\d{1,2}[\/\-\.]\d{1,2}[\/\-\.]\d{2,4}\b/i',
            'PIN_CODE'    => '/\b(?:pin(?:\s*code)?|postal)\s*[:\-]?\s*[1-8][0-9]{5}\b/i',
            'PERSON_NAME' => '/\b(?:[Ss]hri|[Ss]mt|[Kk]umari|[Mm]r|[Mm]rs|[Mm]s|[Dd]r|[Ss]\/[Oo]|[Dd]\/[Oo]|[Ww]\/[Oo])\.?\s+[A-Z][a-z]+(?:\s+[A-Z][a-z]+){0,2}/',
            'GPF_ACCT'    => '/\b(?!ROPA|AGAE|WBS|CCS|DCRB|FY|AY)(?:[A-Za-z]{2,6}\s*[\/\-]\s*(?!(?:19|20)\d{2}\b)\d{4,8}|[A-Z]{2,5}\s+(?!(?:19|20)\d{2}\b)\d{4,8})\b/',
            'PPO_APP_NO'  => '/\b(?:PPO|GPO|CPO|APPLN|APP(?:\s*(?:NO|NUMBER|ID)))\s*[:#\-\/]?\s*(?=[A-Z0-9\-\/]*\d)[A-Z0-9\-\/]{4,18}\b/i',
            'NUMERIC_ID'  => '/(?<!\d)\b[0-5]\d{9}\b(?!\d)/',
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
