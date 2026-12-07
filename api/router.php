<?php
/* Dev router for: php -S localhost:8000 api/router.php
   Routes everything to api/index.php unless it's a real file. */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
if ($path !== '/' && is_file(__DIR__ . '/../' . ltrim($path, '/'))) {
    return false; // serve static file
}
$_SERVER['REQUEST_URI'] = str_replace('/api', '', $_SERVER['REQUEST_URI'] ?? '/');
require __DIR__ . '/index.php';
