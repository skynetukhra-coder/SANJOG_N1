<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 TOTP Multi-Factor Authentication (RFC 6238) Service
 *
 * Pure-PHP HMAC-SHA1 TOTP generator/verifier & backup code manager for
 * Super Admin and financial wings (GPF, Pension, PAO, Accounts).
 */
class TotpMfaService {

    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a cryptographically random Base32-encoded TOTP secret (160-bit).
     */
    public static function generateSecret(int $length = 32): string {
        $bytes = random_bytes($length);
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= self::BASE32_ALPHABET[ord($bytes[$i]) & 31];
        }
        return $secret;
    }

    /**
     * Compute a 6-digit TOTP code for a given Base32 secret and Unix timestamp.
     */
    public static function getCode(string $base32Secret, ?int $timestamp = null, int $period = 30, int $digits = 6): string {
        $key = self::base32Decode($base32Secret);
        if ($key === '') {
            return str_repeat('0', $digits);
        }
        $ts = $timestamp ?? time();
        $counter = (int)floor($ts / $period);
        $binCounter = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac('sha1', $binCounter, $key, true);
        $offset = ord($hash[19]) & 0x0F;
        $truncated = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        );
        $mod = 10 ** $digits;
        return str_pad((string)($truncated % $mod), $digits, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a 6-digit TOTP code within ±$windowSteps (default ±1 step = ±30s skew).
     */
    public static function verifyCode(string $base32Secret, string $code, int $windowSteps = 1, ?int $timestamp = null): bool {
        $normalized = preg_replace('/\D+/', '', $code);
        if (strlen((string)$normalized) !== 6) {
            return false;
        }
        $ts = $timestamp ?? time();
        for ($delta = -$windowSteps; $delta <= $windowSteps; $delta++) {
            $expected = self::getCode($base32Secret, $ts + ($delta * 30));
            if (hash_equals($expected, (string)$normalized)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Build standard otpauth:// URI for Google Authenticator / Microsoft Authenticator / FreeOTP.
     */
    public static function getProvisioningUri(string $accountName, string $secret, string $issuer = 'SANJOG 2.0 AGWB'): string {
        $label = rawurlencode($issuer . ':' . $accountName);
        return sprintf(
            'otpauth://totp/%s?secret=%s&issuer=%s&algorithm=SHA1&digits=6&period=30',
            $label,
            rawurlencode($secret),
            rawurlencode($issuer)
        );
    }

    protected static function base32Decode(string $secret): string {
        $clean = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $secret) ?? '');
        if ($clean === '') {
            return '';
        }
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';
        $len = strlen($clean);
        for ($i = 0; $i < $len; $i++) {
            $val = strpos(self::BASE32_ALPHABET, $clean[$i]);
            if ($val === false) {
                continue;
            }
            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }
        return $output;
    }
}
