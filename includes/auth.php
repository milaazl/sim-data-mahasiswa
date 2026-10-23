<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

/**
 * Proteksi halaman: pengguna wajib login dan session tidak boleh kedaluwarsa.
 */
function require_auth(): void
{
    if (!is_logged_in()) {
        $_SESSION['login_redirect'] = current_request_uri();
        flash('warning', t('login_required'));
        redirect(url('login.php'));
    }

    $lastActivity = (int) ($_SESSION['last_activity'] ?? time());
    if (time() - $lastActivity > SESSION_TIMEOUT) {
        unset($_SESSION['user'], $_SESSION['last_activity']);
        session_regenerate_id(true);
        flash('warning', t('session_expired'));
        redirect(url('login.php'));
    }

    $_SESSION['last_activity'] = time();
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect(url('dashboard.php'));
    }
}
