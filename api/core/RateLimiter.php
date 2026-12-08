<?php
declare(strict_types=1);

/** File-based sliding-window rate limiter (per key, e.g. IP). */
final class RateLimiter
{
    private static function file(string $key): string
    {
        $dir = __DIR__ . '/../storage/ratelimit';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir . '/' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $key) . '.json';
    }

    public static function hit(string $key, int $max, int $windowSeconds): bool
    {
        $f = self::file($key);
        $now = time();
        $data = [];
        if (is_file($f)) {
            $data = json_decode((string)file_get_contents($f), true) ?: [];
        }
        $data = array_values(array_filter($data, static fn($t) => (int)$t > $now - $windowSeconds));
        if (count($data) >= $max) {
            return false; // limit reached
        }
        $data[] = $now;
        @file_put_contents($f, json_encode($data), LOCK_EX);
        return true;
    }

    public static function enforce(string $key, int $max, int $windowSeconds): void
    {
        if (!self::hit($key, $max, $windowSeconds)) {
            throw new HttpError('Too many requests. Please wait and try again.', 429);
        }
    }
}
