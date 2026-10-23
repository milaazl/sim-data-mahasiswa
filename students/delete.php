<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

require_auth();

if (!is_post()) {
    flash('error', t('error_method'));
    redirect(url('students/index.php'));
}

if (!verify_csrf()) {
    flash('error', t('error_csrf'));
    redirect(url('students/index.php'));
}

$pdo = db();
$studentId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$studentId = $studentId !== false ? (int) $studentId : 0;

if ($studentId < 1) {
    flash('error', t('error_invalid_id'));
    redirect(url('students/index.php'));
}

$student = find_student($pdo, $studentId);
if ($student === null) {
    flash('warning', t('student_not_found'));
    redirect(url('students/index.php'));
}

try {
    $statement = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $statement->execute([':id' => $studentId]);
    flash('success', t('student_deleted', ['name' => (string) $student['nama']]));
} catch (PDOException $exception) {
    error_log('Delete student failed: ' . $exception->getMessage());
    flash('error', t('error_database'));
}

redirect(url('students/index.php'));
