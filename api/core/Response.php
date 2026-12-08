<?php
declare(strict_types=1);

final class Response
{
    private static function sendHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: same-origin');
        header('Cache-Control: no-store');
        header('Content-Type: application/json; charset=utf-8');
        $allow = Env::get('CORS_ALLOWLIST');
        if ($allow && Env::get('APP_ENV') !== 'production') {
            $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
            foreach (explode(',', $allow) as $o) {
                if (trim($o) === $origin) { header('Access-Control-Allow-Origin: ' . $origin); break; }
            }
        }
    }

    public static function json(mixed $data, int $status = 200, array $meta = [], array $errors = [], string $message = ''): never
    {
        self::sendHeaders();
        http_response_code($status);
        $payload = [
            'status'  => $status < 400 ? 'success' : 'error',
            'message' => $message !== '' ? $message : ($status < 400 ? 'OK' : 'Error'),
            'data'    => $data,
        ];
        if ($meta) $payload['meta'] = $meta;
        if ($errors) $payload['errors'] = $errors;
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function ok(mixed $data, string $message = 'OK', array $meta = []): never
    {
        self::json($data, 200, $meta, [], $message);
    }

    public static function created(mixed $data, string $message = 'Created'): never
    {
        self::json($data, 201, [], [], $message);
    }

    public static function noContent(): never
    {
        self::sendHeaders();
        http_response_code(204);
        exit;
    }

    public static function error(string $message, int $status = 400, array $errors = []): never
    {
<<<<<<< HEAD
        self::json(null, $status, [], $errors, $message);
=======
        self::json(null, $status, $errors, $message);
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
    }

    /** CSV stream (UTF-8 BOM, formula-injection safe). */
    public static function csv(string $filename, array $headerRow, iterable $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM for Excel
        fputcsv($out, $headerRow);
        foreach ($rows as $row) {
            fputcsv($out, array_map(static function ($c) {
                $c = (string)$c;
                if ($c !== '' && in_array($c[0], ['=', '+', '-', '@'], true)) $c = "'" . $c;
                return $c;
            }, $row));
        }
        fclose($out);
        exit;
    }

    public static function notFound(string $m = 'Resource not found.'): never
    {
        self::error($m, 404);
    }

    public static function forbidden(string $m = 'You do not have permission to perform this action.'): never
    {
        self::error($m, 403);
    }

    public static function unauthorized(string $m = 'Authentication required.'): never
    {
        self::error($m, 401);
    }
}
