<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_auth();

$pdo = db();

$q = sanitize_text($_GET['q'] ?? '');
$status = strtolower(sanitize_text($_GET['status'] ?? ''));
$program = strtoupper(sanitize_text($_GET['prodi'] ?? ''));

if (!array_key_exists($status, status_options())) {
    $status = '';
}
if (!array_key_exists($program, program_options())) {
    $program = '';
}

$page = (int) (filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1);
$page = max(1, $page);
$perPage = 8;

$where = [];
$params = [];

if ($q !== '') {
    $escapedQuery = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
    $searchTerm = '%' . $escapedQuery . '%';
    $where[] = '(nim LIKE :q_nim OR nama LIKE :q_nama OR email LIKE :q_email OR no_hp LIKE :q_phone)';
    $params[':q_nim'] = $searchTerm;
    $params[':q_nama'] = $searchTerm;
    $params[':q_email'] = $searchTerm;
    $params[':q_phone'] = $searchTerm;
}

if ($status !== '') {
    $where[] = 'status = :status';
    $params[':status'] = $status;
}

if ($program !== '') {
    $where[] = 'program_studi = :program';
    $params[':program'] = $program;
}

$whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);

$countStatement = $pdo->prepare('SELECT COUNT(*) FROM students' . $whereSql);
$countStatement->execute($params);
$total = (int) $countStatement->fetchColumn();

$pages = max(1, (int) ceil($total / $perPage));
if ($page > $pages) {
    $page = $pages;
}
$offset = ($page - 1) * $perPage;

$listStatement = $pdo->prepare(
    'SELECT * FROM students' . $whereSql . ' ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset'
);
foreach ($params as $key => $value) {
    $listStatement->bindValue($key, $value, PDO::PARAM_STR);
}
$listStatement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStatement->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStatement->execute();
$students = $listStatement->fetchAll();

$from = $total > 0 ? $offset + 1 : 0;
$to = min($offset + $perPage, $total);
$hasFilters = $q !== '' || $status !== '' || $program !== '';

$pageUrl = static function (int $targetPage) use ($q, $status, $program): string {
    $query = [];
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ($status !== '') {
        $query['status'] = $status;
    }
    if ($program !== '') {
        $query['prodi'] = $program;
    }
    if ($targetPage > 1) {
        $query['page'] = $targetPage;
    }

    return url('students/index.php') . ($query === [] ? '' : '?' . http_build_query($query));
};

$pageTitle = t('students_title');
$activeNav = 'students';
require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro">
    <div>
        <p><?= e(t('students_subtitle')) ?></p>
    </div>
    <a class="button button-primary" href="<?= e(url('students/create.php')) ?>">
        <?= icon('plus') ?>
        <span><?= e(t('add_new_student')) ?></span>
    </a>
</section>

<section class="filter-card">
    <form method="get" action="<?= e(url('students/index.php')) ?>" class="filter-form" role="search">
        <div class="filter-search">
            <label for="q" class="sr-only"><?= e(t('search_placeholder')) ?></label>
            <div class="input-shell">
                <?= icon('search') ?>
                <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_placeholder')) ?>" maxlength="100">
            </div>
        </div>

        <div class="filter-select">
            <label for="status" class="sr-only"><?= e(t('status')) ?></label>
            <select id="status" name="status">
                <option value=""><?= e(t('all_statuses')) ?></option>
                <?php foreach (status_options() as $value => $labelKey): ?>
                    <option value="<?= e($value) ?>"<?= selected($value, $status) ?>><?= e(t($labelKey)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-select">
            <label for="prodi" class="sr-only"><?= e(t('program')) ?></label>
            <select id="prodi" name="prodi">
                <option value=""><?= e(t('all_programs')) ?></option>
                <?php foreach (program_options() as $value => $labelKey): ?>
                    <option value="<?= e($value) ?>"<?= selected($value, $program) ?>><?= e(t($labelKey)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="button button-secondary"><?= icon('filter') ?> <?= e(t('filter')) ?></button>
            <?php if ($hasFilters): ?>
                <a class="button button-ghost" href="<?= e(url('students/index.php')) ?>"><?= e(t('reset')) ?></a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="panel panel-table">
    <div class="panel-head table-panel-head">
        <div>
            <h3><?= e(t('students_title')) ?></h3>
            <p><?= e(t('showing_results', ['from' => $from, 'to' => $to, 'total' => $total])) ?></p>
        </div>
        <span class="count-pill"><?= e(t('students_count', ['count' => $total])) ?></span>
    </div>

    <?php if ($students === []): ?>
        <div class="empty-state">
            <span class="empty-icon"><?= icon($hasFilters ? 'search' : 'inbox') ?></span>
            <h4><?= e($hasFilters ? t('no_results') : t('no_students')) ?></h4>
            <p><?= e($hasFilters ? t('no_results_desc') : t('no_students_desc')) ?></p>
            <?php if ($hasFilters): ?>
                <a class="button button-secondary" href="<?= e(url('students/index.php')) ?>"><?= icon('arrow-left') ?> <?= e(t('reset')) ?></a>
            <?php else: ?>
                <a class="button button-primary" href="<?= e(url('students/create.php')) ?>"><?= icon('plus') ?> <?= e(t('add_student')) ?></a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="cell-no"><?= e(t('table_no')) ?></th>
                        <th><?= e(t('table_student')) ?></th>
                        <th><?= e(t('table_program')) ?></th>
                        <th><?= e(t('table_status')) ?></th>
                        <th><?= e(t('table_contact')) ?></th>
                        <th class="cell-actions"><?= e(t('table_actions')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td class="cell-no"><?= $offset + $index + 1 ?></td>
                            <td>
                                <div class="student-cell">
                                    <span class="avatar <?= e(avatar_class((string) $student['nama'])) ?>"><?= e(initials((string) $student['nama'])) ?></span>
                                    <span class="student-cell-copy">
                                        <a href="<?= e(url('students/show.php?id=' . (int) $student['id'])) ?>"><?= e($student['nama']) ?></a>
                                        <small><?= e($student['nim']) ?> · <?= e(gender_label((string) $student['jenis_kelamin'])) ?></small>
                                    </span>
                                </div>
                            </td>
                            <td><span class="program-label"><?= e(program_label((string) $student['program_studi'])) ?></span></td>
                            <td><span class="badge <?= e(status_badge_class((string) $student['status'])) ?>"><?= e(status_label((string) $student['status'])) ?></span></td>
                            <td>
                                <span class="contact-cell">
                                    <small><?= e($student['email']) ?></small>
                                    <small><?= e($student['no_hp']) ?></small>
                                </span>
                            </td>
                            <td class="cell-actions">
                                <div class="row-actions">
                                    <a class="icon-button icon-button-soft" href="<?= e(url('students/show.php?id=' . (int) $student['id'])) ?>" title="<?= e(t('view')) ?>" aria-label="<?= e(t('view') . ' ' . $student['nama']) ?>">
                                        <?= icon('eye') ?>
                                    </a>
                                    <a class="icon-button icon-button-soft" href="<?= e(url('students/edit.php?id=' . (int) $student['id'])) ?>" title="<?= e(t('edit')) ?>" aria-label="<?= e(t('edit') . ' ' . $student['nama']) ?>">
                                        <?= icon('edit') ?>
                                    </a>
                                    <form method="post" action="<?= e(url('students/delete.php')) ?>" class="inline-form" data-confirm="<?= e(t('confirm_delete_message', ['name' => (string) $student['nama']])) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                                        <button type="submit" class="icon-button icon-button-danger" title="<?= e(t('delete')) ?>" aria-label="<?= e(t('delete') . ' ' . $student['nama']) ?>">
                                            <?= icon('trash') ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="<?= e(t('pagination_label')) ?>">
                <?php if ($page > 1): ?>
                    <a class="page-btn page-arrow" href="<?= e($pageUrl($page - 1)) ?>" aria-label="<?= e(t('previous')) ?>"><?= icon('chevron-left') ?></a>
                <?php else: ?>
                    <span class="page-btn page-arrow is-disabled" aria-hidden="true"><?= icon('chevron-left') ?></span>
                <?php endif; ?>

                <?php
                $windowStart = max(1, $page - 2);
                $windowEnd = min($pages, $page + 2);
                ?>
                <?php if ($windowStart > 1): ?>
                    <a class="page-btn" href="<?= e($pageUrl(1)) ?>">1</a>
                    <?php if ($windowStart > 2): ?><span class="page-ellipsis">…</span><?php endif; ?>
                <?php endif; ?>

                <?php for ($pageNumber = $windowStart; $pageNumber <= $windowEnd; $pageNumber++): ?>
                    <?php if ($pageNumber === $page): ?>
                        <span class="page-btn is-active" aria-current="page"><?= $pageNumber ?></span>
                    <?php else: ?>
                        <a class="page-btn" href="<?= e($pageUrl($pageNumber)) ?>"><?= $pageNumber ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($windowEnd < $pages): ?>
                    <?php if ($windowEnd < $pages - 1): ?><span class="page-ellipsis">…</span><?php endif; ?>
                    <a class="page-btn" href="<?= e($pageUrl($pages)) ?>"><?= $pages ?></a>
                <?php endif; ?>

                <?php if ($page < $pages): ?>
                    <a class="page-btn page-arrow" href="<?= e($pageUrl($page + 1)) ?>" aria-label="<?= e(t('next')) ?>"><?= icon('chevron-right') ?></a>
                <?php else: ?>
                    <span class="page-btn page-arrow is-disabled" aria-hidden="true"><?= icon('chevron-right') ?></span>
                <?php endif; ?>

                <span class="page-summary"><?= e(t('page_of', ['page' => $page, 'pages' => $pages])) ?></span>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
