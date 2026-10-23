<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$lang = (string) ($_GET['lang'] ?? '');
if (in_array($lang, ['id', 'en'], true)) {
    $_SESSION['lang'] = $lang;
}

$next = isset($_GET['next']) ? (string) $_GET['next'] : '';
if (!safe_next($next)) {
    $next = url('dashboard.php');
}

redirect($next);
