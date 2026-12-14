<?php
declare(strict_types=1);

final class Request
{
    private ?array $json = null;
    private bool $jsonParsed = false;

    public function method(): string
    {
        /* Method override: X-HTTP-Method-Override header or _method field (JSON or form). */
        $override = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null;
        if ($override !== null) return strtoupper((string)$override);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $body = $this->rawBody();
            if (str_contains($body, '_method=')) {
                if (str_starts_with(trim($body), '{')) {
                    $j = json_decode($body, true);
                    if (is_array($j) && isset($j['_method'])) return strtoupper((string)$j['_method']);
                } else {
                    parse_str($body, $f);
                    if (!empty($f['_method'])) return strtoupper((string)$f['_method']);
                }
            }
            if (!empty($_POST['_method'])) return strtoupper((string)$_POST['_method']);
        }
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function rawMethod(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function path(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        /* Strip /rp-huye-smartcard/api base prefix */
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($base !== '' && str_starts_with($uri, $base)) $uri = substr($uri, strlen($base));
        if (str_starts_with($uri, '/api') && PHP_SAPI === 'cli-server') $uri = substr($uri, 4);
        $uri = '/' . trim((string)$uri, '/');
        return $uri === '' ? '/' : $uri;
    }

    public function query(string $k, ?string $default = null): ?string
    {
        $v = $_GET[$k] ?? null;
        return $v === null ? $default : (is_string($v) ? trim($v) : $default);
    }

    public function int(string $k, ?int $default = null): ?int
    {
        $v = $this->query($k);
        return $v === null || $v === '' ? $default : (int)$v;
    }

    /** JSON body (parsed once). Multipart requests expose $_POST via form(). */
    public function json(): array
    {
        if ($this->jsonParsed) return $this->json ?? [];
        $this->jsonParsed = true;
        $raw = $this->rawBody();
        if ($raw === '' ) return $this->json = [];
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            /* Only a true JSON request may fail here; multipart handled by form() */
            if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
                throw new HttpError('Malformed JSON body.', 400);
            }
            return $this->json = [];
        }
        return $this->json = $data;
    }

    public function form(): array
    {
        return $_POST;
    }

    /** Combined body: JSON, or form fields (multipart), or query for GET. */
    public function body(): array
    {
        if ($this->rawMethod() === 'GET') return $_GET;
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($ct, 'application/json')) return $this->json();
        return array_merge($_POST, $this->json());
    }

    public function rawBody(): string
    {
        return file_get_contents('php://input') ?: '';
    }

    public function file(string $k): ?array
    {
        $f = $_FILES[$k] ?? null;
        if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
        return $f;
    }

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function userAgent(): string
    {
        return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    }

    public function header(string $k): ?string
    {
        $k = 'HTTP_' . strtoupper(str_replace('-', '_', $k));
        $v = $_SERVER[$k] ?? null;
        return $v === null ? null : (string)$v;
    }

    public function isMultipart(): bool
    {
        return str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data');
    }
}
