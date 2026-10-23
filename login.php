<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_guest();

$errors = [];
$username = '';
$flashes = get_flashes();
$lang = current_lang();
$currentUri = current_request_uri();

if (is_post()) {
    $username = sanitize_text($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf()) {
        $errors['general'] = t('error_csrf');
    } elseif ($username === '') {
        $errors['username'] = t('error_username_required');
    } elseif ($password === '') {
        $errors['password'] = t('error_password_required');
    } else {
        try {
            $pdo = db();
            $statement = $pdo->prepare(
                'SELECT id, username, password_hash, full_name, role, is_active
                 FROM users
                 WHERE username = :username
                 LIMIT 1'
            );
            $statement->execute([':username' => $username]);
            $user = $statement->fetch();

            $passwordHash = $user['password_hash'] ?? '$2y$10$BbqKY7QkAiVxdtDyLnfIOeaI8lcaceNZD02OOjJxFYzI7kDjQcpLa';
            $passwordValid = password_verify($password, $passwordHash);

            if (!$user || !$passwordValid || (int) $user['is_active'] !== 1) {
                $errors['general'] = t('login_failed');
            } else {
                $update = $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
                $update->execute([':id' => (int) $user['id']]);

                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $user['id'],
                    'username' => (string) $user['username'],
                    'name' => (string) $user['full_name'],
                    'role' => (string) $user['role'],
                ];
                $_SESSION['last_activity'] = time();
                unset($_SESSION['csrf_token']);

                $next = (string) ($_SESSION['login_redirect'] ?? '');
                unset($_SESSION['login_redirect']);

                flash('success', t('login_success', ['name' => (string) $user['full_name']]));

                if (safe_next($next) && !str_contains($next, 'login.php')) {
                    redirect($next);
                }

                redirect(url('dashboard.php'));
            }
        } catch (Throwable $exception) {
            error_log('Login failed: ' . $exception->getMessage());
            $errors['general'] = t('error_database');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang === 'id' ? 'id' : 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1220">
    <meta name="description" content="<?= e(t('app_description')) ?>">
    <title><?= e(t('login_title')) ?> · <?= e(t('app_name')) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(url('assets/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="auth-body">
<main class="auth-shell">
    <section class="auth-visual">
        <div class="auth-orb auth-orb-one"></div>
        <div class="auth-orb auth-orb-two"></div>
        <div class="auth-grid-lines"></div>

        <a class="auth-brand" href="<?= e(url('login.php')) ?>">
            <span class="brand-mark brand-mark-light"><?= icon('cap') ?></span>
            <span class="brand-copy">
                <strong><?= e(t('app_name')) ?></strong>
                <small><?= e(t('app_tagline')) ?></small>
            </span>
        </a>

        <div class="auth-visual-content">
            <span class="auth-kicker"><?= icon('sparkles') ?> <?= e(t('dashboard_hero_tag')) ?></span>
            <h1><?= e(t('login_visual_title')) ?></h1>
            <p><?= e(t('login_visual_desc')) ?></p>

            <ul class="auth-features">
                <li>
                    <span class="auth-feature-icon"><?= icon('shield') ?></span>
                    <span>
                        <strong><?= e(t('feature_secure_title')) ?></strong>
                        <small><?= e(t('feature_secure_desc')) ?></small>
                    </span>
                </li>
                <li>
                    <span class="auth-feature-icon"><?= icon('database') ?></span>
                    <span>
                        <strong><?= e(t('feature_crud_title')) ?></strong>
                        <small><?= e(t('feature_crud_desc')) ?></small>
                    </span>
                </li>
                <li>
                    <span class="auth-feature-icon"><?= icon('globe') ?></span>
                    <span>
                        <strong><?= e(t('feature_language_title')) ?></strong>
                        <small><?= e(t('feature_language_desc')) ?></small>
                    </span>
                </li>
            </ul>
        </div>

        <div class="auth-visual-footer">
            <span><?= e(t('academic_year')) ?></span>
            <span class="auth-status"><i></i> <?= e(t('footer_text')) ?></span>
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-panel-top">
            <div class="language-switch language-switch-light" aria-label="<?= e(t('language')) ?>">
                <?= icon('globe', 'language-icon') ?>
                <a href="<?= e(url('set_language.php?lang=id&next=' . rawurlencode($currentUri))) ?>" class="<?= $lang === 'id' ? 'is-active' : '' ?>" data-lang="id" lang="id">ID</a>
                <a href="<?= e(url('set_language.php?lang=en&next=' . rawurlencode($currentUri))) ?>" class="<?= $lang === 'en' ? 'is-active' : '' ?>" data-lang="en" lang="en">EN</a>
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-card-heading">
                <span class="auth-card-icon"><?= icon('cap') ?></span>
                <div>
                    <span class="auth-card-eyebrow"><?= e(t('app_name')) ?></span>
                    <h2><?= e(t('login_title')) ?></h2>
                    <p><?= e(t('login_subtitle')) ?></p>
                </div>
            </div>

            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e((string) $flash['type']) ?>" role="status">
                    <?= icon('info') ?>
                    <span><?= e((string) $flash['message']) ?></span>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <?= icon('alert-circle') ?>
                    <span>
                        <?php if (isset($errors['general'])): ?>
                            <?= e($errors['general']) ?>
                        <?php else: ?>
                            <?= e(t('error_general')) ?>
                        <?php endif; ?>
                    </span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('login.php')) ?>" class="auth-form" novalidate>
                <?= csrf_field() ?>

                <div class="field">
                    <label for="username"><?= e(t('username')) ?></label>
                    <div class="input-shell<?= isset($errors['username']) ? ' has-error' : '' ?>">
                        <?= icon('user') ?>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?= e($username) ?>"
                            placeholder="<?= e(t('username_placeholder')) ?>"
                            autocomplete="username"
                            maxlength="50"
                            required
                            autofocus
                        >
                    </div>
                    <?php if (isset($errors['username'])): ?>
                        <p class="field-error"><?= e($errors['username']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="password"><?= e(t('password')) ?></label>
                    <div class="input-shell<?= isset($errors['password']) ? ' has-error' : '' ?>">
                        <?= icon('shield') ?>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="<?= e(t('password_placeholder')) ?>"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="input-action" data-password-toggle aria-label="<?= e(t('password')) ?>">
                            <?= icon('eye') ?>
                        </button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <p class="field-error"><?= e($errors['password']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit" class="button button-primary button-block button-lg">
                    <?= icon('arrow-right') ?>
                    <span><?= e(t('login')) ?></span>
                </button>
            </form>

            <div class="demo-box">
                <div class="demo-box-title"><?= icon('sparkles') ?> <?= e(t('demo_title')) ?></div>
                <p><?= e(t('demo_hint')) ?></p>
                <div class="demo-credentials">
                    <span><small><?= e(t('demo_username')) ?></small><code>admin</code></span>
                    <span><small><?= e(t('demo_password')) ?></small><code>Admin123!</code></span>
                </div>
            </div>

            <p class="auth-security-note"><?= icon('shield') ?> <?= e(t('login_note')) ?></p>
        </div>

        <p class="auth-copyright"><?= e(t('copyright', ['year' => date('Y')])) ?></p>
    </section>
</main>

<script src="<?= e(url('assets/js/app.js')) ?>" defer></script>
</body>
</html>
