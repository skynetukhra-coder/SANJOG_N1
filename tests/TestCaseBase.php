<?php
declare(strict_types=1);

if (class_exists('\PHPUnit\Framework\TestCase')) {
    abstract class SanjogTestCaseBase extends \PHPUnit\Framework\TestCase {}
} else {
    class AssertionFailedException extends \RuntimeException {}

    abstract class SanjogTestCaseBase {
        public function assertSame($expected, $actual, string $message = ''): void {
            if ($expected !== $actual) {
                throw new AssertionFailedException($message !== '' ? $message : ('Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true)));
            }
        }
        public function assertEquals($expected, $actual, string $message = ''): void {
            if ($expected != $actual) {
                throw new AssertionFailedException($message !== '' ? $message : ('Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true)));
            }
        }
        public function assertTrue($condition, string $message = ''): void {
            if ($condition !== true) {
                throw new AssertionFailedException($message !== '' ? $message : 'Expected true, got ' . var_export($condition, true));
            }
        }
        public function assertFalse($condition, string $message = ''): void {
            if ($condition !== false) {
                throw new AssertionFailedException($message !== '' ? $message : 'Expected false, got ' . var_export($condition, true));
            }
        }
        public function assertEmpty($actual, string $message = ''): void {
            if (!empty($actual)) {
                throw new AssertionFailedException($message !== '' ? $message : ('Expected empty, got ' . var_export($actual, true)));
            }
        }
        public function assertNotEmpty($actual, string $message = ''): void {
            if (empty($actual)) {
                throw new AssertionFailedException($message !== '' ? $message : 'Expected non-empty value');
            }
        }
        public function assertStringContainsString(string $needle, string $haystack, string $message = ''): void {
            if (strpos($haystack, $needle) === false) {
                throw new AssertionFailedException($message !== '' ? $message : "String does not contain '{$needle}'");
            }
        }
        public function assertStringNotContainsString(string $needle, string $haystack, string $message = ''): void {
            if (strpos($haystack, $needle) !== false) {
                throw new AssertionFailedException($message !== '' ? $message : "String unexpectedly contains '{$needle}'");
            }
        }
        public function assertGreaterThan($expected, $actual, string $message = ''): void {
            if (!($actual > $expected)) {
                throw new AssertionFailedException($message !== '' ? $message : "Expected {$actual} > {$expected}");
            }
        }
        public function assertFileExists(string $filename, string $message = ''): void {
            if (!file_exists($filename)) {
                throw new AssertionFailedException($message !== '' ? $message : "File does not exist: {$filename}");
            }
        }
    }
}
