<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Konfigurasi aplikasi
|--------------------------------------------------------------------------
| Semua pengaturan utama aplikasi berada di file ini. Nilai database dapat
| diubah langsung atau melalui environment variable (opsional).
*/

define('APP_NAME', 'SIAKAD Mini');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOL));

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'sim_mahasiswa');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

define('SESSION_TIMEOUT', 1800); // 30 menit

date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

/*
|--------------------------------------------------------------------------
| Base URL otomatis
|--------------------------------------------------------------------------
| Aplikasi dapat berjalan di root domain, sub-folder XAMPP, maupun melalui
| PHP built-in server tanpa perlu mengubah konfigurasi.
*/
$appRoot = str_replace('\\', '/', dirname(__DIR__));
$documentRoot = isset($_SERVER['DOCUMENT_ROOT'])
    ? str_replace('\\', '/', (string) (realpath($_SERVER['DOCUMENT_ROOT']) ?: $_SERVER['DOCUMENT_ROOT']))
    : '';

$basePath = '';
if ($documentRoot !== '' && strncasecmp($appRoot, $documentRoot, strlen($documentRoot)) === 0) {
    $basePath = substr($appRoot, strlen($documentRoot));
}

$basePath = '/' . trim($basePath, '/');
define('BASE_URL', $basePath === '/' ? '' : $basePath);

/*
|--------------------------------------------------------------------------
| Pengaturan session
|--------------------------------------------------------------------------
*/
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    session_name('SIAKADMHSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| Header keamanan dasar
|--------------------------------------------------------------------------
*/
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

require_once __DIR__ . '/../includes/functions.php';
