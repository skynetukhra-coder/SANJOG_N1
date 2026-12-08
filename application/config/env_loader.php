<?php
/**
 * SANJOG 2.0 Environment Loader
 * Parses the root .env file and populates getenv(), $_ENV, and $_SERVER
 * ensuring zero hardcoded secrets in version-controlled PHP scripts.
 */

if (!function_exists('sanjog_load_env')) {
    function sanjog_load_env($filePath = null) {
        if ($filePath === null) {
            $filePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
        }
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return false;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return false;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            // Ignore empty lines and comments
            if ($line === '' || strpos($line, '#') === 0) {
                continue;
            }

            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $pos));
            $value = trim(substr($line, $pos + 1));

            // Strip enclosing quotes (double or single)
            if (strlen($value) >= 2) {
                $first = $value[0];
                $last = $value[strlen($value) - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                }
            }

            if ($key !== '') {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
        return true;
    }
}

// Automatically invoke environment loading
sanjog_load_env();
