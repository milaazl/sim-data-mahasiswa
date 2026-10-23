<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (!is_post()) {
    redirect(is_logged_in() ? url('dashboard.php') : url('login.php'));
}

if (!verify_csrf()) {
    flash('error', t('error_csrf'));
    redirect(is_logged_in() ? url('dashboard.php') : url('login.php'));
}

unset($_SESSION['user'], $_SESSION['last_activity'], $_SESSION['login_redirect'], $_SESSION['csrf_token']);
session_regenerate_id(true);

flash('success', t('logout_success'));
redirect(url('login.php'));
