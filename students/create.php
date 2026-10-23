<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validation.php';

require_auth();

$pdo = db();
$errors = [];
$data = [
    'nim' => '',
    'nama' => '',
    'jenis_kelamin' => '',
    'tanggal_lahir' => '',
    'program_studi' => '',
    'email' => '',
    'no_hp' => '',
    'alamat' => '',
    'status' => 'aktif',
];

if (is_post()) {
    $data = student_input_from_post();

    if (!verify_csrf()) {
        $errors['general'] = t('error_csrf');
    } else {
        $errors = validate_student($pdo, $data);

        if ($errors === []) {
            try {
                $statement = $pdo->prepare(
                    'INSERT INTO students
                        (nim, nama, jenis_kelamin, tanggal_lahir, program_studi, email, no_hp, alamat, status)
                     VALUES
                        (:nim, :nama, :jenis_kelamin, :tanggal_lahir, :program_studi, :email, :no_hp, :alamat, :status)'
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
                ]);

                $newId = (int) $pdo->lastInsertId();
                flash('success', t('student_created', ['name' => $data['nama']]));
                redirect(url('students/show.php?id=' . $newId));
            } catch (PDOException $exception) {
                error_log('Create student failed: ' . $exception->getMessage());
                $errors['general'] = t('error_database');
            }
        }
    }

    http_response_code(422);
}

$pageTitle = t('add_new_student');
$activeNav = 'create';
$formMode = 'create';
$formAction = url('students/create.php');
$submitLabel = t('save');
require __DIR__ . '/../includes/header.php';
?>

<section class="page-intro page-intro-compact">
    <a class="back-link" href="<?= e(url('students/index.php')) ?>"><?= icon('arrow-left') ?> <?= e(t('back_to_list')) ?></a>
</section>

<section class="panel form-panel">
    <div class="form-panel-head">
        <span class="form-panel-icon"><?= icon('plus') ?></span>
        <div>
            <h2><?= e(t('form_add_title')) ?></h2>
            <p><?= e(t('form_add_subtitle')) ?></p>
        </div>
    </div>

    <?php require __DIR__ . '/../includes/student_form.php'; ?>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
