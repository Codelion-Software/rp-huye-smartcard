<?php
declare(strict_types=1);

/* ============================================================
   RP HUYE SMARTCARD – API bootstrap
   Loads env, autoload, error handling, session, timezone.
   ============================================================ */

date_default_timezone_set('Africa/Kigali');
mb_internal_encoding('UTF-8');

/* ── Locate .env (project root = parent of api/) ── */
$projectRoot = dirname(__DIR__);
if (is_file($projectRoot . '/.env')) {
    if (is_file(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
        Dotenv\Dotenv::createUnsafeImmutable($projectRoot)->safeLoad();
    } else {
        /* minimal fallback parser (composer not installed yet) */
        foreach (file($projectRoot . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
            $k = trim($k); $v = trim($v);
            if ($k !== '' && !array_key_exists($k, $_ENV) && !getenv($k)) {
                $_ENV[$k] = $v; putenv($k . '=' . $v);
            }
        }
    }
}

/* ── Composer vendor (phpmailer) if present ── */
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

/* ── App autoloader (class → dir/Class.php) ── */
spl_autoload_register(function (string $class): void {
    static $dirs = ['core', 'controllers', 'services', 'middleware', 'serializers'];
    foreach ($dirs as $d) {
        $f = __DIR__ . '/' . $d . '/' . $class . '.php';
        if (is_file($f)) { require_once $f; return; }
    }
});

/* Grouped files (several classes per file) – loaded eagerly */
require_once __DIR__ . '/serializers/serializers.php';

/* ── Environment helper ── */
final class Env
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $v = $_ENV[$key] ?? getenv($key);
        return ($v === false || $v === null || $v === '') ? $default : (string)$v;
    }
    public static function bool(string $key, bool $default = false): bool
    {
        $v = self::get($key);
        return $v === null ? $default : in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true);
    }
    public static function isProd(): bool { return self::get('APP_ENV') === 'production'; }
}

/* ── Error handler: log details, emit generic 500 ── */
set_error_handler(function (int $no, string $str, string $file, int $line): bool {
    if (!(error_reporting() & $no)) return false;
    throw new ErrorException($str, 0, $no, $file, $line);
});

set_exception_handler(function (Throwable $e): void {
    $logDir = __DIR__ . '/storage/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
    $log = sprintf(
        "[%s] %s: %s in %s:%d\n%s\n",
        date('c'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(),
        $e->getTraceAsString()
    );
    @file_put_contents($logDir . '/error.log', $log, FILE_APPEND);
    if (!Env::isProd()) {
        Response::error('Server error: ' . $e->getMessage(), 500);
    } else {
        Response::error('An internal error occurred. Please try again later.', 500);
    }
});

/* ── Register shutdown for fatal errors ── */
register_shutdown_function(function (): void {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        $logDir = __DIR__ . '/storage/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
        @file_put_contents($logDir . '/error.log', sprintf("[%s] FATAL: %s in %s:%d\n", date('c'), $err['message'], $err['file'], $err['line']), FILE_APPEND);
        if (!headers_sent()) {
            Response::error('An internal error occurred. Please try again later.', 500);
        }
    }
});

/* ── Session (secure cookies) ── */
Session::start();

/* ── Global DB time zone fix (set per connection in Db too) ── */
