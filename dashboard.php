<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_auth();

$pdo = db();

$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'aktif'), 0) AS aktif,
        COALESCE(SUM(status = 'cuti'), 0) AS cuti,
        COALESCE(SUM(status = 'lulus'), 0) AS lulus,
        COALESCE(SUM(status = 'nonaktif'), 0) AS nonaktif
     FROM students"
)->fetch();

$totalStudents = (int) ($stats['total'] ?? 0);
$activeStudents = (int) ($stats['aktif'] ?? 0);
$leaveStudents = (int) ($stats['cuti'] ?? 0);
$graduatedStudents = (int) ($stats['lulus'] ?? 0);

$programCounts = array_fill_keys(array_keys(program_options()), 0);
foreach ($pdo->query('SELECT program_studi, COUNT(*) AS total FROM students GROUP BY program_studi')->fetchAll() as $row) {
    $programCounts[(string) $row['program_studi']] = (int) $row['total'];
}
arsort($programCounts);

$recentStudents = $pdo->query(
    'SELECT * FROM students ORDER BY created_at DESC, id DESC LIMIT 5'
)->fetchAll();

$user = current_user() ?? [];
$userName = (string) ($user['name'] ?? 'Administrator');

$pageTitle = t('nav_dashboard');
$activeNav = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="hero-panel">
    <div class="hero-copy">
        <span class="hero-kicker"><?= icon('sparkles') ?> <?= e(t('dashboard_hero_tag')) ?></span>
        <h2><?= e(t('welcome_back', ['name' => $userName])) ?></h2>
        <p><?= e(t('dashboard_hero_desc')) ?></p>
        <div class="hero-actions">
            <a class="button button-primary" href="<?= e(url('students/create.php')) ?>">
                <?= icon('plus') ?>
                <span><?= e(t('add_student')) ?></span>
            </a>
            <a class="button button-ghost-light" href="<?= e(url('students/index.php')) ?>">
                <?= icon('users') ?>
                <span><?= e(t('manage_students')) ?></span>
            </a>
        </div>
    </div>
    <div class="hero-side">
        <div class="hero-date">
            <?= icon('calendar') ?>
            <span>
                <small><?= e(t('today')) ?></small>
                <strong><?= e(format_long_date(date('Y-m-d'))) ?></strong>
            </span>
        </div>
        <div class="hero-academic">
            <span class="hero-academic-icon"><?= icon('cap') ?></span>
            <span>
                <small><?= e(t('academic_year')) ?></small>
                <strong><?= e(t('app_tagline')) ?></strong>
            </span>
        </div>
    </div>
</section>

<section class="stats-grid" aria-label="<?= e(t('dashboard_hero_tag')) ?>">
    <article class="stat-card stat-blue">
        <span class="stat-icon"><?= icon('users') ?></span>
        <div class="stat-copy">
            <span><?= e(t('total_students')) ?></span>
            <strong><?= number_format($totalStudents, 0, ',', '.') ?></strong>
            <small><?= e(t('stat_total_hint')) ?></small>
        </div>
    </article>

    <article class="stat-card stat-green">
        <span class="stat-icon"><?= icon('check-circle') ?></span>
        <div class="stat-copy">
            <span><?= e(t('active_students')) ?></span>
            <strong><?= number_format($activeStudents, 0, ',', '.') ?></strong>
            <small><?= e(t('stat_active_hint')) ?></small>
        </div>
    </article>

    <article class="stat-card stat-amber">
        <span class="stat-icon"><?= icon('clock') ?></span>
        <div class="stat-copy">
            <span><?= e(t('on_leave_students')) ?></span>
            <strong><?= number_format($leaveStudents, 0, ',', '.') ?></strong>
            <small><?= e(t('stat_leave_hint')) ?></small>
        </div>
    </article>

    <article class="stat-card stat-violet">
        <span class="stat-icon"><?= icon('cap') ?></span>
        <div class="stat-copy">
            <span><?= e(t('graduated_students')) ?></span>
            <strong><?= number_format($graduatedStudents, 0, ',', '.') ?></strong>
            <small><?= e(t('stat_graduated_hint')) ?></small>
        </div>
    </article>
</section>

<section class="dashboard-grid">
    <div class="panel panel-recent">
        <div class="panel-head">
            <div>
                <h3><?= e(t('recent_students')) ?></h3>
                <p><?= e(t('recent_students_desc')) ?></p>
            </div>
            <a class="text-link" href="<?= e(url('students/index.php')) ?>">
                <?= e(t('view_all')) ?> <?= icon('arrow-right') ?>
            </a>
        </div>

        <?php if ($recentStudents === []): ?>
            <div class="empty-state compact">
                <span class="empty-icon"><?= icon('inbox') ?></span>
                <h4><?= e(t('no_students_yet')) ?></h4>
                <p><?= e(t('no_students_yet_desc')) ?></p>
                <a class="button button-primary button-sm" href="<?= e(url('students/create.php')) ?>"><?= icon('plus') ?> <?= e(t('add_student')) ?></a>
            </div>
        <?php else: ?>
            <div class="recent-list">
                <?php foreach ($recentStudents as $student): ?>
                    <a class="recent-row" href="<?= e(url('students/show.php?id=' . (int) $student['id'])) ?>">
                        <span class="avatar <?= e(avatar_class((string) $student['nama'])) ?>"><?= e(initials((string) $student['nama'])) ?></span>
                        <span class="recent-identity">
                            <strong><?= e($student['nama']) ?></strong>
                            <small><?= e($student['nim']) ?> · <?= e(program_label((string) $student['program_studi'])) ?></small>
                        </span>
                        <span class="badge <?= e(status_badge_class((string) $student['status'])) ?>"><?= e(status_label((string) $student['status'])) ?></span>
                        <span class="recent-arrow"><?= icon('chevron-right') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="panel panel-distribution">
        <div class="panel-head">
            <div>
                <h3><?= e(t('student_distribution')) ?></h3>
                <p><?= e(t('student_distribution_desc')) ?></p>
            </div>
            <span class="panel-total"><?= e(t('students_count', ['count' => $totalStudents])) ?></span>
        </div>

        <div class="distribution-list">
            <?php $barIndex = 0; ?>
            <?php foreach ($programCounts as $programCode => $count): ?>
                <?php
                $barIndex++;
                $percentage = $totalStudents > 0 ? round(($count / $totalStudents) * 100) : 0;
                ?>
                <div class="distribution-row">
                    <div class="distribution-label">
                        <span><?= e(program_label((string) $programCode)) ?></span>
                        <strong><?= (int) $count ?></strong>
                    </div>
                    <div class="distribution-track">
                        <span class="distribution-bar bar-<?= $barIndex ?>" style="width: <?= (int) $percentage ?>%"></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="distribution-legend">
            <span><?= icon('info') ?> <?= e(t('stat_total_hint')) ?></span>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
