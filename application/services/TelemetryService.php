<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Structured JSON Telemetry & CloudWatch Log Emitter
 * Writes correlation-tagged JSON lines suitable for AWS CloudWatch Agent,
 * FluentBit, or SIEM log shipping without polluting HTML output.
 */
class TelemetryService {

    /**
     * Record a structured JSON telemetry event into application/logs/telemetry-YYYY-MM-DD.jsonl
     *
     * @param string               $event
     * @param array<string, mixed> $context
     * @param string               $level   INFO|WARN|ERROR
     */
    public static function recordEvent(string $event, array $context = [], string $level = 'INFO'): void {
        $logDir = defined('APPPATH') ? APPPATH . 'logs' : (__DIR__ . '/../logs');
        if (!is_dir($logDir) || !is_writable($logDir)) {
            return;
        }

        $entry = [
            'ts'         => gmdate('Y-m-d\TH:i:s\Z'),
            'level'      => strtoupper($level),
            'service'    => 'sanjog2-portal',
            'env'        => defined('ENVIRONMENT') ? ENVIRONMENT : 'development',
            'event'      => preg_replace('/[^A-Z0-9_\.\-]/i', '_', $event),
            'memory_mb'  => round(memory_get_peak_usage(true) / 1048576, 2),
            'php_sapi'   => PHP_SAPI,
            'context'    => $context,
        ];

        $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (is_string($line)) {
            $path = rtrim($logDir, '/\\') . DIRECTORY_SEPARATOR . 'telemetry-' . date('Y-m-d') . '.jsonl';
            @file_put_contents($path, $line . "\n", FILE_APPEND | LOCK_EX);
        }
    }
}
