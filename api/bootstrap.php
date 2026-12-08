<?php
declare(strict_types=1);

/* ============================================================
   RP HUYE SMARTCARD – API bootstrap
<<<<<<< HEAD
=======
   Loads env, autoload, error handling, session, timezone.
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
   ============================================================ */

date_default_timezone_set('Africa/Kigali');
mb_internal_encoding('UTF-8');

<<<<<<< HEAD
$_BOOTSTRAP_DIR = __DIR__;
$_PROJECT_ROOT  = dirname(__DIR__);

/* ── 1. Composer autoload + phpdotenv ── */
if (is_file($_BOOTSTRAP_DIR . '/vendor/autoload.php')) {
    require_once $_BOOTSTRAP_DIR . '/vendor/autoload.php';
}
if (is_file($_PROJECT_ROOT . '/.env')) {
    if (class_exists('Dotenv\Dotenv')) {
        try {
            Dotenv\Dotenv::createUnsafeImmutable($_PROJECT_ROOT)->safeLoad();
        } catch (Throwable) {
            /* fall through to manual parser */
        }
    }
    if (empty($_ENV['APP_ENV']) && empty(getenv('APP_ENV'))) {
        /* minimal fallback parser */
        foreach (file($_PROJECT_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
            $k = trim($k);
            $v = trim($v, " \t\r\n\"'");   // strip surrounding quotes
            if ($k !== '' && getenv($k) === false) putenv($k . '=' . $v);
=======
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
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        }
    }
}

<<<<<<< HEAD
/* ── 2. Environment helper (must come before error handlers) ── */
if (!class_exists('Env')) {
    final class Env
    {
        public static function get(string $key, ?string $default = null): ?string
        {
            $v = $_ENV[$key] ?? getenv($key);
            if ($v === false || $v === null || $v === '') return $default;
            return trim((string)$v, "\"'");   // strip accidental quotes
        }
        public static function bool(string $key, bool $default = false): bool
        {
            $v = self::get($key);
            return $v === null ? $default : in_array(strtolower($v), ['1', 'true', 'yes', 'on'], true);
        }
        public static function isProd(): bool { return self::get('APP_ENV') === 'production'; }
    }
}

/* ── 3. App autoloader (class → dir/ClassName.php) ── */
spl_autoload_register(function (string $class) use ($_BOOTSTRAP_DIR): void {
    static $dirs = ['core', 'controllers', 'services', 'middleware'];
    foreach ($dirs as $d) {
        $f = $_BOOTSTRAP_DIR . '/' . $d . '/' . $class . '.php';
=======
/* ── Composer vendor (phpmailer) if present ── */
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

/* ── App autoloader (class → dir/Class.php) ── */
spl_autoload_register(function (string $class): void {
    static $dirs = ['core', 'controllers', 'services', 'middleware', 'serializers'];
    foreach ($dirs as $d) {
        $f = __DIR__ . '/' . $d . '/' . $class . '.php';
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        if (is_file($f)) { require_once $f; return; }
    }
});

<<<<<<< HEAD
/* ── 4. Eagerly load grouped files (multiple classes per file) ── */
require_once $_BOOTSTRAP_DIR . '/core/HttpError.php';
require_once $_BOOTSTRAP_DIR . '/core/Response.php';
require_once $_BOOTSTRAP_DIR . '/core/Session.php';
require_once $_BOOTSTRAP_DIR . '/serializers/serializers.php';

/* ── 5. Error / exception handler ── */
=======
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
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
set_error_handler(function (int $no, string $str, string $file, int $line): bool {
    if (!(error_reporting() & $no)) return false;
    throw new ErrorException($str, 0, $no, $file, $line);
});

<<<<<<< HEAD
set_exception_handler(function (Throwable $e) use ($_BOOTSTRAP_DIR): void {
    $logDir = $_BOOTSTRAP_DIR . '/storage/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
    $log = sprintf("[%s] %s: %s in %s:%d\n%s\n",
        date('c'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(),
        $e->getTraceAsString());
    @file_put_contents($logDir . '/error.log', $log, FILE_APPEND);

    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        http_response_code(500);
    }
    $msg = Env::isProd()
        ? 'An internal error occurred. Please try again later.'
        : $e->getMessage() . ' (in ' . basename($e->getFile()) . ':' . $e->getLine() . ')';
    echo json_encode(['status' => 'error', 'message' => $msg, 'data' => null], JSON_UNESCAPED_UNICODE);
    exit;
});

register_shutdown_function(function () use ($_BOOTSTRAP_DIR): void {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        $logDir = $_BOOTSTRAP_DIR . '/storage/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0775, true);
        @file_put_contents($logDir . '/error.log',
            sprintf("[%s] FATAL: %s in %s:%d\n", date('c'), $err['message'], $err['file'], $err['line']),
            FILE_APPEND);
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Fatal server error.', 'data' => null]);
=======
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
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        }
    }
});

<<<<<<< HEAD
/* ── 6. Session ── */
Session::start();
=======
/* ── Session (secure cookies) ── */
Session::start();

/* ── Global DB time zone fix (set per connection in Db too) ── */
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
