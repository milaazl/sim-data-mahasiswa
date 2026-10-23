<?php

declare(strict_types=1);

$pageTitle = t('student_not_found');
$activeNav = 'students';
http_response_code(404);
require __DIR__ . '/header.php';
?>

<section class="panel not-found-panel">
    <span class="empty-icon"><?= icon('search') ?></span>
    <span class="not-found-code">404</span>
    <h2><?= e(t('student_not_found')) ?></h2>
    <p><?= e(t('student_not_found_desc')) ?></p>
    <div class="not-found-actions">
        <a class="button button-primary" href="<?= e(url('students/index.php')) ?>"><?= icon('arrow-left') ?> <?= e(t('back_to_list')) ?></a>
        <a class="button button-ghost" href="<?= e(url('dashboard.php')) ?>"><?= e(t('go_dashboard')) ?></a>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
