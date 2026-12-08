<?php
declare(strict_types=1);

/**
 * SANJOG 2.0 Standalone CLI Test Runner
 * Runs all tests/Unit and tests/Integration suites on PHP 8.5 even when vendor/bin/phpunit is not installed.
 */

require_once __DIR__ . '/bootstrap.php';

$testFiles = array_merge(
    glob(__DIR__ . '/Unit/*Test.php') ?: array(),
    glob(__DIR__ . '/Integration/*Test.php') ?: array()
);
sort($testFiles);

$totalTests = 0;
$passedTests = 0;
$failures = array();

foreach ($testFiles as $file) {
    $before = get_declared_classes();
    require_once $file;
    $after = get_declared_classes();
    $newClasses = array_diff($after, $before);
    foreach ($newClasses as $cls) {
        if (!is_subclass_of($cls, SanjogTestCaseBase::class)) {
            continue;
        }
        $ref = new ReflectionClass($cls);
        if ($ref->isAbstract()) {
            continue;
        }
        foreach ($ref->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (strpos($method->getName(), 'test') !== 0) {
                continue;
            }
            $totalTests++;
            $instance = $ref->newInstance();
            try {
                $method->invoke($instance);
                $passedTests++;
                echo "[PASS] {$cls}::{$method->getName()}\n";
            } catch (Throwable $e) {
                $failures[] = "{$cls}::{$method->getName()} -> {$e->getMessage()}";
                echo "[FAIL] {$cls}::{$method->getName()}: {$e->getMessage()}\n";
            }
        }
    }
}

echo "\nSummary: {$passedTests}/{$totalTests} passed";
if (!empty($failures)) {
    echo ", " . count($failures) . " failed.\n";
    exit(1);
}
echo ", 0 failed.\n";
exit(0);
