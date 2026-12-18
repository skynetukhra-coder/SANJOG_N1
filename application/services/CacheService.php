<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Sovereign Multi-Tier Cache Service
 * Uses Redis/Valkey when REDIS_ENABLED=true and phpredis is available,
 * transparently falling back to atomic file-backed cache + in-memory cache.
 */
class CacheService {

    /** @var array<string, mixed> */
    protected static $memory = [];

    /** @var object|null */
    protected $redis = null;

    /** @var string */
    protected $cacheDir;

    public function __construct(?string $cacheDir = null) {
        $baseDir = defined('APPPATH') ? APPPATH . 'cache' : (__DIR__ . '/../cache');
        $this->cacheDir = rtrim($cacheDir ?: ($baseDir . DIRECTORY_SEPARATOR . 'sanjog'), '/\\');

        $redisEnabled = strtolower((string)(getenv('REDIS_ENABLED') ?: 'false')) === 'true';
        if ($redisEnabled && class_exists('Redis')) {
            try {
                $r = new \Redis();
                $host = getenv('REDIS_HOST') ?: '127.0.0.1';
                $port = (int)(getenv('REDIS_PORT') ?: 6379);
                if (@$r->connect($host, $port, 1.5)) {
                    $pwd = getenv('REDIS_PASSWORD');
                    if (!$pwd || @$r->auth($pwd)) {
                        $dbIdx = (int)(getenv('REDIS_DATABASE') ?: 0);
                        if ($dbIdx > 0) {
                            @$r->select($dbIdx);
                        }
                        $this->redis = $r;
                    }
                }
            } catch (\Throwable $e) {
                $this->redis = null;
            }
        }
    }

    public function getDriverName(): string {
        return $this->redis !== null ? 'redis' : 'file';
    }

    /**
     * Read cached value or compute & store it for $ttlSeconds.
     *
     * @param string   $key
     * @param int      $ttlSeconds
     * @param callable $loader
     * @return mixed
     */
    public function remember(string $key, int $ttlSeconds, callable $loader) {
        $found = false;
        $val = $this->get($key, $found);
        if ($found) {
            return $val;
        }
        $computed = $loader();
        $this->set($key, $computed, $ttlSeconds);
        return $computed;
    }

    public function get(string $key, bool &$found = false) {
        $safeKey = $this->normalizeKey($key);
        $now = time();

        if (isset(self::$memory[$safeKey]) && self::$memory[$safeKey]['exp'] >= $now) {
            $found = true;
            return self::$memory[$safeKey]['val'];
        }

        if ($this->redis !== null) {
            try {
                $raw = $this->redis->get('sanjog:' . $safeKey);
                if (is_string($raw) && $raw !== '') {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded) && array_key_exists('val', $decoded)) {
                        $found = true;
                        self::$memory[$safeKey] = ['val' => $decoded['val'], 'exp' => $now + 60];
                        return $decoded['val'];
                    }
                }
            } catch (\Throwable $e) {
                // Fall back to file cache on transient Redis error
            }
        }

        $file = $this->filePath($safeKey);
        if (is_file($file)) {
            $raw = @file_get_contents($file);
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded) && ($decoded['exp'] ?? 0) >= $now && array_key_exists('val', $decoded)) {
                    $found = true;
                    self::$memory[$safeKey] = ['val' => $decoded['val'], 'exp' => (int)$decoded['exp']];
                    return $decoded['val'];
                }
            }
            @unlink($file);
        }

        $found = false;
        return null;
    }

    public function set(string $key, $value, int $ttlSeconds = 300): bool {
        $safeKey = $this->normalizeKey($key);
        $ttl = max(5, $ttlSeconds);
        $exp = time() + $ttl;

        self::$memory[$safeKey] = ['val' => $value, 'exp' => $exp];
        $payload = (string)json_encode(['val' => $value, 'exp' => $exp], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($this->redis !== null) {
            try {
                $this->redis->setex('sanjog:' . $safeKey, $ttl, $payload);
            } catch (\Throwable $e) {
                // Continue to write local file backup
            }
        }

        if (!is_dir($this->cacheDir)) {
            @mkdir($this->cacheDir, 0750, true);
        }
        if (is_dir($this->cacheDir) && is_writable($this->cacheDir)) {
            return @file_put_contents($this->filePath($safeKey), $payload, LOCK_EX) !== false;
        }
        return true;
    }

    public function forget(string $key): void {
        $safeKey = $this->normalizeKey($key);
        unset(self::$memory[$safeKey]);
        if ($this->redis !== null) {
            try {
                $this->redis->del('sanjog:' . $safeKey);
            } catch (\Throwable $e) {
            }
        }
        $file = $this->filePath($safeKey);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    protected function normalizeKey(string $key): string {
        return preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $key) ?: 'default';
    }

    protected function filePath(string $safeKey): string {
        return $this->cacheDir . DIRECTORY_SEPARATOR . 'cache_' . hash('sha256', $safeKey) . '.json';
    }
}
