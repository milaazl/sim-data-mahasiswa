<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

require_auth();

$pdo = db();
$studentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$studentId = $studentId !== false ? (int) $studentId : 0;

if ($studentId < 1) {
    require __DIR__ . '/../includes/student_not_found.php';
    exit;
}

$student = find_student($pdo, $studentId);
if ($student === null) {
    require __DIR__ . '/../includes/student_not_found.php';
    exit;
}

$pageTitle = t('student_detail');
$activeNav = 'detail';
require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro page-intro-compact">
    <a class="back-link" href="<?= e(url('students/index.php')) ?>"><?= icon('arrow-left') ?> <?= e(t('back_to_list')) ?></a>
    <div class="page-actions">
        <a class="button button-secondary" href="<?= e(url('students/edit.php?id=' . $studentId)) ?>"><?= icon('edit') ?> <?= e(t('edit')) ?></a>
        <form method="post" action="<?= e(url('students/delete.php')) ?>" class="inline-form" data-confirm="<?= e(t('confirm_delete_message', ['name' => (string) $student['nama']])) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $studentId ?>">
            <button type="submit" class="button button-danger-ghost"><?= icon('trash') ?> <?= e(t('delete')) ?></button>
        </form>
    </div>
</section>

<section class="profile-card">
    <div class="profile-main">
        <span class="avatar avatar-xl <?= e(avatar_class((string) $student['nama'])) ?>"><?= e(initials((string) $student['nama'])) ?></span>
        <div class="profile-copy">
            <span class="profile-eyebrow"><?= e(t('student_profile')) ?></span>
            <h2><?= e($student['nama']) ?></h2>
            <div class="profile-meta">
                <span class="meta-chip"><?= icon('id-card') ?> <?= e($student['nim']) ?></span>
                <span class="meta-chip"><?= icon('cap') ?> <?= e(program_label((string) $student['program_studi'])) ?></span>
                <span class="badge <?= e(status_badge_class((string) $student['status'])) ?>"><?= e(status_label((string) $student['status'])) ?></span>
            </div>
        </div>
    </div>
    <div class="profile-contact">
        <a href="mailto:<?= e($student['email']) ?>"><?= icon('mail') ?> <span><?= e($student['email']) ?></span></a>
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $student['no_hp'])) ?>"><?= icon('phone') ?> <span><?= e($student['no_hp']) ?></span></a>
        <span class="profile-address"><?= icon('map-pin') ?> <span><?= e($student['alamat']) ?></span></span>
    </div>
</section>

<section class="detail-grid">
    <article class="info-card">
        <div class="info-card-head">
            <span class="form-section-icon"><?= icon('user') ?></span>
            <div>
                <h3><?= e(t('personal_info')) ?></h3>
                <p><?= e(t('section_identity_desc')) ?></p>
            </div>
        </div>
        <dl class="info-list">
            <div><dt><?= e(t('full_name')) ?></dt><dd><?= e($student['nama']) ?></dd></div>
            <div><dt><?= e(t('nim')) ?></dt><dd><?= e($student['nim']) ?></dd></div>
            <div><dt><?= e(t('gender')) ?></dt><dd><?= e(gender_label((string) $student['jenis_kelamin'])) ?></dd></div>
            <div><dt><?= e(t('birth_date')) ?></dt><dd><?= e(format_long_date((string) $student['tanggal_lahir'])) ?></dd></div>
        </dl>
    </article>

    <article class="info-card">
        <div class="info-card-head">
            <span class="form-section-icon form-section-icon-violet"><?= icon('cap') ?></span>
            <div>
                <h3><?= e(t('academic_info')) ?></h3>
                <p><?= e(t('section_academic_desc')) ?></p>
            </div>
        </div>
        <dl class="info-list">
            <div><dt><?= e(t('program')) ?></dt><dd><?= e(program_label((string) $student['program_studi'])) ?></dd></div>
            <div><dt><?= e(t('status')) ?></dt><dd><span class="badge <?= e(status_badge_class((string) $student['status'])) ?>"><?= e(status_label((string) $student['status'])) ?></span></dd></div>
            <div><dt><?= e(t('registered_at')) ?></dt><dd><?= e(format_date((string) $student['created_at'])) ?></dd></div>
            <div><dt><?= e(t('last_update')) ?></dt><dd><?= e(format_datetime((string) $student['updated_at'])) ?></dd></div>
        </dl>
    </article>

    <article class="info-card info-card-wide">
        <div class="info-card-head">
            <span class="form-section-icon form-section-icon-green"><?= icon('mail') ?></span>
            <div>
                <h3><?= e(t('contact_info')) ?></h3>
                <p><?= e(t('section_contact_desc')) ?></p>
            </div>
        </div>
        <dl class="info-list info-list-inline">
            <div><dt><?= e(t('email')) ?></dt><dd><a href="mailto:<?= e($student['email']) ?>"><?= e($student['email']) ?></a></dd></div>
            <div><dt><?= e(t('phone')) ?></dt><dd><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', (string) $student['no_hp'])) ?>"><?= e($student['no_hp']) ?></a></dd></div>
            <div class="info-address"><dt><?= e(t('address')) ?></dt><dd><?= e($student['alamat']) ?></dd></div>
        </dl>
    </article>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
