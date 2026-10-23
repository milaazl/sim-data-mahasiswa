<?php

declare(strict_types=1);

/**
 * Router sederhana untuk PHP built-in server.
 * Jalankan dari folder proyek:
 *   php -S localhost:8000 router.php
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = '/' . ltrim($uri, '/');

$blockedPrefixes = ['/config/', '/includes/', '/lang/', '/database/', '/.git/'];
foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with($uri, $prefix)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('403 Forbidden');
    }
}

if (preg_match('/\.(sql|md|lock|ini|log)$/i', $uri)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('403 Forbidden');
}

$file = __DIR__ . $uri;
if (is_file($file)) {
    return false;
}

if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) {
    require rtrim($file, '/') . '/index.php';
    return true;
}

return false;
