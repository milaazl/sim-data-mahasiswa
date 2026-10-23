<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';

require_auth();

$currentUser = current_user() ?? [];
$userName = (string) ($currentUser['name'] ?? $currentUser['username'] ?? 'Administrator');
$userRole = (string) ($currentUser['role'] ?? 'admin');
$pageTitle = $pageTitle ?? t('nav_dashboard');
$activeNav = $activeNav ?? 'dashboard';
$flashMessages = get_flashes();
$currentUri = current_request_uri();
$lang = current_lang();
$flashIcons = [
    'success' => 'check-circle',
    'error' => 'alert-circle',
    'warning' => 'alert-circle',
    'info' => 'info',
];
?>
<!DOCTYPE html>
<html lang="<?= $lang === 'id' ? 'id' : 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1220">
    <meta name="description" content="<?= e(t('app_description')) ?>">
    <title><?= e($pageTitle) ?> · <?= e(t('app_name')) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="app-body">
<div class="app-shell">
    <div class="sidebar-overlay" data-sidebar-close></div>

    <aside class="sidebar" id="app-sidebar" aria-label="<?= e(t('nav_main')) ?>">
        <a class="brand" href="<?= e(url('dashboard.php')) ?>">
            <span class="brand-mark"><?= icon('cap') ?></span>
            <span class="brand-copy">
                <strong><?= e(t('app_name')) ?></strong>
                <small><?= e(t('app_tagline')) ?></small>
            </span>
        </a>

        <nav class="sidebar-nav">
            <p class="nav-label"><?= e(t('nav_main')) ?></p>

            <a class="nav-link<?= $activeNav === 'dashboard' ? ' is-active' : '' ?>" href="<?= e(url('dashboard.php')) ?>"<?= $activeNav === 'dashboard' ? ' aria-current="page"' : '' ?>>
                <?= icon('dashboard') ?>
                <span><?= e(t('nav_dashboard')) ?></span>
            </a>

            <a class="nav-link<?= in_array($activeNav, ['students', 'edit', 'detail'], true) ? ' is-active' : '' ?>" href="<?= e(url('students/index.php')) ?>"<?= in_array($activeNav, ['students', 'edit', 'detail'], true) ? ' aria-current="page"' : '' ?>>
                <?= icon('users') ?>
                <span><?= e(t('nav_students')) ?></span>
            </a>

            <a class="nav-link<?= $activeNav === 'create' ? ' is-active' : '' ?>" href="<?= e(url('students/create.php')) ?>"<?= $activeNav === 'create' ? ' aria-current="page"' : '' ?>>
                <?= icon('plus') ?>
                <span><?= e(t('nav_add')) ?></span>
            </a>
        </nav>

        <div class="sidebar-note">
            <span class="sidebar-note-icon"><?= icon('shield') ?></span>
            <div>
                <strong><?= e(t('feature_secure_title')) ?></strong>
                <p><?= e(t('login_note')) ?></p>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <span class="avatar avatar-sm <?= e(avatar_class($userName)) ?>"><?= e(initials($userName)) ?></span>
                <span class="sidebar-user-copy">
                    <strong><?= e($userName) ?></strong>
                    <small><?= e(t('role_admin')) ?></small>
                </span>
            </div>
            <form method="post" action="<?= e(url('logout.php')) ?>" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="logout-button">
                    <?= icon('logout') ?>
                    <span><?= e(t('logout')) ?></span>
                </button>
            </form>
        </div>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="icon-button menu-toggle" data-sidebar-toggle aria-label="<?= e(t('menu')) ?>" aria-controls="app-sidebar" aria-expanded="false">
                    <?= icon('menu') ?>
                </button>
                <div class="topbar-heading">
                    <span class="topbar-eyebrow"><?= e(t('app_name')) ?></span>
                    <h1><?= e($pageTitle) ?></h1>
                </div>
            </div>

            <div class="topbar-actions">
                <div class="language-switch" aria-label="<?= e(t('language')) ?>">
                    <?= icon('globe', 'language-icon') ?>
                    <a href="<?= e(url('set_language.php?lang=id&next=' . rawurlencode($currentUri))) ?>" class="<?= $lang === 'id' ? 'is-active' : '' ?>" data-lang="id" lang="id" title="<?= e(t('indonesian')) ?>">ID</a>
                    <a href="<?= e(url('set_language.php?lang=en&next=' . rawurlencode($currentUri))) ?>" class="<?= $lang === 'en' ? 'is-active' : '' ?>" data-lang="en" lang="en" title="<?= e(t('english')) ?>">EN</a>
                </div>

                <div class="topbar-user" title="<?= e($userName) ?>">
                    <span class="avatar avatar-sm <?= e(avatar_class($userName)) ?>"><?= e(initials($userName)) ?></span>
                    <span class="topbar-user-copy">
                        <strong><?= e($userName) ?></strong>
                        <small><?= e(t('role_admin')) ?></small>
                    </span>
                </div>
            </div>
        </header>

        <main class="page-content">
            <?php foreach ($flashMessages as $flash): ?>
                <?php $flashType = (string) ($flash['type'] ?? 'info'); ?>
                <div class="alert alert-<?= e($flashType) ?>" role="status" data-flash>
                    <?= icon($flashIcons[$flashType] ?? 'info') ?>
                    <span><?= e((string) ($flash['message'] ?? '')) ?></span>
                    <button type="button" class="alert-close" data-flash-close aria-label="<?= e(t('close')) ?>"><?= icon('close') ?></button>
                </div>
            <?php endforeach; ?>
