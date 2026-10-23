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

$errors = [];
$data = $student;

if (is_post()) {
    $data = student_input_from_post();

    if (!verify_csrf()) {
        $errors['general'] = t('error_csrf');
    } else {
        $errors = validate_student($pdo, $data, $studentId);

        if ($errors === []) {
            try {
                $statement = $pdo->prepare(
                    'UPDATE students SET
                        nim = :nim,
                        nama = :nama,
                        jenis_kelamin = :jenis_kelamin,
                        tanggal_lahir = :tanggal_lahir,
                        program_studi = :program_studi,
                        email = :email,
                        no_hp = :no_hp,
                        alamat = :alamat,
                        status = :status
                     WHERE id = :id'
                );
                $statement->execute([
                    ':nim' => $data['nim'],
                    ':nama' => $data['nama'],
                    ':jenis_kelamin' => $data['jenis_kelamin'],
                    ':tanggal_lahir' => $data['tanggal_lahir'],
                    ':program_studi' => $data['program_studi'],
                    ':email' => $data['email'],
                    ':no_hp' => $data['no_hp'],
                    ':alamat' => $data['alamat'],
                    ':status' => $data['status'],
                    ':id' => $studentId,
                ]);

                flash('success', t('student_updated', ['name' => $data['nama']]));
                redirect(url('students/show.php?id=' . $studentId));
            } catch (PDOException $exception) {
                error_log('Update student failed: ' . $exception->getMessage());
                $errors['general'] = t('error_database');
            }
        }
    }

    http_response_code(422);
}

$pageTitle = t('edit_student');
$activeNav = 'edit';
$formMode = 'edit';
$formAction = url('students/edit.php?id=' . $studentId);
$submitLabel = t('update');
require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro page-intro-compact">
    <a class="back-link" href="<?= e(url('students/show.php?id=' . $studentId)) ?>"><?= icon('arrow-left') ?> <?= e(t('back')) ?></a>
</section>

<section class="panel form-panel">
    <div class="form-panel-head">
        <span class="form-panel-icon form-panel-icon-violet"><?= icon('edit') ?></span>
        <div>
            <h2><?= e(t('form_edit_title')) ?></h2>
            <p><?= e(t('form_edit_subtitle')) ?></p>
        </div>
    </div>

    <?php require __DIR__ . '/../includes/student_form.php'; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
