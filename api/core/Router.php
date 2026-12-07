<?php
declare(strict_types=1);

final class Router
{
    /** @var array<string, array<string, callable>> method → [pattern → handler] */
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler): void
    {
        $this->routes[strtoupper($method)][$pattern] = $handler;
    }
    public function get(string $p, callable $h): void    { $this->add('GET', $p, $h); }
    public function post(string $p, callable $h): void   { $this->add('POST', $p, $h); }
    public function put(string $p, callable $h): void     { $this->add('PUT', $p, $h); }
    public function patch(string $p, callable $h): void   { $this->add('PATCH', $p, $h); }
    public function delete(string $p, callable $h): void  { $this->add('DELETE', $p, $h); }

    public function dispatch(Request $req): void
    {
        $method = $req->method();
        $path = $req->path();

        /* CORS preflight */
        if ($req->rawMethod() === 'OPTIONS') {
            header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token, X-HTTP-Method-Override');
            http_response_code(204);
            exit;
        }

        $allowed = [];
        foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $m) {
            foreach ($this->routes[$m] ?? [] as $pattern => $handler) {
                $params = self::match($pattern, $path);
                if ($params !== null) {
                    if ($m === $method) {
                        ($handler)($req, ...array_values($params));
                        return;
                    }
                    $allowed[$m] = true;
                }
            }
        }
        if ($allowed) {
            header('Allow: ' . implode(', ', array_keys($allowed)));
            Response::error('Method not allowed.', 405);
        }
        Response::notFound();
    }

    /** @return array<string,string>|null */
    private static function match(string $pattern, string $path): ?array
    {
        $pattern = '/' . trim($pattern, '/');
        $path = '/' . trim($path, '/');
        if ($pattern === $path) return [];

        $pParts = explode('/', $pattern);
        $uParts = explode('/', $path);
        if (count($pParts) !== count($uParts)) return null;
        $params = [];
        foreach ($pParts as $i => $seg) {
            if (preg_match('/^\{(\w+)\}$/', $seg, $m)) {
                if ($uParts[$i] === '') return null;
                $params[$m[1]] = urldecode($uParts[$i]);
            } elseif ($seg !== $uParts[$i]) {
                return null;
            }
        }
        return $params;
    }
}
