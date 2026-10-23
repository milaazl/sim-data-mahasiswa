<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Fungsi utilitas aplikasi
|--------------------------------------------------------------------------
*/

/**
 * Escape output agar aman dari XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Bahasa antarmuka aktif (disimpan di session).
 */
function current_lang(): string
{
    $lang = $_SESSION['lang'] ?? 'id';

    return in_array($lang, ['id', 'en'], true) ? $lang : 'id';
}

/**
 * Memuat kamus bahasa sesuai session.
 */
function translations(): array
{
    static $cache = [];

    $lang = current_lang();
    if (!isset($cache[$lang])) {
        $file = dirname(__DIR__) . '/lang/' . $lang . '.php';
        $cache[$lang] = is_file($file) ? require $file : [];
    }

    return $cache[$lang];
}

/**
 * Menerjemahkan key kamus. Placeholder ditulis dengan format :nama.
 */
function t(string $key, array $replace = []): string
{
    $dictionary = translations();
    $text = $dictionary[$key] ?? $key;

    foreach ($replace as $search => $value) {
        $text = str_replace(':' . $search, (string) $value, $text);
    }

    return $text;
}

/**
 * URL internal aplikasi.
 */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect lalu hentikan eksekusi.
 */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Menyimpan pesan flash ke session.
 */
function flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type' => in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info',
        'message' => $message,
    ];
}

/**
 * Mengambil sekaligus menghapus seluruh pesan flash.
 */
function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);

    return is_array($messages) ? $messages : [];
}

/**
 * Token CSRF per session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && $token !== ''
        && hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $token);
}

/**
 * Memastikan tujuan redirect hanya berupa path internal.
 */
function safe_next(?string $path): bool
{
    if ($path === null || $path === '') {
        return false;
    }

    if (str_contains($path, "\r") || str_contains($path, "\n") || str_contains($path, '\\')) {
        return false;
    }

    return str_starts_with($path, '/') && !str_starts_with($path, '//');
}

function current_request_uri(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? url('dashboard.php');

    return is_string($uri) && $uri !== '' ? $uri : url('dashboard.php');
}

/**
 * Membersihkan teks input: hilangkan tag HTML dan karakter kontrol.
 */
function sanitize_text(?string $value): string
{
    $value = trim((string) $value);
    $value = strip_tags($value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';

    return trim($value);
}

function sanitize_email(?string $value): string
{
    $value = trim((string) $value);
    $value = str_replace(["\r", "\n"], '', $value);

    return strtolower((string) filter_var($value, FILTER_SANITIZE_EMAIL));
}

function sanitize_phone(?string $value): string
{
    $value = trim((string) $value);
    $value = preg_replace('/[^0-9+\s\-()]/', '', $value) ?? '';
    $value = preg_replace('/\s+/', ' ', $value) ?? '';

    return trim($value);
}

/**
 * Daftar pilihan yang dipakai form dan validasi.
 */
function gender_options(): array
{
    return [
        'L' => 'male',
        'P' => 'female',
    ];
}

function program_options(): array
{
    return [
        'TI' => 'program_ti',
        'SI' => 'program_si',
        'MI' => 'program_mi',
        'TK' => 'program_tk',
        'AK' => 'program_ak',
    ];
}

function status_options(): array
{
    return [
        'aktif' => 'status_aktif',
        'cuti' => 'status_cuti',
        'lulus' => 'status_lulus',
        'nonaktif' => 'status_nonaktif',
    ];
}

function program_label(string $code): string
{
    $options = program_options();

    return isset($options[$code]) ? t($options[$code]) : $code;
}

function status_label(string $code): string
{
    $options = status_options();

    return isset($options[$code]) ? t($options[$code]) : $code;
}

function gender_label(string $code): string
{
    $options = gender_options();
    $key = $options[$code] ?? null;

    return $key !== null ? t($key) : $code;
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'aktif' => 'badge-success',
        'cuti' => 'badge-warning',
        'lulus' => 'badge-info',
        'nonaktif' => 'badge-neutral',
        default => 'badge-neutral',
    };
}

/**
 * Inisial untuk avatar.
 */
function initials(string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return '?';
    }

    $parts = preg_split('/\s+/u', $name) ?: [];
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';

    return mb_strtoupper($first . $last);
}

function avatar_class(string $seed): string
{
    return 'avatar-' . (abs((int) crc32($seed)) % 6 + 1);
}

/**
 * Format tanggal ringkas: 23 Okt 2026 / Oct 23, 2026.
 */
function format_date(?string $date): string
{
    if ($date === null || $date === '' || $date === '0000-00-00') {
        return '—';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '—';
    }

    if (current_lang() === 'id') {
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }

    return date('M j, Y', $timestamp);
}

/**
 * Format tanggal lengkap: Jumat, 23 Oktober 2026 / Friday, October 23, 2026.
 */
function format_long_date(?string $date): string
{
    if ($date === null || $date === '' || $date === '0000-00-00') {
        return '—';
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '—';
    }

    if (current_lang() === 'id') {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $days[(int) date('w', $timestamp)]
            . ', ' . date('j', $timestamp)
            . ' ' . $months[(int) date('n', $timestamp)]
            . ' ' . date('Y', $timestamp);
    }

    return date('l, F j, Y', $timestamp);
}

function format_datetime(?string $datetime): string
{
    if ($datetime === null || $datetime === '') {
        return '—';
    }

    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return '—';
    }

    return format_date(date('Y-m-d', $timestamp)) . ', ' . date('H:i', $timestamp);
}

function selected(mixed $value, mixed $current): string
{
    return (string) $value === (string) $current ? ' selected' : '';
}

/**
 * Ikon SVG inline (gaya Heroicons/Lucide, tanpa dependensi eksternal).
 */
function icon(string $name, string $class = ''): string
{
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'trash' => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M10 11v6M14 11v6"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14.5 14.5 0 0 1 0 18 14.5 14.5 0 0 1 0-18Z"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'arrow-left' => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'arrow-right' => '<path d="m12 5 7 7-7 7"/><path d="M5 12h14"/>',
        'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'check-circle' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>',
        'alert-circle' => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.73a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/>',
        'map-pin' => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'id-card' => '<rect x="2" y="4" width="20" height="16" rx="2"/><circle cx="8" cy="10" r="2"/><path d="M6 15a2 2 0 0 1 4 0"/><path d="M14 9h4M14 13h4"/>',
        'cap' => '<path d="m22 10-10-5L2 10l10 5 10-5Z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
        'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5"/><path d="M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/>',
        'save' => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
        'inbox' => '<path d="M4 4h16l2 10v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4L4 4Z"/><path d="M2 14h6l2 2h4l2-2h6"/>',
        'sparkles' => '<path d="m12 3-1.2 3.3L7.5 7.5l3.3 1.2L12 12l1.2-3.3 3.3-1.2-3.3-1.2L12 3Z"/><path d="m19 14-.8 2.2L16 17l2.2.8L19 20l.8-2.2L22 17l-2.2-.8L19 14Z"/><path d="m5 14-.8 2.2L2 17l2.2.8L5 20l.8-2.2L8 17l-2.2-.8L5 14Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'filter' => '<path d="M4 5h16l-6 7v6l-4 2v-8L4 5Z"/>',
    ];

    $inner = $icons[$name] ?? $icons['info'];

    return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}
